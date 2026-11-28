<!DOCTYPE html>
@php
    $locale = session('locale', app()->getLocale());
    $isRtl = $locale === 'ar';
@endphp
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isRtl ? 'نظام إدارة المعهد التدريبي' : 'Training Institute Management System' }}</title>
    @if($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <style>
        :root {
            --bg-page: #f4f6f9;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-soft: rgba(15, 23, 42, 0.08);
            --topbar-bg: rgba(255, 255, 255, 0.88);
            --shadow-card: 0 10px 28px rgba(15, 23, 42, 0.07);
        }

        html[data-theme="dark"] {
            --bg-page: #0f172a;
            --bg-card: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-soft: rgba(255, 255, 255, 0.1);
            --topbar-bg: rgba(30, 41, 59, 0.9);
            --shadow-card: 0 12px 32px rgba(0, 0, 0, 0.35);
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-main);
            transition: background-color 0.3s ease, color 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-toolbar {
            background: var(--topbar-bg);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-soft);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .portal-card {
            background-color: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            box-shadow: var(--shadow-card);
            transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.3s ease;
            overflow: hidden;
        }

        .portal-card:hover {
            transform: translateY(-6px);
        }

        .portal-card .text-muted {
            color: var(--text-muted) !important;
        }

        .top-accent-student { height: 5px; background: #198754; }
        .top-accent-teacher { height: 5px; background: #0d6efd; }
        .top-accent-admin   { height: 5px; background: #dc3545; }

        .portal-icon {
            font-size: 2.6rem;
            line-height: 1;
            display: inline-block;
            transition: transform 0.25s ease;
        }

        .portal-card:hover .portal-icon {
            transform: scale(1.12);
        }

        .theme-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 6px 14px;
            font-weight: 700;
            font-size: 0.88rem;
            border: 1px solid var(--border-soft);
            background-color: var(--bg-card);
            color: var(--text-main);
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .theme-btn:hover {
            transform: translateY(-1px);
        }

        .theme-emoji {
            display: inline-block;
            font-size: 1.15rem;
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

<header class="top-toolbar py-2 px-3 sticky-top">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold">
                🏛️ {{ $isRtl ? 'نظام إدارة المعهد التدريبي' : 'Training Institute System' }}
            </span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" id="themeToggleBtn" class="theme-btn" onclick="toggleTheme()">
                <span id="themeEmoji" class="theme-emoji">🌙</span>
                <span id="themeLabel">{{ $isRtl ? 'وضع ليلي' : 'Dark Mode' }}</span>
            </button>

            <div class="btn-group btn-group-sm" role="group" aria-label="Language switcher">
                <a href="{{ route('lang.switch', 'ar') }}"
                   class="btn {{ $locale === 'ar' ? 'btn-dark' : 'btn-outline-secondary' }} fw-bold">
                    عربي
                </a>
                <a href="{{ route('lang.switch', 'en') }}"
                   class="btn {{ $locale === 'en' ? 'btn-dark' : 'btn-outline-secondary' }} fw-bold">
                    EN
                </a>
            </div>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary fw-bold">
                    {{ $isRtl ? 'لوحة التحكم' : 'Dashboard' }}
                </a>
            @endauth
        </div>
    </div>
</header>

<main class="container my-auto py-5">
    @if(session('error'))
        <div class="alert alert-danger fw-bold rounded-3 shadow-sm mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success fw-bold rounded-3 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="text-center mb-5">
        <h1 class="fw-bold mb-2">
            🏛️ {{ $isRtl ? 'نظام إدارة المعهد التدريبي' : 'Training Institute Management System' }}
        </h1>
        <p class="text-muted fs-6 mb-0">
            {{ $isRtl ? 'يرجى اختيار بوابة الدخول المناسبة لصلاحياتك' : 'Please select the portal that matches your role' }}
        </p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="portal-card h-100 d-flex flex-column">
                <div class="top-accent-student"></div>
                <div class="card-body p-4 text-center d-flex flex-column">
                    <div class="mb-3">
                        <span class="portal-icon">🎓</span>
                    </div>
                    <h4 class="fw-bold mb-2">
                        {{ $isRtl ? 'بوابة الطلاب (طالب)' : 'Student Portal (Student)' }}
                    </h4>
                    <p class="text-muted small mb-4">
                        {{ $isRtl
                            ? 'استعراض الكورسات المتاحة، تحميل المناهج، والتسجيل في الدورات.'
                            : 'Browse available courses, view syllabi, and enroll in training sessions.' }}
                    </p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('portal.login', 'student') }}" class="btn btn-success fw-bold">
                            🔐 {{ $isRtl ? 'تسجيل دخول طالب' : 'Student Login' }}
                        </a>
                        <a href="{{ route('portal.register', 'student') }}" class="btn btn-outline-success fw-bold">
                            ✨ {{ $isRtl ? 'تسجيل طالب جديد' : 'New Student Register' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="portal-card h-100 d-flex flex-column">
                <div class="top-accent-teacher"></div>
                <div class="card-body p-4 text-center d-flex flex-column">
                    <div class="mb-3">
                        <span class="portal-icon">👨‍🏫</span>
                    </div>
                    <h4 class="fw-bold mb-2">
                        {{ $isRtl ? 'الهيئة التدريسية (أستاذ)' : 'Faculty Portal (Teacher)' }}
                    </h4>
                    <p class="text-muted small mb-4">
                        {{ $isRtl
                            ? 'إضافة مناهج جديدة، رفع الكتب الدراسية، وإدارة المحتوى التعليمي.'
                            : 'Add new curricula, upload course books (PDF), and manage learning content.' }}
                    </p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('portal.login', 'teacher') }}" class="btn btn-primary fw-bold">
                            🔐 {{ $isRtl ? 'تسجيل دخول أستاذ' : 'Teacher Login' }}
                        </a>
                        <a href="{{ route('portal.register', 'teacher') }}" class="btn btn-outline-primary fw-bold">
                            ✨ {{ $isRtl ? 'إنشاء حساب أستاذ جديد' : 'New Teacher Register' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="portal-card h-100 d-flex flex-column">
                <div class="top-accent-admin"></div>
                <div class="card-body p-4 text-center d-flex flex-column">
                    <div class="mb-3">
                        <span class="portal-icon">👑</span>
                    </div>
                    <h4 class="fw-bold mb-2">
                        {{ $isRtl ? 'الإدارة (Admin)' : 'Administration (Admin)' }}
                    </h4>
                    <p class="text-muted small mb-4">
                        {{ $isRtl
                            ? 'صلاحيات كاملة لإدارة النظام، الكورسات، الأساتذة، الطلاب، والتقارير.'
                            : 'Full access to manage the system, courses, instructors, students, and enrollments.' }}
                    </p>
                    <div class="mt-auto d-grid">
                        <a href="{{ route('portal.login', 'admin') }}" class="btn btn-danger fw-bold">
                            👑 {{ $isRtl ? 'دخول مسؤول النظام' : 'Admin Login' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const isRtl = @json($isRtl);

    function syncThemeUI(theme) {
        const emojiEl = document.getElementById('themeEmoji');
        const labelEl = document.getElementById('themeLabel');
        if (theme === 'dark') {
            emojiEl.textContent = '☀️';
            labelEl.textContent = isRtl ? 'وضع نهاري' : 'Light Mode';
        } else {
            emojiEl.textContent = '🌙';
            labelEl.textContent = isRtl ? 'وضع ليلي' : 'Dark Mode';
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

    syncThemeUI(document.documentElement.getAttribute('data-theme') || 'light');
</script>
</body>
</html>