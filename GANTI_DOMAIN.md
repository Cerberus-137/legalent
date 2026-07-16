# Panduan Mengganti Domain

## Langkah-Langkah Mengganti Domain

### 1. Update DNS Records
Masuk ke panel DNS Anda (Namecheap, Cloudflare, dll) dan arahkan domain baru ke IP VPS:

```
Type: A Record
Value: XXX.XXX.XXX.XXX (IP VPS Anda)
TTL: 3600
```

### 2. Update Nginx Configuration

SSH ke VPS dan edit file nginx:

```bash
sudo nano /etc/nginx/sites-available/legalent
```

Ganti semua kemunculan `legalent.my.id` dengan domain baru Anda:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name domain-baru.com www.domain-baru.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;

    server_name domain-baru.com www.domain-baru.com;
    
    ssl_certificate /etc/letsencrypt/live/domain-baru.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/domain-baru.com/privkey.pem;
    
    # ... rest of config
}
```

### 3. Update File .env

Edit file `.env` di VPS:

```bash
sudo nano /var/www/legalent/.env
```

Ganti APP_URL:

```
APP_URL=https://domain-baru.com
```

### 4. Dapatkan SSL Certificate Baru

Jika belum punya SSL untuk domain baru:

```bash
sudo certbot certonly --nginx -d domain-baru.com -d www.domain-baru.com
```

### 5. Test Nginx Config

```bash
sudo nginx -t
```

### 6. Restart Nginx

```bash
sudo systemctl restart nginx
```

### 7. Clear Laravel Cache

```bash
cd /var/www/legalent
php artisan cache:clear
php artisan config:clear
```

### 8. Verify Domain

Buka browser dan akses domain baru Anda untuk memastikan semuanya berjalan.

## Update DNS Propagation

Tunggu maksimal 24-48 jam untuk DNS propagation selesai. Cek status dengan:

```bash
nslookup domain-baru.com
```

## Jika Ada Issues

### SSL Certificate Error

Pastikan domain sudah resolve ke IP VPS:

```bash
dig domain-baru.com
```

### Page Not Found (404)

Clear cache dan restart:

```bash
php artisan cache:clear
php artisan config:clear
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

### Mixed Content Warning

Pastikan APP_URL di .env menggunakan https:

```
APP_URL=https://domain-baru.com
```

## Backup Sebelum Ganti

Sebelum mengganti domain, backup konfigurasi:

```bash
sudo cp -r /etc/nginx/sites-available /backups/nginx-backup-$(date +%Y%m%d)
cp /var/www/legalent/.env /backups/env-backup-$(date +%Y%m%d)
```
