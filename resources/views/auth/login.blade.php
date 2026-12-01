@php $ar = app()->getLocale() === 'ar'; $t = fn ($a, $e) => $ar ? $a : $e; @endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ $ar ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $t('تسجيل الدخول', 'Sign in') }} | IronDesk</title>
    <link rel="icon" href="{{ asset('assets/images/irondesk-logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Inter:wght@500;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
    <style>
        :root { --p: #F97316; --p6: #EA580C; --ink: #0F172A; --sec: #1E293B; --bg: #F8FAFC; --mut: #64748B; --bd: #E2E8F0; --r: 8px; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; font-family: 'Cairo', 'Inter', system-ui, sans-serif; background: var(--bg); color: var(--ink); display: grid; grid-template-columns: 1.05fr 1fr; }
        .brand { position: relative; overflow: hidden; background: var(--ink); color: #E2E8F0; padding: 3rem clamp(2rem, 5vw, 4.5rem); display: flex; flex-direction: column; justify-content: space-between; }
        .brand::before, .brand::after { content: ''; position: absolute; border-radius: 50%; filter: blur(10px); animation: float 9s ease-in-out infinite; }
        .brand::before { width: 420px; height: 420px; inset-inline-end: -140px; top: -120px; background: radial-gradient(circle, rgba(249,115,22,.35), transparent 65%); }
        .brand::after { width: 320px; height: 320px; inset-inline-start: -120px; bottom: -120px; background: radial-gradient(circle, rgba(249,115,22,.2), transparent 65%); animation-delay: -4s; }
        .grid-bg { position: absolute; inset: 0; background-image: linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px); background-size: 44px 44px; mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%); }
        .brand > * { position: relative; z-index: 1; }
        .logo { display: inline-flex; align-items: center; gap: .75rem; direction: ltr; }
        .logo b { font-family: 'Inter', sans-serif; font-size: 1.6rem; font-weight: 800; letter-spacing: -.03em; color: #F8FAFC; }
        .logo b span { color: var(--p); }
        .hero h1 { font-size: clamp(1.9rem, 3.2vw, 2.7rem); line-height: 1.2; margin: 0 0 1rem; color: #F8FAFC; font-weight: 800; }
        .hero h1 em { font-style: normal; color: var(--p); }
        .hero p { color: #94A3B8; max-width: 30rem; line-height: 1.8; margin: 0 0 2rem; }
        .feats { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; max-width: 34rem; }
        .feats li { display: flex; align-items: center; gap: .65rem; padding: .75rem .85rem; border: 1px solid rgba(255,255,255,.08); border-radius: var(--r); background: rgba(255,255,255,.03); font-weight: 600; font-size: .9rem; animation: up .6s cubic-bezier(.22,.61,.36,1) both; }
        .feats li:nth-child(2) { animation-delay: .08s } .feats li:nth-child(3) { animation-delay: .16s } .feats li:nth-child(4) { animation-delay: .24s }
        .feats i { width: 2rem; height: 2rem; display: grid; place-items: center; border-radius: 6px; background: rgba(249,115,22,.15); color: var(--p); font-size: 1.05rem; flex: 0 0 auto; }
        .brand small { color: #64748B; }

        .panel { display: grid; place-items: center; padding: 2rem 1.25rem; }
        .card { width: 100%; max-width: 410px; animation: up .5s cubic-bezier(.22,.61,.36,1) both; }
        .card .mobile-logo { display: none; margin-bottom: 1.5rem; }
        .card h2 { margin: 0 0 .35rem; font-size: 1.6rem; font-weight: 800; }
        .card .sub { color: var(--mut); margin: 0 0 1.75rem; }
        label { display: block; font-weight: 700; font-size: .85rem; margin-bottom: .4rem; }
        .field { position: relative; margin-bottom: 1.1rem; }
        .field > i { position: absolute; inset-inline-start: .85rem; top: 50%; transform: translateY(-50%); color: var(--mut); font-size: 1.1rem; pointer-events: none; }
        .input { width: 100%; height: 2.9rem; border: 1px solid var(--bd); border-radius: var(--r); background: #fff; padding-inline: 2.6rem 2.75rem; font: inherit; font-size: .95rem; color: var(--ink); transition: border-color .15s, box-shadow .15s; }
        .input:focus { outline: 0; border-color: var(--p); box-shadow: 0 0 0 3px rgba(249,115,22,.2); }
        .input.is-invalid { border-color: #DC2626; }
        .toggle { position: absolute; inset-inline-end: .5rem; top: 50%; transform: translateY(-50%); border: 0; background: transparent; color: var(--mut); width: 2rem; height: 2rem; border-radius: 6px; cursor: pointer; font-size: 1.1rem; }
        .toggle:hover { background: var(--bg); color: var(--ink); }
        .err { color: #DC2626; font-size: .8rem; margin-top: .35rem; font-weight: 600; display: flex; gap: .3rem; align-items: center; }
        .row { display: flex; align-items: center; justify-content: space-between; margin: .25rem 0 1.5rem; font-size: .87rem; }
        .row label { margin: 0; display: inline-flex; gap: .45rem; align-items: center; font-weight: 600; cursor: pointer; }
        .row input { accent-color: var(--p); width: 1rem; height: 1rem; }
        a { color: var(--p6); font-weight: 700; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .btn { width: 100%; height: 3rem; border: 0; border-radius: var(--r); background: var(--p); color: #fff; font: inherit; font-weight: 800; font-size: 1rem; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: .5rem; transition: background .15s, transform .1s, box-shadow .15s; }
        .btn:hover { background: var(--p6); box-shadow: 0 8px 20px -8px rgba(249,115,22,.7); }
        .btn:active { transform: translateY(1px); }
        .btn[disabled] { opacity: .75; cursor: progress; }
        .alert { padding: .75rem 1rem; border-radius: var(--r); background: #FEE2E2; color: #991B1B; font-weight: 600; font-size: .87rem; margin-bottom: 1.25rem; display: flex; gap: .5rem; align-items: center; }
        .foot { margin-top: 2rem; text-align: center; color: var(--mut); font-size: .8rem; }
        .lang { position: absolute; top: 1.25rem; inset-inline-end: 1.25rem; }
        .lang a { display: inline-flex; align-items: center; gap: .3rem; padding: .35rem .7rem; border: 1px solid var(--bd); border-radius: 6px; color: var(--ink); background: #fff; font-size: .8rem; }
        @keyframes up { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
        @keyframes float { 50% { transform: translate(20px, 25px) scale(1.06); } }
        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .brand { display: none; }
            .card .mobile-logo { display: inline-flex; }
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; } }
    </style>
</head>
<body>
    <aside class="brand">
        <div class="grid-bg"></div>
        <span class="logo">
            <img src="{{ asset('assets/images/irondesk-logo.svg') }}" width="44" height="44" alt="">
            <b>Iron<span>Desk</span></b>
        </span>

        <div class="hero">
            <h1>{!! $ar ? 'أدِر صالتك الرياضية<br>بـ<em>قوة</em> ووضوح.' : 'Run your gym with<br><em>strength</em> and clarity.' !!}</h1>
            <p>{{ $t('الأعضاء، الاشتراكات، الحضور، المدربين، المبيعات والتقارير — كل ما تحتاجه في لوحة واحدة سريعة وآمنة.', 'Members, memberships, check-ins, trainers, sales and reports — everything in one fast, secure workspace.') }}</p>
            <ul class="feats">
                <li><i class="ri-qr-scan-2-line"></i>{{ $t('تسجيل دخول بالباركود', 'Barcode check-in') }}</li>
                <li><i class="ri-vip-crown-line"></i>{{ $t('تجديد وتجميد الاشتراكات', 'Renew & freeze plans') }}</li>
                <li><i class="ri-shopping-bag-3-line"></i>{{ $t('نقطة بيع وفواتير', 'POS & invoices') }}</li>
                <li><i class="ri-bar-chart-box-line"></i>{{ $t('مؤشرات وتقارير لحظية', 'Live KPIs & reports') }}</li>
            </ul>
        </div>

        <small>© {{ date('Y') }} IronDesk</small>
    </aside>

    <main class="panel" style="position: relative">
        @php $other = $ar ? 'en' : 'ar'; @endphp
        @if (class_exists(\Mcamara\LaravelLocalization\Facades\LaravelLocalization::class))
            <div class="lang"><a href="{{ LaravelLocalization::getLocalizedURL($other, null, [], true) }}"><i class="ri-translate-2"></i>{{ $ar ? 'English' : 'العربية' }}</a></div>
        @endif

        <div class="card">
            <span class="logo mobile-logo"><img src="{{ asset('assets/images/irondesk-logo.svg') }}" width="40" height="40" alt=""><b style="color: var(--ink)">Iron<span>Desk</span></b></span>
            <h2>{{ $t('أهلاً بعودتك', 'Welcome back') }}</h2>
            <p class="sub">{{ $t('سجّل الدخول لمتابعة إدارة صالتك.', 'Sign in to continue to your gym workspace.') }}</p>

            @if ($errors->any() && ! $errors->has('email') && ! $errors->has('password'))
                <div class="alert"><i class="ri-error-warning-line"></i>{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" onsubmit="this.querySelector('.btn').disabled = true">
                @csrf
                <div class="field-wrap">
                    <label for="email">{{ $t('البريد الإلكتروني', 'Email') }}</label>
                    <div class="field">
                        <i class="ri-mail-line"></i>
                        <input id="email" name="email" type="email" class="input @error('email') is-invalid @enderror" value="{{ old('email') }}"
                               placeholder="name@gym.com" required autocomplete="email" autofocus dir="ltr">
                    </div>
                    @error('email')<div class="err" style="margin-top:-.7rem;margin-bottom:1rem"><i class="ri-error-warning-line"></i>{{ $message }}</div>@enderror
                </div>

                <label for="password">{{ $t('كلمة المرور', 'Password') }}</label>
                <div class="field">
                    <i class="ri-lock-2-line"></i>
                    <input id="password" name="password" type="password" class="input @error('password') is-invalid @enderror"
                           placeholder="••••••••" required autocomplete="current-password" dir="ltr">
                    <button type="button" class="toggle" aria-label="{{ $t('إظهار كلمة المرور', 'Show password') }}"
                            onclick="var i=document.getElementById('password');i.type=i.type==='password'?'text':'password';this.firstElementChild.className=i.type==='password'?'ri-eye-line':'ri-eye-off-line'">
                        <i class="ri-eye-line"></i>
                    </button>
                </div>
                @error('password')<div class="err" style="margin-top:-.7rem;margin-bottom:1rem"><i class="ri-error-warning-line"></i>{{ $message }}</div>@enderror

                <div class="row">
                    <label><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>{{ $t('تذكرني', 'Remember me') }}</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">{{ $t('نسيت كلمة المرور؟', 'Forgot password?') }}</a>
                    @endif
                </div>

                <button type="submit" class="btn"><i class="ri-login-box-line"></i>{{ $t('تسجيل الدخول', 'Sign in') }}</button>
            </form>

            <div class="foot"><i class="ri-shield-check-line"></i> {{ $t('الحسابات يتم إنشاؤها بواسطة مدير الصالة', 'Accounts are created by your gym administrator') }}</div>
        </div>
    </main>
</body>
</html>
