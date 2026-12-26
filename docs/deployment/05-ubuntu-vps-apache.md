# Ubuntu VPS with Apache Deployment Guide — Dream Bazar

## 1. Install Packages
```bash
sudo apt update && sudo apt install -y apache2 mysql-server libapache2-mod-php8.4 php8.4-mysql php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-gd php8.4-intl php8.4-bcmath unzip composer
sudo a2enmod rewrite headers ssl
```

## 2. Deploy Application
Upload code to `/var/www/dreambazar`, configure `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=mysql`), ensure `public/build` is present, and run:
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan optimize
sudo chown -R www-data:www-data /var/www/dreambazar/storage /var/www/dreambazar/bootstrap/cache
```

## 3. Apache VirtualHost (`/etc/apache2/sites-available/dreambazar.conf`)
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/dreambazar/public

    <Directory /var/www/dreambazar/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/dreambazar-error.log
    CustomLog ${APACHE_LOG_DIR}/dreambazar-access.log combined
</VirtualHost>
```
```bash
sudo a2ensite dreambazar.conf
sudo systemctl reload apache2
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

## 4. Verify
```bash
php artisan dreambazar:hosting-check
```
