@extends('layouts.admin')

@section('title', 'Add New Course')
@section('page-title', 'Add New Course')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Course Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('courses.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        {{-- ==== Subjects --}}
                        <p class="mb-2">Select Subjects</p>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach ($subjects_data as $value)
                            <div class="border p-2 rounded-4 d-flex align-items-center gap-2 mb-4">
                                <input name="subjects[]" type="checkbox" class="form-check-input"
                                    value="{{ $value->id }}" id="check{{ $value->id }}">
                                <small><label for="check{{ $value->id }}" class="mb-0">
                                        {{ $value->name }}
                                    </label></small>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection