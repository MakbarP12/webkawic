# Implementasi Fitur Database Baru

## Ringkasan Perubahan

Sistem telah diperbarui sesuai dengan schema database baru yang fokus pada pengiriman akun berbasis batch file, bukan penyimpanan langsung email/password.

## Perubahan Struktur Database

### Tabel `account_data`

**Kolom Lama (Dihapus):**
- `email` - Email akun
- `password` - Password terenkripsi

**Kolom Baru (Ditambahkan):**
- `source_batch_code` (varchar(100)) - Kode batch sumber stok
- `source_line_number` (int) - Nomor baris dalam file batch
- `delivery_file_name` (varchar(255)) - Nama file pengiriman ke user
- `delivery_status` (enum: pending, sent, failed) - Status pengiriman
- `delivered_at` (timestamp) - Waktu pengiriman

**Kolom yang Tetap:**
- `product_id` - Referensi produk
- `additional_info` - Informasi tambahan (username, server, dll)
- `is_sold` - Flag penjualan
- `transaction_id` - Referensi transaksi

### Tabel `transactions`

**Kolom Tambahan:**
- `confirmed_at` - Waktu konfirmasi pembayaran
- `confirmed_by` - User yang mengkonfirmasi
- `qris_proof` - Path file bukti pembayaran QRIS
- `discount_amount` - Jumlah diskon
- `unique_code` - Kode unik untuk QRIS
- `voucher_code` - Kode voucher yang digunakan

## Fitur yang Diimplementasikan

### 1. Model AccountData (Update)

File: `app/Models/AccountData.php`

```php
// Fitur baru:
- isPending() - Cek apakah akun masih pending
- isSent() - Cek apakah akun sudah dikirim
- isFailed() - Cek apakah akun gagal dikirim
```

### 2. AutomatedDeliveryService (Update)

File: `app/Services/AutomatedDeliveryService.php`

Fitur:
- Automatic delivery untuk akun yang tersedia
- Generate nama file pengiriman otomatis
- Update status delivery dan timestamp
- Retry mechanism untuk delivery yang gagal
- Notifikasi user via email dan WhatsApp

### 3. AccountImportService (Baru)

File: `app/Services/AccountImportService.php`

Fitur:
- Import akun dari file TXT batch
- Parse format: `email|password|additional_info`
- Deteksi duplikat akun
- Auto-update stock produk
- Logging dan error handling
- Resync failed deliveries

### 4. Livewire Components

#### ImportAccountsBatch (Baru)
File: `app/Livewire/Admin/ImportAccountsBatch.php`
View: `resources/views/livewire/admin/import-accounts-batch.blade.php`

Fitur:
- Upload file TXT batch
- Auto-generate batch code
- Real-time validation
- Import progress dan results

#### ManageAccountDelivery (Baru)
File: `app/Livewire/Admin/ManageAccountDelivery.php`
View: `resources/views/livewire/admin/manage-account-delivery.blade.php`

Fitur:
- View status pengiriman semua akun
- Filter berdasarkan produk, status, batch code
- Mark akun sebagai failed
- Retry pengiriman yang gagal
- Statistik real-time

## Migration Files

1. `2026_02_07_000002_update_account_data_table_structure.php`
   - Update struktur tabel account_data

2. `2026_02_07_000003_add_additional_fields_to_transactions.php`
   - Tambah field ke tabel transactions

## Cara Penggunaan

### 1. Admin Upload Batch Akun

```bash
# URL: /admin/import-accounts
# Livewire Component: ImportAccountsBatch

1. Pilih produk
2. Generate atau input batch code (contoh: batch_epep_20260205)
3. Upload file TXT dengan format:
   email@gmail.com|password123|info akun
   email2@gmail.com|pass456|info akun 2
4. Klik "Import Akun"
```

### 2. Sistem Automatic Delivery

Ketika user membeli:
1. Pembayaran dikonfirmasi
2. Sistem mencari akun tersedia
3. Jika ada, otomatis dikirim:
   - Generate file delivery: `delivery_trx_11_acc_1.txt`
   - Update status ke 'sent'
   - Set delivered_at timestamp
   - Kirim notifikasi ke user
4. Jika tidak ada, status = 'manual_processing' dan notify admin

### 3. Manage Delivery Status

```bash
# URL: /admin/manage-delivery
# Livewire Component: ManageAccountDelivery

- Lihat semua akun dengan status delivery
- Filter by produk, batch code, status
- Mark akun sebagai failed jika ada masalah
- Retry pengiriman failed akun
```

## File Format Batch Akun

Format TXT sederhana dengan pipe (|) sebagai delimiter:

```
akun1@email.com|password123|Game Official Server 1
akun2@email.com|pass456|Game Official Server 2
akun3@email.com|pass789|Dengan item eksklusif
```

Kolom:
- Column 1: Email (required)
- Column 2: Password (required)
- Column 3: Additional Info (optional)

## Database Queries yang Berguna

```php
// Cek akun pending untuk suatu produk
AccountData::where('product_id', $productId)
    ->where('is_sold', false)
    ->where('delivery_status', 'pending')
    ->count();

// Cek pengiriman yang gagal
AccountData::where('delivery_status', 'failed')
    ->whereNull('delivered_at')
    ->get();

// Statistik pengiriman
$stats = [
    'total' => AccountData::where('product_id', $productId)->count(),
    'pending' => AccountData::where('product_id', $productId)->where('delivery_status', 'pending')->count(),
    'sent' => AccountData::where('product_id', $productId)->where('delivery_status', 'sent')->count(),
    'failed' => AccountData::where('product_id', $productId)->where('delivery_status', 'failed')->count(),
];
```

## Keamanan

- File batch tersimpan di storage temp dan dihapus setelah proses
- Tidak ada penyimpanan plaintext password di database
- Semua operasi dilakukan dalam transaction DB
- Logging untuk audit trail

## Migration & Running

```bash
# Jalankan migration
php artisan migrate

# Clear cache
php artisan cache:clear
```

## Testing

Import sample batch file:
```
test1@example.com|password123|Test Account 1
test2@example.com|password456|Test Account 2
test3@example.com|password789|Test Account 3
```

Batch Code: `batch_test_20260207`
