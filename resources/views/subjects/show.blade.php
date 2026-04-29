@extends('layouts.admin')

@section('title', 'Subject Details')
@section('page-title', 'Subject Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        {{-- Subject Details Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="text-success fw-bold">Subject Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">ID</th>
                        <td>{{ $subject->id }}</td>
                    </tr>
                    <tr>
                        <th>Subject Name</th>
                        <td>{{ $subject->name }}</td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $subject->created_at }}</td>
                    </tr>
                    <tr>
                        <th>Updated At</th>
                        <td>{{ $subject->updated_at }}</td>
                    </tr>
                </table>
            </div>
        </div>
            {{-- {{dd($subject->teachers)}} --}}

        {{-- Related Teachers Card --}}
        <div class="card">
            <div class="card-header">
                <h6 class="text-success fw-bold">Teachers Teaching This Subject</h6>
                 <span class="badge bg-success">{{ $subject->teachers->count() }} Teachers</span>
            </div>
            <div class="card-body">
                @if($subject->teachers->isNotEmpty())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subject->teachers as $index => $teacher)
                            <tr>
                                <td>{{ $teacher->id }}</td>
                                <td>{{ $teacher->name }}</td>
                                <td>{{ $teacher->email }}</td>
                            </tr>
                             @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">No teachers are teaching this subject yet.</p>
                @endif
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection