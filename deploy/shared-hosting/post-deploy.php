<?php

/**
 * PIPRA Shared Hosting Post-Deployment Runner
 *
 * Designed for shared hosting environments without SSH/terminal access.
 * Lives at /home/pipracom/public_html/pipra-post-deploy.php and bootstraps
 * Laravel from /home/pipracom/pipra_core/ over an authenticated POST request.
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

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    respond(405, [
        'status'  => 'error',
        'message' => 'Method Not Allowed. Send a POST request with X-Deploy-Token header.',
    ]);
}

$publicPath = __DIR__;
$corePath   = realpath($publicPath . '/../pipra_core') ?: ($publicPath . '/../pipra_core');

if (!is_file($corePath . '/vendor/autoload.php')) {
    respond(500, [
        'status'  => 'error',
        'message' => 'Laravel vendor/autoload.php not found in pipra_core.',
    ]);
}

if (!is_file($corePath . '/.env')) {
    respond(500, [
        'status'  => 'error',
        'message' => 'Missing .env file inside /home/pipracom/pipra_core/. Create .env on the server first.',
    ]);
}

require $corePath . '/vendor/autoload.php';

// Load .env directly (safeLoad ignores already-set vars; createMutable ensures fresh .env read)
try {
    $dotenv = \Dotenv\Dotenv::createMutable($corePath);
    $dotenv->load();
} catch (\Throwable $e) {
    respond(500, [
        'status'  => 'error',
        'message' => 'Failed to parse .env: ' . $e->getMessage(),
    ]);
}

$expectedToken = (string) ($_ENV['DEPLOY_SECRET'] ?? $_SERVER['DEPLOY_SECRET'] ?? '');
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

// Step 1: Clear OPcache so newly uploaded PHP files take effect immediately
if (function_exists('opcache_reset')) {
    @opcache_reset();
    $steps[] = ['step' => 'opcache_reset', 'status' => 'ok'];
} else {
    $steps[] = ['step' => 'opcache_reset', 'status' => 'skipped', 'note' => 'opcache_reset unavailable'];
}

// Step 2: Ensure required writable directories exist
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

// Step 3: Remove stale bootstrap cache files BEFORE booting Laravel
$staleCaches = glob($corePath . '/bootstrap/cache/*.php') ?: [];
$removedCaches = [];
foreach ($staleCaches as $cacheFile) {
    if (@unlink($cacheFile)) {
        $removedCaches[] = basename($cacheFile);
    }
}
$steps[] = ['step' => 'clear_bootstrap_cache', 'status' => 'ok', 'removed' => $removedCaches];

// Step 4: Boot Laravel Console Kernel without needing shell/SSH access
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

// Step 5: Discover packages & clear framework caches
$runArtisan('package:discover', ['--no-interaction' => true]);
$runArtisan('config:clear');
$runArtisan('route:clear');
$runArtisan('view:clear');

// Step 6: Run database migrations
$migrateExit = $runArtisan('migrate', ['--force' => true, '--no-interaction' => true], true);

// Step 7: Seed initial baseline data automatically if database is fresh, or if forced via header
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

// Step 8: Ensure public_html/storage symlink points to ../pipra_core/storage/app/public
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
            'note'   => 'symlink() failed (host may restrict PHP symlink). Check permissions or create symlink via cPanel cron once.',
        ];
    }
} else {
    $steps[] = ['step' => 'storage_link', 'status' => 'warning', 'note' => 'symlink() disabled by PHP configuration'];
}

// Step 9: Rebuild production caches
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
