# Panduan Penggunaan Komponen & Boilerplate Modul Baru (KopiKita)

Project ini dirancang sebagai **boilerplate Single-File CRUD** di atas template **Sneat Bootstrap 5**. Seluruh komponen di `resources/views/components/` dan script `resources/views/layouts/crud-scripts.blade.php` bersifat umum sehingga dapat langsung dipakai untuk menambahkan modul baru tanpa membuat file `create.blade.php`, `edit.blade.php`, maupun `show.blade.php`.

---

## 1. Referensi Komponen Blade

### A. Komponen Form (`<x-input>`, `<x-select>`, `<x-textarea>`, `<x-button>`)

```blade
{{-- Input teks / angka / email / tanggal --}}
<x-input name="code" label="Kode Menu" placeholder="Contoh: MNU-001" required />
<x-input name="price" label="Harga Jual (Rp)" type="number" required help="Masukkan angka tanpa titik." />

{{-- Select dari koleksi Model Eloquent (otomatis membaca id & name) --}}
<x-select name="outlet_id" label="Cabang Outlet" :options="$outlets" placeholder="-- Pilih Cabang --" required />

{{-- Select dari array pilihan statis --}}
<x-select name="shift" label="Shift Kerja" :options="['Pagi' => 'Pagi', 'Malam' => 'Malam']" required />

{{-- Textarea --}}
<x-textarea name="description" label="Catatan" rows="3" placeholder="Opsional..." />

{{-- Tombol --}}
<x-button variant="primary" icon="bx-save">Simpan</x-button>
```

| Komponen | Props Utama |
| :--- | :--- |
| `<x-input>` | `name`, `label`, `type` (`'text'`), `value` (`''`), `required` (`false`), `help` (`null`) |
| `<x-select>` | `name`, `label`, `:options` (koleksi Model / array), `selected` (`''`), `placeholder`, `required` (`false`) |
| `<x-textarea>` | `name`, `label`, `rows` (`3`), `value` (`''`), `required` (`false`), `help` (`null`) |
| `<x-button>` | `type` (`'submit'`), `variant` (`'primary'`), `icon` (`null`), `size` (`null`) |

---

### B. Komponen Tabel & Notifikasi (`<x-table>`, `<x-alert>`)

- **`<x-alert>`** sudah terpasang otomatis di `layouts/app.blade.php` untuk menampilkan `session('success')` dan `session('error')`. Jangan menulis `<x-alert>` lagi di halaman modul agar pesan tidak muncul ganda.
- **`<x-table>`** otomatis merender kartu tabel responsif, pesan baris kosong (`empty`), dan *pagination* Bootstrap 5:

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

---

### C. Komponen Modal CRUD (`<x-modal>`, `<x-form-modal>`, `<x-delete-modal>`)

1. **`<x-form-modal id="namaModal" size="lg">`**
   Membungkus satu `<form class="crud-form" novalidate>` untuk **Tambah sekaligus Edit**. Ukuran `size` opsional (`'sm'`, `'lg'`, `'xl'`).
2. **`<x-delete-modal id="deleteModal" title="Hapus Data" />`**
   Satu modal konfirmasi hapus untuk seluruh baris pada halaman tersebut.
3. **`<x-modal id="detailModal-{{ $item->id }}" title="Detail" size="lg">`**
   Modal biasa untuk menampilkan informasi baca-saja (*read-only*).

---

## 2. Atribut Pengendali Tombol (`data-crud-*`)

Script `layouts/crud-scripts.blade.php` bekerja berdasarkan atribut HTML pada tombol pemicu:

### Tombol Tambah & Tombol Edit (`data-crud-open`)
| Atribut | Pada Tombol Tambah | Pada Tombol Edit |
| :--- | :--- | :--- |
| `data-crud-open` | `"#namaModal"` | `"#namaModal"` *(modal yang sama)* |
| `data-title` | `"Tambah Data Baru"` | `"Edit Data: {{ $item->name }}"` |
| `data-action` | `"{{ route('items.store') }}"` | `"{{ route('items.update', $item) }}"` |
| `data-method` | `"POST"` | `"PUT"` |
| `data-submit` | `"Simpan"` | `"Perbarui"` |
| `data-values` | *(tidak perlu ditulis)* | `"{{ json_encode($item->only(['col1', 'col2'])) }}"` |

### Tombol Hapus (`data-crud-delete`)
| Atribut | Isi |
| :--- | :--- |
| `data-crud-delete` | `"#deleteModal"` |
| `data-action` | `"{{ route('items.destroy', $item) }}"` |
| `data-name` | `"{{ $item->name }}"` *(ditampilkan tebal pada kalimat konfirmasi)* |
| `data-note` | `"Catatan peringatan tambahan..."` *(opsional)* |

---

## 3. Boilerplate Menambah Modul Baru (Copy-Paste)

Ikuti 4 langkah berikut setiap kali ingin menambahkan fitur CRUD baru (contoh: modul **Barista**):

### Langkah 1 — Model & Migrasi
```bash
php artisan make:model Barista -m
```
Isi `$fillable` pada `app/Models/Barista.php`, lalu jalankan `php artisan migrate`.

### Langkah 2 — Daftarkan Route (`routes/web.php`)
Tambahkan satu baris ke dalam `Route::resources`:
```php
Route::resources([
    'outlets'  => OutletController::class,
    'menus'    => MenuController::class,
    'baristas' => BaristaController::class, // <-- modul baru
], ['except' => ['create', 'edit', 'show']]);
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
