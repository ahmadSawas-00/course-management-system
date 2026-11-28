<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->paginate(10);
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:courses',
            'description' => 'nullable|string',
            'hours' => 'required|integer|min:1',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'nullable|in:active,inactive',
            'syllabus' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $data = $request->only(['name', 'description', 'hours', 'capacity', 'status']);
            $data['status'] = $data['status'] ?? 'active';

            $course = Course::create($data);

            if ($request->hasFile('syllabus')) {
                $path = $request->file('syllabus')->storeAs(
                    "courses/{$course->id}",
                    'syllabus_' . time() . '.pdf',
                    'public'
                );
                $course->update(['syllabus_path' => $path]);
            }

            if (Auth::user()->role === 'teacher') {
                return redirect()->route('teacher.dashboard')
                    ->with('success', 'Course added successfully.');
            }

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function show(Course $course)
    {
        $cookie = cookie('last_visited_course', $course->id, 60 * 24 * 30);

        if (view()->exists('admin.courses.show')) {
            return response()->view('admin.courses.show', compact('course'))->cookie($cookie);
        }

        return redirect()->route('admin.courses.index')->cookie($cookie);
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:courses,name,' . $course->id,
            'description' => 'nullable|string',
            'hours' => 'required|integer|min:1',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'nullable|in:active,inactive',
            'syllabus' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $data = $request->only(['name', 'description', 'hours', 'capacity', 'status']);
            if (!isset($data['status'])) {
                $data['status'] = $course->status ?? 'active';
            }

            $course->update($data);

            if ($request->hasFile('syllabus')) {
                if ($course->syllabus_path && Storage::disk('public')->exists($course->syllabus_path)) {
                    Storage::disk('public')->delete($course->syllabus_path);
                }

                $path = $request->file('syllabus')->storeAs(
                    "courses/{$course->id}",
                    'syllabus_' . time() . '.pdf',
                    'public'
                );
                $course->update(['syllabus_path' => $path]);
            }

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Course $course)
    {
        try {
            if ($course->syllabus_path && Storage::disk('public')->exists($course->syllabus_path)) {
                Storage::disk('public')->delete($course->syllabus_path);
            }

            $course->delete();

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}