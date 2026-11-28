<!DOCTYPE html>
@php
    $locale = session('locale', app()->getLocale());
    $isRtl = $locale === 'ar';
    $roleParam = request('role');
    $roleMeta = match($roleParam) {
        'teacher' => [
            'icon'  => '👨‍🏫',
            'badge' => $isRtl ? 'دخول الهيئة التدريسية (أستاذ)' : 'Faculty Portal (Teacher)',
            'color' => '#0d6efd',
        ],
        'admin' => [
            'icon'  => '👑',
            'badge' => $isRtl ? 'دخول مسؤول النظام (Admin)' : 'System Admin Portal',
            'color' => '#dc3545',
        ],
        'student' => [
            'icon'  => '🎓',
            'badge' => $isRtl ? 'دخول بوابة الطلاب (طالب)' : 'Student Portal',
            'color' => '#198754',
        ],
        default => [
            'icon'  => '🏛️',
            'badge' => $isRtl ? 'بوابة الدخول الموحدة' : 'Institute Sign In',
            'color' => '#0f766e',
        ],
    };
@endphp
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isRtl ? 'تسجيل الدخول' : 'Sign In' }}</title>
    @if($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <style>
        :root {
            --bg-1: #eef2ff;
            --bg-2: #e0f2fe;
            --card-bg: rgba(255, 255, 255, 0.92);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-soft: rgba(15, 23, 42, 0.09);
            --accent: {{ $roleMeta['color'] }};
        }

        html[data-theme="dark"] {
            --bg-1: #0b1120;
            --bg-2: #111827;
            --card-bg: rgba(30, 41, 59, 0.92);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-soft: rgba(255, 255, 255, 0.12);
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            color: var(--text-main);
            background: radial-gradient(circle at 15% 20%, var(--bg-2), transparent 45%),
                        radial-gradient(circle at 85% 80%, var(--bg-1), transparent 50%),
                        var(--bg-1);
            transition: background 0.35s ease, color 0.3s ease;
            overflow-x: hidden;
        }

        .glow-orb {
            position: fixed;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            filter: blur(85px);
            opacity: 0.28;
            z-index: 0;
            pointer-events: none;
            animation: floatOrb 8s ease-in-out infinite alternate;
        }

        .orb-1 { background: var(--accent); top: -70px; inset-inline-start: -70px; }
        .orb-2 { background: #0ea5e9; bottom: -80px; inset-inline-end: -70px; animation-delay: 2s; }

        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(24px, -20px) scale(1.08); }
        }

        .top-bar {
            position: relative;
            z-index: 2;
            padding: 12px 20px;
        }

        .auth-wrapper {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 15px;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: var(--card-bg);
            backdrop-filter: blur(14px);
            border: 1px solid var(--border-soft);
            border-radius: 24px;
            box-shadow: 0 22px 50px rgba(15, 23, 42, 0.14);
            padding: 32px 28px;
            animation: cardEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(18px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.85rem;
            background: color-mix(in srgb, var(--accent) 14%, transparent);
            color: var(--accent);
            border: 1px solid color-mix(in srgb, var(--accent) 30%, transparent);
        }

        .hero-emoji {
            font-size: 2.5rem;
            display: inline-block;
            animation: gentleBounce 2.6s ease-in-out infinite;
        }

        @keyframes gentleBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .form-control {
            border-radius: 12px;
            padding: 11px 14px;
            border-color: var(--border-soft);
            background-color: transparent;
            color: var(--text-main);
            transition: all 0.2s ease;
        }

        html[data-theme="dark"] .form-control {
            background-color: rgba(15, 23, 42, 0.65);
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.22rem color-mix(in srgb, var(--accent) 20%, transparent);
        }

        .btn-submit {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #fff;
            border-radius: 12px;
            padding: 11px;
            font-weight: 700;
            transition: transform 0.18s ease, filter 0.2s ease;
        }

        .btn-submit:hover {
            filter: brightness(1.06);
            transform: translateY(-2px);
            color: #fff;
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .theme-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 5px 12px;
            font-weight: 700;
            font-size: 0.82rem;
            border: 1px solid var(--border-soft);
            background: var(--card-bg);
            color: var(--text-main);
            cursor: pointer;
        }

        .theme-emoji {
            display: inline-block;
            transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .theme-btn.is-animating .theme-emoji {
            transform: rotate(360deg) scale(1.35);
        }
    </style>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('institute_theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>
<body>

<div class="glow-orb orb-1"></div>
<div class="glow-orb orb-2"></div>

<div class="top-bar container d-flex justify-content-between align-items-center">
    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary fw-bold rounded-pill px-3">
        🏛️ {{ $isRtl ? 'البوابة الرئيسية' : 'Home Portal' }}
    </a>

    <div class="d-flex align-items-center gap-2">
        <button type="button" id="themeToggleBtn" class="theme-btn" onclick="toggleTheme()">
            <span id="themeEmoji" class="theme-emoji">🌙</span>
            <span id="themeLabel">{{ $isRtl ? 'ليلي' : 'Dark' }}</span>
        </button>

        <div class="btn-group btn-group-sm" role="group">
            <a href="{{ route('lang.switch', 'ar') }}"
               class="btn {{ $locale === 'ar' ? 'btn-dark' : 'btn-outline-secondary' }} fw-bold">
                عربي
            </a>
            <a href="{{ route('lang.switch', 'en') }}"
               class="btn {{ $locale === 'en' ? 'btn-dark' : 'btn-outline-secondary' }} fw-bold">
                EN
            </a>
        </div>
    </div>
</div>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <span class="hero-emoji mb-2">{{ $roleMeta['icon'] }}</span>
            <div>
                <span class="role-pill mb-2">{{ $roleMeta['badge'] }}</span>
            </div>
            <h3 class="fw-bold mt-2 mb-1">
                {{ $isRtl ? 'مرحباً بعودتك' : 'Welcome Back' }}
            </h3>
            <p class="text-muted small mb-0">
                {{ $isRtl ? 'أدخل بيانات حسابك للوصول إلى لوحة التحكم' : 'Sign in to access your dashboard' }}
            </p>
        </div>

        @if(session('status'))
            <div class="alert alert-success small rounded-3">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger small rounded-3">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            @if($roleParam)
                <input type="hidden" name="expected_role" value="{{ $roleParam }}">
            @endif

            <div class="mb-3">
                <label for="email" class="form-label fw-bold small">
                    ✉️ {{ $isRtl ? 'البريد الإلكتروني' : 'Email Address' }}
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control" required autofocus autocomplete="username"
                       placeholder="name@example.com">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-bold small">
                    🔒 {{ $isRtl ? 'كلمة المرور' : 'Password' }}
                </label>
                <div class="input-group">
                    <input id="password" type="password" name="password"
                           class="form-control" required autocomplete="current-password"
                           placeholder="••••••••">
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePass()"
                            title="{{ $isRtl ? 'إظهار/إخفاء كلمة المرور' : 'Show/Hide Password' }}">
                        <span id="eyeEmoji">👁️</span>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 small">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label text-muted" for="remember_me">
                        {{ $isRtl ? 'تذكرني' : 'Remember me' }}
                    </label>
                </div>

                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-decoration-none fw-semibold">
                        {{ $isRtl ? 'نسيت كلمة المرور؟' : 'Forgot password?' }}
                    </a>
                @endif
            </div>

            <button type="submit" class="btn btn-submit w-100">
                🚀 {{ $isRtl ? 'تسجيل الدخول' : 'Sign In' }}
            </button>

            @if(Route::has('register'))
                <div class="text-center mt-4 small text-muted">
                    {{ $isRtl ? 'ليس لديك حساب؟' : "Don't have an account?" }}
                    <a href="{{ route('register', $roleParam ? ['role' => $roleParam] : []) }}"
                       class="fw-bold text-decoration-none">
                        {{ $isRtl ? 'سجّل الآن' : 'Register now' }}
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<script>
    const isRtl = @json($isRtl);

    function syncThemeUI(theme) {
        const emojiEl = document.getElementById('themeEmoji');
        const labelEl = document.getElementById('themeLabel');
        if (theme === 'dark') {
            emojiEl.textContent = '☀️';
            labelEl.textContent = isRtl ? 'نهاري' : 'Light';
        } else {
            emojiEl.textContent = '🌙';
            labelEl.textContent = isRtl ? 'ليلي' : 'Dark';
        }
    }

    function toggleTheme() {
        const htmlEl = document.documentElement;
        const btnEl = document.getElementById('themeToggleBtn');
        const current = htmlEl.getAttribute('data-theme') || 'light';
        const next = current === 'dark' ? 'light' : 'dark';

        htmlEl.setAttribute('data-theme', next);
        localStorage.setItem('institute_theme', next);
        syncThemeUI(next);

        btnEl.classList.remove('is-animating');
        void btnEl.offsetWidth;
        btnEl.classList.add('is-animating');
        setTimeout(() => btnEl.classList.remove('is-animating'), 500);
    }

    function togglePass() {
        const input = document.getElementById('password');
        const eye = document.getElementById('eyeEmoji');
        if (input.type === 'password') {
            input.type = 'text';
            eye.textContent = '🙈';
        } else {
            input.type = 'password';
            eye.textContent = '👁️';
        }
    }

    syncThemeUI(document.documentElement.getAttribute('data-theme') || 'light');
</script>
</body>
</html>