@props([
  'type' => 'submit',
  'variant' => 'primary',
  'icon' => null,
  'size' => null
])

@php
  $classes = 'btn btn-' . $variant . ($size ? ' btn-' . $size : '');
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
  @if($icon)
    <i class="bx {{ $icon }} me-1"></i>
  @endif
  {{ $slot }}
</button>
