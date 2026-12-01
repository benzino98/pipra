<?php

/**
 * PIPRA Shared Hosting Post-Deployment Runner
 *
 * Designed for shared hosting environments without SSH/terminal access.
 * Lives at /home/pipracom/public_html/pipra-post-deploy.php and:
 *   1. Verifies X-Deploy-Token against DEPLOY_SECRET in /home/pipracom/pipra_core/.env
 *   2. Extracts uploaded pipra-core.zip and pipra-public.zip safely (preserving .env and storage/)
 *   3. Clears OPcache & stale bootstrap caches
 *   4. Runs Artisan migrations, auto-seeds empty databases, links storage, and rebuilds caches
 */

declare(strict_types=1);

@set_time_limit(300);
@ignore_user_abort(true);

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');

function respond(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    exit;
}

function readEnvValue(string $envFile, string $targetKey): string
{
    $lines = @file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return '';
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }
        if (str_starts_with($trimmed, 'export ')) {
            $trimmed = trim(substr($trimmed, 7));
        }
        $eqPos = strpos($trimmed, '=');
        if ($eqPos === false) {
            continue;
        }
        $key = trim(substr($trimmed, 0, $eqPos));
        if ($key !== $targetKey) {
            continue;
        }
        $val = trim(substr($trimmed, $eqPos + 1));
        if (
            (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
            (str_starts_with($val, "'") && str_ends_with($val, "'"))
        ) {
            $val = substr($val, 1, -1);
        }
        return $val;
    }

    return '';
}

function deleteRecursive(string $path): void
{
    if (!file_exists($path) && !is_link($path)) {
        return;
    }
    if (is_link($path) || is_file($path)) {
        @unlink($path);
        return;
    }
    $items = scandir($path);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        deleteRecursive($path . DIRECTORY_SEPARATOR . $item);
    }
    @rmdir($path);
}

function copyDirectoryContents(string $src, string $dst): void
{
    if (!is_dir($dst)) {
        @mkdir($dst, 0755, true);
    }
    $items = scandir($src);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $srcPath = $src . DIRECTORY_SEPARATOR . $item;
        $dstPath = $dst . DIRECTORY_SEPARATOR . $item;
        if (is_dir($srcPath)) {
            copyDirectoryContents($srcPath, $dstPath);
        } else {
            @copy($srcPath, $dstPath);
        }
    }
}

