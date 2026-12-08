# Penahero

Penahero adalah toko parfum berbasis Laravel dengan katalog, keranjang, checkout Midtrans Snap, riwayat pembelian, dan konsultasi AI bersama Pena.

- **Pelanggan** dapat melihat parfum, berkonsultasi, membayar melalui Snap, dan membuka nota memakai ID pesanan serta nomor telepon penerima. Ulasan dari pesanan lunas tampil di beranda dan dapat difilter berdasarkan parfum serta bintang.
- **Admin** dapat mengelola produk dan foto, memeriksa pesanan, melihat riwayat konsultasi, dan mencetak rekap penjualan per parfum ke PDF lewat dialog cetak browser.

## Menjalankan di Laragon

Gunakan PHP 8.4.1 atau lebih baru, Composer 2, Node.js 22.12 atau lebih baru, dan npm. Proyek ini diuji pada PHP 8.5 dengan Laravel 13. Untuk MySQL, aktifkan ekstensi `pdo_mysql`. Tes menggunakan SQLite dan memerlukan `pdo_sqlite`.

1. Jalankan MySQL di Laragon dan buat database Penahero. Dari folder proyek, instal dependensi dan siapkan konfigurasi lokal.

   ```powershell
   composer install
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   npm ci
   ```

2. Sesuaikan `APP_URL` dan koneksi database di `.env`. Contoh untuk MySQL lokal ditunjukkan di bawah.

   ```dotenv
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=penahero
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Jika `APP_KEY` kosong pada instalasi baru, jalankan `php artisan key:generate`. Gunakan kunci lama saat memindahkan database yang berisi data terenkripsi, termasuk URL Snap yang tersimpan.

3. Jalankan migrasi dan buat tautan penyimpanan foto.

   ```powershell
   php artisan migrate
   php artisan storage:link
   npm run build
   php artisan serve
   ```

   Jalankan `php artisan db:seed` sekali jika ingin mengisi database kosong dengan contoh katalog. Jika memakai database yang sudah diimpor, cek migrasi dengan `php artisan migrate:status`. Foto unggahan berasal dari `storage/app/public` dan ditampilkan lewat `public/storage`. Katalog juga memakai gambar bawaan `public/images/{slug}.png` jika tersedia. Salin folder foto unggahan saat memindahkan database.

4. Buka [beranda](http://127.0.0.1:8000/), [katalog](http://127.0.0.1:8000/katalog), [Kata pelanggan](http://127.0.0.1:8000/ulasan), [pesanan](http://127.0.0.1:8000/pesanan), atau [login admin](http://127.0.0.1:8000/admin/login). Akun demo lokal ditampilkan pada halaman login admin.

Untuk perubahan di `resources/js` atau `resources/css`, jalankan `npm run dev` di terminal lain atau bangun ulang aset dengan `npm run build`. CSS dan skrip yang dimuat langsung dari `public` bisa diperiksa dengan memuat ulang halaman.

Saat mengganti versi PHP di Laragon, periksa lokasi `php.ini` dengan `php --ini` dari versi PHP yang menjalankan server. Jika HTTPS gagal dengan `cURL error 60`, arahkan `curl.cainfo` dan `openssl.cafile` ke path absolut [bundle CA resmi](https://curl.se/docs/caextract.html), lalu mulai ulang server Penahero.

## Midtrans Snap

Atur `MIDTRANS_SERVER_KEY`, `MIDTRANS_SIGNATURE_SECRET_KEY`, dan `MIDTRANS_IS_PRODUCTION=false` di `.env` untuk simulasi. Gunakan kunci dari lingkungan yang sama dengan izin **Snap Checkout · Write** dan **Core API · Read**. Jalankan `php artisan config:clear` setelah mengubah konfigurasi. [Panduan akses Midtrans](https://docs.midtrans.com/docs/access-keys)

Checkout membuka form penerima dan pembayaran di Snap. Midtrans menagih subtotal produk dan toko mengonfirmasi ongkir secara terpisah. Di dashboard Midtrans, atur Payment Notification URL ke `https://domain-toko/payments/midtrans/notification` pada server yang dapat dijangkau Midtrans. Di localhost, nota dan daftar pesanan admin yang terbuka bisa memeriksa status lewat API. Jika data penerima belum masuk lewat webhook, admin dapat mengisi bagian yang kosong di detail pesanan lunas.

