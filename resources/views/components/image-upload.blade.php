@props([
  'name' => 'image',
  'label' => 'Foto / Gambar',
  'accept' => 'image/png,image/jpeg,image/webp',
  'required' => false,
  'help' => 'Format JPG, PNG, atau WEBP (Maks. 2 MB).',
])

<div class="mb-3 crud-image-upload" data-field="{{ $name }}">
  <label class="form-label" for="{{ $name }}">
    {{ $label }}
    @if($required) <span class="text-danger">*</span> @endif
  </label>

  <div class="d-flex align-items-start gap-3">
    <div
      class="rounded border bg-light d-flex align-items-center justify-content-center flex-shrink-0 overflow-hidden"
      style="width: 84px; height: 84px;">
      <img src="" alt="Preview" class="w-100 h-100 d-none crud-image-preview" style="object-fit: cover;" />
      <i class="bx bx-image-add text-muted fs-2 crud-image-placeholder"></i>
    </div>

    <div class="flex-grow-1">
      <input
        type="file"
        id="{{ $name }}"
        name="{{ $name }}"
        accept="{{ $accept }}"
        {{ $attributes->merge(['class' => 'form-control crud-image-input' . ($errors->has($name) ? ' is-invalid' : '')]) }}
        {{ $required ? 'required' : '' }}
      />

      @if($help)
        <div class="form-text">{{ $help }}</div>
      @endif

      <div class="form-check mt-2 d-none crud-image-remove-wrap">
        <input
          class="form-check-input crud-image-remove"
          type="checkbox"
          id="remove_{{ $name }}"
          name="remove_{{ $name }}"
          value="1"
        />
        <label class="form-check-label small text-danger" for="remove_{{ $name }}">
          Hapus foto saat ini
        </label>
      </div>

      @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
      @else
        <div class="invalid-feedback"></div>
      @enderror
    </div>
  </div>
</div>
