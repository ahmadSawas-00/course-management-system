<!DOCTYPE html>
@php
    $locale = session('locale', app()->getLocale());
    $isRtl = $locale === 'ar';
    $myEnrollments = $myEnrollments ?? [];
    $trainingCourses = $trainingCourses ?? collect();
@endphp
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isRtl ? 'بوابة الطالب 🎓' : 'Student Portal 🎓' }}</title>
    @if($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <style>
        :root {
            --bg-page: #f8f9fa;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-soft: rgba(15, 23, 42, 0.09);
        }

        html[data-theme="dark"] {
            --bg-page: #0f172a;
            --bg-card: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-soft: rgba(255, 255, 255, 0.12);
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-main);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .card {
            background-color: var(--bg-card);
            color: var(--text-main);
            border-color: var(--border-soft);
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .card .text-muted,
        .card .text-secondary {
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

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('student.dashboard') }}">
            🎓 {{ $isRtl ? 'بوابة الطلاب' : 'Student Portal' }}
        </a>
        <div class="d-flex flex-wrap align-items-center text-white gap-2">
            <span class="me-1">
                {{ $isRtl ? 'مرحباً بك:' : 'Welcome:' }} <strong>{{ Auth::user()->name }}</strong>
            </span>

            <button type="button" id="themeToggleBtn" class="theme-pill" onclick="toggleTheme()">
                <span id="themeEmoji" class="theme-emoji">🌙</span>
                <span id="themeLabel">{{ $isRtl ? 'ليلي' : 'Dark' }}</span>
            </button>

            <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('lang.switch', 'ar') }}"
                   class="btn {{ $locale === 'ar' ? 'btn-light text-success' : 'btn-outline-light' }} fw-bold">
                    عربي
                </a>
                <a href="{{ route('lang.switch', 'en') }}"
                   class="btn {{ $locale === 'en' ? 'btn-light text-success' : 'btn-outline-light' }} fw-bold">
                    EN
                </a>
            </div>

            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light fw-bold">
                🏛️ {{ $isRtl ? 'الصفحة الرئيسية' : 'Home' }}
            </a>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-light text-success fw-bold">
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

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold m-0">
            📚 {{ $isRtl ? 'الكورسات والدورات التدريبية' : 'Courses & Training Sessions' }}
        </h3>

        <div>
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm fw-bold">
                {{ $isRtl ? 'عرض الكل' : 'Show All' }}
            </a>
            <a href="{{ route('student.dashboard', ['filter' => 'my_courses']) }}" class="btn btn-dark btn-sm fw-bold">
                🎯 {{ $isRtl ? 'دوراتي المسجلة فقط' : 'My Enrolled Courses' }} ({{ count($myEnrollments) }})
            </a>
        </div>
    </div>

    <div class="row g-4">
        @php
            $filter = request('filter');
            $filteredCourses = $trainingCourses->filter(function($tc) use ($filter, $myEnrollments) {
                $isEnrolled = isset($myEnrollments[$tc->id]);
                if ($filter === 'my_courses') {
                    return $isEnrolled;
                }
                return true;
            });
        @endphp

        @forelse($filteredCourses as $tc)
            @php
                $isEnrolled = isset($myEnrollments[$tc->id]);
                $enrollStatus = $isEnrolled ? $myEnrollments[$tc->id] : null;
                $statusText = match($enrollStatus) {
                    'approved' => $isRtl ? 'مقبول' : 'Approved',
                    'rejected' => $isRtl ? 'مرفوض' : 'Rejected',
                    default    => $isRtl ? 'قيد الانتظار' : 'Pending',
                };
            @endphp

            <div class="col-md-4">
                <div class="card h-100 shadow-sm rounded-4 {{ $isEnrolled ? 'border border-2 border-success' : '' }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success-subtle text-success">
                                {{ $tc->course->name ?? ($isRtl ? 'كورس تدريبي' : 'Course') }}
                            </span>

                            @if($isEnrolled)
                                <span class="badge bg-success">
                                    ✔️ {{ $isRtl ? 'مسجّل' : 'Enrolled' }} ({{ $statusText }})
                                </span>
                            @endif
                        </div>

                        <h5 class="card-title fw-bold">{{ $tc->name }}</h5>
                        <p class="card-text text-muted small">{{ $tc->description }}</p>

                        <ul class="list-unstyled small text-secondary mt-2 mb-4">
                            <li>📅 {{ $isRtl ? 'البداية:' : 'Start:' }} {{ \Carbon\Carbon::parse($tc->start_date)->format('Y-m-d') }}</li>
                            <li>🏁 {{ $isRtl ? 'النهاية:' : 'End:' }} {{ \Carbon\Carbon::parse($tc->end_date)->format('Y-m-d') }}</li>
                            <li>💺 {{ $isRtl ? 'المقاعد الكلية:' : 'Total Seats:' }} {{ $tc->seats }}</li>
                        </ul>

                        <div class="mt-auto d-grid gap-2">
                            @if($tc->course && $tc->course->syllabus_path)
                                <a href="{{ asset('storage/' . $tc->course->syllabus_path) }}" target="_blank" class="btn btn-outline-primary fw-bold btn-sm">
                                    📖 {{ $isRtl ? 'تصفح كتاب المنهج ودراسته (PDF)' : 'View Course Syllabus (PDF)' }}
                                </a>
                            @else
                                <button class="btn btn-outline-secondary btn-sm" disabled>
                                    {{ $isRtl ? 'لا يوجد كتاب مرفق حالياً' : 'No syllabus attached yet' }}
                                </button>
                            @endif

                            @if($isEnrolled)
                                <button type="button" class="btn btn-success-subtle text-success w-100 fw-bold border border-success" disabled>
                                    ✅ {{ $isRtl ? 'أنت مسجل بهذه الدورة بالفعل' : 'Already enrolled in this course' }}
                                </button>
                            @else
                                <form action="{{ route('student.enroll', $tc->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 fw-bold">
                                        ➕ {{ $isRtl ? 'سجّل في الدورة الآن' : 'Enroll Now' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    {{ $isRtl ? 'لا توجد دورات مطابقة للعرض حالياً.' : 'No matching courses found.' }}
                </div>
            </div>
        @endforelse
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