Dashboard membuka tab **Midtrans Sandbox** saat koneksi uji aktif. Tab **Penjualan toko** memakai pesanan Production dan manual. Rekap per parfum memakai harga yang tercatat pada saat pembelian. Klik **Cetak PDF** dan pilih **Simpan sebagai PDF** di dialog browser.

## Chatbot Pena dan Chroma

Isi `GEMINI_API_KEY` di `.env`. Jalankan Chroma di terminal terpisah dari folder proyek. Laravel mengakses API v2 pada port 8001 dengan koleksi `penahero` di tenant dan database bawaan.

```powershell
chroma run --path ./chroma --host localhost --port 8001
```

Dari terminal proyek yang lain, uji akses Gemini dan pencarian koleksi.

```powershell
php artisan gemini:test
php artisan knowledge:search
```

Gunakan indeks yang ada bila koleksi sudah tersedia. Untuk membangun indeks dari sumber pengetahuan milikmu, letakkan `knowledge_base.json` di `storage/app`. `knowledge:preprocess` menghasilkan `chunks.json`, kemudian `knowledge:embedding` memasukkan embedding ke koleksi. Jika koleksi belum ada, buat sekali lewat perintah Tinker di bawah.

```powershell
php artisan tinker --execute='app(\App\Services\ChromaService::class)->createCollection()'
php artisan knowledge:preprocess
php artisan knowledge:embedding
```

Evaluasi RAGAS bersifat opsional. `php artisan ragas:evaluate` membaca `storage/app/ragas/dataset.json` dan menulis `ragas_dataset.json` pada folder yang sama. `run_ragas.py` membaca hasil tersebut dengan dependensi Python evaluasi di `freeze.txt` dan `GOOGLE_API_KEY`.

## Panduan mengubah kode

Cari nama fitur di bawah dengan penanda **START** dan **END**. Kedua penanda memakai judul yang sama. Pakai komentar PHP, Blade, JavaScript, atau CSS sesuai file agar penanda tidak ikut tampil di halaman.

| Cari penanda | File utama |
| --- | --- |
| `START Rute katalog dan ulasan` | [routes/web.php](routes/web.php) |
| `START Filter dan daftar ulasan` | [HomeController.php](app/Http/Controllers/HomeController.php), [daftar ulasan](resources/views/reviews/list.blade.php) |
| `START Checkout Midtrans` | [CartController.php](app/Http/Controllers/CartController.php), [keranjang](resources/views/shop/cart.blade.php), [Midtrans.php](app/Services/Midtrans.php) |
| `START Webhook Midtrans` | [MidtransController.php](app/Http/Controllers/MidtransController.php) |
| `START Nota pesanan` | [konfirmasi pesanan](resources/views/shop/confirmation.blade.php), [CartController.php](app/Http/Controllers/CartController.php) |
| `START Rekap penjualan` | [DashboardController.php](app/Http/Controllers/admin/DashboardController.php), [SalesReport.php](app/Services/SalesReport.php), [dashboard](resources/views/admin/dashboard.blade.php) |
| `START Pesan chatbot` | [ChatbotController.php](app/Http/Controllers/ChatbotController.php), [chatbot.js](public/js/chatbot.js), [RagChatService.php](app/Services/chatbot/RagChatService.php) |

```powershell
rg -n 'START (Checkout Midtrans|Nota pesanan)' app resources
php artisan route:list --except-vendor
php artisan test
```

Sebelum menghapus kode, periksa rute, pemanggilan service, pemuatan Blade, skrip frontend, registrasi Artisan, dan tes. Setelah mengubah dependensi, sertakan lockfile yang sesuai. Simpan kunci API di `.env` lokal dan gunakan `.env.example` untuk nama variabel.

Gunakan `composer dump-autoload` untuk regenerasi lokal. Pakai `composer dump-autoload --optimize --strict-psr` saat ingin memvalidasi pemetaan kelas PSR-4, atau `composer install --no-dev --optimize-autoloader` untuk pemasangan dependensi produksi.
