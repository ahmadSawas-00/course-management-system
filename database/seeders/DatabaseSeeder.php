<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Student;
use App\Models\TrainingCourse;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 🔐 إنشاء حساب الأدمن الرئيسي بدون تكرار
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Ahmad Sawas',
                'password' => Hash::make('password123'),
            ]
        );

        // إنشاء كورسات تجريبية بدون تكرار
        $course1 = Course::firstOrCreate(
            ['name' => 'PHP Laravel'],
            [
                'description' => 'دورة تطوير تطبيقات الويب باستخدام Laravel',
                'hours' => 40,
                'status' => 'active'
            ]
        );

        Course::firstOrCreate(
            ['name' => 'JavaScript'],
            [
                'description' => 'دورة JavaScript المتقدمة',
                'hours' => 30,
                'status' => 'active'
            ]
        );

        // إنشاء طلاب تجريبيين بدون تكرار
        $student = Student::firstOrCreate(
            ['email' => 'ahmed@example.com'],
            [
                'full_name' => 'أحمد محمد',
                'phone' => '0501234567',
            ]
        );

        Student::firstOrCreate(
            ['email' => 'sara@example.com'],
            [
                'full_name' => 'سارة أحمد',
                'phone' => '0507654321',
            ]
        );

        // إنشاء دورات تدريبية تجريبية بدون تكرار
        $trainingCourse = TrainingCourse::firstOrCreate(
            ['course_id' => $course1->id, 'name' => 'دورة Laravel الأساسية'],
            [
                'description' => 'تعلم أساسيات Laravel',
                'start_date' => Carbon::now()->addDays(7),
                'end_date' => Carbon::now()->addDays(21),
                'seats' => 20,
            ]
        );

        // إنشاء تسجيلات تجريبية بدون تكرار
        Enrollment::firstOrCreate(
            [
                'student_id' => $student->id,
                'training_course_id' => $trainingCourse->id,
            ],
            [
                'enrollment_date' => Carbon::now(),
                'status' => 'pending'
            ]
        );
    }
}