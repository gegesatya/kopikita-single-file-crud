@extends('layouts.app')

@section('title', 'Pemasok Bahan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="fw-bold py-1 mb-0">
    <span class="text-muted fw-light">Operasional /</span> Pemasok Bahan
  </h4>

  <button type="button" class="btn btn-primary"
    data-crud-open="#supplierModal"
    data-title="Tambah Pemasok Bahan"
    data-action="{{ route('suppliers.store') }}"
    data-method="POST"
    data-submit="Simpan Pemasok">
    <i class="bx bx-plus me-1"></i> Tambah Pemasok
  </button>
</div>

<x-table
  title="Daftar Mitra Pemasok &amp; Roastery"
  :headers="['#', 'Nama Pemasok', 'Spesialisasi Bahan', 'Kontak', 'Total Menu', 'Aksi']"
  :pagination="$suppliers"
  empty="Belum ada mitra pemasok terdaftar."
>
  @foreach($suppliers as $index => $supplier)
    <tr>
      <td style="width: 50px;">{{ $suppliers->firstItem() + $index }}</td>
      <td>
        <strong>{{ $supplier->name }}</strong>
        @if($supplier->address)
          <div class="text-muted small">{{ Str::limit($supplier->address, 45, '...') }}</div>
        @endif
      </td>
      <td><span class="badge bg-label-info">{{ $supplier->specialty }}</span></td>
      <td>
        <div>{{ $supplier->phone ?: '-' }}</div>
        @if($supplier->email)
          <small class="text-muted">{{ $supplier->email }}</small>
        @endif
      </td>
      <td><span class="badge bg-label-primary">{{ $supplier->menus_count }} Menu</span></td>
      <td style="width: 120px;">
        <div class="dropdown">
          <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
            <i class="bx bx-dots-vertical-rounded"></i>
          </button>
          <div class="dropdown-menu">
            <button type="button" class="dropdown-item"
              data-crud-open="#supplierModal"
              data-title="Edit Pemasok: {{ $supplier->name }}"
              data-action="{{ route('suppliers.update', $supplier) }}"
              data-method="PUT"
              data-submit="Perbarui Pemasok"
              data-values="{{ json_encode($supplier->only(['name', 'specialty', 'email', 'phone', 'address'])) }}">
              <i class="bx bx-edit-alt me-1 text-warning"></i> Edit
            </button>

            <button type="button" class="dropdown-item text-danger"
              data-crud-delete="#deleteModal"
              data-action="{{ route('suppliers.destroy', $supplier) }}"
              data-name="{{ $supplier->name }}"
              data-note="Pemasok ini terhubung ke {{ $supplier->menus_count }} menu yang akan ikut terhapus.">
              <i class="bx bx-trash me-1"></i> Hapus
            </button>
          </div>
        </div>
      </td>
    </tr>
  @endforeach
</x-table>

{{-- Satu form modal untuk Tambah & Edit --}}
<x-form-modal id="supplierModal">
  <x-input name="name" label="Nama Pemasok / Roastery" placeholder="Contoh: Gayo Highland Roastery" required />
  <x-input name="specialty" label="Spesialisasi Bahan" placeholder="Contoh: Biji Kopi Arabika & House Blend" required />

  <div class="row">
    <div class="col-md-6">
      <x-input name="phone" label="Nomor Telepon" placeholder="Contoh: 0811-600-2100" />
    </div>
    <div class="col-md-6">
      <x-input name="email" label="Alamat Email" type="email" placeholder="order@supplier.id" />
    </div>
  </div>

  <x-textarea name="address" label="Alamat Lengkap" placeholder="Alamat gudang / roastery..." />
</x-form-modal>

<x-delete-modal id="deleteModal" title="Hapus Pemasok Bahan" />
@endsection
