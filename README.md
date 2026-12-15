# UAS Rekayasa Web - Data Merchandise Event (`crud_uas_251011700008`)

Aplikasi web berbasis **Laravel** (versi 13) dengan **Bootstrap 5** dan **DataTables** untuk pengelolaan **Data Merchandise Event**.

- **Nama**: Ilham Pangestu
- **NIM**: `251011700008` (Digit terakhir `8` &rarr; **Data Merchandise Event**)
- **Program Studi**: Sistem Informasi S-1, Fakultas Ilmu Komputer, Universitas Pamulang
- **Database**: MySQL (`db_uas_251011700008`)

---

## Fitur Utama

1. **Halaman Depan Publik (Tanpa Login)**
   - Katalog merchandise event responsif menggunakan Bootstrap 5.
   - Pencarian berdasarkan `ID Barang`, `Nama Barang`, atau `Event Terkait`, serta filter per event dan kategori.
   - Halaman detail produk lengkap.
2. **Autentikasi Manual**
   - Login menggunakan tabel `users` dengan kolom `username` dan `password`.
   - Tidak menggunakan paket terlarang (tanpa Filament, Livewire, Breeze, Jetstream, Nova, atau Voyager).
3. **Backend Pengelolaan Data (Wajib Login)**
   - Dashboard ringkasan stok, event, dan nilai inventori.
   - CRUD lengkap (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan upload gambar dan validasi input.
   - Tabel interaktif menggunakan **jQuery DataTables**.
   - **Export PDF** laporan data merchandise event menggunakan `barryvdh/laravel-dompdf`.

---

## Akun Login Default

- **Username**: `admin`
- **Password**: `admin123`

---

## Cara Menjalankan di Lokal (Laragon / XAMPP / Herd)

1. Masuk ke folder project:
   ```bash
   cd crud_uas_251011700008
   ```
2. Install dependency PHP:
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env` jika belum ada, lalu sesuaikan konfigurasi MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011700008
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buat database `db_uas_251011700008` di MySQL (atau import `database/db_uas_251011700008.sql`), lalu jalankan:
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```
5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
6. Buka browser ke `http://127.0.0.1:8000`.
