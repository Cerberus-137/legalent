# Panduan Instalasi Legalent di Ubuntu 22 VPS

## 📋 Daftar Isi
1. [Persiapan Awal](#persiapan-awal)
2. [Instalasi Dependencies](#instalasi-dependencies)
3. [Setup Database](#setup-database)
4. [Deploy Aplikasi](#deploy-aplikasi)
5. [Konfigurasi Nginx](#konfigurasi-nginx)
6. [Setup SSL Certificate](#setup-ssl-certificate)
7. [Konfigurasi Payment (Tripay)](#konfigurasi-payment)
8. [Verifikasi](#verifikasi)
9. [Troubleshooting](#troubleshooting)

---

## 🔧 Persiapan Awal

### SSH ke VPS
```bash
ssh root@your_vps_ip
```

### Update System
```bash
sudo apt update
sudo apt upgrade -y
```

### Install Basic Tools
```bash
sudo apt install -y curl wget gnupg2 ca-certificates lsb-release ubuntu-keyring git
```

---

## 💻 Instalasi Dependencies

### 1. Install PHP 8.2 & Extensions
```bash
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install -y php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-gd php8.2-curl php8.2-zip php8.2-bcmath php8.2-json php8.2-tokenizer php8.2-intl
```

### 2. Konfigurasi PHP
```bash
sudo nano /etc/php/8.2/fpm/php.ini
```

Cari dan ubah nilai berikut:
```
upload_max_filesize = 50M
post_max_size = 50M
memory_limit = 256M
max_execution_time = 300
date.timezone = Asia/Jakarta
```

Restart PHP-FPM:
```bash
sudo systemctl restart php8.2-fpm
```

### 3. Install Composer
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

### 4. Install Nginx
```bash
sudo apt install -y nginx
sudo systemctl enable nginx
sudo systemctl start nginx
```

### 5. Install MariaDB
```bash
sudo apt install -y mariadb-server
sudo systemctl enable mariadb
sudo systemctl start mariadb
```

### Secure MariaDB
```bash
sudo mysql_secure_installation
```

Jawab pertanyaan:
- Enter current password: tekan Enter (kosong untuk user baru)
- Switch to unix_socket authentication: N
- Change root password: Y (set password baru)
- Remove anonymous users: Y
- Disable remote root login: Y
- Remove test database: Y
- Reload privilege tables: Y

---

## 🗄️ Setup Database

### 1. Login ke MySQL
```bash
mysql -u root -p
```

### 2. Buat Database & User
```sql
CREATE DATABASE legalent CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'legalent'@'localhost' IDENTIFIED BY 'StrongPassword123!';
GRANT ALL PRIVILEGES ON legalent.* TO 'legalent'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Verifikasi Koneksi
```bash
mysql -u legalent -p -e "SELECT VERSION();"
```

---

## 📦 Deploy Aplikasi

### 1. Clone Repository
```bash
cd /var/www
sudo git clone https://github.com/Cerberus-137/legalent.git
```

### 2. Set Permissions
```bash
sudo chown -R www-data:www-data /var/www/legalent
sudo chmod -R 755 /var/www/legalent
sudo chmod -R 777 /var/www/legalent/storage
sudo chmod -R 777 /var/www/legalent/bootstrap/cache
```

### 3. Install PHP Dependencies
```bash
cd /var/www/legalent
sudo -u www-data composer install --no-dev --optimize-autoloader
```

### 4. Setup Environment
```bash
sudo cp .env.example .env
sudo chown www-data:www-data .env
sudo nano .env
```

Konfigurasi:
```env
APP_NAME="Legalent"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://legalent.my.id
APP_KEY=                          # Akan di-generate

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=legalent
DB_USERNAME=legalent
DB_PASSWORD=StrongPassword123!

TRIPAY_API_KEY=your_api_key
TRIPAY_MERCHANT_CODE=your_merchant_code
TRIPAY_SANDBOX=false
```

### 5. Generate App Key
```bash
sudo -u www-data php artisan key:generate
```

### 6. Run Migrations & Seeders
```bash
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan db:seed --force
```

### 7. Create Storage Link
```bash
sudo -u www-data php artisan storage:link
```

### 8. Cache Configuration
```bash
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

---

## 🌐 Konfigurasi Nginx

### 1. Buat Virtual Host
```bash
sudo nano /etc/nginx/sites-available/legalent
```

Paste konfigurasi berikut:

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
    root /var/www/legalent/public;
    index index.php index.html index.htm;

    # SSL Certificates (akan diisi setelah setup certbot)
    ssl_certificate /etc/letsencrypt/live/legalent.my.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/legalent.my.id/privkey.pem;

    # SSL Configuration
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;
    ssl_session_cache shared:SSL:10m;
    ssl_session_timeout 10m;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Permissions-Policy "geolocation=(), microphone=(), camera=()" always;

    # Logging
    access_log /var/log/nginx/legalent.access.log;
    error_log /var/log/nginx/legalent.error.log;

    # Gzip
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript 
               application/x-javascript application/xml+rss 
               application/json;

    # Upload limit
    client_max_body_size 50M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_buffer_size 128k;
        fastcgi_buffers 4 256k;
        fastcgi_busy_buffers_size 256k;
    }

    location ~ /\.ht {
        deny all;
    }

    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # Redirect www to non-www
    if ($host = www.legalent.my.id) {
        return 301 https://legalent.my.id$request_uri;
    }
}
```

### 2. Enable Virtual Host
```bash
sudo ln -s /etc/nginx/sites-available/legalent /etc/nginx/sites-enabled/
```

### 3. Disable Default Site
```bash
sudo rm /etc/nginx/sites-enabled/default
```

### 4. Test Nginx Configuration
```bash
sudo nginx -t
```

Output yang benar:
```
nginx: the configuration file /etc/nginx/nginx.conf syntax is ok
nginx: configuration file /etc/nginx/nginx.conf test is successful
```

### 5. Restart Nginx
```bash
sudo systemctl restart nginx
```

---

## 🔒 Setup SSL Certificate

### 1. Install Certbot
```bash
sudo apt install -y certbot python3-certbot-nginx
```

### 2. Generate SSL Certificate
```bash
sudo certbot certonly --nginx -d legalent.my.id -d www.legalent.my.id
```

Jawab pertanyaan:
- Enter email: your@email.com
- Agree to terms: Y
- Share email: N

### 3. Verify Certificate
```bash
sudo certbot certificates
```

### 4. Auto-renewal Setup
```bash
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer
sudo systemctl status certbot.timer
```

### 5. Test Auto-renewal
```bash
sudo certbot renew --dry-run
```

---

## 💳 Konfigurasi Payment (Tripay)

### 1. Daftar di Tripay
Kunjungi: https://tripay.co.id

### 2. Update .env dengan Credentials Tripay
```bash
sudo nano /var/www/legalent/.env
```

Tambahkan:
```env
TRIPAY_API_KEY=your_actual_api_key
TRIPAY_MERCHANT_CODE=your_merchant_code
TRIPAY_SANDBOX=false
```

### 3. Setup Webhook di Tripay Dashboard
- URL: `https://legalent.my.id/api/payment/callback`
- Events: paid, expired, closed

### 4. Test Payment Flow (Optional)
```bash
# Set TRIPAY_SANDBOX=true terlebih dahulu
# Test dengan test card numbers dari Tripay docs
```

---

## ✅ Verifikasi

### 1. Check Website
```bash
curl https://legalent.my.id
```

### 2. Check Laravel Status
```bash
cd /var/www/legalent
php artisan about
```

### 3. Check Database Connection
```bash
php artisan tinker
>>> DB::connection()->getPdo()
>>> exit
```

### 4. Check Permissions
```bash
ls -la /var/www/legalent/storage
```

### 5. Monitor Error Logs
```bash
tail -f /var/www/legalent/storage/logs/laravel.log
tail -f /var/log/nginx/legalent.error.log
```

---

## 🐛 Troubleshooting

### 1. Page Shows "419 | Page Expired"
```bash
php artisan cache:clear
php artisan config:clear
sudo systemctl restart php8.2-fpm
```

### 2. Files & Directory Permission Error
```bash
sudo chown -R www-data:www-data /var/www/legalent
sudo chmod -R 755 /var/www/legalent
sudo chmod -R 777 /var/www/legalent/storage
```

### 3. Database Connection Refused
```bash
sudo systemctl restart mariadb
mysql -u legalent -p -e "SELECT 1;"
```

### 4. SSL Certificate Not Found
```bash
sudo certbot certificates
sudo certbot renew --force-renewal
```

### 5. 503 Bad Gateway
```bash
sudo systemctl status php8.2-fpm
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

### 6. Slow Website Performance
```bash
# Check if opcache is enabled
php -i | grep opcache

# Enable opcache in php.ini
sudo nano /etc/php/8.2/fpm/conf.d/10-opcache.ini
```

### 7. Upload File Size Error
Edit .env dan tambahkan:
```env
UPLOAD_MAX=50M
```

Restart:
```bash
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

---

## 📊 Monitoring

### Check System Resources
```bash
free -h                    # Memory
df -h                      # Disk space
top                        # CPU usage
```

### Check Services
```bash
sudo systemctl status nginx
sudo systemctl status php8.2-fpm
sudo systemctl status mariadb
```

### View Recent Logs
```bash
tail -f /var/log/nginx/legalent.error.log
tail -f /var/www/legalent/storage/logs/laravel.log
tail -f /var/log/php8.2-fpm.log
```

---

## 🔄 Backup & Restore

### Backup Database
```bash
mysqldump -u legalent -p legalent > /backups/legalent-$(date +%Y%m%d-%H%M%S).sql
```

### Backup Files
```bash
sudo tar -czf /backups/legalent-files-$(date +%Y%m%d).tar.gz /var/www/legalent
```

### Restore Database
```bash
mysql -u legalent -p legalent < /backups/legalent-20240716-120000.sql
```

---

## 🎉 Selesai!

Website Legalent sudah siap digunakan!

- **Website**: https://legalent.my.id
- **Admin Login**: https://legalent.my.id/login
- **Default Admin**: Setup melalui database seeder

### Next Steps:
1. Update konten paket dan daftar harga
2. Add team information
3. Upload featured images untuk artikel
4. Configure email settings untuk notifikasi
5. Setup backup automation
6. Monitor website performance

---

**Untuk bantuan lebih lanjut, hubungi: support@legalent.my.id**
