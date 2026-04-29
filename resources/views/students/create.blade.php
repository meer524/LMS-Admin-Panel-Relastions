@extends('layouts.admin')

@section('title', 'Add New Student')
@section('page-title', 'Add New Student')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Student Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('students.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-3 col-md-6">
                            <label for="subject" class="form-label ">Select Course</label>
                            <select required class="form-select" name="course_id">
                                <option value="" selected disabled>-- Choose an option --</option>

                                @foreach ($courses_data as $value)
                                <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach

                            </select>
                        </div>

                        </div>
                        
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Student</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection