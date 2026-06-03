@extends('layouts.app')

@section('content')
    <div class="card">
        @if ($students->isEmpty())
            <p>No students yet. Use "Add Student" to create one.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Student No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{ $student->student_no }}</td>
                            <td>{{ $student->last_name }}, {{ $student->first_name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->course ?? '—' }}</td>
                            <td>{{ $student->year_level ?? '—' }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn" href="{{ route('students.edit', $student) }}">Edit</a>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this student?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
