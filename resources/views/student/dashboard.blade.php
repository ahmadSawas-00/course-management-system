<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الطالب 🎓</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('student.dashboard') }}">🎓 بوابة الطلاب</a>
        <div class="d-flex align-items-center text-white gap-2">
            <span class="me-2">مرحباً بك: <strong>{{ Auth::user()->name }}</strong></span>

            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light fw-bold">
                🏛️ الصفحة الرئيسية
            </a>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-light text-success fw-bold">تسجيل الخروج</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success fw-bold rounded-3 shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fw-bold rounded-3 shadow-sm">{{ session('error') }}</div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold m-0">📚 الكورسات والدورات التدريبية</h3>
        
        <!-- زر تصفية لعرض الدورات المسجل بها فقط -->
        <div>
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm fw-bold">عرض الكل</a>
            <a href="{{ route('student.dashboard', ['filter' => 'my_courses']) }}" class="btn btn-dark btn-sm fw-bold">
                🎯 دوراتي المسجلة فقط ({{ count($myEnrollments ?? []) }})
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
            @endphp

            <div class="col-md-4">
                <div class="card h-100 shadow-sm rounded-4 {{ $isEnrolled ? 'border border-2 border-success' : 'border-0' }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success-subtle text-success">
                                {{ $tc->course->name ?? 'كورس تدريبي' }}
                            </span>

                            @if($isEnrolled)
                                <span class="badge bg-success">
                                    ✔️ مسجّل ({{ $enrollStatus === 'approved' ? 'مقبول' : ($enrollStatus === 'rejected' ? 'مرفوض' : 'قيد الانتظار') }})
                                </span>
                            @endif
                        </div>

                        <h5 class="card-title fw-bold">{{ $tc->name }}</h5>
                        <p class="card-text text-muted small">{{ $tc->description }}</p>
                        
                        <ul class="list-unstyled small text-secondary mt-2 mb-4">
                            <li>📅 البداية: {{ \Carbon\Carbon::parse($tc->start_date)->format('Y-m-d') }}</li>
                            <li>🏁 النهاية: {{ \Carbon\Carbon::parse($tc->end_date)->format('Y-m-d') }}</li>
                            <li>💺 المقاعد الكلية: {{ $tc->seats }}</li>
                        </ul>

                        <div class="mt-auto d-grid gap-2">
                            <!-- زر تصفح الكتاب متاح دائماً ليطلع الطالب على المنهج في أي وقت -->
                            @if($tc->course && $tc->course->syllabus_path)
                                <a href="{{ asset('storage/' . $tc->course->syllabus_path) }}" target="_blank" class="btn btn-outline-primary fw-bold btn-sm">
                                    📖 تصفح كتاب المنهج ودراسته (PDF)
                                </a>
                            @else
                                <button class="btn btn-outline-secondary btn-sm" disabled>لا يوجد كتاب مرفق حالياً</button>
                            @endif

                            @if($isEnrolled)
                                <button type="button" class="btn btn-success-subtle text-success w-100 fw-bold border border-success" disabled>
                                    ✅ أنت مسجل بهذه الدورة بالفعل
                                </button>
                            @else
                                <form action="{{ route('student.enroll', $tc->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 fw-bold">
                                        ➕ سجّل في الدورة الآن
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">لا توجد دورات مطابقة للعرض حالياً.</div>
            </div>
        @endforelse
    </div>
</div>

</body>
</html>
