# Panduan Penggunaan Komponen & Boilerplate Modul Baru (KopiKita)

Project ini dirancang sebagai **boilerplate Single-File CRUD** lengkap dengan **Autentikasi & Upload Gambar (Live Preview + Thumbnail)** di atas template **Sneat Bootstrap 5**. Seluruh komponen di `resources/views/components/` dan script pengendali di `resources/views/layouts/crud-scripts.blade.php` bersifat umum sehingga dapat langsung dipakai ulang untuk menambahkan modul baru tanpa membuat file `create.blade.php`, `edit.blade.php`, maupun `show.blade.php`.

---

## Daftar 11 Komponen Blade

| Komponen | Lokasi File | Fungsi Singkat |
| :--- | :--- | :--- |
| `<x-alert>` | `resources/views/components/alert.blade.php` | Menampilkan flash message `session('success')` & `session('error')` |
| `<x-button>` | `resources/views/components/button.blade.php` | Tombol Bootstrap dengan opsi warna (`variant`), ukuran, dan ikon Boxicons |
| `<x-input>` | `resources/views/components/input.blade.php` | Input form lengkap dengan label, tanda wajib `*`, teks bantuan, dan wadah `.invalid-feedback` |
| `<x-select>` | `resources/views/components/select.blade.php` | Dropdown `<select>` yang menerima koleksi Model Eloquent (`id`/`name`) maupun array asosiatif |
| `<x-textarea>` | `resources/views/components/textarea.blade.php` | Input teks multi-baris lengkap dengan label dan wadah `.invalid-feedback` |
| `<x-image-upload>` | `resources/views/components/image-upload.blade.php` | Input file gambar lengkap dengan kotak **live preview**, foto lama saat Edit, dan centang hapus foto |
| `<x-thumbnail>` | `resources/views/components/thumbnail.blade.php` | Thumbnail gambar seragam (`sm`, `md`, `lg`) dengan ikon *fallback* otomatis jika foto kosong |
| `<x-table>` | `resources/views/components/table.blade.php` | Kartu tabel responsif dengan baris kosong otomatis (`empty`) dan *pagination* Bootstrap 5 |
| `<x-modal>` | `resources/views/components/modal.blade.php` | Modal dasar untuk keperluan umum (misalnya modal Detail *read-only*) |
| `<x-form-modal>` | `resources/views/components/form-modal.blade.php` | Satu modal form dinamis (`enctype="multipart/form-data"`, `novalidate`) untuk **Tambah & Edit** |
| `<x-delete-modal>` | `resources/views/components/delete-modal.blade.php` | Satu modal konfirmasi hapus (`DELETE`) untuk seluruh baris di halaman |

---

## 1. Referensi Komponen Blade

### A. Komponen Form (`<x-input>`, `<x-select>`, `<x-textarea>`, `<x-image-upload>`, `<x-button>`)

```blade
{{-- Upload foto dengan live preview otomatis --}}
<x-image-upload name="image" label="Foto Hidangan / Minuman" />

{{-- Input teks / angka / email / kata sandi --}}
<x-input name="code" label="Kode Menu" placeholder="Contoh: MNU-001" required />
<x-input name="price" label="Harga Jual (Rp)" type="number" required help="Masukkan angka tanpa titik." />
<x-input name="password" label="Kata Sandi" type="password" placeholder="Minimal 6 karakter" />

{{-- Select dari koleksi Model Eloquent (otomatis membaca properti id & name) --}}
<x-select name="outlet_id" label="Cabang Outlet" :options="$outlets" placeholder="-- Pilih Cabang --" required />
<x-select name="supplier_id" label="Pemasok Bahan" :options="$suppliers" placeholder="-- Pilih Pemasok --" required />

{{-- Select dari array pilihan statis --}}
<x-select name="shift" label="Shift Kerja" :options="['Pagi' => 'Pagi', 'Siang' => 'Siang', 'Malam' => 'Malam']" required />

{{-- Textarea --}}
<x-textarea name="description" label="Catatan" rows="3" placeholder="Opsional..." />

{{-- Tombol --}}
<x-button variant="primary" icon="bx-save">Simpan</x-button>
```