function swapDirectory(string $newDir, string $targetDir): void
{
    if (!is_dir($newDir)) {
        return;
    }
    $backupDir = $targetDir . '_old_' . uniqid();
    if (is_dir($targetDir)) {
        if (@rename($targetDir, $backupDir)) {
            if (@rename($newDir, $targetDir)) {
                deleteRecursive($backupDir);
                return;
            }
            @rename($backupDir, $targetDir);
        }
        // Fallback if rename across directories fails
        deleteRecursive($targetDir);
    }
    if (!@rename($newDir, $targetDir)) {
        copyDirectoryContents($newDir, $targetDir);
        deleteRecursive($newDir);
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    respond(405, [
        'status'  => 'error',
        'message' => 'Method Not Allowed. Send a POST request with X-Deploy-Token header.',
    ]);
}

$publicPath = __DIR__;
$corePath   = realpath($publicPath . '/../pipra_core') ?: ($publicPath . '/../pipra_core');
$envPath    = $corePath . '/.env';

if (!is_file($envPath)) {
    respond(500, [
        'status'  => 'error',
        'message' => 'Missing .env file inside /home/pipracom/pipra_core/. Create .env on the server first.',
    ]);
}

$expectedToken = readEnvValue($envPath, 'DEPLOY_SECRET');
$providedToken = (string) ($_SERVER['HTTP_X_DEPLOY_TOKEN'] ?? '');

if ($expectedToken === '' || strlen($expectedToken) < 24) {
    respond(403, [
        'status'  => 'error',
        'message' => 'DEPLOY_SECRET is not configured in pipra_core/.env (minimum 24 characters required).',
    ]);
}

if ($providedToken === '' || !hash_equals($expectedToken, $providedToken)) {
    respond(403, [
        'status'  => 'error',
        'message' => 'Invalid deployment token.',
    ]);
}

$steps = [];
$hasFatalError = false;

// Step 1: Extract uploaded pipra-core.zip if present
$coreZip = $corePath . '/pipra-core.zip';
if (is_file($coreZip)) {
    if (!class_exists('ZipArchive')) {
        respond(500, [
            'status'  => 'error',
            'message' => 'PHP ZipArchive extension is not enabled on this host. Enable "zip" in cPanel PHP Extensions.',
        ]);
    }

    $tmpCore = $corePath . '/_deploy_core_tmp_' . uniqid();
    @mkdir($tmpCore, 0755, true);

    $zip = new ZipArchive();
    if ($zip->open($coreZip) !== true) {
        deleteRecursive($tmpCore);
        respond(500, [
            'status'  => 'error',
            'message' => 'Failed to open uploaded pipra-core.zip.',
        ]);
    }
    $zip->extractTo($tmpCore);
    $zip->close();

    // Swap application code directories cleanly (never touch .env or storage/)
    foreach (['app', 'config', 'database', 'resources', 'routes', 'vendor'] as $dir) {
        if (is_dir($tmpCore . '/' . $dir)) {
            swapDirectory($tmpCore . '/' . $dir, $corePath . '/' . $dir);
        }
    }

    // Update bootstrap files (preserve bootstrap/cache directory)
    if (is_dir($tmpCore . '/bootstrap')) {
        @mkdir($corePath . '/bootstrap/cache', 0755, true);
        foreach (['app.php', 'providers.php'] as $bootFile) {
            if (is_file($tmpCore . '/bootstrap/' . $bootFile)) {
                @copy($tmpCore . '/bootstrap/' . $bootFile, $corePath . '/bootstrap/' . $bootFile);
            }
        }
    }

    // Update root core files
    foreach (['artisan', 'composer.json', 'composer.lock'] as $rootFile) {
        if (is_file($tmpCore . '/' . $rootFile)) {
            @copy($tmpCore . '/' . $rootFile, $corePath . '/' . $rootFile);
        }
    }

    deleteRecursive($tmpCore);
    @unlink($coreZip);
    $steps[] = ['step' => 'extract_core_zip', 'status' => 'ok'];
} else {
    $steps[] = ['step' => 'extract_core_zip', 'status' => 'skipped', 'note' => 'No pipra-core.zip present'];
}

// Step 2: Extract uploaded pipra-public.zip if present
$publicZip = $corePath . '/pipra-public.zip';
if (is_file($publicZip)) {
    $tmpPublic = $corePath . '/_deploy_pub_tmp_' . uniqid();
    @mkdir($tmpPublic, 0755, true);

    $zip = new ZipArchive();
    if ($zip->open($publicZip) !== true) {
        deleteRecursive($tmpPublic);
        respond(500, [
            'status'  => 'error',
            'message' => 'Failed to open uploaded pipra-public.zip.',
            'steps'   => $steps,
        ]);
    }
    $zip->extractTo($tmpPublic);
    $zip->close();

    // Swap compiled assets & copy public files cleanly without touching storage, .well-known, cgi-bin, or pipra-post-deploy.php
    $protectedPublic = ['.', '..', 'storage', '.well-known', 'cgi-bin', 'pipra-post-deploy.php'];
    foreach (scandir($tmpPublic) ?: [] as $entry) {
        if (in_array($entry, $protectedPublic, true)) {
            continue;
        }
        $srcEntry = $tmpPublic . '/' . $entry;
        $dstEntry = $publicPath . '/' . $entry;
        if (is_dir($srcEntry)) {
            swapDirectory($srcEntry, $dstEntry);
        } elseif (is_file($srcEntry)) {
            @copy($srcEntry, $dstEntry);
        }
    }

    deleteRecursive($tmpPublic);
    @unlink($publicZip);
    $steps[] = ['step' => 'extract_public_zip', 'status' => 'ok'];
} else {
    $steps[] = ['step' => 'extract_public_zip', 'status' => 'skipped', 'note' => 'No pipra-public.zip present'];
}

// Step 3: Clear OPcache so newly extracted PHP files take effect immediately
if (function_exists('opcache_reset')) {
    @opcache_reset();
    $steps[] = ['step' => 'opcache_reset', 'status' => 'ok'];
} else {
    $steps[] = ['step' => 'opcache_reset', 'status' => 'skipped', 'note' => 'opcache_reset unavailable'];
}

// Step 4: Ensure required writable storage & cache directories exist
$requiredDirs = [
    $corePath . '/bootstrap/cache',
    $corePath . '/storage/app/private',
    $corePath . '/storage/app/public',
    $corePath . '/storage/framework/cache/data',
    $corePath . '/storage/framework/sessions',
    $corePath . '/storage/framework/testing',
    $corePath . '/storage/framework/views',
    $corePath . '/storage/logs',
];

foreach ($requiredDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}
$steps[] = ['step' => 'ensure_directories', 'status' => 'ok'];

// Step 5: Remove stale bootstrap cache files BEFORE booting Laravel
$staleCaches = glob($corePath . '/bootstrap/cache/*.php') ?: [];
$removedCaches = [];
foreach ($staleCaches as $cacheFile) {
    if (@unlink($cacheFile)) {
        $removedCaches[] = basename($cacheFile);
    }
}
$steps[] = ['step' => 'clear_bootstrap_cache', 'status' => 'ok', 'removed' => $removedCaches];

if (!is_file($corePath . '/vendor/autoload.php')) {
    respond(500, [
        'status'  => 'error',
        'message' => 'Laravel vendor/autoload.php not found in pipra_core after extraction.',
        'steps'   => $steps,
    ]);
}

require $corePath . '/vendor/autoload.php';

// Step 6: Boot Laravel Console Kernel without needing shell/SSH access
try {
    /** @var \Illuminate\Foundation\Application $app */
    $app = require $corePath . '/bootstrap/app.php';
    $app->usePublicPath($publicPath);

    /** @var \Illuminate\Contracts\Console\Kernel $kernel */
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
} catch (\Throwable $e) {
    respond(500, [
        'status'  => 'error',
        'message' => 'Failed to bootstrap Laravel Console Kernel: ' . $e->getMessage(),
        'steps'   => $steps,
    ]);
}

$runArtisan = function (string $command, array $parameters = [], bool $critical = true) use ($kernel, &$steps, &$hasFatalError): int {
    $buffer = new \Symfony\Component\Console\Output\BufferedOutput();
    try {
        $exitCode = $kernel->call($command, $parameters, $buffer);
        $output = trim($buffer->fetch());
        $steps[] = [
            'step'      => 'artisan ' . $command,
            'exit_code' => $exitCode,
            'status'    => $exitCode === 0 ? 'ok' : ($critical ? 'failed' : 'warning'),
            'output'    => $output,
        ];
        if ($exitCode !== 0 && $critical) {
            $hasFatalError = true;
        }
        return $exitCode;
    } catch (\Throwable $e) {
        $steps[] = [
            'step'      => 'artisan ' . $command,
            'exit_code' => 1,
            'status'    => $critical ? 'failed' : 'warning',
            'error'     => $e->getMessage(),
        ];
        if ($critical) {
            $hasFatalError = true;
        }
        return 1;
    }
};

// Step 7: Discover packages & clear framework caches
$runArtisan('package:discover', ['--no-interaction' => true]);
$runArtisan('config:clear');
$runArtisan('route:clear');
$runArtisan('view:clear');

// Step 8: Run database migrations
$migrateExit = $runArtisan('migrate', ['--force' => true, '--no-interaction' => true], true);

// Step 9: Seed initial baseline data automatically if database is fresh, or if forced via header
$forceSeed = strtolower((string) ($_SERVER['HTTP_X_DEPLOY_SEED'] ?? '')) === 'force';
if ($migrateExit === 0) {
    try {
        $shouldSeed = $forceSeed;
        if (!$shouldSeed && \Illuminate\Support\Facades\Schema::hasTable('users')) {
            $shouldSeed = \App\Models\User::count() === 0;
        }

        if ($shouldSeed) {
            $runArtisan('db:seed', ['--force' => true, '--no-interaction' => true], true);
        } else {
            $steps[] = ['step' => 'artisan db:seed', 'status' => 'skipped', 'note' => 'Users already seeded'];
        }
    } catch (\Throwable $e) {
        $steps[] = ['step' => 'check_seed_state', 'status' => 'warning', 'error' => $e->getMessage()];
    }
}

// Step 10: Ensure public_html/storage symlink points to ../pipra_core/storage/app/public
$linkPath   = $publicPath . '/storage';
$targetPath = $corePath . '/storage/app/public';

if (is_link($linkPath) || file_exists($linkPath)) {
    $steps[] = ['step' => 'storage_link', 'status' => 'ok', 'note' => 'Storage link or directory already exists'];
} elseif (function_exists('symlink')) {
    if (@symlink('../pipra_core/storage/app/public', $linkPath) || @symlink($targetPath, $linkPath)) {
        $steps[] = ['step' => 'storage_link', 'status' => 'ok', 'note' => 'Symlink created'];
    } else {
        $steps[] = [
            'step'   => 'storage_link',
            'status' => 'warning',
            'note'   => 'symlink() failed (host may restrict PHP symlink).',
        ];
    }
} else {
    $steps[] = ['step' => 'storage_link', 'status' => 'warning', 'note' => 'symlink() disabled by PHP configuration'];
}

// Step 11: Rebuild production caches
if (!$hasFatalError) {
    $runArtisan('config:cache');
    $runArtisan('route:cache');
    $runArtisan('view:cache');
    $runArtisan('event:cache', [], false);
}

respond($hasFatalError ? 500 : 200, [
    'status'    => $hasFatalError ? 'failed' : 'success',
    'timestamp' => gmdate('c'),
    'steps'     => $steps,
]);
