@props(['status' => null, 'label' => null])
@php
    $key = strtolower((string) $status);
    $map = [
        'active' => ['active', 'ri-checkbox-circle-line', __('Active')],
        'paid' => ['active', 'ri-checkbox-circle-line', __('Paid')],
        'completed' => ['active', 'ri-checkbox-circle-line', __('Completed')],
        'expired' => ['expired', 'ri-close-circle-line', __('Expired')],
        'cancelled' => ['expired', 'ri-close-circle-line', __('Cancelled')],
        'suspended' => ['expired', 'ri-forbid-line', __('Suspended')],
        'unpaid' => ['expired', 'ri-error-warning-line', __('Unpaid')],
        'paused' => ['frozen', 'ri-snowy-line', __('Frozen')],
        'frozen' => ['frozen', 'ri-snowy-line', __('Frozen')],
        'partial' => ['due', 'ri-time-line', __('Partial')],
        'due' => ['due', 'ri-time-line', __('Due')],
        'pending' => ['due', 'ri-time-line', __('Pending')],
        'warning' => ['due', 'ri-alarm-warning-line', __('Ending soon')],
        'inactive' => ['muted', 'ri-pause-circle-line', __('Inactive')],
    ];
    [$tone, $icon, $text] = $map[$key] ?? ['muted', 'ri-information-line', ucfirst($key ?: '—')];
@endphp
<span {{ $attributes->merge(['class' => "id-badge id-badge--{$tone}"]) }}>
    <i class="{{ $icon }}" aria-hidden="true"></i>{{ $label ?? $text }}
</span>
