# Legalent - Platform Pendirian PT & CV

Website modern untuk layanan pendirian badan usaha (PT, CV) dan konsultasi legal bisnis dengan integrasi pembayaran otomatis menggunakan Tripay.

## Fitur Utama

✅ **Autentikasi Pengguna**
- Registrasi dan login dengan email/password
- Profil pengguna lengkap

✅ **Manajemen Paket**
- Display paket layanan dengan kategori
- Harga original dan selling price
- Daftar fitur untuk setiap paket

✅ **Sistem Pesanan**
- Order paket secara online
- Status pesanan real-time
- Tracking pesanan

✅ **Pembayaran Otomatis (Tripay)**
- Multiple payment methods (Virtual Account, E-Wallet, QRIS)
- Webhook untuk konfirmasi pembayaran
- Secure payment processing

✅ **Blog & Artikel**
- Admin bisa upload artikel
- Publish/draft article management
- SEO-friendly slugs

✅ **Hubungi Kami**
- Form kontak untuk pengunjung
- Admin dashboard untuk kelola kontak
- Email notification

✅ **Admin Panel**
- Kelola pesanan
- Kelola pesan kontak
- Upload artikel
- Lihat statistik

## Tech Stack

- **Backend**: PHP 8.2 + Laravel 11
- **Database**: MariaDB
- **Server**: Nginx
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Payment**: Tripay API
- **Hosting**: Ubuntu 22 VPS

## Project Structure

```
legalent/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Business logic
│   │   └── Middleware/       # Auth middleware
│   ├── Models/               # Database models
│   └── Policies/             # Authorization policies
├── config/                   # Application configuration
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Data seeders
├── resources/views/          # Blade templates
│   ├── layouts/              # Layout templates
│   ├── auth/                 # Auth pages
│   ├── packages/             # Package display
│   ├── articles/             # Article pages
│   └── contact/              # Contact pages
├── routes/                   # URL routes
├── storage/                  # Files, cache, logs
├── public/                   # Public assets
├── .env.example              # Environment template
├── SETUP_UBUNTU_VPS.md      # VPS setup guide
├── TRIPAY_SETUP.md          # Payment setup guide
└── GANTI_DOMAIN.md          # Domain change guide
```

## Quick Start

### 1. Sistem Requirements
- PHP 8.2+
- Composer
- MariaDB 10.4+
- Nginx
- Node.js (optional, untuk frontend tools)

### 2. Local Setup

```bash
# Clone repository
git clone https://github.com/Cerberus-137/legalent.git
cd legalent

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Setup database
php artisan migrate --seed

# Link storage
php artisan storage:link

# Start development server
php artisan serve
```

Akses: http://localhost:8000

### 3. Production Setup (VPS)

Ikuti panduan lengkap di file `SETUP_UBUNTU_VPS.md`

```bash
# Quick summary:
# 1. Install PHP, Nginx, MariaDB
# 2. Clone repository ke /var/www/legalent
# 3. Configure Nginx virtual host
# 4. Setup SSL dengan Certbot
# 5. Run migrations
# 6. Set permissions
```

## Configuration

### Database
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=legalent
DB_USERNAME=legalent
DB_PASSWORD=your_password
```

### Tripay Payment
```env
TRIPAY_API_KEY=your_api_key
TRIPAY_MERCHANT_CODE=your_merchant_code
TRIPAY_SANDBOX=false
```

### Email (Optional)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

## Database Schema

### Users Table
- id, name, email, password, phone, company_name, is_admin

### Packages Table
- id, name, category, original_price, selling_price, description, features, is_active

### Articles Table
- id, user_id, title, slug, content, excerpt, featured_image, is_published, published_at

### Orders Table
- id, user_id, package_id, order_number, total_price, status, payment_method, tripay_reference, tripay_payment_url

### Contacts Table
- id, user_id, name, email, phone, subject, message, status

## Admin Panel

### Akses Admin
Login dengan akun yang memiliki `is_admin = true`

### Fitur Admin
1. **Kelola Pesanan**
   - Lihat semua pesanan
   - Update status pesanan

2. **Kelola Kontak**
   - Lihat pesan masuk
   - Mark sebagai read/replied

3. **Buat Artikel**
   - Upload artikel baru
   - Edit article
   - Publish/draft

4. **Statistik**
   - Total pesanan
   - Pesan baru
   - Revenue

## Payment Flow

1. User login/register
2. Pilih paket
3. Buat order
4. Redirect ke Tripay
5. Pilih metode pembayaran
6. Complete payment
7. Webhook notification
8. Order status updated
9. Admin notified

## API Integration (Tripay)

Endpoint yang digunakan:
- `POST /transaction/create` - Create payment link
- Webhook callback untuk payment confirmation

Signature calculation:
```php
hash('sha256', merchant_code . order_number . amount . api_key)
```

## Security Features

- SQL injection prevention (Eloquent ORM)
- CSRF protection (Laravel middleware)
- XSS protection
- SQL encryption ready
- HTTPS mandatory (SSL/TLS)
- Rate limiting available
- Secure password hashing (bcrypt)

## Performance Optimization

- Database indexing on foreign keys
- Query optimization with eager loading
- Gzip compression enabled
- CSS/JS minification ready
- Image optimization ready
- Browser caching setup

## Troubleshooting

### Database Connection Error
```bash
# Check DB credentials in .env
# Restart MySQL/MariaDB
sudo systemctl restart mariadb
```

### Storage Permission Error
```bash
sudo chown -R www-data:www-data /var/www/legalent/storage
sudo chmod -R 755 /var/www/legalent/storage
```

### Payment Not Working
1. Check Tripay credentials in .env
2. Verify webhook URL accessible
3. Check logs: `tail -f storage/logs/laravel.log`

### SSL Certificate Issue
```bash
sudo certbot renew --dry-run
sudo certbot renew
```

## Maintenance

### Backup Database
```bash
mysqldump -u legalent -p legalent > backup-$(date +%Y%m%d).sql
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Update Application
```bash
git pull origin main
composer install --no-dev
php artisan migrate --force
php artisan cache:clear
```

## File Uploads

Uploads disimpan di:
- `storage/app/public/articles/` - Article featured images
- Public link: `storage/articles/filename`

## Logging

Logs tersimpan di:
- `storage/logs/laravel.log` - Application logs
- `/var/log/nginx/legalent.error.log` - Nginx errors
- `/var/log/php8.2-fpm.log` - PHP-FPM errors

## Contributing

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## License

Proprietary - Legalent

## Support

- Email: support@legalent.my.id
- WhatsApp: +62-XXX-XXXX-XXXX
- Website: https://legalent.my.id

## Useful Links

- [Laravel Documentation](https://laravel.com/docs)
- [Tripay API Docs](https://tripay.co.id/docs)
- [Nginx Configuration](https://nginx.org/en/docs/)
- [MySQL Documentation](https://dev.mysql.com/doc/)

---

**Dibangun dengan ❤️ untuk mendukung pertumbuhan bisnis Anda**
