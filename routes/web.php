<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TrainingCourseController;
use App\Http\Controllers\ProfileController;
use App\Models\Course;
use App\Models\TrainingCourse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// 🏛️ البوابة الرئيسية للمعهد (تحتوي على بطاقات الدخول الثلاث)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 🌐 مسار تبديل اللغة (Language Switcher)
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// 🔄 توجيه ذكي للوحة التحكم الرئيسية حسب دور المستخدم
Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    return match ($role) {
        'admin'   => redirect()->route('admin.courses.index'),
        'teacher' => redirect()->route('teacher.dashboard'),
        'student' => redirect()->route('student.dashboard'),
        default   => view('dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// 👑 1. مسارات الأدمن (كافة الصلاحيات على كل شيء)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class);
    Route::resource('training-courses', TrainingCourseController::class);
    Route::resource('enrollments', EnrollmentController::class);
    Route::get('training-courses/{trainingCourse}/students', [EnrollmentController::class, 'showStudents'])
        ->name('enrollments.show-students');
});

// 👨‍🏫 2. مسارات الأستاذ (إضافة منهج جديد وكتاب جديد)
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', function () {
        $courses = Course::latest()->get();
        return view('teacher.dashboard', compact('courses'));
    })->name('dashboard');

    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
});

// 🎓 3. مسارات الطالب (استعراض الكورسات والتسجيل فيها)
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', function () {
        $trainingCourses = TrainingCourse::with('course')->latest()->get();
        
        // جلب سجل الطالب وتسجيلاته الحالية لمعرفة الدورات المسجل بها
        $student = \App\Models\Student::where('email', Auth::user()->email)->first();
        $myEnrollments = $student 
            ? \App\Models\Enrollment::where('student_id', $student->id)->pluck('status', 'training_course_id')->toArray() 
            : [];

        return view('student.dashboard', compact('trainingCourses', 'myEnrollments'));
    })->name('dashboard');

    Route::post('/enroll/{trainingCourse}', [EnrollmentController::class, 'studentEnroll'])
        ->name('enroll');
});

// ⚙️ مسارات إدارة الملف الشخصي (متاحة لجميع المسجلين)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';