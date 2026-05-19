<div align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="310" alt="Laravel Logo">

  <h1>LibraryMS - Sistem Perpustakaan</h1>

  <p>
    Aplikasi manajemen perpustakaan berbasis Laravel untuk mengelola buku, kategori, member,
    peminjaman, pengembalian, reminder keterlambatan, dan upgrade membership VIP.
  </p>

  <p>
    <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
    <img src="https://img.shields.io/badge/Vite-7.x-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  </p>
</div>

---

## Daftar Isi

- [Tentang Proyek](#tentang-proyek)
- [Fitur Utama](#fitur-utama)
- [Role Pengguna](#role-pengguna)
- [Tools dan Teknologi](#tools-dan-teknologi)
- [Integrasi Pembayaran dan Email](#integrasi-pembayaran-dan-email)
- [Cara Menjalankan](#cara-menjalankan)
- [Konfigurasi Environment](#konfigurasi-environment)
- [Struktur Singkat](#struktur-singkat)
- [Catatan](#catatan)

## Tentang Proyek

LibraryMS adalah sistem perpustakaan berbasis web. Proyek ini dibuat dengan Laravel, tetapi isi aplikasinya sudah spesifik untuk kebutuhan perpustakaan: admin bisa mengatur koleksi buku dan transaksi peminjaman, member bisa melihat dashboard pribadi, riwayat, kartu member digital, serta melakukan upgrade VIP melalui Midtrans.

Secara garis besar, aplikasi ini menangani:

- Data buku, kategori, stok, cover, lokasi rak, dan informasi penerbit.
- Data member dengan status aktif atau suspended.
- Peminjaman multi-buku dalam satu transaksi.
- Pengembalian buku dengan kondisi `good`, `damaged`, atau `lost`.
- Perhitungan keterlambatan dan denda berdasarkan pengaturan aplikasi.
- Reminder email untuk member yang terlambat mengembalikan buku.
- Membership Free dan VIP.
- Pembayaran upgrade VIP memakai Midtrans Snap.
- Pengiriman email memakai Resend sebagai pengganti SMTP utama.

## Fitur Utama

<details open>
<summary><strong>Admin Perpustakaan</strong></summary>

- Dashboard admin.
- CRUD buku lengkap dengan upload cover.
- CRUD kategori buku.
- Filter dan pencarian buku berdasarkan judul, penulis, ISBN, status, dan kategori.
- Manajemen member, termasuk suspend dan aktivasi member.
- Input transaksi peminjaman buku.
- Validasi stok buku sebelum peminjaman.
- Limit peminjaman berdasarkan tipe member:
  - Free mengikuti pengaturan `max_books`.
  - VIP bisa meminjam sampai 10 buku.
- Pengembalian buku dan update stok otomatis jika buku tidak hilang.
- Halaman overdue untuk melihat keterlambatan.
- Reminder email keterlambatan ke satu member atau semua member terlambat.
- Activity log dari perubahan buku, kategori, dan peminjaman.
- Pengaturan aplikasi seperti nama perpustakaan, durasi pinjam, denda, dan auto suspend.

</details>

<details open>
<summary><strong>Member</strong></summary>

- Register, login, logout, verifikasi email, lupa password, dan reset password.
- Dashboard member.
- Melihat buku yang sedang dipinjam.
- Melihat riwayat peminjaman.
- Mengubah profil dan password.
- Melihat kartu member digital.
- Download kartu member sebagai PDF menggunakan Browsershot.
- Melihat paket membership.
- Upgrade ke VIP melalui Midtrans Snap.

</details>

<details>
<summary><strong>Super Admin</strong></summary>

- Dashboard super admin.
- Membuat admin atau super admin baru.
- Mengaktifkan dan menonaktifkan admin.
- Menghapus admin biasa.
- Melihat activity/analytics.

</details>

## Role Pengguna

| Role | Akses Utama |
| --- | --- |
| `member` | Dashboard member, kartu member, riwayat, peminjaman aktif, profile, upgrade VIP |
| `admin` | Dashboard admin, buku, kategori, peminjaman, member, overdue, activity, settings |
| `superadmin` | Semua akses admin ditambah manajemen admin dan analytics |

> Setelah login, route `/dashboard` otomatis mengarahkan user ke dashboard sesuai role.

## Tools dan Teknologi

<table>
  <tr>
    <td align="center" width="120">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" width="52" alt="Laravel"><br>
      <strong>Laravel 12</strong>
    </td>
    <td>Framework utama untuk routing, MVC, auth, migration, queue, mail, dan Eloquent ORM.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" width="52" alt="PHP"><br>
      <strong>PHP 8.2+</strong>
    </td>
    <td>Bahasa backend yang dipakai aplikasi.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" width="52" alt="Database"><br>
      <strong>Database</strong>
    </td>
    <td>Konfigurasi default contoh memakai SQLite, tetapi Laravel juga bisa memakai MySQL/MariaDB lewat `.env`.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" width="52" alt="Tailwind CSS"><br>
      <strong>Tailwind CSS</strong>
    </td>
    <td>Styling UI pada Blade views, dibantu plugin <code>@tailwindcss/forms</code>.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vitejs/vitejs-original.svg" width="52" alt="Vite"><br>
      <strong>Vite</strong>
    </td>
    <td>Build tool frontend untuk asset CSS dan JavaScript Laravel.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/alpinejs/alpinejs-original.svg" width="52" alt="Alpine.js"><br>
      <strong>Alpine.js</strong>
    </td>
    <td>Interaksi ringan di frontend.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" width="52" alt="Node.js"><br>
      <strong>Node.js</strong>
    </td>
    <td>Menjalankan dependency frontend, Vite, Puppeteer, dan build asset.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://raw.githubusercontent.com/veritrans/logo/master/logo/Midtrans%20Logo/midtrans_logo.svg" width="86" alt="Midtrans"><br>
      <strong>Midtrans</strong>
    </td>
    <td>Payment gateway untuk upgrade membership VIP menggunakan Midtrans Snap.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.simpleicons.org/resend/000000" width="52" alt="Resend"><br>
      <strong>Resend</strong>
    </td>
    <td>Mailer utama aplikasi. Dipakai sebagai pengganti SMTP untuk pengiriman email.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://avatars.githubusercontent.com/u/7535935?s=120&v=4" width="52" alt="Spatie"><br>
      <strong>Browsershot</strong>
    </td>
    <td>Membuat PDF kartu member dari Blade/HTML, dibantu Puppeteer.</td>
  </tr>
</table>

## Integrasi Pembayaran dan Email

### Midtrans

Proyek ini sudah memakai Midtrans melalui package `midtrans/midtrans-php`.

Alur yang dipakai:

1. Member membuka halaman plan.
2. Member klik upgrade VIP.
3. Aplikasi membuat transaksi `VIP-{user_id}-{timestamp}` senilai `Rp89.000`.
4. Laravel meminta `snap_token` ke Midtrans.
5. Frontend membuka Midtrans Snap sandbox.
6. Midtrans mengirim notifikasi ke endpoint:

```txt
POST /midtrans/membership/notification
```

Jika status transaksi sukses, tipe user berubah dari `free` menjadi `vip`.

### Resend

Proyek ini sudah memakai `resend/resend-laravel`.

Di `config/mail.php`, default mailer diarahkan ke:

```env
MAIL_MAILER=resend
```

Resend dipakai untuk pengiriman email aplikasi, termasuk reminder keterlambatan. Jadi email tidak bergantung pada SMTP utama, selama `RESEND_API_KEY` sudah diisi.

## Cara Menjalankan

Pastikan sudah terpasang:

- PHP 8.2 atau lebih baru.
- Composer.
- Node.js dan npm.
- Database SQLite/MySQL/MariaDB.

Clone atau buka folder proyek, lalu jalankan:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Jika memakai SQLite:

```bash
touch database/database.sqlite
php artisan migrate --seed
```

Jika memakai MySQL/MariaDB, ubah konfigurasi database di `.env`, lalu jalankan:

```bash
php artisan migrate --seed
```

Jalankan aplikasi untuk development:

```bash
composer run dev
```

Atau jalankan server dan Vite secara terpisah:

```bash
php artisan serve
npm run dev
```

Akses aplikasi lewat:

```txt
http://127.0.0.1:8000
```

## Konfigurasi Environment

Tambahkan atau sesuaikan nilai berikut di `.env`:

```env
APP_NAME=LibraryMS
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite

MAIL_MAILER=resend
MAIL_FROM_ADDRESS=no-reply@example.com
MAIL_FROM_NAME="${APP_NAME}"
RESEND_API_KEY=isi_api_key_resend

MIDTRANS_SERVER_KEY=isi_server_key_midtrans
MIDTRANS_CLIENT_KEY=isi_client_key_midtrans
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

Untuk mode sandbox Midtrans, script Snap yang dipakai berada di:

```txt
https://app.sandbox.midtrans.com/snap/snap.js
```

## Struktur Singkat

```txt
app/Http/Controllers/Admin        Controller untuk fitur admin
app/Http/Controllers/Member       Controller untuk fitur member
app/Http/Controllers/SuperAdmin   Controller untuk fitur super admin
app/Mail                          Email reminder keterlambatan
app/Models                        Model data aplikasi
app/Observers                     Activity log otomatis
database/migrations               Struktur tabel database
database/seeders                  Seeder awal aplikasi
resources/views                   Blade view untuk UI
routes/web.php                    Route utama aplikasi
config/services.php               Konfigurasi Midtrans dan Resend
config/mail.php                   Konfigurasi mailer
```

## Catatan

- Seeder default membuat user `test@example.com` dengan password `password`.
- User dari seeder default memiliki role `member`.
- Akun `admin` atau `superadmin` perlu dibuat sendiri, misalnya lewat database, tinker, atau fitur superadmin jika sudah ada akun superadmin.
- Karena model `User` memakai `MustVerifyEmail`, beberapa route dashboard membutuhkan email yang sudah terverifikasi.
- Download kartu member memakai Browsershot dan Puppeteer, jadi environment server perlu mendukung Chromium/Puppeteer.

---

<div align="center">
  <strong>LibraryMS</strong><br>
  Sistem perpustakaan Laravel dengan Midtrans, Resend, Tailwind CSS, dan dashboard multi-role.
</div>
