@props([
  'name',
  'label',
  'value' => '',
  'rows' => 3,
  'required' => false,
  'help' => null
])

<div class="mb-3">
  <label class="form-label" for="{{ $name }}">
    {{ $label }}
    @if($required) <span class="text-danger">*</span> @endif
  </label>

  <textarea
    id="{{ $name }}"
    name="{{ $name }}"
    rows="{{ $rows }}"
    {{ $attributes->merge(['class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')]) }}
    {{ $required ? 'required' : '' }}
  >{{ old($name, $value) }}</textarea>

  @if($help)
    <div class="form-text">{{ $help }}</div>
  @endif

  @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
