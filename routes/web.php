<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TrainingCourseController;
use App\Http\Controllers\ProfileController;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\TrainingCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'], true)) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/dashboard', function () {
    $user = Auth::user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'teacher' => redirect()->route('teacher.dashboard'),
        'student' => redirect()->route('student.dashboard'),
        default => abort(403),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/portal/login/{role}', function (Request $request, string $role) {
    if (!in_array($role, ['student', 'teacher', 'admin'], true)) {
        abort(404);
    }

    if (Auth::check()) {
        $currentRole = Auth::user()->role;

        if ($currentRole !== $role) {
            $isAr = session('locale', app()->getLocale()) === 'ar';

            if ($role === 'admin') {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login', ['role' => 'admin'])
                    ->with('status', $isAr
                        ? 'تم تسجيل الخروج من الجلسة السابقة. يرجى إدخال بيانات حساب الأدمن.'
                        : 'Previous session ended. Please enter your Admin credentials.');
            }

            $msg = $currentRole === 'teacher'
                ? ($isAr
                    ? '⛔ أنت مسجل حالياً في قسم الهيئة التدريسية (أستاذ)، ولا يمكنك الانتقال إلى قسم الطالب. يرجى تسجيل الخروج أولاً.'
                    : '⛔ You are currently signed in as a Teacher and cannot access the Student portal. Please log out first.')
                : ($isAr
                    ? '⛔ أنت مسجل حالياً في قسم الطلاب (طالب)، ولا يمكنك الانتقال إلى قسم الأستاذ. يرجى تسجيل الخروج أولاً.'
                    : '⛔ You are currently signed in as a Student and cannot access the Teacher portal. Please log out first.');

            $targetRoute = match ($currentRole) {
                'admin' => 'admin.dashboard',
                'teacher' => 'teacher.dashboard',
                'student' => 'student.dashboard',
                default => 'home',
            };

            return redirect()->route($targetRoute)->with('error', $msg);
        }

        return redirect()->route('dashboard');
    }

    return redirect()->route('login', ['role' => $role]);
})->name('portal.login');

Route::get('/portal/register/{role}', function (Request $request, string $role) {
    if (!in_array($role, ['student', 'teacher'], true)) {
        abort(404);
    }

    if (Auth::check()) {
        $currentRole = Auth::user()->role;

        if ($currentRole !== $role) {
            $isAr = session('locale', app()->getLocale()) === 'ar';
            $msg = $currentRole === 'teacher'
                ? ($isAr
                    ? '⛔ أنت مسجل حالياً في قسم الهيئة التدريسية (أستاذ)، ولا يمكنك فتح تسجيل حساب طالب وأنت ضمن قسم الأستاذ. سجل خروجك أولاً.'
                    : '⛔ You are signed in as a Teacher and cannot open Student registration. Log out first.')
                : ($isAr
                    ? '⛔ أنت مسجل حالياً في قسم الطلاب (طالب)، ولا يمكنك فتح تسجيل حساب أستاذ وأنت ضمن قسم الطالب. سجل خروجك أولاً.'
                    : '⛔ You are signed in as a Student and cannot open Teacher registration. Log out first.');

            $targetRoute = match ($currentRole) {
                'admin' => 'admin.dashboard',
                'teacher' => 'teacher.dashboard',
                'student' => 'student.dashboard',
                default => 'home',
            };

            return redirect()->route($targetRoute)->with('error', $msg);
        }

        return redirect()->route('dashboard');
    }

    return redirect()->route('register', ['role' => $role]);
})->name('portal.register');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $courses = Course::latest()->get();
        $trainingCourses = TrainingCourse::with('course')->latest()->get();
        $students = Student::latest()->get();
        $enrollments = Enrollment::with(['student', 'trainingCourse'])->latest()->get();

        return view('dashboard', compact('courses', 'trainingCourses', 'students', 'enrollments'));
    })->name('dashboard');

    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class);
    Route::resource('training-courses', TrainingCourseController::class);
    Route::resource('enrollments', EnrollmentController::class);
    Route::get('training-courses/{trainingCourse}/students', [EnrollmentController::class, 'showStudents'])
        ->name('training-courses.students');
    Route::get('enrollments/training-courses/{trainingCourse}/students', [EnrollmentController::class, 'showStudents'])
        ->name('enrollments.show-students');
});

Route::middleware(['auth', 'role:teacher,admin'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', function () {
        $courses = Course::latest()->get();
        return view('teacher.dashboard', compact('courses'));
    })->name('dashboard');

    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
});

Route::middleware(['auth', 'role:student,admin'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', function () {
        $trainingCourses = TrainingCourse::with('course')->latest()->get();
        $student = Student::where('email', Auth::user()->email)->first();
        $myEnrollments = $student
            ? Enrollment::where('student_id', $student->id)->pluck('status', 'training_course_id')->toArray()
            : [];

        return view('student.dashboard', compact('trainingCourses', 'myEnrollments'));
    })->name('dashboard');

    Route::post('/enroll/{trainingCourse}', [EnrollmentController::class, 'studentEnroll'])
        ->name('enroll');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';