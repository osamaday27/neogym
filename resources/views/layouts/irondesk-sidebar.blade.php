@php
    $idNav = \App\Support\Navigation::forUser();
    $idTab = request()->query('tab', Route::currentRouteName() === 'dashbord.index' ? 'overview' : null);
@endphp
<aside class="id-sidebar" id="idSidebar" aria-label="{{ __('Main navigation') }}">
    <div class="id-sidebar__brand">
        <a href="{{ url('/dashbord') }}" aria-label="IronDesk"><x-irondesk.logo variant="light" :size="34" /></a>
        <button type="button" class="id-sidebar__close d-lg-none" data-id-toggle="sidebar" aria-label="{{ __('Close') }}">
            <i class="ri-close-line"></i>
        </button>
    </div>

    <nav class="id-sidebar__nav">
        @foreach ($idNav as $groupKey => $group)
            <div class="id-nav-group">
                <div class="id-nav-group__title">{{ $group['label'] }}</div>
                @foreach ($group['modules'] as $tab => $module)
                    <a href="{{ url('/dashbord') }}?tab={{ $tab }}"
                       class="id-nav-link {{ $idTab === $tab ? 'is-active' : '' }}"
                       @if ($idTab === $tab) aria-current="page" @endif>
                        <i class="{{ $module['icon'] }}"></i>
                        <span>{{ $module['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach

        @can(\App\Support\GymPermissions::SETTINGS)
            <div class="id-nav-group">
                <div class="id-nav-group__title">{{ app()->getLocale() === 'ar' ? 'النظام' : 'System' }}</div>
                <a href="{{ url('/settings') }}" class="id-nav-link {{ Str::startsWith((string) Route::currentRouteName(), ['settings.', 'countries.', 'currencies.', 'city.', 'area.', 'government.', 'nationalities_settings.', 'places_settings.']) ? 'is-active' : '' }}">
                    <i class="ri-settings-4-line"></i><span>{{ trans('main_trans.settings') }}</span>
                </a>
            </div>
        @endcan
    </nav>

    <div class="id-sidebar__foot">
        <div class="id-avatar">{{ mb_substr(Auth::user()->name ?? 'U', 0, 1) }}</div>
        <div class="min-w-0">
            <div class="id-sidebar__user">{{ Auth::user()->name }}</div>
            <div class="id-sidebar__role">{{ __(ucfirst(Auth::user()->getRoleNames()->first() ?? 'staff')) }}</div>
        </div>
    </div>
</aside>
<div class="id-sidebar-backdrop" data-id-toggle="sidebar"></div>
