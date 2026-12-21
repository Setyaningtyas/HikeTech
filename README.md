# HikeTech
Aplikasi e-commerce jual beli alat gunung

## Menjalankan dari awal (Windows PowerShell)

### Prasyarat

- PHP 8.2 atau lebih baru, dengan ekstensi SQLite aktif
- Composer
- Node.js dan npm

### Setup pertama kali
```powershell
composer install

copy .env.example .env

php artisan key:generate -> dipakai untuk membuat kunci enkripsi acak (APP_KEY) di aplikasi Laravel dan menyimpannya ke file .env. Kunci ini dipakai Laravel buat mengamankan proses enkripsi/dekripsi—seperti data sesi (session), cookies, token CSRF, dan signed URL.

php artisan migrate
php artisan storage:link
npm install
npm run build
```

`.env.example` sudah menggunakan SQLite. `php artisan key:generate` membuat `APP_KEY`; jalankan
saat setup awal saja karena mengganti key pada aplikasi yang sudah dipakai dapat membuat sesi lama
tidak berlaku.

### Membuat akun karyawan/admin (opsional)

Registrasi biasa membuat akun pelanggan dan tidak membutuhkan langkah ini. Untuk mengakses panel
karyawan, isi variabel `STAFF_ACCOUNT_NAME`, `STAFF_ACCOUNT_EMAIL`, dan `STAFF_ACCOUNT_PASSWORD`
di `.env`. Password harus 8-64 karakter. Contoh lokal:

```dotenv
STAFF_ACCOUNT_NAME="Karyawan HikeTech"
STAFF_ACCOUNT_EMAIL=karyawan@example.com
STAFF_ACCOUNT_PASSWORD="GantiPasswordLokal2026!"
```

Admin opsional. Jika ingin membuatnya, isi juga ketiga variabel `ADMIN_ACCOUNT_NAME`,
`ADMIN_ACCOUNT_EMAIL`, dan `ADMIN_ACCOUNT_PASSWORD`; jika tidak, biarkan semuanya kosong.

Setelah mengubah `.env`, jalankan:

```powershell
php artisan config:clear
php artisan db:seed --class="Database\Seeders\RoleAccountsSeeder"
```

### Menjalankan web

```powershell
php artisan serve
```
Untuk menghentikan server, tekan `Ctrl+C` di terminal.

Untuk menjalankan tes:

```powershell
php artisan test
```

## Database dan role

Perintah `php artisan migrate` pada langkah setup membuat tabel `users` dengan role `pelanggan`,
`karyawan`, atau `admin`, status blacklist, serta tabel produk. Registrasi publik hanya dapat
membuat akun pelanggan; role staff tidak dapat dipilih dari form. Pembuatan akun staff/admin
opsional dan dijelaskan di langkah sebelumnya.

Skema aktif memakai `users` untuk semua akun dan `products` untuk katalog. `orders` menyimpan
pesanan dan status pembayaran, sedangkan `order_items` menyimpan snapshot nama, SKU, dan harga
produk saat checkout. Keranjang disimpan di session, bukan di tabel terpisah. Reset kata sandi
menggunakan `password_reset_tokens`. Cache, session, dan antrean memakai driver sesuai `.env`; tabel
framework untuk driver database tetap disediakan. Skema lama berbahasa Indonesia seperti `pelanggan`,
`karyawan`, `kategori`, `produk`, `riwayat_stok`, `blacklist`, `keranjang`, dan `pesanan` udah
dipensiunkan (maap deca); migration baseline cuma membuat tabel yang dipakai aplikasi sekarang.
Database baru dibuat satu baseline di `database/migrations`; perubahan skema berikutnya
dapat ditambahkan sebagai migration kecil sesuai kebutuhan.

## Fitur autentikasi dan karyawan

Masuk, daftar, lupa kata sandi, serta reset kata sandi memvalidasi input di server. Link reset
ditampilkan sebagai simulasi email, disimpan ter-hash di tabel `password_reset_tokens`, berlaku
30 menit, dan cuma bisa digunakan sekali; email asli belum dikirim. Form kata sandi juga
ada tombol tampil/sembunyi.

Karyawan dan admin dapat menambah produk, menambah stok dengan jumlah bilangan bulat, melihat profil
pelanggan, serta melakukan/membatalkan blacklist dengan alasan. Pelanggan yang diblokir ditolak saat
login dan otomatis dikeluarkan dari sesi aktif pada permintaan berikutnya.

## Dashboard admin dan transaksi pelanggan

Admin masuk melalui `/admin`. Dashboard berisi laporan pesanan, pendapatan yang sudah dibayar, serta
filter tanggal. Admin dapat membuat/mengubah/menghapus produk, mengelola akun pelanggan dan karyawan,
serta mengubah status pembayaran dan pemenuhan pesanan. Akun pelanggan/karyawan yang mempunyai
riwayat pesanan tidak bisa dihapus agar jejak transaksi tetap tersimpan.

Pelanggan melihat katalog di `/produk`, mengelola `/keranjang`, checkout dengan alamat pengiriman,
dan membuka `/riwayat-pesanan`. Checkout mengurangi stok dalam transaksi database serta membuat
pesanan berstatus `belum_dibayar`. Tombol pembayaran adalah **simulasi lokal**, bukan payment gateway
dan tidak memproses uang. Pesanan yang belum dibayar dapat dibatalkan admin; stoknya dikembalikan.

Gambar produk dapat diunggah oleh admin maupun karyawan sebagai JPG, PNG, atau WebP hingga 2 MB.
Setelah setup awal atau deploy baru, jalankan `php artisan storage:link` agar gambar di public
storage dapat ditampilkan. SKU dibuat otomatis dari nama produk dengan akhiran unik; tidak perlu
diisi saat membuat produk dan tidak dapat diubah dari formulir edit.
