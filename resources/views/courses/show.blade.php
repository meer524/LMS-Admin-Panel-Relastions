@extends('layouts.admin')

@section('title', 'Student Details')
@section('page-title', 'Student Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        {{-- Student Details Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="text-success fw-bold">Course Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">ID</th>
                        <td>{{ $course->id }}</td>
                    </tr>
                    <tr>
                        <th>course Name</th>
                        <td>{{ $course->name }}</td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $course->created_at }}</td>
                    </tr>
                    <tr>
                        <th>Updated At</th>
                        <td>{{ $course->updated_at }}</td>
                    </tr>
                </table>
            </div>
        </div>
            {{-- {{dd($course->students)}} --}}

        {{-- Related students Card --}}
        <div class="card">
            <div class="card-header">
                <h6 class="text-success fw-bold">Enrolled Students</h6>
                 <span class="badge bg-success">{{ $course->students->count() }} Student</span>
            </div>
            <div class="card-body">
                @if($course->students->isNotEmpty())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($course->students as $index => $student)
                            <tr>
                                <td>{{ $student->id }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                            </tr>
                             @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">Student Enrolled In This Course Yet.</p>
                @endif
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection