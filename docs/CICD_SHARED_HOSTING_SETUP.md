# PIPRA Shared Hosting CI/CD Setup Guide (`/home/pipracom/`)

This guide explains how the automated GitHub Actions CI/CD pipeline deploys the PIPRA Laravel platform to your shared hosting account **without SSH or terminal access**.

---

## 1. Server Directory Layout

After deployment, your hosting root `/home/pipracom/` has the following split layout:

```
/home/pipracom/
├── pipra_core/              <-- Core Laravel app (outside web root, NOT publicly accessible)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/             <-- Preserved across deploys (uploads, logs, permits)
│   ├── vendor/              <-- Installed in CI before upload
│   ├── .env                 <-- Created once on server, NEVER overwritten by CI/CD
│   └── artisan
└── public_html/             <-- Apache/LiteSpeed web document root
    ├── build/               <-- Compiled Vite CSS/JS assets
    ├── images/
    ├── storage -> ../pipra_core/storage/app/public
    ├── .htaccess            <-- Blocks dotfiles (.ftp-deploy-sync-state.json, etc.)
    ├── index.php            <-- Split-path entry point referencing ../pipra_core/
    └── pipra-post-deploy.php <-- Token-protected post-deployment runner
```

---

## 2. One-Time Shared Hosting Preparation (cPanel / File Manager)

Because your hosting account has no terminal access, complete these one-time steps in **cPanel**:

### Step A: Create the MySQL Database
1. Open **MySQL Databases** (or **Database Wizard**) in cPanel.
2. Create a database (e.g. `pipracom_pipra_db`) and a MySQL user (e.g. `pipracom_dbuser`) with a strong password.
3. Grant **ALL PRIVILEGES** to that user on the database.

### Step B: Verify PHP Version
1. Open **Select PHP Version** or **MultiPHP Manager** in cPanel.
2. Set the domain's PHP version to **PHP 8.2, 8.3, or 8.4** (PHP 8.4 recommended).
3. Ensure these extensions are enabled: `bcmath`, `ctype`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`.

### Step C: Generate Secrets
You need two secrets (you can run these locally on your Windows PowerShell or Git Bash before setting up the server):
- **Laravel `APP_KEY`**: Run `php artisan key:generate --show` locally in `c:\pipra` to copy a `base64:...` key.
- **`DEPLOY_SECRET`**: Run `php -r "echo bin2hex(random_bytes(32));"` to generate a 64-character hex token. Keep this token safe—it goes into BOTH your server `.env` and GitHub Secrets.

### Step D: Create `/home/pipracom/pipra_core/.env`
1. Open **cPanel File Manager**.
2. In `/home/pipracom/`, create a folder named `pipra_core`.
3. Inside `/home/pipracom/pipra_core/`, create a file named `.env`.
4. Copy the contents of [`.env.production.example`](file:///c:/pipra/deploy/shared-hosting/.env.production.example) into it and fill in your real:
   - `APP_URL` (e.g. `https://yourdomain.com`)
   - `APP_KEY`
   - `DEPLOY_SECRET`
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `MAIL_*` SMTP credentials

---

## 3. Configure GitHub Repository Secrets & Variables

In your GitHub repository, go to **Settings → Secrets and variables → Actions**:

### Repository Secrets (`Secrets` tab)
| Secret Name | Example Value | Description |
|:---|:---|:---|
| `FTP_SERVER` | `ftp.yourdomain.com` (or server IP) | FTP hostname from cPanel FTP Accounts |
| `FTP_USERNAME` | `pipracom@yourdomain.com` or `pipracom` | FTP username with access to `/home/pipracom/` |
| `FTP_PASSWORD` | `your-ftp-password` | FTP password |
| `APP_URL` | `https://yourdomain.com` | Public URL of your site (no trailing slash needed) |
| `DEPLOY_SECRET` | `64-char-hex-string` | Must match `DEPLOY_SECRET` in `/home/pipracom/pipra_core/.env` |

### Repository Variables (`Variables` tab — optional)
Only add these if your host requires non-default settings:

| Variable Name | Default | When to set |
|:---|:---|:---|
| `FTP_PROTOCOL` | `auto` | Opportunistic FTPS (`--ssl -k`) with plain FTP fallback. Force `ftps`, `ftps-implicit`, or `ftp` if needed |
| `FTP_PORT` | `21` | Change if your FTP port is non-standard (e.g. `990` for `ftps-implicit`) |
| `FTP_BASE_DIR` | *(empty)* | Set ONLY if your FTP user starts above `/home/pipracom/` (unlikely on cPanel) |

> **Important check on FTP Account Home Directory:**  
> When creating or inspecting the FTP user in cPanel, make sure the FTP account's **Directory** is `/home/pipracom` (NOT `/home/pipracom/public_html`). If an FTP account is jailed inside `public_html`, it cannot upload files to `/home/pipracom/pipra_core/`. Your main cPanel user (`pipracom`) always has `/home/pipracom` as its root directory.

---

## 4. Branch Check (`main` vs `master`)

Your local repository currently uses branch `master`. Since the workflow triggers on pushes to **`main`**, push to `main` (or rename your local branch):

```bash
git branch -M main
git push -u origin main
```

Once pushed, open the **Actions** tab on GitHub to watch:
1. **`Run Laravel Test Suite`**: Spins up MySQL 8.0, builds Vite assets, and runs all automated tests.
2. **`Deploy to Shared Hosting`**: Installs production `--no-dev` packages, builds assets, syncs `pipra_core/` and `public_html/` over FTPS, and triggers `pipra-post-deploy.php` via `POST` with `X-Deploy-Token`.

---

## 5. What the Post-Deployment Script Automates (No Terminal Needed)

Every deployment automatically runs `https://your-domain/pipra-post-deploy.php` (`deploy/shared-hosting/post-deploy.php`) which:
1. Authenticates `X-Deploy-Token` against `DEPLOY_SECRET` in `pipra_core/.env` using `hash_equals()`.
2. Clears PHP OPcache (`opcache_reset`) and removes stale `bootstrap/cache/*.php` files before booting Laravel.
3. Ensures `storage/app/private`, `storage/app/public`, `storage/framework/*`, and `storage/logs` exist.
4. Boots Laravel's Console Kernel directly in PHP (no `exec()` required) and executes:
   - `php artisan package:discover`
   - `php artisan migrate --force`
   - `php artisan db:seed --force` **automatically on the very first deploy** when `users` table is empty (subsequent pushes skip seeding automatically unless manually triggered from GitHub Actions with `force_seed: true`)
   - Creates `public_html/storage` symlink to `../pipra_core/storage/app/public`
   - Rebuilds `config:cache`, `route:cache`, `view:cache`, and `event:cache`
