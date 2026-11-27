@props([
  'id',
  'title' => 'Konfirmasi Hapus',
])

<x-modal :id="$id" :title="$title">
  <p class="mb-0">
    Apakah Anda yakin ingin menghapus <strong class="crud-delete-name"></strong>?
  </p>
  <small class="text-danger d-block mt-1 crud-delete-note"></small>

  <form method="POST" id="{{ $id }}Form" class="d-none">
    @csrf
    @method('DELETE')
  </form>

  <x-slot:footer>
    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
    <x-button variant="danger" type="submit" icon="bx-trash" :form="$id . 'Form'">Ya, Hapus</x-button>
  </x-slot:footer>
</x-modal>
