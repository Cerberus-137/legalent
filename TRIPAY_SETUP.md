# Panduan Setup Tripay Payment Gateway

## 1. Daftar di Tripay

1. Kunjungi https://tripay.co.id
2. Daftar sebagai merchant
3. Verifikasi akun Anda
4. Anda akan mendapat:
   - Merchant Code
   - API Key
   - Secret Key

## 2. Configure Environment Variables

Edit file `.env`:

```bash
nano /var/www/legalent/.env
```

Tambahkan:

```env
TRIPAY_API_KEY=your_api_key_here
TRIPAY_MERCHANT_CODE=your_merchant_code_here
TRIPAY_API_URL=https://api.tripay.co.id
TRIPAY_SANDBOX=false
```

Untuk testing, gunakan:

```env
TRIPAY_SANDBOX=true
TRIPAY_API_URL=https://api-sandbox.tripay.co.id
```

## 3. Create Service Config File

Buat file `config/services.php`:

```bash
nano /var/www/legalent/config/services.php
```

Isi dengan:

```php
<?php

return [
    'tripay' => [
        'api_key' => env('TRIPAY_API_KEY'),
        'merchant_code' => env('TRIPAY_MERCHANT_CODE'),
        'api_url' => env('TRIPAY_API_URL', 'https://api.tripay.co.id'),
        'sandbox' => env('TRIPAY_SANDBOX', false),
    ],
];
```

## 4. Payment Methods di Tripay

Tripay mendukung berbagai metode pembayaran:

### Virtual Account (Rekening Bank)
- BCA
- Mandiri
- BNI
- BTN
- CIMB

### E-wallet
- OVO
- DANA
- LinkAja

### QRIS
- Otomatis dapat dari semua bank yang support QRIS

### Transfer Manual
- Untuk pembayaran manual ke rekening perusahaan

## 5. Webhook Configuration

1. Masuk ke dashboard Tripay
2. Pergi ke Settings → Webhook
3. Tambahkan webhook URL:

```
https://domain-anda.com/api/payment/callback
```

4. Pilih events:
   - `paid` - Pembayaran diterima
   - `expired` - Pembayaran kadaluarsa
   - `closed` - Pembayaran ditolak

## 6. Testing Payment Flow

Untuk testing di sandbox:

```php
// Test dengan API menggunakan Postman atau curl

curl -X POST https://api-sandbox.tripay.co.id/transaction/create \
  -H "Authorization: Bearer YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "method": "TRIPAY",
    "merchant_ref": "ORD-20240716-123",
    "amount": 50000,
    "customer_name": "John Doe",
    "customer_email": "john@example.com",
    "order_items": [
      {
        "sku": "ITEM-001",
        "name": "Paket Pendirian PT",
        "price": 50000,
        "quantity": 1
      }
    ],
    "expired_time": 1500,
    "signature": "HASH_SHA256"
  }'
```

## 7. Generate Signature

Signature dibuat dengan SHA256:

```php
$signature = hash('sha256', 
    config('services.tripay.merchant_code') . 
    $order->order_number . 
    (int)$order->total_price * 100 . 
    config('services.tripay.api_key')
);
```

## 8. Handle Payment Callback

Buat route untuk callback:

```php
// routes/api.php
Route::post('/payment/callback', [PaymentController::class, 'callback']);
```

Controller example:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function callback(Request $request)
    {
        $reference = $request->input('reference');
        $status = $request->input('status'); // success, expired, failed
        
        $order = Order::where('tripay_reference', $reference)->firstOrFail();
        
        if ($status === 'paid') {
            $order->update(['status' => 'paid']);
            // Send confirmation email
            // Trigger order processing
        } elseif ($status === 'expired') {
            $order->update(['status' => 'cancelled']);
        }
        
        return response()->json(['success' => true]);
    }
}
```

## 9. Display Payment Methods

Saat user membuat order, tampilkan daftar metode pembayaran:

```php
// Get available payment methods from Tripay
// Display di halaman checkout

$methods = [
    'BANK_TRANSFER' => 'Transfer Bank (BCA, Mandiri, BNI)',
    'VIRTUAL_ACCOUNT' => 'Virtual Account',
    'E_WALLET' => 'E-Wallet (OVO, DANA, LinkAja)',
    'QRIS' => 'QRIS (Scan Code)',
];
```

## 10. Monitor Transactions

Di dashboard Tripay, Anda bisa:
- Lihat semua transaksi
- Cek status pembayaran
- Download rekap transaksi
- Set notifikasi untuk transaksi baru

## 11. Production vs Sandbox

### Sandbox (Testing)
```
API URL: https://api-sandbox.tripay.co.id
Gunakan test credentials
Tidak ada biaya transaksi
```

### Production (Live)
```
API URL: https://api.tripay.co.id
Gunakan credentials production
Ada biaya transaksi (usually 1-2%)
Data riil
```

## 12. Security Best Practices

1. **Never expose API Key**
   - Simpan di `.env` file
   - Jangan commit ke git
   - Gunakan environment variables

2. **Validate Webhook**
   - Verifikasi timestamp webhook
   - Check signature keamanan dari Tripay
   - Rate limit webhook endpoints

3. **Encrypt Sensitive Data**
   - Encrypt reference ID di database
   - Log hanya reference, bukan full data

4. **HTTPS Only**
   - Semua komunikasi harus via HTTPS
   - Enable HSTS headers

## 13. Troubleshooting

### API Key Invalid
```
Error: Unauthorized
Solution: Check API key di .env file, pastikan copy-paste benar
```

### Payment Signature Failed
```
Error: Signature verification failed
Solution: Check order amount calculation, pastikan dalam satuan terecil (Rp)
```

### Webhook Not Received
```
Problem: Transaksi sukses tapi order tidak terupdate
Solution: 
1. Check webhook URL di dashboard Tripay
2. Verify webhook endpoint accessible
3. Check logs untuk error
```

### Test Payment Not Working
```
Solution:
1. Pastikan TRIPAY_SANDBOX=true di .env
2. Gunakan test card numbers dari Tripay docs
3. Check API URL pointing to sandbox
```

## 14. Helpful Links

- Tripay Dashboard: https://dashboard.tripay.co.id
- API Documentation: https://tripay.co.id/docs
- Support: support@tripay.co.id

## Integration Checklist

- [ ] Daftar di Tripay
- [ ] Dapatkan API Key & Merchant Code
- [ ] Update .env file
- [ ] Buat config/services.php
- [ ] Implementasi OrderController
- [ ] Setup webhook handler
- [ ] Testing di sandbox
- [ ] Update production environment
- [ ] Monitor first transactions
- [ ] Setup error alerts
