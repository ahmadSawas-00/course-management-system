<!DOCTYPE html>
@php
    $locale = session('locale', app()->getLocale());
    $isRtl = $locale === 'ar';

    $currentRole = old('role', $role ?? request('role', 'student'));
    if (!in_array($currentRole, ['teacher', 'student'], true)) {
        $currentRole = 'student';
    }
    $isTeacher = ($currentRole === 'teacher');
@endphp
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        {{ $isRtl
            ? ($isTeacher ? 'تسجيل حساب أستاذ جديد | المعهد التدريبي' : 'تسجيل حساب طالب جديد | المعهد التدريبي')
            : ($isTeacher ? 'Teacher Registration | Training Institute' : 'Student Registration | Training Institute') }}
    </title>
    @if($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-start: #f0f4f8;
            --bg-end: #d9e2ec;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-soft: rgba(15, 23, 42, 0.09);
            --input-bg: #ffffff;
            --addon-bg: #f8fafc;
        }

        html[data-theme="dark"] {
            --bg-start: #0b1120;
            --bg-end: #111827;
            --card-bg: #1e293b;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-soft: rgba(255, 255, 255, 0.12);
            --input-bg: #0f172a;
            --addon-bg: #162033;
        }

        body {
            background: linear-gradient(135deg, var(--bg-start) 0%, var(--bg-end) 100%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background 0.35s ease, color 0.3s ease;
        }

        .top-bar {
            padding: 12px 20px;
        }

        .register-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 12px 32px;
        }

        .register-card {
            border: 1px solid var(--border-soft);
            border-radius: 22px;
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.14);
            overflow: hidden;
            max-width: 490px;
            width: 100%;
            background-color: var(--card-bg);
            color: var(--text-main);
            animation: cardPop 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        @keyframes cardPop {
            from { opacity: 0; transform: translateY(16px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .role-header {
            padding: 28px 20px;
            color: #ffffff;
            text-align: center;
        }

        .teacher-theme { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
        .student-theme { background: linear-gradient(135deg, #198754 0%, #146c43 100%); }

        .hero-emoji {
            font-size: 3.3rem;
            line-height: 1;
            display: inline-block;
            animation: floatIcon 2.6s ease-in-out infinite;
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .card-body {
            background-color: var(--card-bg) !important;
            color: var(--text-main);
        }

        .form-control {
            background-color: var(--input-bg);
            color: var(--text-main);
            border-color: var(--border-soft);
        }

        .form-control:focus {
            background-color: var(--input-bg);
            color: var(--text-main);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.16);
        }

        .input-group-text {
            background-color: var(--addon-bg) !important;
            color: var(--text-muted) !important;
            border-color: var(--border-soft);
        }

        .text-muted, .text-secondary {
            color: var(--text-muted) !important;
        }

        .border-top {
            border-color: var(--border-soft) !important;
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
            background-color: var(--card-bg);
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

<div class="register-wrapper">
    <div class="card register-card mx-auto">

        <!-- ترويسة ديناميكية تتغير حسب الدور -->
        <div class="role-header {{ $isTeacher ? 'teacher-theme' : 'student-theme' }}">
            <div class="hero-emoji mb-2">
                {{ $isTeacher ? '👨‍🏫' : '🎓' }}
            </div>
            <h3 class="fw-bold mb-1">
                {{ $isRtl
                    ? ($isTeacher ? 'تسجيل حساب أستاذ جديد' : 'تسجيل حساب طالب جديد')
                    : ($isTeacher ? 'New Teacher Account' : 'New Student Account') }}
            </h3>
            <p class="mb-0 opacity-75 small">
                {{ $isRtl
                    ? ($isTeacher ? 'انضم للهيئة التدريسية وابدأ برفع المناهج والكتب' : 'أنشئ حسابك واستعرض الكورسات المتاحة وسجل فيها')
                    : ($isTeacher ? 'Join the faculty and start uploading curricula and books' : 'Create your account, browse courses, and enroll') }}
            </p>
        </div>

        <div class="card-body p-4 p-md-5">

            <!-- عرض رسائل الأخطاء بوضوح في حال وجود مشكلة بالبيانات -->
            @if ($errors->any())
                <div class="alert alert-danger rounded-3 small">
                    <ul class="mb-0 {{ $isRtl ? 'pe-3' : 'ps-3' }}">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- حقل الدور المخفي الأساسي -->
                <input type="hidden" name="role" value="{{ $currentRole }}">

                <!-- الاسم الكامل -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">
                        {{ $isRtl ? 'الاسم الكامل' : 'Full Name' }}
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                                class="form-control form-control-lg fs-6"
                                placeholder="{{ $isRtl ? 'مثال: علي سواس' : 'e.g. Ali Sawas' }}"
                                required autofocus>
                    </div>
                </div>

                <!-- البريد الإلكتروني -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        {{ $isRtl ? 'البريد الإلكتروني' : 'Email Address' }}
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="form-control form-control-lg fs-6"
                                placeholder="name@example.com" required>
                    </div>
                </div>

                <!-- كلمة المرور مع زر الإظهار -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">
                        {{ $isRtl ? 'كلمة المرور (8 أحرف على الأقل)' : 'Password (min. 8 characters)' }}
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password"
                                class="form-control form-control-lg fs-6"
                                placeholder="••••••••" required minlength="8">
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- تأكيد كلمة المرور -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">
                        {{ $isRtl ? 'تأكيد كلمة المرور' : 'Confirm Password' }}
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control form-control-lg fs-6"
                                placeholder="••••••••" required minlength="8">
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- زر التسجيل -->
                <button type="submit" class="btn {{ $isTeacher ? 'btn-primary' : 'btn-success' }} btn-lg w-100 fw-bold shadow-sm mb-3">
                    {{ $isRtl
                        ? ($isTeacher ? '👨‍🏫 إنشاء حساب الأستاذ' : '🎓 إنشاء حساب الطالب')
                        : ($isTeacher ? '👨‍🏫 Create Teacher Account' : '🎓 Create Student Account') }}
                </button>

                <!-- روابط إضافية -->
                <div class="text-center mt-3 pt-3 border-top">
                    <p class="text-muted small mb-2">
                        {{ $isRtl ? 'لديك حساب بالفعل؟' : 'Already have an account?' }}
                        <a href="{{ route('portal.login', $currentRole) }}"
                            class="fw-bold text-decoration-none {{ $isTeacher ? 'text-primary' : 'text-success' }}">
                            {{ $isRtl ? 'تسجيل الدخول' : 'Sign In' }}
                        </a>
                    </p>
                    <a href="{{ route('home') }}" class="text-secondary small text-decoration-none">
                        <i class="fas {{ $isRtl ? 'fa-arrow-right ms-1' : 'fa-arrow-left me-1' }}"></i>
                        {{ $isRtl ? 'العودة لاختيار نوع الحساب' : 'Back to account selection' }}
                    </a>
                </div>
            </form>
        </div>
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

    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    syncThemeUI(document.documentElement.getAttribute('data-theme') || 'light');
</script>

</body>
</html>