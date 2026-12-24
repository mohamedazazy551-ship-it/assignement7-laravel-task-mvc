@extends('layouts.app')

@section('content')
<h2>Register New Student</h2>
<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Phone (Optional)</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Select Course</label>
        <select name="course_id" class="form-control" required>
            <option value="">-- Choose Course --</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                    {{ $course->title }}
                </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-success">Register Student</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection