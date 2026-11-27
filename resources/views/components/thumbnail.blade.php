@props([
  'src' => null,
  'alt' => 'Thumbnail',
  'size' => 'md',
  'icon' => 'bx-image',
])

@php
  $dimensions = match ($size) {
    'sm' => 38,
    'lg' => 96,
    default => 48,
  };
  $iconSize = match ($size) {
    'sm' => 'fs-5',
    'lg' => 'fs-1',
    default => 'fs-4',
  };
@endphp

<div
  {{ $attributes->merge(['class' => 'rounded border bg-label-secondary d-inline-flex align-items-center justify-content-center overflow-hidden flex-shrink-0']) }}
  style="width: {{ $dimensions }}px; height: {{ $dimensions }}px;">
  @if($src)
    <img
      src="{{ $src }}"
      alt="{{ $alt }}"
      loading="lazy"
      class="w-100 h-100"
      style="object-fit: cover;" />
  @else
    <i class="bx {{ $icon }} {{ $iconSize }}"></i>
  @endif
</div>
