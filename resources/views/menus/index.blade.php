@extends('layouts.app')

@section('title', 'Daftar Menu Kafe')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="fw-bold py-1 mb-0">
    <span class="text-muted fw-light">Operasional /</span> Daftar Menu
  </h4>

  <button type="button" class="btn btn-primary"
    data-crud-open="#menuModal"
    data-title="Tambah Menu Baru"
    data-action="{{ route('menus.store') }}"
    data-method="POST"
    data-submit="Simpan Menu">
    <i class="bx bx-plus me-1"></i> Tambah Menu
  </button>
</div>

{{-- Filter & Pencarian --}}
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" action="{{ route('menus.index') }}" class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Cari Nama / Kode Menu</label>
        <div class="input-group input-group-merge">
          <span class="input-group-text"><i class="bx bx-search"></i></span>
          <input type="text" name="search" class="form-control" placeholder="Contoh: Gula Aren..." value="{{ request('search') }}" />
        </div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Cabang Outlet</label>
        <select name="outlet_id" class="form-select">
          <option value="">Semua Cabang</option>
          @foreach($outlets as $outlet)
            <option value="{{ $outlet->id }}" {{ request('outlet_id') == $outlet->id ? 'selected' : '' }}>
              {{ $outlet->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Jenis Hidangan</label>
        <select name="type" class="form-select">
          <option value="">Semua Jenis</option>
          @foreach($types as $type)
            <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
              {{ $type }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end gap-2">
        <button type="submit" class="btn btn-primary w-100">
          <i class="bx bx-filter-alt me-1"></i> Filter
        </button>
        @if(request()->hasAny(['search', 'outlet_id', 'type']))
          <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>
  </div>
</div>

<x-table
  title="Daftar Hidangan & Minuman"
  :headers="['#', 'Hidangan', 'Jenis', 'Harga Jual', 'Stok Porsi', 'Aksi']"
  :pagination="$menus"
  empty="Belum ada menu yang sesuai filter."
>
  @foreach($menus as $index => $menu)
    @php
      $menuValues = json_encode(array_merge(
        $menu->only(['outlet_id', 'supplier_id', 'code', 'name', 'type', 'price', 'stock', 'description']),
        ['image_url' => $menu->image_url]
      ));
    @endphp
    <tr>
      <td style="width: 50px;">{{ $menus->firstItem() + $index }}</td>
      <td>
        <div class="d-flex align-items-center gap-3">
          <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#detailModal-{{ $menu->id }}">
            <x-thumbnail :src="$menu->image_url" :alt="$menu->name" icon="bx-coffee" />
          </a>
          <div>
            <strong>
              <a href="javascript:void(0)" class="text-body" data-bs-toggle="modal" data-bs-target="#detailModal-{{ $menu->id }}">
                {{ $menu->name }}
              </a>
            </strong>
            <div class="text-muted small mt-1">
              <span><i class="bx bx-store me-1"></i>{{ $menu->outlet->name }}</span>
              <span class="ms-2">&bull; {{ $menu->code }}</span>
            </div>
          </div>
        </div>
      </td>
      <td><span class="badge bg-label-primary">{{ $menu->type }}</span></td>
      <td><strong>Rp {{ number_format($menu->price, 0, ',', '.') }}</strong></td>
      <td>
        @if($menu->stock > 5)
          <span class="badge bg-label-success">{{ $menu->stock }} porsi</span>
        @elseif($menu->stock > 0)
          <span class="badge bg-label-warning">{{ $menu->stock }} porsi (Menipis)</span>
        @else
          <span class="badge bg-label-danger">Habis</span>
        @endif
      </td>
      <td style="width: 120px;">
        <div class="dropdown">
          <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
            <i class="bx bx-dots-vertical-rounded"></i>
          </button>
          <div class="dropdown-menu">
            <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#detailModal-{{ $menu->id }}">
              <i class="bx bx-show me-1 text-info"></i> Detail
            </button>
            <button type="button" class="dropdown-item"
              data-crud-open="#menuModal"
              data-title="Edit Menu: {{ $menu->name }}"
              data-action="{{ route('menus.update', $menu) }}"
              data-method="PUT"
              data-submit="Perbarui Menu"
              data-values="{{ $menuValues }}">
              <i class="bx bx-edit-alt me-1 text-warning"></i> Edit
            </button>
            <button type="button" class="dropdown-item text-danger"
              data-crud-delete="#deleteModal"
              data-action="{{ route('menus.destroy', $menu) }}"
              data-name="{{ $menu->name }}"
              data-note="Menu dari {{ $menu->outlet->name }} ini akan dihapus permanen.">
              <i class="bx bx-trash me-1"></i> Hapus
            </button>
          </div>
        </div>

        {{-- Modal Detail Menu --}}
        <x-modal id="detailModal-{{ $menu->id }}" title="Detail Informasi Menu" size="lg">
          <div class="d-flex align-items-center gap-3 mb-4">
            <x-thumbnail :src="$menu->image_url" :alt="$menu->name" size="lg" icon="bx-coffee" />
            <div>
              <h4 class="text-primary mb-1">{{ $menu->name }}</h4>
              <p class="text-muted mb-0">
                Kode <strong>{{ $menu->code }}</strong> &bull; Tersedia di <strong>{{ $menu->outlet->name }} ({{ $menu->outlet->city }})</strong>
              </p>
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-sm-6">
              <div class="p-3 border rounded bg-light">
                <span class="text-muted d-block small">Jenis Hidangan</span>
                <span class="badge bg-label-primary fs-6">{{ $menu->type }}</span>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 border rounded bg-light">
                <span class="text-muted d-block small">Pemasok Bahan Utama</span>
                <strong class="fs-6">{{ $menu->supplier->name }}</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 border rounded bg-light">
                <span class="text-muted d-block small">Harga Jual</span>
                <strong class="text-primary fs-5">Rp {{ number_format($menu->price, 0, ',', '.') }}</strong>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 border rounded bg-light">
                <span class="text-muted d-block small">Stok Harian</span>
                <strong>{{ $menu->stock }} porsi</strong>
              </div>
            </div>
          </div>

          <h6 class="fw-bold">Komposisi &amp; Catatan Rasa:</h6>
          <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $menu->description ?: 'Belum ada catatan komposisi untuk menu ini.' }}</p>

          <x-slot:footer>
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="button" class="btn btn-warning"
              data-crud-open="#menuModal"
              data-title="Edit Menu: {{ $menu->name }}"
              data-action="{{ route('menus.update', $menu) }}"
              data-method="PUT"
              data-submit="Perbarui Menu"
              data-values="{{ $menuValues }}">
              <i class="bx bx-edit-alt me-1"></i> Edit Menu
            </button>
          </x-slot:footer>
        </x-modal>
      </td>
    </tr>
  @endforeach
</x-table>

{{-- Satu form modal untuk Tambah & Edit --}}
<x-form-modal id="menuModal" size="lg">
  <x-image-upload name="image" label="Foto Hidangan / Minuman" />

  <div class="row">
    <div class="col-md-4">
      <x-input name="code" label="Kode Menu" placeholder="Contoh: MNU-009" required />
    </div>
    <div class="col-md-8">
      <x-input name="name" label="Nama Hidangan / Minuman" placeholder="Contoh: Es Kopi Susu Gula Aren" required />
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <x-select name="outlet_id" label="Cabang Outlet" :options="$outlets" placeholder="-- Pilih Cabang --" required />
    </div>
    <div class="col-md-6">
      <x-select name="supplier_id" label="Pemasok Bahan Utama" :options="$suppliers" placeholder="-- Pilih Pemasok --" required />
    </div>
  </div>

  <div class="row">
    <div class="col-md-4">
      <x-select name="type" label="Jenis Hidangan" :options="$types" placeholder="-- Pilih Jenis --" required />
    </div>
    <div class="col-md-4">
      <x-input name="price" label="Harga Jual (Rp)" type="number" placeholder="Contoh: 25000" required />
    </div>
    <div class="col-md-4">
      <x-input name="stock" label="Stok Porsi Harian" type="number" placeholder="Contoh: 30" required />
    </div>
  </div>

  <x-textarea name="description" label="Komposisi & Catatan Rasa" placeholder="Deskripsi bahan atau profil rasa..." />
</x-form-modal>

<x-delete-modal id="deleteModal" title="Hapus Menu" />
@endsection
