# Ubuntu VPS with Nginx Deployment Guide — Dream Bazar

## 1. Install Packages
```bash
sudo apt update && sudo apt install -y nginx mysql-server php8.4-fpm php8.4-mysql php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-gd php8.4-intl php8.4-bcmath unzip composer
```
(Redis, Supervisor, and Node.js on VPS are **optional** enhancements.)

## 2. Clone / Upload Code & Build
```bash
cd /var/www/dreambazar
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
# Build locally and upload public/build, OR run npm ci && npm run build here
```

## 3. Configure Database & `.env`
Create MySQL database and user, then configure `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=mysql`).
```bash
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 4. Permissions
```bash
sudo chown -R www-data:www-data /var/www/dreambazar
sudo chmod -R 775 /var/www/dreambazar/storage /var/www/dreambazar/bootstrap/cache
```

## 5. Nginx Server Block (`/etc/nginx/sites-available/dreambazar`)
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/dreambazar/public;
    index index.php;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```
Enable site & SSL:
```bash
sudo ln -s /etc/nginx/sites-available/dreambazar /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

## 6. Optional Enhancements
- Enable **OPcache** in `php.ini`
- Configure **Redis** (`CACHE_STORE=redis`, `SESSION_DRIVER=redis`, `QUEUE_CONNECTION=redis`)
- Run **Supervisor** for `php artisan queue:work` and cron for `php artisan schedule:run`

## 7. Verify
```bash
php artisan dreambazar:hosting-check
```