| Komponen | Props & Nilai Default |
| :--- | :--- |
| `<x-input>` | `name`, `label` (`null`), `type` (`'text'`), `value` (`''`), `required` (`false`), `help` (`null`) + atribut HTML lain (`placeholder`, `min`, dll.) |
| `<x-select>` | `name`, `label` (`null`), `:options` (`[]` — koleksi Model atau array `key => label`), `selected` (`''`), `placeholder` (`'-- Pilih Salah Satu --'`), `required` (`false`), `help` (`null`) |
| `<x-textarea>` | `name`, `label` (`null`), `rows` (`3`), `value` (`''`), `required` (`false`), `help` (`null`) + atribut HTML lain (`placeholder`, dll.) |
| `<x-image-upload>` | `name` (`'image'`), `label` (`'Foto / Gambar'`), `accept` (`'image/png,image/jpeg,image/webp'`), `required` (`false`), `help` (`'Format JPG, PNG, atau WEBP (Maks. 2 MB).'`) |
| `<x-button>` | `type` (`'submit'`), `variant` (`'primary'`), `icon` (`null`, mis. `'bx-plus'`), `size` (`null`, mis. `'sm'`) |

---

### B. Komponen Thumbnail, Tabel, & Notifikasi (`<x-thumbnail>`, `<x-table>`, `<x-alert>`)

- **`<x-thumbnail>`** menampilkan foto proporsional (`object-fit: cover`) atau kotak berikon Boxicons jika `src` bernilai `null`:
  ```blade
  {{-- Ukuran sm (38px), md (48px - default), atau lg (96px untuk modal Detail) --}}
  <x-thumbnail :src="$menu->image_url" :alt="$menu->name" icon="bx-coffee" />
  <x-thumbnail :src="$menu->image_url" :alt="$menu->name" size="lg" icon="bx-coffee" />
  ```
- **`<x-alert>`** sudah dipasang satu kali di `resources/views/layouts/app.blade.php`. Jangan memanggil `<x-alert />` lagi di dalam view modul agar notifikasi tidak tampil ganda.
- **`<x-table>`** membungkus tabel di dalam `.card`, menampilkan pesan otomatis saat koleksi kosong, dan merender *pagination* jika koleksi berasal dari `paginate()`:

```blade
<x-table
  title="Daftar Cabang"
  :headers="['#', 'Kode', 'Nama Cabang', 'Aksi']"
  :pagination="$outlets"
  empty="Belum ada cabang terdaftar."
>
  @foreach($outlets as $i => $outlet)
    <tr>
      <td>{{ $outlets->firstItem() + $i }}</td>
      <td>{{ $outlet->code }}</td>
      <td>{{ $outlet->name }}</td>
      <td>...</td>
    </tr>
  @endforeach
</x-table>
```

| Komponen | Props & Nilai Default |
| :--- | :--- |
| `<x-thumbnail>` | `src` (`null`), `alt` (`'Thumbnail'`), `size` (`'md'` — `'sm'`, `'md'`, `'lg'`), `icon` (`'bx-image'`) |
| `<x-alert>` | `type` (`'success'`), `dismissible` (`true`), `icon` (`null`) |
| `<x-table>` | `title` (`null`), `:headers` (`[]`), `:pagination` (`null`), `empty` (`'Belum ada data.'`) |

---

### C. Komponen Modal CRUD (`<x-modal>`, `<x-form-modal>`, `<x-delete-modal>`)

```blade
{{-- 1. Modal Form Dinamis (Tambah & Edit memakai 1 modal yang sama) --}}
<x-form-modal id="menuModal" size="lg">
  <x-image-upload name="image" label="Foto Menu" />
  <x-input name="code" label="Kode Menu" required />
  <x-input name="name" label="Nama Menu" required />
</x-form-modal>

{{-- 2. Modal Konfirmasi Hapus (cukup 1 per halaman) --}}
<x-delete-modal id="deleteModal" title="Hapus Menu" />

{{-- 3. Modal Umum / Detail Read-Only --}}
<x-modal id="detailModal-{{ $menu->id }}" title="Detail Menu" size="md">
  <p class="mb-0">{{ $menu->description }}</p>
</x-modal>
```

| Komponen | Props & Nilai Default |
| :--- | :--- |
| `<x-modal>` | `id`, `title` (`'Konfirmasi'`), `size` (`null` — `'sm'`, `'md'`, `'lg'`, `'xl'`) + named slot `$footer` opsional |
| `<x-form-modal>` | `id`, `size` (`null`) |
| `<x-delete-modal>` | `id` (`'deleteModal'`), `title` (`'Konfirmasi Hapus'`) |

