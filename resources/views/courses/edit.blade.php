@extends('layouts.app')

@section('content')
<h2>Edit Course</h2>
<form action="{{ route('courses.update', $course->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title', $course->title) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description', $course->description) }}</textarea>
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $course->price) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Duration (Hours)</label>
        <input type="number" name="duration" value="{{ old('duration', $course->duration) }}" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Update Course</button>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection