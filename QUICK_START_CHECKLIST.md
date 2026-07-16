# ✅ Quick Start Checklist untuk Legalent

## 🚀 Persiapan (Do This First!)

### Step 1: Persiapkan VPS
- [ ] Sewa Ubuntu 22 VPS (4GB RAM, 50GB SSD minimum)
- [ ] Catat IP address VPS: _______________
- [ ] Setup SSH key
- [ ] Update DNS A record ke IP VPS

```
Domain: legalent.my.id
Type: A Record  
Value: XXX.XXX.XXX.XXX (IP VPS Anda)
```

### Step 2: Siapkan Tripay Account
- [ ] Daftar di https://tripay.co.id
- [ ] Dapatkan API Key: ________________
- [ ] Dapatkan Merchant Code: __________
- [ ] Setup webhook URL: https://legalent.my.id/api/payment/callback

### Step 3: Persiapkan Credentials
- [ ] Database Password: ________________
- [ ] Admin Email: ____________________
- [ ] Admin Password: __________________

---

## ⚡ Installation (30 menit)

### SSH ke VPS
```bash
ssh root@your_vps_ip
```

### Copy & Paste Perintah Instalasi (satu per satu)

#### 1. Update System (5 menit)
```bash
sudo apt update && sudo apt upgrade -y
```

#### 2. Install Dependencies (10 menit)
```bash
sudo apt install -y curl wget gnupg2 ca-certificates lsb-release ubuntu-keyring git nginx mariadb-server php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-gd php8.2-curl php8.2-zip php8.2-bcmath php8.2-json php8.2-tokenizer php8.2-intl
```

#### 3. Install Composer
```bash
curl -sS https://getcomposer.org/installer | php && sudo mv composer.phar /usr/local/bin/composer
```

#### 4. Setup Database
```bash
sudo mysql_secure_installation
# Jawab: N, Y, Y, Y, Y
```

Login & buat database:
```bash
mysql -u root -p
```

```sql
CREATE DATABASE legalent CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'legalent'@'localhost' IDENTIFIED BY 'YOUR_DB_PASSWORD';
GRANT ALL PRIVILEGES ON legalent.* TO 'legalent'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### 5. Clone & Setup Aplikasi
```bash
cd /var/www
sudo git clone https://github.com/Cerberus-137/legalent.git
cd legalent
sudo chown -R www-data:www-data .
sudo chmod -R 755 .
sudo chmod -R 777 storage bootstrap/cache
sudo -u www-data composer install --no-dev --optimize-autoloader
```

#### 6. Setup Environment
```bash
sudo cp .env.example .env
sudo -u www-data php artisan key:generate
```

Edit .env:
```bash
sudo nano .env
```

Pastikan ini benar:
```env
APP_URL=https://legalent.my.id
DB_PASSWORD=YOUR_DB_PASSWORD
TRIPAY_API_KEY=your_tripay_api_key
TRIPAY_MERCHANT_CODE=your_merchant_code
```

#### 7. Database Migrations
```bash
cd /var/www/legalent
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan db:seed --force
```

#### 8. Setup Nginx
```bash
sudo nano /etc/nginx/sites-available/legalent
```

Copy dari `INSTALLATION.md` (bagian Nginx config)

```bash
sudo ln -s /etc/nginx/sites-available/legalent /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl restart nginx
```

#### 9. SSL Certificate
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot certonly --nginx -d legalent.my.id -d www.legalent.my.id
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer
```

