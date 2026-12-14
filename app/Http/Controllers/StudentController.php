<?php

namespace App\Http\Controllers;

use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $students = $query->latest()->get();

        if ($request->ajax()) {
            return response()->json($students, 200);
        }

        return view('student.list', [
            'students' => $students,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function delete(Student $student)
    {
        return view('student.partials.delete-confirmation', compact('student'));
    }

    public function destroy(Request $request, Student $student)
    {
        $student->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
