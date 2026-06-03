<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $student = Student::create($data);

        return redirect()
            ->route('students.index')
            ->with('status', 'Student added.');
    }

    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $this->validatedData($request, $student->id);

        $student->update($data);

        return redirect()
            ->route('students.index')
            ->with('status', 'Student updated.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('status', 'Student deleted.');
    }

    private function validatedData(Request $request, ?int $studentId = null): array
    {
        $studentNoUnique = 'unique:students,student_no';
        $emailUnique = 'unique:students,email';

        if ($studentId !== null) {
            $studentNoUnique .= ',' . $studentId;
            $emailUnique .= ',' . $studentId;
        }

        return $request->validate([
            'student_no' => ['required', 'string', 'max:50', $studentNoUnique],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', $emailUnique],
            'course' => ['nullable', 'string', 'max:150'],
            'year_level' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);
    }
}
