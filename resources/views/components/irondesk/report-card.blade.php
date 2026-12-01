@props(['title', 'icon' => 'ri-file-chart-line', 'subtitle' => null, 'export' => null])
<div {{ $attributes->merge(['class' => 'id-panel id-lift']) }}>
    <div class="id-panel__head">
        <div class="min-w-0">
            <h3 class="id-panel__title"><i class="{{ $icon }}"></i>{{ $title }}</h3>
            @if ($subtitle)<div class="id-panel__sub">{{ $subtitle }}</div>@endif
        </div>
        @if ($export)
            <button type="button" class="btn btn-sm btn-outline-secondary id-no-print" wire:click="export('{{ $export }}')" wire:loading.attr="disabled" title="CSV">
                <i class="ri-download-2-line"></i><span class="d-none d-md-inline">CSV</span>
            </button>
        @endif
    </div>
    <div class="id-panel__body">{{ $slot }}</div>
    @isset($footer)
        <div class="id-panel__foot">{{ $footer }}</div>
    @endisset
</div>
