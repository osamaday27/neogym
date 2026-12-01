@props(['icon' => 'ri-bar-chart-2-line', 'label' => '', 'value' => '0', 'tone' => 'primary', 'hint' => null])
<div {{ $attributes->merge(['class' => 'id-stat card h-100']) }}>
    <div class="card-body d-flex align-items-center gap-3">
        <span class="id-stat__icon id-stat__icon--{{ $tone }}"><i class="{{ $icon }}" aria-hidden="true"></i></span>
        <div class="min-w-0">
            <div class="id-stat__label">{{ $label }}</div>
            <div class="id-stat__value">{{ $value }}</div>
            @if ($hint)
                <div class="id-stat__hint">{{ $hint }}</div>
            @endif
        </div>
    </div>
</div>
