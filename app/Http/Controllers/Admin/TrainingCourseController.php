<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\TrainingCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TrainingCourseController extends Controller
{
    public function index()
    {
        $trainingCourses = TrainingCourse::with('course')->latest()->paginate(10);
        return view('admin.training-courses.index', compact('trainingCourses'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('admin.training-courses.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'seats' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            TrainingCourse::create($request->only([
                'course_id',
                'name',
                'description',
                'start_date',
                'end_date',
                'seats',
            ]));

            return redirect()->route('admin.training-courses.index')
                ->with('success', 'Training course created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function edit(TrainingCourse $trainingCourse)
    {
        $courses = Course::all();
        return view('admin.training-courses.edit', compact('trainingCourse', 'courses'));
    }

    public function update(Request $request, TrainingCourse $trainingCourse)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'seats' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $trainingCourse->update($request->only([
                'course_id',
                'name',
                'description',
                'start_date',
                'end_date',
                'seats',
            ]));

            return redirect()->route('admin.training-courses.index')
                ->with('success', 'Training course updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(TrainingCourse $trainingCourse)
    {
        try {
            $trainingCourse->delete();

            return redirect()->route('admin.training-courses.index')
                ->with('success', 'Training course deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}