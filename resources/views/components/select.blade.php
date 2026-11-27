@props([
  'name',
  'label',
  'options' => [],
  'selected' => '',
  'placeholder' => '-- Pilih Salah Satu --',
  'required' => false,
  'help' => null
])

<div class="mb-3">
  <label class="form-label" for="{{ $name }}">
    {{ $label }}
    @if($required) <span class="text-danger">*</span> @endif
  </label>

  <select
    id="{{ $name }}"
    name="{{ $name }}"
    {{ $attributes->merge(['class' => 'form-select' . ($errors->has($name) ? ' is-invalid' : '')]) }}
    {{ $required ? 'required' : '' }}
  >
    @if($placeholder)
      <option value="">{{ $placeholder }}</option>
    @endif

    @foreach($options as $key => $option)
      @php
        $optionValue = is_object($option) ? ($option->id ?? $key) : $key;
        $optionText  = is_object($option) ? ($option->name ?? $option->title ?? $optionValue) : $option;
        $isSelected  = (string) old($name, $selected) === (string) $optionValue;
      @endphp
      <option value="{{ $optionValue }}" {{ $isSelected ? 'selected' : '' }}>
        {{ $optionText }}
      </option>
    @endforeach
  </select>

  @if($help)
    <div class="form-text">{{ $help }}</div>
  @endif

  @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
