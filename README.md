# Pandu Jaya Permai Sport Center — Company Profile + Backend Admin (Laravel)

Project tugas sebelum UAS (Rekayasa Web). Website company profile dengan halaman administrator untuk mengelola konten.

## Fitur (sesuai soal)

| Ketentuan soal | Implementasi |
|---|---|
| Login/Logout **manual** (tanpa Breeze/UI/Jetstream/Fortify) | `app/Http/Controllers/Admin/AuthController.php` — cek email, `Hash::check()`, simpan status login di **Session** Laravel |
| Password di-**Hash** | `Hash::make()` di `DatabaseSeeder` (bcrypt, tersimpan di kolom `users.password`) |
| Halaman admin dilindungi **Middleware** | `app/Http/Middleware/AdminAuth.php` (alias `admin`), dipasang di `routes/web.php` |
| **CRUD** Artikel, Profil Perusahaan, Produk/Layanan, Galeri | `app/Http/Controllers/Admin/*Controller.php` + view di `resources/views/admin/*` |
| **Report PDF** (DomPDF) | `ReportController` + `resources/views/admin/reports/*_pdf.blade.php` (Laporan Produk/Layanan & Artikel) |
| **Dashboard** (ringkasan jumlah data + menu) | `DashboardController` + `resources/views/admin/dashboard.blade.php` |
| **Validasi form** | `$request->validate()` di semua controller, pesan Bahasa Indonesia di `lang/id/validation.php` |
| **Upload gambar** | Artikel, Produk, Galeri, Profil — `app/Support/ImageUploader.php` (disimpan di `public/uploads/`) |

## Akun admin

- URL login: `http://127.0.0.1:8000/admin/login`
- Email: `admin@pandujaya.com`
- Password: `admin12345`

## Cara menjalankan di laptop

### Kebutuhan
- **PHP 8.2 atau lebih baru** (XAMPP versi 8.2+ / Laragon sudah cukup) — ekstensi: `gd`, `mbstring`, `fileinfo`, `pdo_mysql`, `zip`
- **Composer** — https://getcomposer.org/download/
- **MySQL** (dari XAMPP/Laragon)
- Internet (untuk `composer install`, serta Bootstrap/ikon/font via CDN)

### Langkah-langkah
1. **Ekstrak** file ZIP, misalnya ke `C:\projects\pandu-jaya-permai`.
2. **Nyalakan MySQL** (XAMPP Control Panel → Start pada *MySQL*; Apache boleh dimatikan).
3. **Import database**
   - Buka `http://localhost/phpmyadmin` → tab **Import** → pilih `database/pandu_jaya_permai.sql` → **Go**.
   - File ini otomatis membuat database `pandu_jaya_permai` beserta data contoh dan akun admin.
4. **Buka terminal / CMD** di folder project, lalu install dependency:
   ```bash
   composer install
   ```
5. **Buat file `.env`** lalu generate key:
   ```bash
   copy .env.example .env        # Windows (Mac/Linux: cp .env.example .env)
   php artisan key:generate
   ```
   Jika MySQL Anda memakai password, isi `DB_PASSWORD` di `.env`.
6. **Jalankan server**:
   ```bash
   php artisan serve
   ```
7. Buka **http://127.0.0.1:8000** (website) dan **http://127.0.0.1:8000/admin/login** (admin).

> **Alternatif langkah 3** (tanpa import .sql): buat database kosong `pandu_jaya_permai` di phpMyAdmin, lalu jalankan `php artisan migrate --seed`.

### Masalah umum
| Pesan / gejala | Solusi |
|---|---|
| `No application encryption key has been generated` | Jalankan `php artisan key:generate` |
| `SQLSTATE ... Connection refused` / `Unknown database` | MySQL belum menyala, atau SQL belum di-import; cek `DB_*` di `.env` |
| `Your requirements could not be resolved ... gd` | Buka `php.ini`, hapus tanda `;` pada `extension=gd`, `extension=zip`, `extension=mbstring`, `extension=fileinfo`, lalu ulangi `composer install` |
| Halaman `419 Page Expired` | Hapus cookie browser untuk `127.0.0.1`, lalu refresh |
| Upload gambar gagal | Maks. 2 MB (jpg/png/webp). Jika file besar, naikkan `upload_max_filesize` & `post_max_size` di `php.ini` |
| Port 8000 dipakai | `php artisan serve --port=8001` |
| Perubahan `.env` tidak terbaca | `php artisan config:clear` |

## Checklist video demo (screen recording)
1. Buka website publik sebentar (Beranda / Layanan / Berita).
2. **Login** di `/admin/login`.
3. Tampilkan **Dashboard**.
4. **Tambah data** (mis. Artikel baru) — sekalian **upload gambar**.
5. **Ubah data** (edit artikel/produk tadi).
6. **Hapus data** (konfirmasi hapus).
7. Menu **Laporan PDF** → **Cetak PDF**.
8. **Logout** (tombol kanan atas).

Tips: tunjukkan juga validasi (kirim form kosong) dan halaman admin yang tidak bisa dibuka tanpa login.

## Upload ke GitHub
```bash
git init
git add .
git commit -m "Company profile backend - Pandu Jaya Permai"
git branch -M main
git remote add origin https://github.com/USERNAME/pandu-jaya-permai.git
git push -u origin main
```
Folder `vendor/` dan file `.env` sengaja tidak ikut (sudah di `.gitignore`). Repository harus **Public** jika ingin ikut bonus deploy.

## Bonus: deploy ke Wasmer (opsional)
Ikuti panduan resmi Wasmer untuk Laravel: https://docs.wasmer.io/edge/guides/laravel dan https://docs.wasmer.io/edge/git/wasmer-for-github .
Catatan penting untuk project ini:
- Isi variabel environment di Wasmer (minimal `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan `DB_*`). `APP_KEY` didapat dari `php artisan key:generate --show`.
- Hosting memerlukan database yang bisa diakses online (MySQL remote). Import `database/pandu_jaya_permai.sql` ke database tersebut.
- File upload disimpan di `public/uploads/`; di hosting serverless file ini bisa tidak permanen, jadi gambar yang diunggah lewat admin bisa hilang saat redeploy.

## Template lembar identitas (isi lalu simpan sebagai Word/PDF)
```
PROJECT REKAYASA WEB
Nama: ............................
NIM: ............................
Kelas: ............................
Judul Project: Pengembangan Backend Company Profile Pandu Jaya Permai Sport Center (Laravel)
Link GitHub: https://github.com/......
Link Google Drive (Video Demo): https://drive.google.com/......
Link Hosting Wasmer (Bonus): https://......
```

## Struktur penting
```
app/Http/Controllers/Admin/   -> Auth, Dashboard, Article, Product, Gallery, CompanyProfile, Setting, Report
app/Http/Middleware/          -> AdminAuth, RedirectIfAdmin
app/Models/                   -> User, Article, Product, Gallery, CompanyProfile, Setting
database/migrations/          -> struktur tabel
database/seeders/             -> data contoh + akun admin
database/pandu_jaya_permai.sql-> file database (.sql) untuk dikumpulkan
resources/views/admin/        -> tampilan admin
resources/views/public/       -> tampilan website
routes/web.php                -> semua route
```

Data contoh (alamat, harga, telepon) hanyalah placeholder — ubah lewat menu **Pengaturan Website**, **Produk/Layanan**, dan **Profil Perusahaan** di admin.
