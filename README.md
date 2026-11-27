# KopiKita — Single-File CRUD dari Nol (Sneat & Blade Components)

Project contoh pembelajaran **Pemrograman Berbasis Framework** untuk membangun **Single-File Modal CRUD** secara runtun dari instalasi awal Laravel hingga fitur berjalan penuh pada studi kasus manajemen kafe (**Cabang Outlet** & **Daftar Menu**).

## Fitur Utama
- **Template Sneat Bootstrap 5** terintegrasi di `resources/views/layouts/`.
- **9 Komponen Blade Inti**: `alert`, `button`, `input`, `select`, `textarea`, `table`, `modal`, `form-modal`, `delete-modal`.
- **1 Modal Dinamis per Modul**: form Tambah dan Edit cukup ditulis **satu kali** di `index.blade.php`.
- **Validasi Murni Server-Side Laravel** via `fetch` (HTTP 422 JSON) tanpa menutup modal dan tanpa balon validasi HTML5.
- **3 Modul Berelasi**: Cabang Outlet (`outlets`), Pemasok Bahan (`suppliers`), dan Daftar Menu (`menus`) lengkap dengan pencarian, filter ganda, dan modal Detail.
- **Siap Dipakai sebagai Boilerplate**: Panduan penggunaan komponen dan *copy-paste template* untuk menambah modul baru tersedia di [**COMPONENTS.md**](./COMPONENTS.md).

## Cara Menjalankan
1. *(Jika membuat dari Laravel kosong)* Pasang aset Sneat ke `public/assets` secara manual (ekstrak ZIP) atau langsung dari GitHub:
   ```powershell
   git clone --depth 1 https://github.com/themeselection/sneat-bootstrap-html-admin-template-free.git temp-sneat
   Copy-Item temp-sneat\assets public\assets -Recurse -Force
   Remove-Item temp-sneat -Recurse -Force
   ```
2. Salin `.env.example` menjadi `.env`, sesuaikan konfigurasi MySQL (`DB_DATABASE=single_file_crud`), lalu jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
3. Buka `http://127.0.0.1:8000` di browser.
