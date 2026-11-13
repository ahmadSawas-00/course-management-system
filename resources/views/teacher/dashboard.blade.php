<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الأستاذ 👨‍🏫</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <!-- رابط لوحة الهيئة التدريسية يوجه لصفحة الأستاذ -->
        <a class="navbar-brand fw-bold" href="{{ route('teacher.dashboard') }}">
            👨‍🏫 لوحة الهيئة التدريسية
        </a>

        <div class="d-flex align-items-center text-white gap-2">
            <span class="me-2">أهلاً أستاذ: <strong>{{ Auth::user()->name }}</strong></span>

            <!-- زر العودة للصفحة الرئيسية -->
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light fw-bold">
                🏛️ الصفحة الرئيسية
            </a>

            <!-- زر تسجيل الخروج -->
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-light text-primary fw-bold">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success fw-bold">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <!-- فورم إضافة منهج وكتاب جديد -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white fw-bold py-3">➕ إضافة منهج وكتاب جديد</div>
                <div class="card-body">
                    <form action="{{ route('teacher.courses.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">اسم المنهج / الكورس</label>
                            <input type="text" name="name" class="form-control" required placeholder="مثال: تطوير تطبيقات الويب">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">وصف المنهج</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">عدد الساعات</label>
                            <input type="number" name="hours" class="form-control" required min="1" value="30">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">📚 رفع ملف الكتاب / المنهج (PDF)</label>
                            <input type="file" name="syllabus" class="form-control" accept=".pdf">
                        </div>
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">حفظ ونشر المنهج</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- قائمة المناهج الموجودة -->
        <div class="col-md-7">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white fw-bold py-3">📚 المناهج والكتب المضافة في المعهد</div>
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>اسم المنهج</th>
                                <th>الساعات</th>
                                <th>الكتاب (PDF)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                                <tr>
                                    <td class="fw-bold">{{ $course->name }}</td>
                                    <td>{{ $course->hours }} ساعة</td>
                                    <td>
                                        @if($course->syllabus_path)
                                            <a href="{{ asset('storage/' . $course->syllabus_path) }}" target="_blank" class="btn btn-sm btn-outline-danger">📄 تحميل الكتاب</a>
                                        @else
                                            <span class="text-muted small">لا يوجد ملف</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">لا توجد مناهج مضافة بعد.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>