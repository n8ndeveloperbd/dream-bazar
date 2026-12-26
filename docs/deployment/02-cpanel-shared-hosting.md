# cPanel Shared Hosting Deployment Guide — Dream Bazar

## 1. PHP & Extensions Setup
1. Open cPanel → **MultiPHP Manager**, select PHP **8.3** or **8.4**.
2. Open **Select PHP Version → Extensions** and verify: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `intl`, `zip`, `xml`, `bcmath`.

## 2. Database Setup
1. Open **MySQL Database Wizard**.
2. Create database + user, grant **ALL PRIVILEGES**.

## 3. Local Build & Upload via File Manager / FTP
```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```
Zip the project (excluding `node_modules/` and `.git/`), upload via File Manager to `/home/<cpanel_user>/dreambazar/`, and extract.

### Public Directory Setup
- **Option A (Recommended):** Set subdomain/addon domain Document Root to `/home/<cpanel_user>/dreambazar/public`.
- **Option B (Primary domain `public_html`):** Move contents of `public/` into `public_html/` and update `vendor/autoload.php` & `bootstrap/app.php` paths in `public_html/index.php` to `../dreambazar/`.

## 4. Environment Configuration (`.env`)
Use shared-hosting-safe defaults (`APP_DEBUG=false`, `CACHE_STORE=file`, `SESSION_DRIVER=file`, `QUEUE_CONNECTION=database`). Never place `.env` inside `public_html/`.

## 5. Storage Link Fallback (When `storage:link` / SSH Is Unavailable)
Create a one-time cPanel Cron Job OR point the `public` filesystem disk in `config/filesystems.php` to `public_path('uploads')` and set `url` to `env('APP_URL').'/uploads'`.

## 6. SSL & Verification
- Run **SSL/TLS Status → Run AutoSSL**.
- Verify via SSH (`php artisan dreambazar:hosting-check`) or temporarily enable `DREAMBAZAR_HOSTING_CHECK=true` + `DREAMBAZAR_HOSTING_CHECK_TOKEN=<secret>` and visit `/hosting-check?token=<secret>`, then disable it afterward.
