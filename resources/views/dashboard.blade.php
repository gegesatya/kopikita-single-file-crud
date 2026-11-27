@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-8">
          <div class="card-body">
            <h5 class="card-title text-primary">Halo, {{ Auth::user()->name }}!</h5>
            <p class="mb-4">
              Selamat datang di sistem manajemen <strong>Cabang Outlet</strong>, <strong>Pemasok Bahan</strong>, <strong>Menu Kafe</strong>, dan <strong>Pengguna</strong> berbasis <strong>Single-File CRUD</strong> pada template <strong>Sneat</strong>.
            </p>
            <div class="d-flex flex-wrap gap-2">
              <a href="{{ route('menus.index', ['create' => 1]) }}" class="btn btn-sm btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Menu Baru
              </a>
              <a href="{{ route('outlets.index', ['create' => 1]) }}" class="btn btn-sm btn-outline-primary">
                <i class="bx bx-store me-1"></i> Tambah Outlet
              </a>
              <a href="{{ route('suppliers.index', ['create' => 1]) }}" class="btn btn-sm btn-outline-info">
                <i class="bx bx-package me-1"></i> Tambah Pemasok
              </a>
            </div>
          </div>
        </div>
        <div class="col-sm-4 text-center">
          <div class="card-body pb-0 px-0 px-md-4">
            <img src="{{ asset('assets/img/illustrations/man-with-laptop.png') }}" height="130" alt="Banner" />
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-3 col-sm-6 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="avatar flex-shrink-0">
            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-coffee fs-3"></i></span>
          </div>
          <a href="{{ route('menus.index') }}" class="btn btn-xs btn-outline-primary">Kelola</a>
        </div>
        <span class="fw-medium d-block mb-1 text-muted">Hidangan &amp; Minuman</span>
        <h3 class="card-title mb-0">{{ $totalMenus }}</h3>
      </div>
    </div>
  </div>

  <div class="col-lg-3 col-sm-6 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="avatar flex-shrink-0">
            <span class="avatar-initial rounded bg-label-success"><i class="bx bx-store fs-3"></i></span>
          </div>
          <a href="{{ route('outlets.index') }}" class="btn btn-xs btn-outline-success">Kelola</a>
        </div>
        <span class="fw-medium d-block mb-1 text-muted">Cabang Outlet</span>
        <h3 class="card-title mb-0">{{ $totalOutlets }}</h3>
      </div>
    </div>
  </div>

  <div class="col-lg-3 col-sm-6 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="avatar flex-shrink-0">
            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-package fs-3"></i></span>
          </div>
          <a href="{{ route('suppliers.index') }}" class="btn btn-xs btn-outline-info">Kelola</a>
        </div>
        <span class="fw-medium d-block mb-1 text-muted">Pemasok Bahan</span>
        <h3 class="card-title mb-0">{{ $totalSuppliers }}</h3>
      </div>
    </div>
  </div>

  <div class="col-lg-3 col-sm-6 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="avatar flex-shrink-0">
            <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-user fs-3"></i></span>
          </div>
          <a href="{{ route('users.index') }}" class="btn btn-xs btn-outline-warning">Kelola</a>
        </div>
        <span class="fw-medium d-block mb-1 text-muted">Pengguna Sistem</span>
        <h3 class="card-title mb-0">{{ $totalUsers }}</h3>
      </div>
    </div>
  </div>
</div>

<x-table title="Menu Terbaru" :headers="['Hidangan', 'Cabang Outlet', 'Pemasok Bahan', 'Jenis', 'Harga', 'Stok', 'Aksi']" empty="Belum ada menu terdaftar.">
  @foreach($recentMenus as $menu)
    <tr>
      <td>
        <div class="d-flex align-items-center gap-3">
          <x-thumbnail :src="$menu->image_url" :alt="$menu->name" size="sm" icon="bx-coffee" />
          <div>
            <strong>{{ $menu->name }}</strong>
            <div class="text-muted small">{{ $menu->code }}</div>
          </div>
        </div>
      </td>
      <td>{{ $menu->outlet->name }}</td>
      <td>{{ $menu->supplier->name }}</td>
      <td><span class="badge bg-label-primary">{{ $menu->type }}</span></td>
      <td><strong>Rp {{ number_format($menu->price, 0, ',', '.') }}</strong></td>
      <td>
        @if($menu->stock > 0)
          <span class="badge bg-label-success">{{ $menu->stock }} porsi</span>
        @else
          <span class="badge bg-label-danger">Habis</span>
        @endif
      </td>
      <td>
        <a href="{{ route('menus.index', ['detail' => $menu->id]) }}" class="btn btn-xs btn-info">
          <i class="bx bx-show me-1"></i> Detail
        </a>
      </td>
    </tr>
  @endforeach
</x-table>
@endsection
