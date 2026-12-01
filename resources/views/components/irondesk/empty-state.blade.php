@props(['icon' => 'inbox', 'title' => '', 'text' => null])
@php
    $icons = ['inbox' => 'ri-inbox-line', 'lock' => 'ri-lock-2-line', 'search' => 'ri-search-line', 'users' => 'ri-team-line', 'money' => 'ri-money-dollar-circle-line', 'calendar' => 'ri-calendar-check-line'];
@endphp
<div {{ $attributes->merge(['class' => 'id-empty']) }}>
    <span class="id-empty__icon"><i class="{{ $icons[$icon] ?? $icon }}" aria-hidden="true"></i></span>
    <h6 class="id-empty__title">{{ $title }}</h6>
    @if ($text)
        <p class="id-empty__text">{{ $text }}</p>
    @endif
    {{ $slot }}
</div>
