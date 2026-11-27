# KopiKita — Single-File CRUD dari Nol (Sneat & Blade Components)

Project pembelajaran **Pemrograman Berbasis Framework** untuk membangun **Single-File Modal CRUD** lengkap dengan **Autentikasi** secara runtun dari instalasi awal Laravel hingga fitur berjalan penuh pada studi kasus manajemen kafe (**Cabang Outlet**, **Pemasok Bahan**, **Daftar Menu**, dan **Manajemen Pengguna**).

Project ini juga siap digunakan langsung sebagai **boilerplate** untuk membangun aplikasi CRUD baru di atas template **Sneat Bootstrap 5**.

## Fitur Utama
- **Autentikasi Lengkap (Login, Logout, Proteksi Middleware `auth`/`guest`)** dengan halaman login bawaan **Sneat** (`page-auth.css`) dan fitur tampil/sembunyikan kata sandi.
- **Template Sneat Bootstrap 5** terintegrasi rapi di `resources/views/layouts/` lengkap dengan *dropdown* profil pengguna di navbar.
- **9 Komponen Blade Inti** (`resources/views/components/`):
  - Komponen UI & Form: `<x-alert>`, `<x-button>`, `<x-input>`, `<x-select>`, `<x-textarea>`, `<x-table>`
  - Komponen Modal CRUD: `<x-modal>`, `<x-form-modal>`, `<x-delete-modal>`
- **1 Modal Dinamis per Modul**: form Tambah dan Edit cukup ditulis **satu kali** di `index.blade.php` tanpa perlu membuat file `create.blade.php`, `edit.blade.php`, atau `show.blade.php`.
- **Validasi Murni Server-Side Laravel** via `fetch` (HTTP 422 JSON) — pesan error tampil per kolom di dalam modal tanpa menutup modal dan tanpa balon validasi bawaan browser (`novalidate`).
- **4 Modul Siap Pakai**:
  - **Cabang Outlet** (`outlets`) — data cabang kafe
  - **Pemasok Bahan** (`suppliers`) — data pemasok bahan baku & roastery
  - **Daftar Menu** (`menus`) — berelasi ke Outlet & Supplier, dilengkapi pencarian, filter ganda, dan modal Detail
  - **Manajemen Pengguna** (`users`) — kelola akun login via modal (kata sandi opsional saat Edit, proteksi hapus akun sendiri)

---

## Cara Clone & Menjalankan Project

1. **Clone repositori ini dan masuk ke direktori project:**
   ```bash
   git clone https://github.com/gegesatya/kopikita-single-file-crud.git
   cd kopikita-single-file-crud
   ```

2. **Instal dependensi PHP dan siapkan file `.env`:**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
   *(Di Windows PowerShell, gunakan `Copy-Item .env.example .env`)*

3. **Konfigurasi database di `.env`:**
   Buat database MySQL bernama `single_file_crud`, lalu pastikan pengaturan di `.env` sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=single_file_crud
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan migrasi beserta data awal (seeder), lalu nyalakan server:**
   ```bash
   php artisan migrate --seed
   php artisan serve
   ```

5. Buka `http://127.0.0.1:8000` di browser, lalu masuk menggunakan salah satu **akun default** berikut:

   | Nama Pengguna | Email | Kata Sandi |
   | :--- | :--- | :--- |
   | **Admin KopiKita** | `admin@kopikita.id` | `password` |
   | **Raka Pratama** | `barista@kopikita.id` | `password` |

> **Catatan (Jika membangun dari Laravel kosong):** Aset template Sneat sudah tersedia di folder `public/assets` pada repo ini. Jika Anda membuat project baru dari nol, aset Sneat dapat dipasang manual dari ZIP atau diambil langsung dari GitHub:
> ```powershell
> git clone --depth 1 https://github.com/themeselection/sneat-bootstrap-html-admin-template-free.git temp-sneat
> Copy-Item temp-sneat\assets public\assets -Recurse -Force
> Remove-Item temp-sneat -Recurse -Force
> ```

---

## Cara Memakai Komponen (Ringkasan)

Seluruh halaman CRUD cukup menggunakan kombinasi komponen Blade dan atribut `data-crud-*`:

```blade
{{-- Tombol Tambah --}}
<button type="button" class="btn btn-primary"
  data-crud-open="#outletModal"
  data-title="Tambah Cabang Baru"
  data-action="{{ route('outlets.store') }}"
  data-method="POST"
  data-submit="Simpan Cabang">
  <i class="bx bx-plus me-1"></i> Tambah Cabang
</button>

{{-- Tombol Edit di baris tabel --}}
<button type="button" class="dropdown-item"
  data-crud-open="#outletModal"
  data-title="Edit Cabang: {{ $outlet->name }}"
  data-action="{{ route('outlets.update', $outlet) }}"
  data-method="PUT"
  data-submit="Perbarui Cabang"
  data-values="{{ json_encode($outlet->only(['code', 'name', 'city', 'phone', 'address'])) }}">
  <i class="bx bx-edit-alt me-1 text-warning"></i> Edit
</button>

{{-- Satu Form Modal untuk Tambah & Edit --}}
<x-form-modal id="outletModal">
  <x-input name="code" label="Kode Cabang" required />
  <x-input name="name" label="Nama Cabang" required />
  <x-input name="city" label="Kota" required />
  <x-input name="phone" label="Telepon" />
  <x-textarea name="address" label="Alamat Lengkap" required />
</x-form-modal>

{{-- Satu Modal Konfirmasi Hapus --}}
<x-delete-modal id="deleteModal" title="Hapus Cabang" />
```

Dokumentasi lengkap seluruh **9 komponen**, daftar *props*, atribut pengendali `data-crud-*`, serta **template copy-paste 4 langkah menambah modul baru** tersedia di [**COMPONENTS.md**](./COMPONENTS.md).
