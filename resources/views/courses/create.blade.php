@extends('layouts.app')

@section('content')
<h2>Add New Course</h2>
<form action="{{ route('courses.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Duration (Hours)</label>
        <input type="number" name="duration" value="{{ old('duration') }}" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Save Course</button>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection