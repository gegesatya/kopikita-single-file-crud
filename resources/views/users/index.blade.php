@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="fw-bold py-1 mb-0">
    <span class="text-muted fw-light">Sistem /</span> Manajemen Pengguna
  </h4>

  <button type="button" class="btn btn-primary"
    data-crud-open="#userModal"
    data-title="Tambah Akun Pengguna Baru"
    data-action="{{ route('users.store') }}"
    data-method="POST"
    data-submit="Simpan Pengguna">
    <i class="bx bx-user-plus me-1"></i> Tambah Pengguna
  </button>
</div>

<x-table
  title="Daftar Akun Pengelola Kafe"
  :headers="['#', 'Nama Lengkap', 'Email', 'Tanggal Terdaftar', 'Aksi']"
  :pagination="$users"
  empty="Belum ada akun pengguna terdaftar."
>
  @foreach($users as $index => $user)
    <tr>
      <td style="width: 50px;">{{ $users->firstItem() + $index }}</td>
      <td>
        <strong>{{ $user->name }}</strong>
        @if($user->id === Auth::id())
          <span class="badge bg-label-success ms-1">Akun Saya</span>
        @endif
      </td>
      <td>{{ $user->email }}</td>
      <td>{{ $user->created_at->format('d M Y') }}</td>
      <td style="width: 120px;">
        <div class="dropdown">
          <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
            <i class="bx bx-dots-vertical-rounded"></i>
          </button>
          <div class="dropdown-menu">
            <button type="button" class="dropdown-item"
              data-crud-open="#userModal"
              data-title="Edit Pengguna: {{ $user->name }}"
              data-action="{{ route('users.update', $user) }}"
              data-method="PUT"
              data-submit="Perbarui Pengguna"
              data-values="{{ json_encode($user->only(['name', 'email'])) }}">
              <i class="bx bx-edit-alt me-1 text-warning"></i> Edit
            </button>

            @if($user->id !== Auth::id())
              <button type="button" class="dropdown-item text-danger"
                data-crud-delete="#deleteModal"
                data-action="{{ route('users.destroy', $user) }}"
                data-name="{{ $user->name }} ({{ $user->email }})"
                data-note="Akun ini tidak akan bisa digunakan lagi untuk masuk ke sistem.">
                <i class="bx bx-trash me-1"></i> Hapus
              </button>
            @endif
          </div>
        </div>
      </td>
    </tr>
  @endforeach
</x-table>

<x-form-modal id="userModal">
  <x-input name="name" label="Nama Lengkap" placeholder="Contoh: Raka Pratama" required />
  <x-input name="email" label="Alamat Email" type="email" placeholder="nama@kopikita.id" required />

  <div class="alert alert-info py-2 my-3 d-none" data-mode-only="edit">
    <small><i class="bx bx-info-circle me-1"></i> Kosongkan kata sandi jika tidak ingin menggantinya.</small>
  </div>

  <div class="row">
    <div class="col-md-6">
      <x-input name="password" label="Kata Sandi" type="password" placeholder="Minimal 6 karakter" />
    </div>
    <div class="col-md-6">
      <x-input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" placeholder="Ulangi kata sandi" />
    </div>
  </div>
</x-form-modal>

<x-delete-modal id="deleteModal" title="Hapus Akun Pengguna" />
@endsection
