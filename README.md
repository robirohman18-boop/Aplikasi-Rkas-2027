# Aplikasi RKAS - Tahap 1 & 2

Paket ini adalah **overlay** untuk project Laravel 12 baru (struktur, migrasi, model, seeder,
login, RBAC, layout, dashboard). Modul Tahap 3-6 belum dibuat; menu terkait membuka halaman
"belum aktif" (bukan tombol palsu).

## Instalasi (XAMPP / Laragon)
Prasyarat: PHP 8.3+, Composer, MySQL, koneksi internet (Bootstrap/Chart.js/SweetAlert via CDN).

```bash
composer create-project laravel/laravel rkas "12.*"
cd rkas
# salin isi paket ini ke dalam folder rkas (timpa file yang sudah ada)
```
Buat database `rkas` di MySQL, lalu edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rkas
DB_USERNAME=root
DB_PASSWORD=
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
```
Lalu:
```bash
php artisan migrate:fresh --seed
php artisan serve
```
Buka http://127.0.0.1:8000

## Akun demo (password: `password`)
admin, kepsek, bendahara, operator, perencana, auditor.
**Hapus `DemoSchoolSeeder` dari `DatabaseSeeder` dan ganti password untuk produksi.**

## Isi paket
- `database/migrations`: 23 tabel inti + `login_histories` (menggantikan migrasi users bawaan).
- `app/Models`: relasi Eloquent; trait `BelongsToSchool` (isolasi data per sekolah) dan `Auditable` (audit log).
- RBAC: tabel roles/permissions, tiap permission menjadi Gate (`@can('budget.manage')`, middleware `can:`).
- Login: throttle 5x/menit, riwayat login, akun nonaktif ditolak.
- Dashboard: semua angka dihitung dari database (anggaran, realisasi, sisa, grafik).

## Catatan
- Kode rekening & sumber dana di seeder hanya contoh dan dapat diubah; tidak ada klaim integrasi ARKAS/Dapodik.
- Kode belum dijalankan/diuji di lingkungan pembuatan (tanpa PHP); jalankan perintah di atas dan laporkan jika ada error.

## Menjalankan di GitHub (Codespaces)
1. Buat repository baru di GitHub, lalu dari folder paket ini:
   ```bash
   git init -b main && git add . && git commit -m "RKAS tahap 1-2"
   git remote add origin https://github.com/<akun>/<repo>.git && git push -u origin main
   ```
2. Di halaman repo: **Code → Codespaces → Create codespace on main**.
3. Tunggu setup otomatis selesai (`scripts/bootstrap.sh`: install Laravel, migrasi, seed). Tab **Ports** akan membuka port 8000.
4. Login: `admin` / `password`.

GitHub Actions (`.github/workflows/ci.yml`) menjalankan migrasi, seed, login, dan membuka dashboard pada setiap push.
Catatan: GitHub Pages tidak bisa menjalankan PHP/Laravel.
