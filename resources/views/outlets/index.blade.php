@extends('layouts.app')

@section('title', 'Cabang Outlet')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="fw-bold py-1 mb-0">
    <span class="text-muted fw-light">Operasional /</span> Cabang Outlet
  </h4>

  {{-- Tombol Tambah: membuka modal dengan form kosong --}}
  <button type="button" class="btn btn-primary"
    data-crud-open="#outletModal"
    data-title="Tambah Cabang Outlet"
    data-action="{{ route('outlets.store') }}"
    data-method="POST"
    data-submit="Simpan Outlet">
    <i class="bx bx-plus me-1"></i> Tambah Outlet
  </button>
</div>

<x-table
  title="Daftar Cabang KopiKita"
  :headers="['#', 'Kode', 'Nama Cabang', 'Kota', 'Telepon', 'Total Menu', 'Aksi']"
  :pagination="$outlets"
  empty="Belum ada cabang outlet terdaftar."
>
  @foreach($outlets as $index => $outlet)
    <tr>
      <td style="width: 50px;">{{ $outlets->firstItem() + $index }}</td>
      <td><span class="badge bg-label-info">{{ $outlet->code }}</span></td>
      <td>
        <strong>{{ $outlet->name }}</strong>
        @if($outlet->address)
          <div class="text-muted small">{{ Str::limit($outlet->address, 45, '...') }}</div>
        @endif
      </td>
      <td>{{ $outlet->city }}</td>
      <td>{{ $outlet->phone ?: '-' }}</td>
      <td><span class="badge bg-label-primary">{{ $outlet->menus_count }} Menu</span></td>
      <td style="width: 120px;">
        <div class="dropdown">
          <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
            <i class="bx bx-dots-vertical-rounded"></i>
          </button>
          <div class="dropdown-menu">
            {{-- Tombol Edit: membuka modal yang SAMA sambil mengirim data baris --}}
            <button type="button" class="dropdown-item"
              data-crud-open="#outletModal"
              data-title="Edit Outlet: {{ $outlet->name }}"
              data-action="{{ route('outlets.update', $outlet) }}"
              data-method="PUT"
              data-submit="Perbarui Outlet"
              data-values="{{ json_encode($outlet->only(['code', 'name', 'city', 'phone', 'address'])) }}">
              <i class="bx bx-edit-alt me-1 text-warning"></i> Edit
            </button>

            <button type="button" class="dropdown-item text-danger"
              data-crud-delete="#deleteModal"
              data-action="{{ route('outlets.destroy', $outlet) }}"
              data-name="{{ $outlet->name }}"
              data-note="Cabang ini memiliki {{ $outlet->menus_count }} menu yang akan ikut terhapus.">
              <i class="bx bx-trash me-1"></i> Hapus
            </button>
          </div>
        </div>
      </td>
    </tr>
  @endforeach
</x-table>

{{-- Satu form modal untuk Tambah & Edit --}}
<x-form-modal id="outletModal">
  <div class="row">
    <div class="col-md-5">
      <x-input name="code" label="Kode Cabang" placeholder="Contoh: KPK-MDN-01" required />
    </div>
    <div class="col-md-7">
      <x-input name="city" label="Kota" placeholder="Contoh: Medan" required />
    </div>
  </div>

  <x-input name="name" label="Nama Cabang Outlet" placeholder="Contoh: KopiKita Merdeka Walk" required />
  <x-input name="phone" label="Nomor Telepon" placeholder="Contoh: 0812-6500-1010" />
  <x-textarea name="address" label="Alamat Lengkap" placeholder="Alamat cabang..." />
</x-form-modal>

<x-delete-modal id="deleteModal" title="Hapus Cabang Outlet" />
@endsection
