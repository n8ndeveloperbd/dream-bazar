# Hostinger Shared Hosting Deployment Guide — Dream Bazar

## Requirements
- PHP 8.3 or 8.4 (hPanel → Advanced → PHP Configuration)
- Required extensions: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `gd`, `hash`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `session`, `tokenizer`, `xml`
- MySQL / MariaDB database (created in hPanel → Databases)
- **No SSH, Docker, Redis, or Node.js required on the server.**

## 1. Build Frontend Assets Locally
Run on your local computer before uploading:
```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```
Verify `public/build/manifest.json` exists.

## 2. Create MySQL Database
1. Open hPanel → **Databases → Management**.
2. Create a database, user, and strong password. Note exact names.

## 3. Upload Files Safely (Recommended Structure)
Never expose `.env` or application source files in `public_html`.
1. Create a folder **outside** `public_html`: e.g. `/home/<user>/dreambazar/`.
2. Upload the full Laravel project (including `vendor/` and `public/build/`) into `/home/<user>/dreambazar/`.
3. Move or copy the contents of `/home/<user>/dreambazar/public/` into `/home/<user>/public_html/`.
4. Edit `/home/<user>/public_html/index.php` so paths point to `../dreambazar/`:
   ```php
   require __DIR__.'/../dreambazar/vendor/autoload.php';
   $app = require_once __DIR__.'/../dreambazar/bootstrap/app.php';
   ```
5. Ensure `/home/<user>/public_html/.htaccess` is uploaded.

## 4. Configure `.env`
Copy `.env.example` to `.env` inside `/home/<user>/dreambazar/`:
```env
APP_NAME="Dream Bazar"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
APP_KEY=base64:YOUR_GENERATED_KEY

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u123456_dreambazar
DB_USERNAME=u123456_dbuser
DB_PASSWORD=YOUR_STRONG_PASSWORD

CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public
```

## 5. Permissions & SSL
- Set `storage/` and `bootstrap/cache/` to `755` (or `775` if required).
- Enable Free SSL in hPanel → **Security → SSL**.
- If symlinks are disabled, upload product files directly under `public_html/uploads` and set `DREAMBAZAR_UPLOAD_DISK=public` with configured disk root or copy `storage/app/public`.

## 6. Database Migrations & Hosting Check
- With SSH: `php artisan migrate --force && php artisan config:cache && php artisan dreambazar:hosting-check`
- Without SSH: export schema from local MySQL and import via phpMyAdmin.
