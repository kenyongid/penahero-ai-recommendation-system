<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Menjalankan Penahero

Proyek memakai Laravel 13, PHP 8.4.1 atau lebih baru (diuji dengan PHP 8.5.13), dan Node.js minimal 22.12. Jalankan dari folder proyek setelah menyiapkan `.env` dan koneksi database.

```sh
composer install
npm ci
npm run build
php artisan serve
```

Saat mengganti versi PHP di Laragon, atur `curl.cainfo` dan `openssl.cafile` di `php.ini` yang digunakan server ke path absolut [bundle CA](https://curl.se/docs/caextract.html). Muat ulang server Penahero agar sambungan HTTPS ke Midtrans dapat diverifikasi.

## Pembayaran Penahero dengan Midtrans Snap

Isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_SIGNATURE_SECRET_KEY` di `.env` dengan [Access Keys](https://docs.midtrans.com/docs/access-keys) dari lingkungan Midtrans yang sama. Server Key memerlukan izin **Snap Checkout · Write** untuk membuat sesi dan **Core API · Read** untuk memeriksa pembayaran. Pertahankan `MIDTRANS_IS_PRODUCTION=false` untuk pengujian. Jalankan `php artisan migrate` dan `php artisan config:clear`.

Di Midtrans Dashboard, arahkan Payment Notification URL ke `https://domain-toko/payments/midtrans/notification` agar Midtrans dapat mengirim perubahan status meskipun pelanggan dan admin sedang menutup halaman. Untuk pengujian di localhost, halaman nota dan panel admin yang terbuka memeriksa status melalui API Midtrans.

Menu **Pesanan** menampilkan nota yang dibuka pada sesi browser tersebut. Untuk membuka nota di perangkat lain, masukkan nomor nota atau ID pesanan serta nomor telepon penerima. Pembeli dapat menulis atau memperbarui ulasan dari nota pesanan lunas.

Checkout dari keranjang langsung membuka form penerima dan pembayaran di Snap. Midtrans menagih subtotal produk. Toko mengonfirmasi ongkir secara terpisah. Data penerima dikirim lewat webhook. Jika webhook belum masuk, admin dapat mencatat data yang kosong dari notifikasi pesanan Midtrans.

Dashboard admin mempunyai rekap **Penjualan toko** dan **Midtrans Sandbox**. Saat koneksi Sandbox aktif, dashboard membuka rekap uji secara default dan beranda memberi label **Ulasan uji Sandbox** pada ulasan dari pesanan uji lunas. Rekap penjualan toko memakai pesanan Production dan pesanan manual.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
