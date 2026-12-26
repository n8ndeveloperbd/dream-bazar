# Bangladesh BDIX Hosting Deployment Guide — Dream Bazar

Optimized for popular Bangladeshi BDIX cPanel / DirectAdmin / LiteSpeed hosts.

## 1. Compatibility Checklist
- PHP **8.3 / 8.4** (LiteSpeed / lsphp supported cleanly)
- MariaDB 10.6+ or MySQL 8.0+
- Apache/LiteSpeed `.htaccess` with `mod_rewrite` enabled
- No Redis, Docker, Supervisor, or Node.js runtime needed

## 2. Database & Environment Setup
1. Create a MariaDB/MySQL database from cPanel / DirectAdmin.
2. Upload compiled project (with `vendor/` and `public/build/`) outside `public_html` (e.g. `/home/<user>/dreambazar/`).
3. Configure `.env`:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://yourstore.com.bd`
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `CACHE_STORE=file`
   - `SESSION_DRIVER=file`
   - `QUEUE_CONNECTION=sync` (or `database` with cPanel cron)

## 3. Public Root & Permissions
- Map domain document root to `dreambazar/public` (or copy `public/*` into `public_html` and adjust `index.php` relative paths).
- Ensure `storage/` and `bootstrap/cache/` are writable (`755`).
- Check LiteSpeed caching exclusions for dynamic Livewire routes (`/livewire/*`, `/wishlist/toggle`, `/lang/*`).

## 4. SSL & Verification
- Enable Let's Encrypt / AutoSSL.
- Import SQL dump via phpMyAdmin (or run `php artisan migrate --force` via Terminal).
- Run `php artisan dreambazar:hosting-check` to confirm every check passes.

## 5. Performance Tips for BDIX
- Always upload pre-compiled `public/build` assets (Vite outputs hashed immutable files).
- Keep images compressed in `public/images` for ultra-fast mobile loading on 4G/3G networks.
