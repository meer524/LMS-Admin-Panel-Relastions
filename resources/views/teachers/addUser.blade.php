@extends('layouts.admin')

@section('title', 'Add New Teacher')
@section('page-title', 'Add New Teacher')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Teacher Information</h5>
            </div>
            <div class="card-body">
                <form action="{{route('teachers.store')}}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label "> Name </span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label ">Email Address </span></label>
                            <input type="email" class="form-control" name="email" required>
                        </div>

                        {{-- ==== Department --}}
                        <div class="mb-3 col-md-6">
                            <label for="subject" class="form-label ">Select Department</label>
                            <select required class="form-select" name="department_id">
                                <option value="" selected disabled>-- Choose an option --</option>

                                @foreach ($department_data as $value)
                                <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    {{-- ==== Subjects --}}
                    <p class="mb-2">Select Subjects</p>
                    <div class="d-flex gap-4 ">
                        @foreach ($subjects_data as $value)
                        <div class="border p-2 rounded-4 d-flex align-items-center gap-2">
                            <input name="subjects[]" type="checkbox" class="form-check-input" 
                                value="{{ $value->id }}" id="check{{ $value->id }}">
                            <small><label for="check{{ $value->id }}" class="mb-0">
                                {{ $value->name }}
                            </label></small>
                        </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Teacher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection