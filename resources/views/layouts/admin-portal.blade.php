<!DOCTYPE html>
@php
    $locale = session('locale', app()->getLocale());
    $isAr = $locale === 'ar';
@endphp
<html lang="{{ $locale }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $isAr ? 'لوحة الإدارة' : 'Admin Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script>
        (function () {
            const savedTheme = localStorage.getItem('app_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    <style>
        :root[data-theme="dark"] {
            --bg-main: #0b1320;
            --bg-card: #121c2d;
            --bg-table-head: #18253b;
            --bg-row-alt: #162236;
            --border-color: #24344d;
            --text-main: #e6edf7;
            --text-muted: #94a3b8;
            --nav-bg: #0f172a;
        }
        :root[data-theme="light"] {
            --bg-main: #f1f5f9;
            --bg-card: #ffffff;
            --bg-table-head: #e2e8f0;
            --bg-row-alt: #f8fafc;
            --border-color: #cbd5e1;
            --text-main: #0f172a;
            --text-muted: #475569;
            --nav-bg: #1e293b;
        }
        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            min-height: 100vh;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .portal-nav {
            background-color: var(--nav-bg);
            border-bottom: 1px solid var(--border-color);
        }
        .portal-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
        }
        .portal-table {
            color: var(--text-main);
            border-color: var(--border-color);
            margin-bottom: 0;
        }
        .portal-table thead th {
            background-color: var(--bg-table-head);
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
        }
        .portal-table tbody tr:nth-child(even) td {
            background-color: var(--bg-row-alt);
        }
        .portal-table tbody td {
            background-color: var(--bg-card);
            color: var(--text-main);
            border-color: var(--border-color);
            vertical-align: middle;
        }
        .muted-text {
            color: var(--text-muted);
        }
    </style>
</head>
<body>
<nav class="portal-nav py-3 px-4 mb-4">
    <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="fw-bold text-white fs-5">
                <i class="fa-solid fa-crown text-warning me-1"></i>
                {{ $isAr ? 'لوحة الإدارة الشاملة' : 'Admin Control Hub' }}
            </span>
            <span class="badge bg-danger bg-opacity-25 text-danger border border-danger">
                {{ $isAr ? 'المدير:' : 'Admin:' }} {{ auth()->user()->name ?? 'Admin' }}
            </span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" id="themeToggleBtn" class="btn btn-sm btn-outline-warning">
                <i class="fa-solid fa-sun" id="themeIcon"></i>
                <span id="themeLabel">{{ $isAr ? 'نهاري' : 'Light' }}</span>
            </button>

            <a href="{{ route('lang.switch', $isAr ? 'en' : 'ar') }}" class="btn btn-sm btn-outline-light">
                {{ $isAr ? 'EN' : 'عربي' }}
            </a>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-secondary">
                <i class="fa-solid fa-gauge-high"></i>
                {{ $isAr ? 'الرئيسية' : 'Dashboard' }}
            </a>

            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    {{ $isAr ? 'تسجيل الخروج' : 'Logout' }}
                </button>
            </form>
        </div>
    </div>
</nav>

<main class="container-fluid px-4 pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const btn = document.getElementById('themeToggleBtn');
        const icon = document.getElementById('themeIcon');
        const label = document.getElementById('themeLabel');
        const isAr = {{ $isAr ? 'true' : 'false' }};

        function applyUI(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('app_theme', theme);
            if (theme === 'light') {
                icon.className = 'fa-solid fa-moon';
                label.textContent = isAr ? 'ليلي' : 'Dark';
            } else {
                icon.className = 'fa-solid fa-sun';
                label.textContent = isAr ? 'نهاري' : 'Light';
            }
        }

        applyUI(localStorage.getItem('app_theme') || 'dark');

        btn.addEventListener('click', function () {
            const current = document.documentElement.getAttribute('data-theme') || 'dark';
            applyUI(current === 'dark' ? 'light' : 'dark');
        });
    })();
</script>
</body>
</html>