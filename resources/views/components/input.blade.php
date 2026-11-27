@props([
  'name',
  'label',
  'type' => 'text',
  'value' => '',
  'required' => false,
  'help' => null
])

<div class="mb-3">
  <label class="form-label" for="{{ $name }}">
    {{ $label }}
    @if($required) <span class="text-danger">*</span> @endif
  </label>

  <input
    type="{{ $type }}"
    id="{{ $name }}"
    name="{{ $name }}"
    value="{{ old($name, $value) }}"
    {{ $attributes->merge(['class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')]) }}
    {{ $required ? 'required' : '' }}
  />

  @if($help)
    <div class="form-text">{{ $help }}</div>
  @endif

  @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
