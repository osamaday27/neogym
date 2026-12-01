@php
    $idTab = request()->query('tab', Route::currentRouteName() === 'dashbord.index' ? 'overview' : null);
    $idGroup = \App\Support\Navigation::groupOf($idTab);
    $idTitle = $idGroup['modules'][$idTab]['label'] ?? trim($__env->yieldContent('title')) ?: 'IronDesk';
    $idLocale = app()->getLocale();
@endphp
<header class="id-topbar">
    <button type="button" class="id-icon-btn d-lg-none" data-id-toggle="sidebar" aria-label="{{ __('Menu') }}">
        <i class="ri-menu-2-line"></i>
    </button>

    <div class="id-topbar__title min-w-0">
        @if ($idGroup)
            <div class="id-crumb">{{ $idGroup['label'] }}</div>
        @endif
        <h1>{{ $idTitle }}</h1>
    </div>

    <div class="id-topbar__actions">
        <span class="id-chip d-none d-md-inline-flex"><i class="ri-calendar-line"></i>{{ now()->translatedFormat($idLocale === 'ar' ? 'l، d F Y' : 'l, d F Y') }}</span>

        @foreach (LaravelLocalization::getSupportedLocales() as $code => $locale)
            @continue($code === $idLocale)
            <a class="id-icon-btn" href="{{ LaravelLocalization::getLocalizedURL($code, null, [], true) }}" title="{{ $locale['native'] }}">
                <span class="id-lang">{{ strtoupper($code) }}</span>
            </a>
        @endforeach

        <button type="button" class="id-icon-btn" data-id-toggle="theme" aria-label="{{ __('Toggle dark mode') }}">
            <i class="ri-moon-line id-theme-dark"></i><i class="ri-sun-line id-theme-light"></i>
        </button>

        <div class="dropdown">
            <button class="id-user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="id-avatar id-avatar--sm">{{ mb_substr(Auth::user()->name ?? 'U', 0, 1) }}</span>
                <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                <i class="ri-arrow-down-s-line"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text small text-muted">{{ Auth::user()->email }}</span></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit"><i class="ri-logout-box-r-line"></i> {{ $idLocale === 'ar' ? 'تسجيل الخروج' : 'Log out' }}</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
