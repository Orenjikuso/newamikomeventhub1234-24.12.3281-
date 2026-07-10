# EventHub
# Muhammad Adam Siswantoro
# 24.12.3281

EventHub adalah aplikasi pemesanan tiket event berbasis Laravel 12 dengan fitur autentikasi admin/user, manajemen event, keranjang pembelian, checkout, dan tampilan e-ticket.

## Fitur Utama

- Autentikasi manual dengan role admin dan user
- CRUD kategori event
- CRUD event dengan poster, stok, harga, dan lokasi
- Halaman publik untuk pencarian dan filter event
- Alur keranjang dan checkout tiket
- Tampilan e-ticket dengan QR code

## Teknologi

- Laravel 12
- Bootstrap 5
- SQLite untuk pengembangan lokal
- PHPUnit untuk pengujian fitur

## Menjalankan Aplikasi

```bash
composer install
php artisan migrate
php artisan db:seed
php artisan serve
```

## Login Demo

- Admin: admin@example.com / password123
- User: user@example.com / password123

## License

MIT
