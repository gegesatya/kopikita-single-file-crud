@props([
  'id',
  'size' => null,
])

<x-modal :id="$id" :size="$size" title="Form">
  <form method="POST" id="{{ $id }}Form" class="crud-form" enctype="multipart/form-data" novalidate>
    @csrf
    <input type="hidden" name="_method" value="POST" disabled>

    {{ $slot }}
  </form>

  <x-slot:footer>
    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
    <x-button type="submit" icon="bx-save" :form="$id . 'Form'">
      <span class="crud-submit-label">Simpan</span>
    </x-button>
  </x-slot:footer>
</x-modal>