#### 10. Caching
```bash
cd /var/www/legalent
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

---

## ✅ Verification (5 menit)

### Check Website
```bash
curl https://legalent.my.id
# Should return HTML
```

### Check Laravel
```bash
cd /var/www/legalent
php artisan about
# Should show version info
```

### Check Database
```bash
php artisan tinker
>>> DB::connection()->getPdo()
>>> exit
# Should show connection object
```

### Check Logs
```bash
tail -f /var/www/legalent/storage/logs/laravel.log
# Should not show errors
```

---

## 🎯 Post-Installation Tasks

### 1. Create Admin User (in database)
```sql
INSERT INTO users (name, email, password, phone, is_admin, created_at, updated_at) 
VALUES ('Admin', 'admin@legalent.my.id', '$2y$12$...hashed_password', '08XX', 1, NOW(), NOW());
```

Atau generate dengan artisan:
```bash
php artisan tinker
>>> \App\Models\User::create(['name' => 'Admin', 'email' => 'admin@legalent.my.id', 'password' => Hash::make('AdminPassword123!'), 'is_admin' => true, 'phone' => '08XX'])
>>> exit
```

### 2. Login & Test
- Go to: https://legalent.my.id/login
- Email: admin@legalent.my.id
- Password: AdminPassword123!

### 3. Verify Features
- [ ] Homepage loads
- [ ] Package list shows 15 items
- [ ] Can create article (admin)
- [ ] Can submit contact form
- [ ] Can create order
- [ ] Payment gateway shows

### 4. Configure Contact Info
Edit di database atau hardcode di views:
- Alamat kantor
- Nomor telepon
- Email support
- Jam operasional

### 5. Add Team Members
- Create akun untuk team members
- Set `is_admin = 1` untuk members yang perlu akses admin

### 6. Setup Backups (Optional)
```bash
# Add to crontab
crontab -e
```

Tambahkan:
```
0 2 * * * mysqldump -u legalent -p'YOUR_PASSWORD' legalent > /backups/legalent-$(date +\%Y\%m\%d).sql
```

---

## 🔒 Security Setup

### 1. Setup Firewall
```bash
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

### 2. Disable Root Login
```bash
sudo nano /etc/ssh/sshd_config
# Change: PermitRootLogin no
sudo systemctl restart ssh
```

### 3. Setup Fail2Ban (Optional)
```bash
sudo apt install -y fail2ban
sudo systemctl enable fail2ban
sudo systemctl start fail2ban
```

### 4. Update .env Security
```bash
sudo nano /var/www/legalent/.env
```

Ensure:
```env
APP_DEBUG=false
APP_ENV=production
```

---

## 📊 Monitoring

### Daily Checks
```bash
# Check if services running
sudo systemctl status nginx
sudo systemctl status php8.2-fpm
sudo systemctl status mariadb

# Check disk space
df -h

# Check memory
free -h

# Check errors
tail -20 /var/www/legalent/storage/logs/laravel.log
```

### Weekly Tasks
- [ ] Check SSL certificate expiry
- [ ] Review payment transactions
- [ ] Check database backups
- [ ] Review contact messages

### Monthly Tasks
- [ ] Update packages: `sudo apt upgrade`
- [ ] Update Laravel: `composer update`
- [ ] Review and delete old logs
- [ ] Test backup restoration

---

## 🆘 Troubleshooting Quick Ref

### 503 Bad Gateway
```bash
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

### Permission Denied
```bash
sudo chown -R www-data:www-data /var/www/legalent
sudo chmod -R 755 /var/www/legalent
sudo chmod -R 777 /var/www/legalent/storage
```

### Database Connection Error
```bash
# Check credentials in .env
# Restart database
sudo systemctl restart mariadb
# Test connection
mysql -u legalent -p legalent -e "SELECT 1;"
```

### SSL Certificate Error
```bash
sudo certbot certificates
sudo certbot renew --force-renewal
```

### Slow Performance
```bash
# Check logs
tail -50 /var/log/nginx/legalent.error.log

# Clear cache
php artisan cache:clear
php artisan config:clear

# Restart services
sudo systemctl restart nginx php8.2-fpm mariadb
```

---

## 📝 Important Credentials to Save

| Item | Value |
|------|-------|
| VPS IP | _______________ |
| Database Password | _______________ |
| Admin Email | _______________ |
| Admin Password | _______________ |
| Tripay API Key | _______________ |
| Tripay Merchant Code | _______________ |
| Domain | legalent.my.id |
| SSL Cert Path | /etc/letsencrypt/live/legalent.my.id/ |

---

## 🎉 You're Done!

Website Legalent sekarang LIVE! ✅

### Next Steps:
1. Share website link dengan team
2. Update content (company info, team, testimonials)
3. Monitor traffic & payments
4. Add more articles
5. Get customer feedback
6. Optimize based on analytics

---

## 📞 Support Resources

- **Laravel Docs**: https://laravel.com/docs
- **Nginx Docs**: https://nginx.org
- **MySQL Docs**: https://dev.mysql.com
- **Tripay API**: https://tripay.co.id/docs
- **Let's Encrypt**: https://letsencrypt.org

---

## ⏱️ Time Breakdown

- VPS Setup & Dependencies: 10 minutes
- Database Setup: 3 minutes
- Application Deploy: 5 minutes
- Nginx & SSL: 7 minutes
- Testing & Verification: 5 minutes

**Total: ~30 minutes** ⚡

---

**Remember**: Selalu backup data sebelum melakukan update major!

Good luck! 🚀
