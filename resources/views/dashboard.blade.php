@extends('layouts.app')

@section('content')
<h2 class="mb-4">Dashboard</h2>
<div class="row">
    <div class="col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Courses</h5>
                <p class="card-text display-4">{{ $coursesCount }}</p>
                <a href="{{ route('courses.index') }}" class="btn btn-light btn-sm">View Courses</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <p class="card-text display-4">{{ $studentsCount }}</p>
                <a href="{{ route('students.index') }}" class="btn btn-light btn-sm">View Students</a>
            </div>
        </div>
    </div>
</div>
@endsection