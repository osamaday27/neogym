@include('layouts.irondesk-shell-open')
</head>
@include('layouts.irondesk-body')
    @include('layouts.json_function')
    @yield('js')
    @stack('scripts')
</body>
</html>
