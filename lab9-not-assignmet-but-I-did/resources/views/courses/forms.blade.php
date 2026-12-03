
<form action="{{ $editing ? route('courses.update', $editing->id ) : route('courses.store') }}" method="POST">
    @csrf

    @if($editing)
        @method('PUT')
    @endif

    <label for="course_code">Course Code:</label>
    <input id="course_code" name="course_code" type="text" value="{{ old('course_code', $editing?->course_code) }}" maxlength="20" required>
    @error('course_code'){{$message}}@enderror<br>

    <label for="course_name">Course Name:</label>
    <input id="course_name" name="course_name" type="text" value="{{ old('course_name', $editing?->course_name) }}" maxlength="150" required>
    @error('course_name'){{$message}}@enderror<br>

    <label for="credit_hours">Credits</label>
    <input id="credit_hours" name="credit_hours" type="number" value="{{ old('credit_hours', $editing?->credit_hours) }}" min="1" max="8" required>
    @error('credit_hours'){{$message}}@enderror<br>

    <label for="semester">Semester</label>
    <select id="semester" name="semester" required>
        <option value="">Select Semester</option>
        @foreach(['Spring 2026', 'Fall 2026'] as $semester)
            <option value="{{ $semester }}" @selected(old('semester', $editing?->semester)===$semester)>{{ $semester }}</option>
        @endforeach
    </select>
    @error('semester'){{$message}}@enderror<br>

    <button type="submit">{{ $editing ? 'Edit' : 'Register' }}</button>
    
    @if($editing)
        <a href="{{ route('dashboard') }}">Cancel</a>
    @endif


</form>