@props(['variant' => 'light', 'size' => 36, 'wordmark' => true])
{{-- IronDesk mark: a barbell plate inside a rounded desk tile. light = for dark backgrounds. --}}
@php $ink = $variant === 'light' ? '#F8FAFC' : '#0F172A'; @endphp
<span {{ $attributes->merge(['class' => 'id-logo']) }} dir="ltr">
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <rect x="1" y="1" width="46" height="46" rx="10" fill="#F97316"/>
        <rect x="7" y="21" width="34" height="6" rx="2" fill="#0F172A"/>
        <rect x="10" y="13" width="6" height="22" rx="2" fill="#0F172A"/>
        <rect x="32" y="13" width="6" height="22" rx="2" fill="#0F172A"/>
        <rect x="5" y="17" width="4" height="14" rx="1.5" fill="#1E293B"/>
        <rect x="39" y="17" width="4" height="14" rx="1.5" fill="#1E293B"/>
        <circle cx="24" cy="24" r="3" fill="#F8FAFC"/>
    </svg>
    @if ($wordmark)
        <span class="id-logo__word" style="color: {{ $ink }}">Iron<span style="color:#F97316">Desk</span></span>
    @endif
</span>
