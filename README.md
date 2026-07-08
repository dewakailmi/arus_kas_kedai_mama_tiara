# Arus Kas Kedai mama tiara

Aplikasi web berbasis **Laravel** untuk mencatat **kas masuk/kas keluar**, mengelola **kategori**, serta melihat **dashboard** dan **laporan arus kas** lengkap dengan grafik.

## Fitur

### 1) Autentikasi

- Login
- Register (setelah register diarahkan ke **halaman login**, tidak auto-login)
- Logout

### 2) Dashboard

- Ringkasan:
  - Total Kas Masuk
  - Total Kas Keluar
  - Saldo
- Grafik tren arus kas (Kas Masuk vs Kas Keluar)
- Daftar transaksi terbaru

### 3) Transaksi

- CRUD transaksi kas masuk & kas keluar
- Relasi transaksi ke kategori
- Tampilan daftar transaksi

### 4) Kategori

- CRUD kategori (nama, tipe: `income/expense`, deskripsi)
- Filter kategori berdasarkan tipe (`income` / `expense`)
- Pagination
- Proteksi hapus: kategori **tidak bisa dihapus** jika sudah dipakai transaksi
- Akses menu kategori khusus **role Owner** (Staff tidak melihat menu kategori)

### 5) Laporan Arus Kas

- Rekap arus kas per periode:
  - Harian / Mingguan / Bulanan
- Filter rentang tanggal
- Grafik laporan (Kas Masuk vs Kas Keluar)
- Tabel rekap per periode

## Teknologi

- Laravel (PHP)
- Blade
- **Tailwind via CDN**
- **Chart.js via CDN**

> Catatan: project ini **tidak membutuhkan Node.js / Vite** untuk menjalankan aplikasi karena styling & chart menggunakan CDN.

## Cara Clone Repository

```bash
git clone https://github.com/<username>/<repo>.git
cd <repo>
```

## Cara Menjalankan (Local)

### Prasyarat

- PHP + Composer
- Database (MySQL/MariaDB atau sesuai konfigurasi)
- Ekstensi PHP umum untuk Laravel (OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON)

### Setup

Masuk ke folder Laravel (jika project Laravel ada di subfolder `laravel`):

```bash
cd laravel
composer install
copy .env.example .env
php artisan key:generate
```

### Konfigurasi Database

Edit file `.env` dan sesuaikan:

- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`
- `DB_HOST`
- `DB_PORT`

### Migrasi

```bash
php artisan migrate
```

### Jalankan Server

```bash
php artisan serve
```

Akses:

- http://127.0.0.1:8000

## Struktur Singkat

- `laravel/` : source code utama Laravel
- `laravel/resources/views/` : Blade templates (Dashboard, Reports, dll.)

## Lisensi

Tambahkan lisensi jika diperlukan (mis. MIT).
