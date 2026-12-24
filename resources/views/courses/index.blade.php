@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Courses List</h2>

    <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Add Course</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>


            <th>Title</th>
            <th>Price</th>
            <th>Duration (Hours)</th>
            <th>Registered Students</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

        @foreach($courses as $course)
        <tr>

            <td>{{ $course->title }}</td>
            <td>${{ $course->price }}</td>
            <td>{{ $course->duration }} hrs</td>
            <td>{{ $course->students_count }}</td>


            <td>
                <a href="{{ route('courses.show', $course->id) }}" class="btn btn-info btn-sm">Details</a>
                <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

        
    </tbody>
</table>
@endsection