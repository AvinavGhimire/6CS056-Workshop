<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $courses = $query->latest()->get();

        if ($request->ajax()) {
            return response()->json($courses, 200);
        }

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');

        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function delete(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.partials.delete-confirmation', compact('course'));
    }

    public function destroy(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
