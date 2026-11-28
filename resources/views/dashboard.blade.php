<!DOCTYPE html>
@php
    $locale = session('locale', app()->getLocale());
    $isRtl = $locale === 'ar';
    $courses = $courses ?? \App\Models\Course::latest()->get();
    $trainingCourses = $trainingCourses ?? \App\Models\TrainingCourse::with('course')->latest()->get();
    $students = $students ?? \App\Models\Student::latest()->get();
    $enrollments = $enrollments ?? \App\Models\Enrollment::with(['student', 'trainingCourse'])->latest()->get();
@endphp
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isRtl ? 'لوحة الإدارة الشاملة 👑' : 'Admin Control Hub 👑' }}</title>
    @if($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-page: #f4f6f9;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-soft: rgba(15, 23, 42, 0.09);
            --table-stripe: rgba(15, 23, 42, 0.025);
        }

        html[data-theme="dark"] {
            --bg-page: #0f172a;
            --bg-card: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-soft: rgba(255, 255, 255, 0.12);
            --table-stripe: rgba(255, 255, 255, 0.03);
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

        .card-header {
            background-color: transparent;
            border-bottom-color: var(--border-soft);
        }

        .table > :not(caption) > * > * {
            background-color: transparent;
            color: var(--text-main);
            border-bottom-color: var(--border-soft);
        }

        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: var(--table-stripe);
            color: var(--text-main);
        }

        html[data-theme="dark"] .form-control,
        html[data-theme="dark"] .form-select {
            background-color: #0f172a;
            color: #f1f5f9;
            border-color: rgba(255, 255, 255, 0.16);
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .nav-pills .nav-link {
            font-weight: 700;
            border-radius: 12px;
            padding: 10px 18px;
            color: var(--text-main);
        }

        .nav-pills .nav-link.active {
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.16);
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

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            👑 {{ $isRtl ? 'لوحة الإدارة الشاملة' : 'Admin Control Hub' }}
        </a>
        <div class="d-flex flex-wrap align-items-center text-white gap-2">
            <span class="me-1">
                {{ $isRtl ? 'المدير:' : 'Admin:' }} <strong>{{ Auth::user()->name }}</strong>
            </span>

            <button type="button" id="themeToggleBtn" class="theme-pill" onclick="toggleTheme()">
                <span id="themeEmoji" class="theme-emoji">🌙</span>
                <span id="themeLabel">{{ $isRtl ? 'ليلي' : 'Dark' }}</span>
            </button>

            <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('lang.switch', 'ar') }}"
                   class="btn {{ $locale === 'ar' ? 'btn-light text-dark' : 'btn-outline-light' }} fw-bold">
                    عربي
                </a>
                <a href="{{ route('lang.switch', 'en') }}"
                   class="btn {{ $locale === 'en' ? 'btn-light text-dark' : 'btn-outline-light' }} fw-bold">
                    EN
                </a>
            </div>

            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light fw-bold">
                🏛️ {{ $isRtl ? 'الصفحة الرئيسية' : 'Home' }}
            </a>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger fw-bold">
                    {{ $isRtl ? 'تسجيل الخروج' : 'Logout' }}
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-4">
    @if(session('error'))
        <div class="alert alert-danger fw-bold rounded-3 shadow-sm">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success fw-bold rounded-3 shadow-sm">{{ session('success') }}</div>
    @endif

    <!-- بطاقات الإحصائيات -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-start border-4 border-primary shadow-sm h-100 rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-primary fw-bold small mb-1">
                            📚 {{ $isRtl ? 'المناهج والكورسات' : 'Courses' }}
                        </div>
                        <div class="h4 mb-0 fw-bold">{{ $courses->count() }}</div>
                    </div>
                    <i class="fas fa-book fa-2x text-muted"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-start border-4 border-success shadow-sm h-100 rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-success fw-bold small mb-1">
                            👨‍🎓 {{ $isRtl ? 'الطلاب' : 'Students' }}
                        </div>
                        <div class="h4 mb-0 fw-bold">{{ $students->count() }}</div>
                    </div>
                    <i class="fas fa-users fa-2x text-muted"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-start border-4 border-info shadow-sm h-100 rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-info fw-bold small mb-1">
                            📖 {{ $isRtl ? 'الدورات التدريبية' : 'Training Sessions' }}
                        </div>
                        <div class="h4 mb-0 fw-bold">{{ $trainingCourses->count() }}</div>
                    </div>
                    <i class="fas fa-calendar-alt fa-2x text-muted"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-start border-4 border-warning shadow-sm h-100 rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-warning fw-bold small mb-1">
                            📝 {{ $isRtl ? 'التسجيلات' : 'Enrollments' }}
                        </div>
                        <div class="h4 mb-0 fw-bold">{{ $enrollments->count() }}</div>
                    </div>
                    <i class="fas fa-clipboard-list fa-2x text-muted"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- تبويبات فصل الأدمن، الأستاذ، والطالب بوضوح دون تداخل -->
    <ul class="nav nav-pills mb-4 gap-2" id="hubTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active bg-dark text-white" data-bs-toggle="pill" data-bs-target="#tab-admin" type="button">
                👑 {{ $isRtl ? 'الإدارة العامة' : 'Admin Overview' }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-teacher" type="button">
                👨‍🏫 {{ $isRtl ? 'قسم الأستاذ (المناهج والكتب)' : 'Teacher View (Curricula)' }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-student" type="button">
                🎓 {{ $isRtl ? 'قسم الطالب (الدورات والكتب)' : 'Student View (Sessions)' }}
            </button>
        </li>
    </ul>

    <div class="tab-content" id="hubTabsContent">
        <!-- تبويب الإدارة -->
        <div class="tab-pane fade show active" id="tab-admin" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header py-3">
                    <h5 class="mb-0 fw-bold">⚡ {{ $isRtl ? 'الإجراءات الإدارية السريعة' : 'Admin Quick Actions' }}</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('admin.courses.index') }}" class="btn btn-primary w-100 py-3 fw-bold">
                                <i class="fas fa-book fa-2x d-block mb-2"></i>
                                {{ $isRtl ? 'إدارة الكورسات' : 'Manage Courses' }}
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.students.index') }}" class="btn btn-success w-100 py-3 fw-bold">
                                <i class="fas fa-users fa-2x d-block mb-2"></i>
                                {{ $isRtl ? 'إدارة الطلاب' : 'Manage Students' }}
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.training-courses.index') }}" class="btn btn-info w-100 py-3 fw-bold text-white">
                                <i class="fas fa-calendar-alt fa-2x d-block mb-2"></i>
                                {{ $isRtl ? 'إدارة الدورات' : 'Manage Sessions' }}
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.enrollments.index') }}" class="btn btn-warning w-100 py-3 fw-bold">
                                <i class="fas fa-clipboard-list fa-2x d-block mb-2"></i>
                                {{ $isRtl ? 'إدارة التسجيلات' : 'Manage Enrollments' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header py-3">
                    <h5 class="mb-0 fw-bold">🔄 {{ $isRtl ? 'أحدث التسجيلات' : 'Recent Enrollments' }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ $isRtl ? 'الطالب' : 'Student' }}</th>
                                    <th>{{ $isRtl ? 'الدورة التدريبية' : 'Training Course' }}</th>
                                    <th>{{ $isRtl ? 'تاريخ التسجيل' : 'Enrollment Date' }}</th>
                                    <th>{{ $isRtl ? 'الحالة' : 'Status' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($enrollments->take(6) as $enrollment)
                                    @php
                                        $status = $enrollment->status;
                                        $badgeClass = $status === 'approved' ? 'success' : ($status === 'pending' ? 'warning' : 'danger');
                                        $statusLabel = match($status) {
                                            'approved' => '✅ ' . ($isRtl ? 'مقبول' : 'Approved'),
                                            'pending'  => '⏳ ' . ($isRtl ? 'قيد الانتظار' : 'Pending'),
                                            default    => '❌ ' . ($isRtl ? 'ملغي' : 'Cancelled'),
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $enrollment->student->full_name ?? ($isRtl ? 'غير محدد' : 'N/A') }}</td>
                                        <td>{{ $enrollment->trainingCourse->name ?? ($isRtl ? 'غير محدد' : 'N/A') }}</td>
                                        <td>{{ optional($enrollment->enrollment_date)->format('Y-m-d') ?? optional($enrollment->created_at)->format('Y-m-d') }}</td>
                                        <td><span class="badge bg-{{ $badgeClass }}">{{ $statusLabel }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            ⚠️ {{ $isRtl ? 'لا توجد تسجيلات حتى الآن' : 'No enrollments yet' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- تبويب معاينة وإجراءات الأستاذ -->
        <div class="tab-pane fade" id="tab-teacher" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card border-primary border-2 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-primary mb-3">
                                ➕ {{ $isRtl ? 'إضافة منهج وكتاب (بصلاحية المدير)' : 'Add Course & PDF (Admin)' }}
                            </h5>
                            <form action="{{ route('teacher.courses.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold">{{ $isRtl ? 'اسم المنهج' : 'Course Name' }}</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">{{ $isRtl ? 'الوصف' : 'Description' }}</label>
                                    <textarea name="description" rows="2" class="form-control"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">{{ $isRtl ? 'الساعات' : 'Hours' }}</label>
                                    <input type="number" name="hours" value="30" min="1" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">📕 {{ $isRtl ? 'ملف PDF' : 'PDF File' }}</label>
                                    <input type="file" name="syllabus" accept="application/pdf" class="form-control">
                                </div>
                                <button type="submit" class="btn btn-primary w-100 fw-bold">
                                    💾 {{ $isRtl ? 'حفظ المنهج' : 'Save Course' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">📚 {{ $isRtl ? 'قائمة المناهج والكتب' : 'Courses & Syllabi' }}</h5>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ $isRtl ? 'الاسم' : 'Name' }}</th>
                                            <th>{{ $isRtl ? 'الساعات' : 'Hours' }}</th>
                                            <th>{{ $isRtl ? 'الكتاب' : 'Book' }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($courses as $course)
                                            <tr>
                                                <td class="fw-bold">{{ $course->name }}</td>
                                                <td>{{ $course->hours }} {{ $isRtl ? 'ساعة' : 'hrs' }}</td>
                                                <td>
                                                    @if($course->syllabus_path)
                                                        <a href="{{ asset('storage/' . $course->syllabus_path) }}" target="_blank" class="btn btn-sm btn-outline-primary fw-bold">
                                                            📖 PDF
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">{{ $isRtl ? 'لا يوجد' : 'None' }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted py-3">{{ $isRtl ? 'لا توجد مناهج' : 'No courses' }}</td>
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

        <!-- تبويب معاينة الطالب -->
        <div class="tab-pane fade" id="tab-student" role="tabpanel">
            <div class="row g-4">
                @forelse($trainingCourses as $tc)
                    <div class="col-md-4">
                        <div class="card border-success border-2 h-100 shadow-sm rounded-4">
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-success-subtle text-success align-self-start mb-2">
                                    {{ $tc->course->name ?? ($isRtl ? 'دورة' : 'Course') }}
                                </span>
                                <h5 class="fw-bold">{{ $tc->name }}</h5>
                                <p class="text-muted small">{{ $tc->description }}</p>
                                <ul class="list-unstyled small text-secondary mt-auto mb-3">
                                    <li>📅 {{ $isRtl ? 'البداية:' : 'Start:' }} {{ \Carbon\Carbon::parse($tc->start_date)->format('Y-m-d') }}</li>
                                    <li>🏁 {{ $isRtl ? 'النهاية:' : 'End:' }} {{ \Carbon\Carbon::parse($tc->end_date)->format('Y-m-d') }}</li>
                                    <li>💺 {{ $isRtl ? 'المقاعد:' : 'Seats:' }} {{ $tc->seats }}</li>
                                </ul>
                                @if($tc->course && $tc->course->syllabus_path)
                                    <a href="{{ asset('storage/' . $tc->course->syllabus_path) }}" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
                                        📖 {{ $isRtl ? 'معاينة كتاب الدورة (PDF)' : 'Preview Syllabus (PDF)' }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">{{ $isRtl ? 'لا توجد دورات تدريبية حالياً.' : 'No training courses available.' }}</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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