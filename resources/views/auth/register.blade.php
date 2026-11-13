<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد | المعهد التدريبي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 480px;
            width: 100%;
        }
        .role-header {
            padding: 30px 20px;
            color: white;
            text-align: center;
        }
        .teacher-theme { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
        .student-theme { background: linear-gradient(135deg, #198754 0%, #146c43 100%); }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
    </style>
</head>
<body>

@php
    // تحديد الدور من الرابط أو من الإدخال السابق عند حدوث خطأ، والافتراضي طالب
    $currentRole = old('role', request('role', 'student'));
    if (!in_array($currentRole, ['teacher', 'student'])) {
        $currentRole = 'student';
    }
    $isTeacher = ($currentRole === 'teacher');
@endphp

<div class="container px-3 py-4">
    <div class="card register-card mx-auto">
        
        <!-- ترويسة ديناميكية تتغير حسب الدور -->
        <div class="role-header {{ $isTeacher ? 'teacher-theme' : 'student-theme' }}">
            <div style="font-size: 3.5rem; line-height: 1;" class="mb-2">
                {{ $isTeacher ? '👨‍🏫' : '🎓' }}
            </div>
            <h3 class="fw-bold mb-1">
                {{ $isTeacher ? 'تسجيل حساب أستاذ جديد' : 'تسجيل حساب طالب جديد' }}
            </h3>
            <p class="mb-0 opacity-75 small">
                {{ $isTeacher ? 'انضم للهيئة التدريسية وابدأ برفع المناهج والكتب' : 'أنشئ حسابك واستعرض الكورسات المتاحة وسجل فيها' }}
            </p>
        </div>

        <div class="card-body p-4 p-md-5 bg-white">

            <!-- عرض رسائل الأخطاء بوضوح في حال وجود مشكلة بالبيانات -->
            @if ($errors->any())
                <div class="alert alert-danger rounded-3 small">
                    <ul class="mb-0 pe-3">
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
                    <label for="name" class="form-label fw-semibold">الاسم الكامل</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" 
                               class="form-control form-control-lg fs-6" placeholder="مثال: علي سواس" required autofocus>
                    </div>
                </div>

                <!-- البريد الإلكتروني -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">البريد الإلكتروني</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" 
                               class="form-control form-control-lg fs-6" placeholder="name@example.com" required>
                    </div>
                </div>

                <!-- كلمة المرور مع زر الإظهار -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">كلمة المرور (8 أحرف على الأقل)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" id="password" name="password" 
                               class="form-control form-control-lg fs-6" placeholder="••••••••" required minlength="8">
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- تأكيد كلمة المرور -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">تأكيد كلمة المرور</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-check-double text-muted"></i></span>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                               class="form-control form-control-lg fs-6" placeholder="••••••••" required minlength="8">
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- زر التسجيل -->
                <button type="submit" class="btn {{ $isTeacher ? 'btn-primary' : 'btn-success' }} btn-lg w-100 fw-bold shadow-sm mb-3">
                    {{ $isTeacher ? '👨‍🏫 إنشاء حساب الأستاذ' : '🎓 إنشاء حساب الطالب' }}
                </button>

                <!-- روابط إضافية -->
                <div class="text-center mt-3 pt-3 border-top">
                    <p class="text-muted small mb-2">
                        لديك حساب بالفعل؟ 
                        <a href="{{ route('login', ['role' => $currentRole]) }}" class="fw-bold text-decoration-none {{ $isTeacher ? 'text-primary' : 'text-success' }}">
                            تسجيل الدخول
                        </a>
                    </p>
                    <a href="{{ route('home') }}" class="text-secondary small text-decoration-none">
                        <i class="fas fa-arrow-right ms-1"></i> العودة لاختيار نوع الحساب
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // دالة تفاعلية لإظهار وإخفاء كلمة المرور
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
</script>

</body>
</html>