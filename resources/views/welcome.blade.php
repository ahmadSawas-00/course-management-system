<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة المعهد التدريبي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .role-card { transition: transform 0.3s ease, box-shadow 0.3s ease; border: none; border-radius: 15px; }
        .role-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.1); }
        .emoji-icon { font-size: 4rem; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="container py-5">

    @auth
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center rounded-4 shadow-sm mb-4">
            <div>
                👋 أنت مسجل الدخول حالياً باسم: <strong>{{ Auth::user()->name }}</strong>
                ({{ Auth::user()->role === 'admin' ? '👑 مسؤول' : (Auth::user()->role === 'teacher' ? '👨‍🏫 أستاذ' : '🎓 طالب') }})
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-dark fw-bold">الذهاب للوحتي</a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger fw-bold">تسجيل الخروج لتبديل الحساب</button>
                </form>
            </div>
        </div>
    @endauth

    <div class="text-center mb-5">
        <h1 class="fw-bold text-dark">🏛️ نظام إدارة المعهد التدريبي</h1>
        <p class="text-muted fs-5">يرجى اختيار بوابة الدخول المناسبة لصلاحياتك</p>
    </div>

    <div class="row g-4 justify-content-center">
        
        <!-- 1. بطاقة الأدمن -->
        <div class="col-md-4">
            <div class="card role-card h-100 text-center p-4 shadow-sm border-top border-danger border-4">
                <div class="card-body d-flex flex-column">
                    <div class="emoji-icon">👑</div>
                    <h3 class="card-title fw-bold mb-3">الإدارة (Admin)</h3>
                    <p class="text-muted mb-4">صلاحيات كاملة لإدارة النظام، الكورسات، الأساتذة، الطلاب، والتقارير.</p>
                    <div class="mt-auto">
                        <a href="{{ route('login', ['role' => 'admin']) }}" class="btn btn-danger w-100 py-2 fw-bold">
                            👑 دخول مسؤول النظام
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. بطاقة الأستاذ -->
        <div class="col-md-4">
            <div class="card role-card h-100 text-center p-4 shadow-sm border-top border-primary border-4">
                <div class="card-body d-flex flex-column">
                    <div class="emoji-icon">👨‍🏫</div>
                    <h3 class="card-title fw-bold mb-3">الهيئة التدريسية (أستاذ)</h3>
                    <p class="text-muted mb-4">إضافة مناهج جديدة، رفع الكتب الدراسية، وإدارة المحتوى التعليمي.</p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('login', ['role' => 'teacher']) }}" class="btn btn-primary py-2 fw-bold">
                            👨‍🏫 تسجيل دخول أستاذ
                        </a>
                        <a href="{{ route('register', ['role' => 'teacher']) }}" class="btn btn-outline-primary py-2">
                            ✨ إنشاء حساب أستاذ جديد
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. بطاقة الطالب -->
        <div class="col-md-4">
            <div class="card role-card h-100 text-center p-4 shadow-sm border-top border-success border-4">
                <div class="card-body d-flex flex-column">
                    <div class="emoji-icon">🎓</div>
                    <h3 class="card-title fw-bold mb-3">بوابة الطلاب (طالب)</h3>
                    <p class="text-muted mb-4">استعراض الكورسات المتاحة، تحميل المناهج، والتسجيل في الدورات.</p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('login', ['role' => 'student']) }}" class="btn btn-success py-2 fw-bold">
                            🎓 تسجيل دخول طالب
                        </a>
                        <a href="{{ route('register', ['role' => 'student']) }}" class="btn btn-outline-success py-2">
                            📝 تسجيل طالب جديد
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>