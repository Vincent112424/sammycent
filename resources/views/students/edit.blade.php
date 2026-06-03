@extends('layouts.app')

@section('content')
    <div class="card">
        <h2>Edit Student</h2>
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')
            @include('students._form', ['student' => $student])
            <div style="margin-top: 16px;">
                <button class="btn btn-primary" type="submit">Update</button>
                <a class="btn" href="{{ route('students.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
