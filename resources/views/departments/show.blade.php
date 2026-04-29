@extends('layouts.admin')

@section('title', 'Department Details')
@section('page-title', 'Department Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        {{-- Department Details Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="text-success fw-bold">Department Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">ID</th>
                        <td>{{ $department->id }}</td>
                    </tr>
                    <tr>
                        <th>Subject Name</th>
                        <td>{{ $department->name }}</td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $department->created_at }}</td>
                    </tr>
                    <tr>
                        <th>Updated At</th>
                        <td>{{ $department->updated_at }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Related Teachers Card --}}
        <div class="card">
            <div class="card-header">
                <h6 class="text-success fw-bold">Teachers Teaching This Department</h6>
                <span class="badge bg-success">{{ $department->teachers->count() }} Teachers</span>
            </div>
            <div class="card-body">
                @if($department->teachers && $department->teachers->count() > 0)
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($department->teachers as $teacher)   {{--Teachers--}}
                            <tr>
                                    
                                <td>{{ $teacher->id }}</td>
                                <td>{{ $teacher->name }}</td>
                                <td>{{ $teacher->email }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">No teachers are teaching this department yet.</p>
                @endif
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection