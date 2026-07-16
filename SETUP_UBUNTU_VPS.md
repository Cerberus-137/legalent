# Setup Legalent di Ubuntu 22 VPS dengan Nginx & MariaDB

## 1. Update System
```bash
sudo apt update
sudo apt upgrade -y
```

## 2. Install Dependencies
```bash
sudo apt install -y curl wget gnupg2 ca-certificates lsb-release ubuntu-keyring
```

## 3. Install PHP 8.2 & Extensions
```bash
sudo apt install -y php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-gd php8.2-curl php8.2-zip php8.2-bcmath php8.2-json php8.2-tokenizer
```

### Konfigurasi PHP-FPM
```bash
sudo nano /etc/php/8.2/fpm/php.ini
```
Update:
- `upload_max_filesize = 50M`
- `post_max_size = 50M`
- `memory_limit = 256M`

Restart PHP-FPM:
```bash
sudo systemctl restart php8.2-fpm
```

## 4. Install Composer
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

## 5. Install MariaDB
```bash
sudo apt install -y mariadb-server
sudo mysql_secure_installation
```

### Buat Database & User
```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE legalent CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'legalent'@'localhost' IDENTIFIED BY 'ChangeMe123!';
GRANT ALL PRIVILEGES ON legalent.* TO 'legalent'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## 6. Install Nginx
```bash
sudo apt install -y nginx
```

## 7. Configure Nginx Virtual Host

```bash
sudo nano /etc/nginx/sites-available/legalent
```

Paste this configuration:

```nginx
server {
    listen 80;
    listen [::]:80;

    server_name legalent.my.id www.legalent.my.id;
    
    root /var/www/legalent/public;
    index index.php index.html index.htm;

    # Increase upload limit
    client_max_body_size 50M;

    # Logging
    access_log /var/log/nginx/legalent.access.log;
    error_log /var/log/nginx/legalent.error.log;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript 
               application/x-javascript application/xml+rss 
               application/json;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    # Cache static files
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

Enable virtual host:
```bash
sudo ln -s /etc/nginx/sites-available/legalent /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
```

Test Nginx:
```bash
sudo nginx -t
```

Restart Nginx:
```bash
sudo systemctl restart nginx
```

## 8. Setup Legalent Application

Clone repository:
```bash
cd /var/www
sudo git clone https://github.com/Cerberus-137/legalent.git
cd legalent
```

Set permissions:
```bash
sudo chown -R www-data:www-data /var/www/legalent
sudo chmod -R 755 /var/www/legalent
sudo chmod -R 777 /var/www/legalent/storage
sudo chmod -R 777 /var/www/legalent/bootstrap/cache
```

Install dependencies:
```bash
composer install --no-dev --optimize-autoloader
```

Copy .env file:
```bash
cp .env.example .env
```

Generate app key:
```bash
php artisan key:generate
```

Create storage link:
```bash
php artisan storage:link
```

Run migrations:
```bash
php artisan migrate --force
```

Run seeders (optional):
```bash
php artisan db:seed --force
```

## 9. Setup SSL Certificate (Certbot)

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot certonly --nginx -d legalent.my.id -d www.legalent.my.id
```

Update Nginx to use SSL:

```bash
sudo nano /etc/nginx/sites-available/legalent
```

Replace with:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name legalent.my.id www.legalent.my.id;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;

    server_name legalent.my.id www.legalent.my.id;
    
    ssl_certificate /etc/letsencrypt/live/legalent.my.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/legalent.my.id/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    root /var/www/legalent/public;
    index index.php index.html index.htm;

    client_max_body_size 50M;

    access_log /var/log/nginx/legalent.access.log;
    error_log /var/log/nginx/legalent.error.log;

    gzip on;
    gzip_vary on;
    gzip_min_length 1024;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

Restart Nginx:
```bash
sudo systemctl restart nginx
```

## 10. Configure Firewall

```bash
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

## 11. Setup Auto-renew SSL

```bash
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer
```

## 12. Environment Configuration

Edit `.env`:
```bash
nano /var/www/legalent/.env
```

Set:
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://legalent.my.id
DB_PASSWORD=your_secure_password
TRIPAY_API_KEY=your_tripay_api_key
TRIPAY_MERCHANT_CODE=your_merchant_code
```

## 13. Create Systemd Service (Optional)

```bash
sudo nano /etc/systemd/system/legalent-queue.service
```

```ini
[Unit]
Description=Legalent Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/legalent
ExecStart=/usr/bin/php /var/www/legalent/artisan queue:work --sleep=3 --tries=3
Restart=unless-stopped

[Install]
WantedBy=multi-user.target
```

Enable service:
```bash
sudo systemctl enable legalent-queue.service
sudo systemctl start legalent-queue.service
```

## 14. Verify Installation

```bash
# Check Laravel
php artisan about

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo()

# Run tests
php artisan test
```

## Troubleshooting

### Permission Denied
```bash
sudo chown -R www-data:www-data /var/www/legalent
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### View Logs
```bash
tail -f /var/log/nginx/legalent.error.log
tail -f /var/www/legalent/storage/logs/laravel.log
tail -f /var/log/php8.2-fpm.log
```

## Maintenance Mode

Enable:
```bash
php artisan down
```

Disable:
```bash
php artisan up
```

## Backup Database

```bash
mysqldump -u legalent -p legalent > /backups/legalent-$(date +%Y%m%d-%H%M%S).sql
```

## Monitor Application

```bash
# Check PHP-FPM status
sudo systemctl status php8.2-fpm

# Check Nginx status
sudo systemctl status nginx

# Check MariaDB status
sudo systemctl status mariadb
```
