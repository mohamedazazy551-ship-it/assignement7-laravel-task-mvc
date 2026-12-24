@extends('layouts.app')

@section('content')
<div class="card mb-4">

    <div class="card-header"><h3>{{ $course->title }}</h3></div>
    <div class="card-body">
        <p><strong>Description:</strong> {{ $course->description ?? 'N/A' }}</p>
        <p><strong>Price:</strong> ${{ $course->price }}</p>
        <p><strong>Duration:</strong> {{ $course->duration }} Hours</p>

    </div>
    
</div>


<h4>Registered Students ({{ $course->students->count() }})</h4>
<ul class="list-group mb-3">
    @forelse($course->students as $student)
        <li class="list-group-item">{{ $student->name }} ({{ $student->email }})</li>
    @empty
        <li class="list-group-item text-muted">No students registered in this course yet.</li>
    @endforelse
</ul>
<a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
@endsection