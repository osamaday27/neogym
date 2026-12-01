@extends('layouts.master2')
@section('title')
IronDesk - Login
@stop

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@300;400;500;600;700&family=Orbitron:wght@400;500;700;900&display=swap');
    
    .irondesk-wrapper {
        min-height: 100vh;
        background: linear-gradient(135deg, #1a1a2e 0%, #2B2D42 50%, #3a2a2a 100%);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .particles-bg {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }
    
    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: radial-gradient(circle, rgba(255, 107, 53, 0.8), transparent);
        border-radius: 50%;
        animation: floatParticle 8s infinite ease-in-out;
    }
    
    @keyframes floatParticle {
        0%, 100% { transform: translateY(0) translateX(0); opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { transform: translateY(-100vh) translateX(50px); opacity: 0; }
    }
    
    .energy-ring {
        position: absolute;
        border: 2px solid rgba(255, 107, 53, 0.3);
        border-radius: 50%;
        animation: pulseRing 4s infinite ease-in-out;
    }
    
    .ring-1 {
        width: 500px;
        height: 500px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    
    .ring-2 {
        width: 700px;
        height: 700px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation-delay: 1s;
    }
    
    .ring-3 {
        width: 900px;
        height: 900px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation-delay: 2s;
    }
    
    @keyframes pulseRing {
        0%, 100% { transform: translate(-50%, -50%) scale(0.8); opacity: 0; }
        50% { transform: translate(-50%, -50%) scale(1.2); opacity: 0.5; }
    }
    
    .dumbbell-decoration {
        position: absolute;
        width: 200px;
        height: 200px;
        opacity: 0.15;
        filter: drop-shadow(0 0 20px rgba(255, 107, 53, 0.6));
        animation: floatSide 6s infinite ease-in-out;
    }
    
    .dumbbell-left {
        left: 5%;
        top: 30%;
    }
    
    .dumbbell-right {
        right: 5%;
        top: 60%;
        animation-delay: 3s;
    }
    
    @keyframes floatSide {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-30px); }
    }
    
    .irondesk-content {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 1200px;
        padding: 20px;
    }
    
    .logo-bg {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        opacity: 0.8;
        width: 100%;
        max-width: 1200px;
        z-index: 1;
        pointer-events: none;
        filter: blur(0px);
    }
    
    .logo-container {
        text-align: center;
        margin-bottom: 40px;
        animation: logoGlow 3s infinite ease-in-out;
        position: relative;
        z-index: 10;
    }
    
    @keyframes logoGlow {
        0%, 100% { filter: drop-shadow(0 0 15px rgba(255, 107, 53, 0.6)); }
        50% { filter: drop-shadow(0 0 30px rgba(255, 107, 53, 0.9)); }
    }
    
    .logo-text {
        font-family: 'Orbitron', sans-serif;
        font-size: 64px;
        font-weight: 900;
        background: linear-gradient(135deg, #FF6B35 0%, #E63946 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-transform: uppercase;
        letter-spacing: 4px;
    }
    
    .logo-subtitle {
        font-family: 'Rajdhani', sans-serif;
        font-size: 14px;
        color: #06D6A0;
        letter-spacing: 3px;
        margin-top: 5px;
        text-transform: uppercase;
    }
    
    .irondesk-card {
        background: rgba(43, 45, 66, 0.85);
        backdrop-filter: blur(30px);
        border-radius: 24px;
        border: 1px solid rgba(255, 107, 53, 0.4);
        padding: 50px 40px;
        max-width: 440px;
        margin: 0 auto;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.15);
        animation: cardEntry 0.8s ease-out;
        position: relative;
        z-index: 20;
    }
    
    @keyframes cardEntry {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .welcome-title {
        font-family: 'Rajdhani', sans-serif;
        font-size: 32px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 10px;
        text-align: center;
    }
    
    .welcome-subtitle {
        color: rgba(255, 255, 255, 0.6);
        text-align: center;
        margin-bottom: 35px;
        font-size: 14px;
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .irondesk-label {
        display: block;
        font-family: 'Rajdhani', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .irondesk-input {
        width: 100%;
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 107, 53, 0.3);
        border-radius: 12px;
        color: #fff;
        font-size: 15px;
        transition: all 0.3s ease;
        outline: none;
    }
    
    .irondesk-input:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: #FF6B35;
        box-shadow: 0 0 20px rgba(255, 107, 53, 0.3);
    }
    
    .irondesk-input::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }
    
    .remember-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .checkbox-wrapper input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #FF6B35;
    }
    
    .checkbox-wrapper label {
        color: rgba(255, 255, 255, 0.7);
        font-size: 14px;
        cursor: pointer;
        margin: 0;
    }
    
    .forgot-link {
        color: #06D6A0;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .forgot-link:hover {
        color: #08ffb8;
        text-shadow: 0 0 10px rgba(6, 214, 160, 0.6);
    }
    
    .irondesk-btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #FF6B35 0%, #E63946 100%);
        border: none;
        border-radius: 12px;
        color: #fff;
        font-family: 'Rajdhani', sans-serif;
        font-size: 18px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 107, 53, 0.4);
    }
    
    .irondesk-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(255, 107, 53, 0.6);
        color: #fff;
    }
    
    .irondesk-btn:active {
        transform: translateY(0);
    }
    
    .signup-text {
        text-align: center;
        margin-top: 25px;
        color: rgba(255, 255, 255, 0.6);
        font-size: 14px;
    }
    
    .signup-link {
        color: #06D6A0;
        text-decoration: none;
        font-weight: 600;
        margin-left: 5px;
        transition: all 0.3s ease;
    }
    
    .signup-link:hover {
        color: #08ffb8;
        text-shadow: 0 0 10px rgba(6, 214, 160, 0.6);
    }
    
    .irondesk-footer {
        position: absolute;
        bottom: 20px;
        width: 100%;
        text-align: center;
        color: rgba(255, 255, 255, 0.4);
        font-size: 12px;
        z-index: 10;
    }
    
    .invalid-feedback {
        color: #E63946;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }
    
    .is-invalid {
        border-color: #E63946 !important;
        box-shadow: 0 0 15px rgba(230, 57, 70, 0.3) !important;
    }
    
    @media (max-width: 768px) {
        .logo-text {
            font-size: 48px;
        }
        
        .irondesk-card {
            padding: 40px 30px;
        }
        
        .dumbbell-decoration {
            display: none;
        }
        
        .logo-bg {
            width: 100%;
            opacity: 0.35;
        }
    }
</style>

<div class="irondesk-wrapper">
    <!-- Animated Background -->
    <div class="particles-bg" id="particlesBg"></div>
    
    <!-- Energy Rings -->
    <div class="energy-ring ring-1"></div>
    <div class="energy-ring ring-2"></div>
    <div class="energy-ring ring-3"></div>
    
    <!-- Dumbbell Decorations -->
    <svg class="dumbbell-decoration dumbbell-left" viewBox="0 0 200 200">
        <defs>
            <linearGradient id="gradLeft" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:#FF6B35;stop-opacity:1" />
                <stop offset="100%" style="stop-color:#E63946;stop-opacity:1" />
            </linearGradient>
        </defs>
        <rect x="40" y="85" width="15" height="30" fill="url(#gradLeft)" rx="3"/>
        <rect x="145" y="85" width="15" height="30" fill="url(#gradLeft)" rx="3"/>
        <rect x="55" y="95" width="90" height="10" fill="url(#gradLeft)" rx="2"/>
        <circle cx="47.5" cy="100" r="20" fill="url(#gradLeft)"/>
        <circle cx="152.5" cy="100" r="20" fill="url(#gradLeft)"/>
    </svg>
    
    <svg class="dumbbell-decoration dumbbell-right" viewBox="0 0 200 200">
        <defs>
            <linearGradient id="gradRight" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:#E63946;stop-opacity:1" />
                <stop offset="100%" style="stop-color:#FF6B35;stop-opacity:1" />
            </linearGradient>
        </defs>
        <rect x="40" y="85" width="15" height="30" fill="url(#gradRight)" rx="3"/>
        <rect x="145" y="85" width="15" height="30" fill="url(#gradRight)" rx="3"/>
        <rect x="55" y="95" width="90" height="10" fill="url(#gradRight)" rx="2"/>
        <circle cx="47.5" cy="100" r="20" fill="url(#gradRight)"/>
        <circle cx="152.5" cy="100" r="20" fill="url(#gradRight)"/>
    </svg>
    
    <!-- Logo Background (Watermark) -->
    <svg class="logo-bg" viewBox="0 0 800 400" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="bgNeoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:#FF6B35;stop-opacity:1" />
                <stop offset="50%" style="stop-color:#FF4433;stop-opacity:1" />
                <stop offset="100%" style="stop-color:#E63946;stop-opacity:1" />
            </linearGradient>
            
            <linearGradient id="bgDarkGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:#2B2D42;stop-opacity:1" />
                <stop offset="100%" style="stop-color:#1A1B26;stop-opacity:1" />
            </linearGradient>
            
            <linearGradient id="bgAccentGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:#06D6A0;stop-opacity:1" />
                <stop offset="100%" style="stop-color:#04AA7A;stop-opacity:1" />
            </linearGradient>
        </defs>
        
        <circle cx="200" cy="200" r="85" fill="none" stroke="#FF6B35" stroke-width="2" opacity="0.15"/>
        <circle cx="200" cy="200" r="95" fill="none" stroke="#06D6A0" stroke-width="1" opacity="0.1"/>
        
        <rect x="110" y="170" width="35" height="60" rx="8" fill="url(#bgDarkGradient)"/>
        <rect x="118" y="178" width="19" height="44" rx="4" fill="url(#bgNeoGradient)" opacity="0.9"/>
        
        <rect x="255" y="170" width="35" height="60" rx="8" fill="url(#bgDarkGradient)"/>
        <rect x="263" y="178" width="19" height="44" rx="4" fill="url(#bgNeoGradient)" opacity="0.9"/>
        
        <rect x="145" y="193" width="110" height="14" rx="7" fill="url(#bgDarkGradient)"/>
        
        <line x1="160" y1="200" x2="170" y2="200" stroke="#06D6A0" stroke-width="2.5" opacity="0.9"/>
        <circle cx="173" cy="200" r="2.5" fill="#06D6A0"/>
        <line x1="176" y1="200" x2="186" y2="200" stroke="#06D6A0" stroke-width="2.5" opacity="0.9"/>
        
        <line x1="214" y1="200" x2="224" y2="200" stroke="#06D6A0" stroke-width="2.5" opacity="0.9"/>
        <circle cx="227" cy="200" r="2.5" fill="#06D6A0"/>
        <line x1="230" y1="200" x2="240" y2="200" stroke="#06D6A0" stroke-width="2.5" opacity="0.9"/>
        
        <circle cx="200" cy="165" r="4" fill="#06D6A0" opacity="0.8"/>
        <circle cx="200" cy="235" r="4" fill="#06D6A0" opacity="0.8"/>
        
        <text x="340" y="185" font-family="'Rajdhani', 'Arial Black', sans-serif" font-size="76" font-weight="900" fill="url(#bgDarkGradient)">Neo</text>
        <text x="490" y="185" font-family="'Rajdhani', 'Arial Black', sans-serif" font-size="76" font-weight="900" fill="url(#bgNeoGradient)">Gym</text>
        
        <line x1="340" y1="200" x2="640" y2="200" stroke="url(#bgAccentGradient)" stroke-width="4" opacity="0.6"/>
        
        <text x="340" y="230" font-family="'Segoe UI', 'Arial', sans-serif" font-size="18" font-weight="600" fill="#fff" letter-spacing="2">NEXT GENERATION</text>
        <text x="340" y="255" font-family="'Segoe UI', 'Arial', sans-serif" font-size="18" font-weight="400" fill="#FF6B35" letter-spacing="2">GYM MANAGEMENT</text>
        
        <circle cx="625" cy="175" r="4" fill="#06D6A0"/>
        <circle cx="637" cy="175" r="4" fill="#FF6B35"/>
        <circle cx="649" cy="175" r="4" fill="#E63946"/>
        
        <rect x="340" y="270" width="35" height="8" rx="4" fill="#2B2D42" opacity="0.3"/>
        <rect x="340" y="270" width="28" height="8" rx="4" fill="url(#bgAccentGradient)"/>
    </svg>
    
    <!-- Main Content -->
    <div class="irondesk-content">
        <!-- Logo Text -->
        <div class="logo-container">
            <div class="logo-text">IRONDESK</div>
            <div class="logo-subtitle">Power • Performance • Precision</div>
        </div>
        
        <!-- Login Card -->
        <div class="irondesk-card">
            <h2 class="welcome-title">Welcome Back</h2>
            <p class="welcome-subtitle">Sign in to continue your fitness journey</p>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label class="irondesk-label">Email or Username</label>
                    <input id="email" name="email" type="text" placeholder="Enter your email or username" 
                           class="irondesk-input @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="irondesk-label">Password</label>
                    <input id="password" type="password" placeholder="Enter your password" 
                           class="irondesk-input @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="current-password">
                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                
                <div class="remember-row">
                    <div class="checkbox-wrapper">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                </div>
                
                <button type="submit" class="irondesk-btn">Sign In</button>
                
                @if (Route::has('register'))
                
                <div class="signup-text">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="signup-link">Create an account</a>
                </div>
                
                @endif
            </form>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="irondesk-footer">
        &copy; <span id="currentYear"></span> IronDesk. All rights reserved.
    </div>
</div>

<script>
    // Generate particles
    const particlesBg = document.getElementById('particlesBg');
    for (let i = 0; i < 50; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.animationDelay = Math.random() * 8 + 's';
        particle.style.animationDuration = (Math.random() * 4 + 6) + 's';
        particlesBg.appendChild(particle);
    }
    
    // Set current year
    document.getElementById('currentYear').textContent = new Date().getFullYear();
</script>

@endsection