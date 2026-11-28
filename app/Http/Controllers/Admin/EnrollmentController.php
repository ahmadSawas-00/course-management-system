<?php

namespace App\Http\Controllers\Admin;

use App\Events\EnrollmentCreated;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\TrainingCourse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'trainingCourse'])
            ->latest()
            ->paginate(10);

        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $students = Student::all();
        $trainingCourses = TrainingCourse::with('course')->get();

        return view('admin.enrollments.create', compact('students', 'trainingCourses'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'training_course_id' => 'required|exists:training_courses,id',
            'status' => 'required|in:pending,approved,rejected,cancelled',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $existingEnrollment = Enrollment::where('student_id', $request->student_id)
                ->where('training_course_id', $request->training_course_id)
                ->first();

            if ($existingEnrollment) {
                return redirect()->back()
                    ->with('error', 'Student is already enrolled in this course.')
                    ->withInput();
            }

            $trainingCourse = TrainingCourse::find($request->training_course_id);
            $enrolledCount = Enrollment::where('training_course_id', $request->training_course_id)
                ->whereIn('status', ['pending', 'approved'])
                ->count();

            if ($enrolledCount >= $trainingCourse->seats) {
                return redirect()->back()
                    ->with('error', 'No available seats in this training course.')
                    ->withInput();
            }

            $enrollment = Enrollment::create([
                'student_id' => $request->student_id,
                'training_course_id' => $request->training_course_id,
                'enrollment_date' => Carbon::now(),
                'status' => $request->status,
            ]);

            event(new EnrollmentCreated($enrollment));

            return redirect()->route('admin.enrollments.index')
                ->with('success', 'Enrollment created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(Enrollment $enrollment)
    {
        $students = Student::all();
        $trainingCourses = TrainingCourse::with('course')->get();

        return view('admin.enrollments.edit', compact('enrollment', 'students', 'trainingCourses'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'training_course_id' => 'required|exists:training_courses,id',
            'status' => 'required|in:pending,approved,rejected,cancelled',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $enrollment->update($request->all());

            return redirect()->route('admin.enrollments.index')
                ->with('success', 'Enrollment updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(Enrollment $enrollment)
    {
        try {
            $enrollment->delete();

            return redirect()->route('admin.enrollments.index')
                ->with('success', 'Enrollment deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function showStudents(TrainingCourse $trainingCourse)
    {
        $students = $trainingCourse->students()->withPivot('status', 'enrollment_date')->get();

        return view('admin.enrollments.show-students', compact('trainingCourse', 'students'));
    }

    public function studentEnroll(TrainingCourse $trainingCourse)
    {
        $user = Auth::user();

        $student = Student::firstOrCreate(
            ['email' => $user->email],
            ['full_name' => $user->name, 'phone' => '0000000000']
        );

        $exists = Enrollment::where('student_id', $student->id)
            ->where('training_course_id', $trainingCourse->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        $enrolledCount = Enrollment::where('training_course_id', $trainingCourse->id)
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        if ($enrolledCount >= $trainingCourse->seats) {
            return back()->with('error', 'No available seats in this course.');
        }

        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'training_course_id' => $trainingCourse->id,
            'enrollment_date' => now(),
            'status' => 'pending',
        ]);

        event(new EnrollmentCreated($enrollment));

        return back()->with('success', 'Enrollment request submitted successfully.');
    }
}