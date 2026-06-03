@extends('layouts.app')

@section('content')
    <div class="card">
        <h2>Add Student</h2>
        <form method="POST" action="{{ route('students.store') }}">
            @include('students._form')
            <div style="margin-top: 16px;">
                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn" href="{{ route('students.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
