@csrf

<div class="grid">
    <div>
        <label for="student_no">Student Number</label>
        <input id="student_no" name="student_no" value="{{ old('student_no', $student->student_no ?? '') }}" required>
        @error('student_no')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div>
        <label for="first_name">First Name</label>
        <input id="first_name" name="first_name" value="{{ old('first_name', $student->first_name ?? '') }}" required>
        @error('first_name')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div>
        <label for="last_name">Last Name</label>
        <input id="last_name" name="last_name" value="{{ old('last_name', $student->last_name ?? '') }}" required>
        @error('last_name')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $student->email ?? '') }}" required>
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div>
        <label for="course">Course</label>
        <input id="course" name="course" value="{{ old('course', $student->course ?? '') }}">
        @error('course')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div>
        <label for="year_level">Year Level</label>
        <input id="year_level" name="year_level" type="number" min="1" max="10" value="{{ old('year_level', $student->year_level ?? '') }}">
        @error('year_level')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>
