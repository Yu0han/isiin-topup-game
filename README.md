# isiin.gg · Website top up game (Laravel)

Website top up game mobile dan PC dengan desain modern minimalis, tema gelap/terang, dan animasi halus.
Dibuat sebagai **proyek portofolio**: seluruh alur transaksi bisa dicoba dari awal sampai "berhasil"
tanpa akun payment gateway atau supplier, karena keduanya berjalan dalam **mode simulasi**.

![Beranda](docs/screenshots/home.png)

| Halaman top up | Status pesanan | Tema terang |
| --- | --- | --- |
| ![Halaman top up](docs/screenshots/game.png) | ![Status pesanan](docs/screenshots/status.png) | ![Tema terang](docs/screenshots/game-light.png) |

## Fitur

- **Katalog game** Mobile Legends, Free Fire, PUBG Mobile, Honor of Kings, Genshin Impact, Roblox, Valorant, Steam Wallet, dengan filter Mobile/PC.
- **Checkout satu halaman**: isi ID akun (dan Zone ID/server bila perlu), pilih nominal, pilih pembayaran, total dihitung langsung.
- **Harga dihitung ulang di server**: harga dan biaya layanan dari browser tidak pernah dipercaya.
- **Pembayaran**: QRIS (kode QR dibuat otomatis), e-wallet, dan virtual account bank.
- **Status pesanan real-time**: timeline Menunggu bayar → Dibayar → Diproses → Berhasil, diperbarui otomatis tiap 3 detik.
- **Cek pesanan** dengan nomor invoice, kedaluwarsa otomatis setelah 15 menit.
- **Panel admin (Filament)** di `/admin`: kelola game, produk (harga modal, harga jual, margin), metode pembayaran, dan pantau pesanan beserta statistik penjualan.
- **Tema gelap & terang** dengan toggle di header (tersimpan di browser), animasi masuk, kartu melayang, teks berjalan, dan efek saat di-scroll. Menghormati `prefers-reduced-motion`.
- **Aman dari callback ganda**: pesanan yang sudah dibayar tidak diproses dua kali.

## Teknologi

Laravel 13 · PHP 8.3 · Tailwind CSS 4 · Alpine.js · Filament 5 · Vite · SQLite (bisa diganti MySQL/PostgreSQL)

## Menjalankan di komputer sendiri

```bash
git clone <url-repo-ini> isiin && cd isiin
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Buka http://localhost:8000.

- Panel admin: http://localhost:8000/admin, login `admin@isiin.test` / `password`.
- Coba pesan apa saja, lalu tekan **Simulasikan pembayaran** di halaman status.
- Isi ID akun berakhiran `0000` untuk melihat alur **gagal** dari supplier.

## Cara kerjanya

```
Pembeli checkout ─▶ OrderService::create ─▶ PaymentGateway::createTransaction (QR / nomor VA)
                                                        │
              webhook /webhooks/payment (atau tombol simulasi)
                                                        ▼
                          OrderService::markPaid ─▶ job FulfillOrder ─▶ Supplier::topup
                                                                              │
                                                         status Berhasil / Gagal ◀┘
```

Kode penting:

| Bagian | Lokasi |
| --- | --- |
| Alur pesanan | `app/Services/OrderService.php` |
| Kontrak & driver payment gateway | `app/Services/Payment/` (`SimulatedPaymentGateway`, `TripayPaymentGateway`) |
| Kontrak & driver supplier | `app/Services/Supplier/` (`SimulatedSupplier`, `DigiflazzSupplier`) |
| Pemilihan driver | `config/topup.php`, `app/Providers/AppServiceProvider.php` |
| Panel admin | `app/Filament/` |
| Tampilan | `resources/views/`, `resources/css/app.css`, `resources/js/app.js` |

### Mengganti ke API sungguhan (opsional)

Driver Tripay dan Digiflazz sudah ditulis sebagai contoh integrasi, tetapi **belum diuji dengan akun sandbox**.
Untuk mencobanya, isi kredensial di `.env` lalu ganti driver:

```env
PAYMENT_DRIVER=tripay
TRIPAY_API_KEY=...
TRIPAY_PRIVATE_KEY=...
TRIPAY_MERCHANT_CODE=...
TRIPAY_SANDBOX=true

SUPPLIER_DRIVER=digiflazz
DIGIFLAZZ_USERNAME=...
DIGIFLAZZ_API_KEY=...
DIGIFLAZZ_TESTING=true
```

Jangan lupa menyamakan kode SKU produk di admin dengan kode produk di supplier, dan kode metode pembayaran dengan kode channel di gateway.
Di produksi, ubah `QUEUE_CONNECTION` ke `database` atau `redis` dan jalankan `php artisan queue:work`.

## Test

```bash
php artisan test
```

Test mencakup perhitungan harga di server, validasi Zone ID, produk dari game lain, pembayaran simulasi sampai berhasil, kegagalan supplier, pembayaran ganda, kedaluwarsa, cek pesanan, dan penolakan webhook tanpa tanda tangan valid.

## Catatan

Ini proyek portofolio, bukan layanan resmi. Nama dan merek game adalah milik pemiliknya masing-masing; ikon game sengaja dibuat berupa inisial. Harga di data contoh hanya ilustrasi.
