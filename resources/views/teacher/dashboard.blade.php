<!DOCTYPE html>
@php
    $locale = session('locale', app()->getLocale());
    $isRtl = $locale === 'ar';
    $courses = $courses ?? collect();
@endphp
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isRtl ? 'لوحة الهيئة التدريسية 👨‍🏫' : 'Faculty Dashboard 👨‍🏫' }}</title>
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
            --border-soft: rgba(15, 23, 42, 0.1);
            --table-hover: rgba(13, 110, 253, 0.04);
        }

        html[data-theme="dark"] {
            --bg-page: #0f172a;
            --bg-card: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-soft: rgba(255, 255, 255, 0.12);
            --table-hover: rgba(255, 255, 255, 0.04);
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-main);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .card, .table {
            background-color: var(--bg-card);
            color: var(--text-main);
            border-color: var(--border-soft);
        }

        .table > :not(caption) > * > * {
            background-color: transparent;
            color: var(--text-main);
            border-bottom-color: var(--border-soft);
        }

        .table tbody tr:hover > * {
            background-color: var(--table-hover);
        }

        html[data-theme="dark"] .form-control {
            background-color: #0f172a;
            color: #f1f5f9;
            border-color: rgba(255, 255, 255, 0.16);
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .theme-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 4px 12px;
            font-weight: 700;
            font-size: 0.82rem;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            cursor: pointer;
        }

        .theme-emoji {
            display: inline-block;
            transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .theme-pill.is-animating .theme-emoji {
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

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('teacher.dashboard') }}">
            👨‍🏫 {{ $isRtl ? 'لوحة الهيئة التدريسية' : 'Faculty Dashboard' }}
        </a>
        <div class="d-flex flex-wrap align-items-center text-white gap-2">
            <span class="me-1">
                {{ $isRtl ? 'أهلاً أستاذ:' : 'Welcome Prof.:' }} <strong>{{ Auth::user()->name }}</strong>
            </span>

            <button type="button" id="themeToggleBtn" class="theme-pill" onclick="toggleTheme()">
                <span id="themeEmoji" class="theme-emoji">🌙</span>
                <span id="themeLabel">{{ $isRtl ? 'ليلي' : 'Dark' }}</span>
            </button>

            <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('lang.switch', 'ar') }}"
                   class="btn {{ $locale === 'ar' ? 'btn-light text-primary' : 'btn-outline-light' }} fw-bold">
                    عربي
                </a>
                <a href="{{ route('lang.switch', 'en') }}"
                   class="btn {{ $locale === 'en' ? 'btn-light text-primary' : 'btn-outline-light' }} fw-bold">
                    EN
                </a>
            </div>

            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light fw-bold">
                🏛️ {{ $isRtl ? 'الصفحة الرئيسية' : 'Home' }}
            </a>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-light text-primary fw-bold">
                    {{ $isRtl ? 'تسجيل الخروج' : 'Logout' }}
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    @if(session('error'))
        <div class="alert alert-danger fw-bold rounded-3 shadow-sm">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success fw-bold rounded-3 shadow-sm">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3 shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        ➕ {{ $isRtl ? 'إضافة منهج وكتاب جديد' : 'Add New Curriculum & Book' }}
                    </h5>

                    <form action="{{ route('teacher.courses.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                {{ $isRtl ? 'اسم المنهج / الكورس' : 'Course / Curriculum Name' }}
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                {{ $isRtl ? 'وصف المنهج' : 'Description' }}
                            </label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                {{ $isRtl ? 'عدد الساعات' : 'Hours' }}
                            </label>
                            <input type="number" name="hours" value="{{ old('hours', 30) }}" min="1" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                📕 {{ $isRtl ? 'رفع ملف الكتاب / المنهج (PDF)' : 'Upload Book / Syllabus (PDF)' }}
                            </label>
                            <input type="file" name="syllabus" accept="application/pdf" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                            💾 {{ $isRtl ? 'حفظ ونشر المنهج' : 'Save & Publish' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        📚 {{ $isRtl ? 'المناهج والكتب المضافة في المعهد' : 'Added Curricula & Books' }}
                    </h5>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>{{ $isRtl ? 'اسم المنهج' : 'Course Name' }}</th>
                                    <th>{{ $isRtl ? 'الساعات' : 'Hours' }}</th>
                                    <th>{{ $isRtl ? 'الكتاب (PDF)' : 'Syllabus (PDF)' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                    <tr>
                                        <td class="fw-bold">{{ $course->name }}</td>
                                        <td>{{ $course->hours }} {{ $isRtl ? 'ساعة' : 'hrs' }}</td>
                                        <td>
                                            @if($course->syllabus_path)
                                                <a href="{{ asset('storage/' . $course->syllabus_path) }}" target="_blank"
                                                   class="btn btn-sm btn-outline-primary fw-bold">
                                                    📖 {{ $isRtl ? 'تحميل الكتاب' : 'View / Download' }}
                                                </a>
                                            @else
                                                <span class="text-muted small">
                                                    {{ $isRtl ? 'لا يوجد ملف' : 'No file' }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            {{ $isRtl ? 'لا توجد مناهج مضافة بعد.' : 'No courses added yet.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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

    syncThemeUI(document.documentElement.getAttribute('data-theme') || 'light');
</script>
</body>
</html>