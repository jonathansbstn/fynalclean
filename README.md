# Fynal Clean — Sistem Kas & Keuangan (Laravel)

Aplikasi **sistem cashier / pendataan keuangan** untuk usaha cuci sepatu dengan brand **Fynal Clean**, dibangun dengan **Laravel + basis data**. Data disimpan di server (basis data), bukan di browser — jadi data aman, permanen, dan bisa diakses dari berbagai perangkat.

**Branding**: nama "Fynal Clean" dengan palet warna utama hijau-teal (`#206050`) sesuai logo. Logo tersimpan di `public/img/fynal-clean-logo.png`.

## Fitur

- **📊 Dashboard** — ringkasan pemasukan hari ini & bulan ini, laba bersih, grafik 7 hari, layanan terlaris, transaksi terbaru
- **🧾 Transaksi Baru (Cashier)** — pilih pelanggan + layanan dari katalog, hitung subtotal/diskon/pajak/total otomatis, pilih metode bayar (Tunai/QRIS/Transfer), simpan ke basis data
- **📋 Riwayat Transaksi** — daftar semua transaksi, bisa dicari & difilter berdasarkan metode bayar, ada detail & hapus
- **📦 Katalog Layanan** — tambah/edit/hapus paket cuci sepatu (harga & durasi)
- **👤 Pelanggan** — profil pelanggan + riwayat transaksi & total belanja masing-masing
- **📉 Pengeluaran** — catat biaya operasional (bahan cuci, gas, gaji, dll.) untuk hitung laba bersih
- **⚙️ Pengaturan** — nama toko, simbol mata uang, pajak, ekspor data JSON, reset data

## Prasyarat

- **PHP 8.3+** dengan ekstensi: `pdo_sqlite`, `pdo_mysql`, `mbstring`, `xml`, `curl`, `gd`, `zip`
- **Composer**
- **MySQL/MariaDB** (opsional, untuk mode server-side permanen)

## Cara Menjalankan

### Opsi A — Menggunakan MySQL (rekomendasi untuk usaha)

```bash
# 1. Buat database & user di MySQL
mysql -u root -p
CREATE DATABASE cashier_cuci_sepatu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'cashier_user'@'localhost' IDENTIFIED BY 'cashier123';
GRANT ALL PRIVILEGES ON cashier_cuci_sepatu.* TO 'cashier_user'@'localhost';
FLUSH PRIVILEGES;

# 2. Masuk ke folder proyek & configure .env
cd shoewash-laravel
cp .env.example .env
# edit .env: set DB_CONNECTION=mysql dan isi DB_DATABASE/DB_USERNAME/DB_PASSWORD

# 3. Install dependency & key
composer install
php artisan key:generate

# 4. Run migrasi & seed
php artisan migrate --force
php artisan db:seed --force

# 5. Mulai server
php artisan serve
```

### Opsi B — Menggunakan SQLite (ringkas, untuk uji coba)

```bash
cd shoewash-laravel
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --force
php artisan serve
```

Buka di browser: **http://localhost:8000**

## Struktur Proyek

```
shoewash-laravel/
├── app/
│   ├── Http/Controllers/   # PageController, Service/Customer/Transaction/Expense/SettingController
│   ├── Models/             # Service, Customer, Transaction, TransactionItem, Expense, Setting
│   └── Helpers/helpers.php # money(), setting(), payLabel(), todayStr()
├── database/
│   ├── migrations/         # tabel: services, customers, transactions, transaction_items, expenses, settings
│   └── seeders/            # data awal layanan & pengaturan
├── resources/views/        # dashboard, cashier, transactions, catalog, customers, expenses, settings
└── routes/web.php          # semua rute
```

## Basis Data

Aplikasi mendukung **dua basis data**, pilih di `.env`:

- **MySQL/MariaDB** (default di `.env` ini) — cocok untuk usaha, multi-perangkat, dan produksi.
- **SQLite** (`database/database.sqlite`) — ringkas, tanpa perlu install server basis data.

Migrasi Laravel bersifat multi-basis data, jadi Anda bisa berpindah antara MySQL dan SQLite tanpa mengubah kode.

## Cetak Struk

Setiap transaksi memiliki fitur **cetak struk**:

- Buka **Riwayat Transaksi**, klik ikon **🖨** di samping transaksi, atau
- Klik ikon **👁** untuk detail, lalu pilih **🖨 Cetak Struk**

Struk terbuka di tab baru dengan format rapi (nama toko, no. transaksi, tanggal, pelanggan, daftar layanan, subtotal/diskon/pajak/total, metode bayar, ucapan terima kasih) dan otomatis memunculkan dialog cetak. Cocok untuk dicetak ke kertas atau disimpan sebagai PDF.

## Catatan

- Data tersimpan di basis data server, bukan di browser.
- Backup: gunakan menu **Pengaturan → Unduh Data (JSON)**, atau backup file `database/database.sqlite`.
