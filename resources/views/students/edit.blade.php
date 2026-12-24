@extends('layouts.app')

@section('content')
<h2>Edit Student</h2>
<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $student->name) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $student->email) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Phone (Optional)</label>
        <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Select Course</label>
        <select name="course_id" class="form-control" required>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ old('course_id', $student->course_id) == $course->id ? 'selected' : '' }}>
                    {{ $course->title }}
                </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update Student</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection