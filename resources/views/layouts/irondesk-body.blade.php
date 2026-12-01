<body class="id-app">
    @include('layouts.irondesk-sidebar')
    <div class="id-main">
        @include('layouts.irondesk-topbar')
        <main class="id-content">
            @yield('content')
        </main>
        <footer class="id-footer">© {{ date('Y') }} IronDesk · {{ app()->getLocale() === 'ar' ? 'نظام إدارة الصالات الرياضية' : 'Gym management' }}</footer>
    </div>
    @include('layouts.javascript')
    <script>
        document.addEventListener('click', function (e) {
            var t = e.target.closest('[data-id-toggle]');
            if (!t) return;
            if (t.dataset.idToggle === 'sidebar') document.body.classList.toggle('id-sidebar-open');
            if (t.dataset.idToggle === 'theme') {
                var next = document.documentElement.dataset.idTheme === 'dark' ? 'light' : 'dark';
                document.documentElement.dataset.idTheme = next;
                try { localStorage.setItem('id-theme', next); } catch (err) {}
            }
        });
        // Count-up animation for KPI values ([data-count])
        window.idCountUp = function (root) {
            (root || document).querySelectorAll('[data-count]:not([data-counted])').forEach(function (el) {
                el.dataset.counted = '1';
                var target = parseFloat(el.dataset.count) || 0, dec = parseInt(el.dataset.decimals || 0), t0 = null;
                var fmt = new Intl.NumberFormat(undefined, {minimumFractionDigits: dec, maximumFractionDigits: dec});
                function step(ts) { t0 = t0 || ts; var p = Math.min((ts - t0) / 700, 1); el.textContent = fmt.format(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }
                requestAnimationFrame(step);
            });
        };
        document.addEventListener('DOMContentLoaded', function () { idCountUp(); });
        document.addEventListener('livewire:load', function () { Livewire.hook('message.processed', function () { idCountUp(); }); });
    </script>
    <script>
        // In-dashboard navigation: sidebar switches modules through Livewire (no reload) and stays in sync.
        document.addEventListener('click', function (e) {
            var link = e.target.closest('.id-nav-link[href*="?tab="]');
            var host = document.querySelector('[data-id-dashboard]');
            if (!link || !host || !window.Livewire || e.ctrlKey || e.metaKey) return;
            var comp = Livewire.find(host.closest('[wire\:id]').getAttribute('wire:id'));
            if (!comp) return;
            e.preventDefault();
            comp.call('changeTab', new URL(link.href).searchParams.get('tab'));
            document.body.classList.remove('id-sidebar-open');
        });
        window.addEventListener('tab-changed', function (e) {
            document.querySelectorAll('.id-nav-link').forEach(function (a) {
                var on = a.href.indexOf('?tab=' + e.detail.tab) !== -1 && a.href.endsWith(e.detail.tab);
                a.classList.toggle('is-active', on);
                if (on) { var h = document.querySelector('.id-topbar__title h1'); if (h) h.textContent = e.detail.title; }
            });
            window.scrollTo({top: 0, behavior: 'smooth'});
        });
    </script>
