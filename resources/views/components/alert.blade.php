@props([
  'type' => 'success',
  'dismissible' => true,
  'icon' => null
])

@php
  $defaultIcons = [
    'success' => 'bx-check-circle',
    'danger'  => 'bx-error-circle',
    'warning' => 'bx-error',
    'info'    => 'bx-info-circle',
  ];
  $iconName = $icon ?? ($defaultIcons[$type] ?? 'bx-bell');
@endphp

<div {{ $attributes->merge(['class' => "alert alert-{$type} alert-dismissible d-flex align-items-center"]) }} role="alert">
  <i class="bx {{ $iconName }} me-2 fs-5"></i>
  <div class="flex-grow-1">{{ $slot }}</div>
  @if($dismissible)
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  @endif
</div>
