# HikeTech
Aplikasi e-commerce jual beli alat gunung

## Menjalankan dari awal (Windows PowerShell)

### Prasyarat

- PHP 8.2 atau lebih baru, dengan ekstensi SQLite aktif
- Composer
- Node.js dan npm

### Setup pertama kali

Buka PowerShell di folder proyek. Jika `.env` sudah ada, jangan menimpanya; jika belum, salin dari contoh.

```powershell
composer install

if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
}
if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File -Path database\database.sqlite | Out-Null
}

php artisan key:generate
php artisan migrate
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
Gunakan password pribadi yang kuat dan jangan commit `.env`.

Setelah mengubah `.env`, jalankan:

```powershell
php artisan config:clear
php artisan db:seed --class="Database\Seeders\RoleAccountsSeeder"
```

### Menjalankan web

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Biarkan terminal tersebut tetap terbuka, lalu buka <http://127.0.0.1:8000> di browser. Untuk
menghentikan server, tekan `Ctrl+C` di terminal.

Untuk menjalankan tes:

```powershell
php artisan test
```


## Database dan role

Perintah `php artisan migrate` pada langkah setup membuat tabel `users` dengan role `pelanggan`,
`karyawan`, atau `admin`, status blacklist, serta tabel produk. Registrasi publik hanya dapat
membuat akun pelanggan; role staff tidak dapat dipilih dari form. Pembuatan akun staff/admin
opsional dan dijelaskan di langkah sebelumnya.

## Fitur autentikasi dan karyawan

Masuk, daftar, lupa kata sandi, serta reset kata sandi memvalidasi input di server. Link reset
ditampilkan sebagai simulasi email, disimpan ter-hash di tabel `password_reset_tokens`, berlaku
30 menit, dan cuma bisa digunakan sekali; email asli belum dikirim. Form kata sandi juga
ada tombol tampil/sembunyi.

Karyawan dan admin dapat menambah produk, menambah stok dengan jumlah bilangan bulat, melihat profil
pelanggan, serta melakukan/membatalkan blacklist dengan alasan. Pelanggan yang diblokir ditolak saat
login dan otomatis dikeluarkan dari sesi aktif pada permintaan berikutnya.