---

## 2. Atribut Pengendali Tombol (`data-crud-*`) & Cara Kerja Preview Gambar

Script `resources/views/layouts/crud-scripts.blade.php` mengendalikan modal secara otomatis berdasarkan atribut `data-*`:

### Tombol Tambah & Tombol Edit (`data-crud-open`)
| Atribut | Pada Tombol Tambah | Pada Tombol Edit |
| :--- | :--- | :--- |
| `data-crud-open` | `"#namaModal"` | `"#namaModal"` *(target modal yang sama)* |
| `data-title` | `"Tambah Data Baru"` | `"Edit Data: {{ $item->name }}"` |
| `data-action` | `"{{ route('items.store') }}"` | `"{{ route('items.update', $item) }}"` |
| `data-method` | `"POST"` | `"PUT"` |
| `data-submit` | `"Simpan"` | `"Perbarui"` |
| `data-values` | *(tidak perlu ditulis — form otomatis dikosongkan)* | `"{{ json_encode(array_merge($item->only(['col1', 'col2']), ['image_url' => $item->image_url])) }}"` |

### Cara Kerja `<x-image-upload>` dengan `data-values`
1. Pastikan `php artisan storage:link` sudah dijalankan satu kali agar folder `storage/app/public` dapat diakses dari `public/storage`.
2. Pada Model (contoh `Menu.php`), tambahkan *accessor* `getImageUrlAttribute()`:
   ```php
   public function getImageUrlAttribute(): ?string
   {
       return $this->image ? asset('storage/' . $this->image) : null;
   }
   ```
3. Sertakan key `<nama_field>_url` (misalnya `'image_url' => $menu->image_url`) di dalam `data-values` pada tombol **Edit**. Saat modal Edit terbuka, foto lama otomatis ditampilkan di kotak preview beserta opsi centang **Hapus foto saat ini** (`name="remove_image"`).

### Tombol Hapus (`data-crud-delete`)
| Atribut | Isi |
| :--- | :--- |
| `data-crud-delete` | `"#deleteModal"` |
| `data-action` | `"{{ route('items.destroy', $item) }}"` |
| `data-name` | `"{{ $item->name }}"` *(ditampilkan tebal pada kalimat konfirmasi)* |
| `data-note` | `"Catatan peringatan tambahan..."` *(opsional)* |

### Elemen Khusus Mode Tertentu (`data-mode-only`) & Query URL
- **`data-mode-only="edit"`** atau **`data-mode-only="create"`**: Letakkan pada elemen di dalam `<x-form-modal>` yang hanya boleh tampil pada mode tertentu (misalnya petunjuk kata sandi opsional di `users/index.blade.php`).
- **Pemicu Otomatis lewat URL**:
  - `?create=1` — membuka modal Tambah secara otomatis (dipakai pada tombol pintasan di Dashboard).
  - `?edit=ID` — membuka modal Edit untuk baris ber-ID tersebut (dipakai pada menu **Profil Saya** di Navbar).
  - `?detail=ID` — membuka `#detailModal-ID` secara otomatis.

---

## 3. Boilerplate Menambah Modul Baru (Copy-Paste)

Ikuti 4 langkah berikut setiap kali ingin menambahkan modul CRUD baru di dalam grup `auth` (contoh: modul **Barista**):

### Langkah 1 — Model & Migrasi
```bash
php artisan make:model Barista -m
```
Isi `$fillable` dan relasi pada `app/Models/Barista.php`, lengkapi kolom migrasi, lalu jalankan `php artisan migrate`.

### Langkah 2 — Daftarkan Route di Dalam Middleware `auth` (`routes/web.php`)
Tambahkan satu baris ke dalam `Route::resources`:
```php
Route::middleware('auth')->group(function () {
    // ...
    Route::resources([
        'outlets'   => OutletController::class,
        'suppliers' => SupplierController::class,
        'menus'     => MenuController::class,
        'users'     => UserController::class,
        'baristas'  => BaristaController::class, // <-- modul baru
    ], ['except' => ['create', 'edit', 'show']]);
});
```

