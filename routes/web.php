<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TrainingCourseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية العامّة (يمكن لأي شخص فتحها)
Route::get('/', function () {
    return view('welcome');
});

// 🌐 مسار تبديل اللغة (Language Switcher)
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// الصفحة الرئيسية للـ Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 🔒 حماية كافة مسارات الأدمن (لا يمكن الوصول لها إلا بعد تسجيل الدخول)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // إدارة الكورسات
    Route::resource('courses', CourseController::class);
    
    // إدارة الطلاب
    Route::resource('students', StudentController::class);
    
    // إدارة الدورات التدريبية
    Route::resource('training-courses', TrainingCourseController::class);
    
    // إدارة التسجيلات والحجوزات
    Route::resource('enrollments', EnrollmentController::class);
    Route::get('training-courses/{trainingCourse}/students', [EnrollmentController::class, 'showStudents'])->name('enrollments.show-students');
});

// مسارات إدارة البروفايل للـ Admin
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';