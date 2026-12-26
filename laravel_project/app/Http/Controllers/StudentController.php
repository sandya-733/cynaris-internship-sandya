<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('mentor')->latest()->get();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        $mentors = Student::all();

        return view('students.create', compact('mentors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'course' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'mentor_id' => 'nullable|exists:students,id'
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        $student->load('mentor', 'mentees');

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $mentors = Student::where('id', '!=', $student->id)->get();

        return view('students.edit', compact('student', 'mentors'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'course' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'mentor_id' => 'nullable|exists:students,id|not_in:' . $student->id
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