### Langkah 3 — Boilerplate Controller (`app/Http/Controllers/BaristaController.php`)
```php
<?php

namespace App\Http\Controllers;

use App\Models\Barista;
use App\Models\Outlet;
use Illuminate\Http\Request;

class BaristaController extends Controller
{
    protected function validateData(Request $request, ?Barista $barista = null): array
    {
        return $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'name'      => 'required|string|max:255',
            'shift'     => 'required|in:Pagi,Siang,Malam',
        ], [
            'outlet_id.required' => 'Silakan pilih cabang penempatan.',
            'name.required'      => 'Nama barista wajib diisi.',
            'shift.required'     => 'Silakan pilih jadwal shift.',
        ]);
    }

    public function index()
    {
        $baristas = Barista::with('outlet')->latest()->paginate(10);
        $outlets  = Outlet::orderBy('name')->get();
        return view('baristas.index', compact('baristas', 'outlets'));
    }

    public function store(Request $request)
    {
        Barista::create($this->validateData($request));
        return redirect()->route('baristas.index')->with('success', 'Barista berhasil ditambahkan!');
    }

    public function update(Request $request, Barista $barista)
    {
        $barista->update($this->validateData($request, $barista));
        return redirect()->route('baristas.index')->with('success', 'Data barista berhasil diperbarui!');
    }

    public function destroy(Barista $barista)
    {
        $barista->delete();
        return redirect()->route('baristas.index')->with('success', 'Data barista berhasil dihapus!');
    }
}
```

### Langkah 4 — Boilerplate View Tunggal (`resources/views/baristas/index.blade.php`)
```blade
@extends('layouts.app')

@section('title', 'Data Barista')

@section('content')
{{-- 1. Header & Tombol Tambah --}}
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="fw-bold py-1 mb-0">
    <span class="text-muted fw-light">Operasional /</span> Data Barista
  </h4>

  <button type="button" class="btn btn-primary"
    data-crud-open="#baristaModal"
    data-title="Tambah Barista Baru"
    data-action="{{ route('baristas.store') }}"
    data-method="POST"
    data-submit="Simpan Barista">
    <i class="bx bx-plus me-1"></i> Tambah Barista
  </button>
</div>

{{-- 2. Tabel Data --}}
<x-table
  title="Daftar Barista KopiKita"
  :headers="['#', 'Nama Barista', 'Cabang', 'Shift', 'Aksi']"
  :pagination="$baristas"
  empty="Belum ada data barista."
>
  @foreach($baristas as $index => $barista)
    <tr>
      <td>{{ $baristas->firstItem() + $index }}</td>
      <td><strong>{{ $barista->name }}</strong></td>
      <td>{{ $barista->outlet->name }}</td>
      <td><span class="badge bg-label-info">{{ $barista->shift }}</span></td>
      <td style="width: 120px;">
        <div class="dropdown">
          <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
            <i class="bx bx-dots-vertical-rounded"></i>
          </button>
          <div class="dropdown-menu">
            <button type="button" class="dropdown-item"
              data-crud-open="#baristaModal"
              data-title="Edit Barista: {{ $barista->name }}"
              data-action="{{ route('baristas.update', $barista) }}"
              data-method="PUT"
              data-submit="Perbarui Barista"
              data-values="{{ json_encode($barista->only(['outlet_id', 'name', 'shift'])) }}">
              <i class="bx bx-edit-alt me-1 text-warning"></i> Edit
            </button>

            <button type="button" class="dropdown-item text-danger"
              data-crud-delete="#deleteModal"
              data-action="{{ route('baristas.destroy', $barista) }}"
              data-name="{{ $barista->name }}"
              data-note="Data barista ini akan dihapus permanen.">
              <i class="bx bx-trash me-1"></i> Hapus
            </button>
          </div>
        </div>
      </td>
    </tr>
  @endforeach
</x-table>

{{-- 3. Satu Form Modal untuk Tambah & Edit --}}
<x-form-modal id="baristaModal">
  <x-input name="name" label="Nama Lengkap Barista" placeholder="Contoh: Raka Pratama" required />
  <x-select name="outlet_id" label="Cabang Penempatan" :options="$outlets" placeholder="-- Pilih Cabang --" required />
  <x-select name="shift" label="Jadwal Shift" :options="['Pagi' => 'Pagi', 'Siang' => 'Siang', 'Malam' => 'Malam']" placeholder="-- Pilih Shift --" required />
</x-form-modal>

{{-- 4. Satu Modal Konfirmasi Hapus --}}
<x-delete-modal id="deleteModal" title="Hapus Barista" />
@endsection
```
