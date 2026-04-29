@extends('layouts.admin')

@section('title', 'Students')
@section('page-title', 'Students Management')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Students</h4>
    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Student
    </a>
</div>

<div class="table-responsive">
    @if (session('success'))
    <div class="alert status-alert alert-success">{{session('success')}}</div>
    @endif

    <table class="table table-striped table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th style="background: gray;color:white;">ID</th>
                <th style="background: gray;color:white;">Name</th>
                <th style="background: gray;color:white;">Email</th>
                <th style="background: gray;color:white;">Course</th>
                <th style="background: gray;color:white;">Course Subjects</th>
                <th style="background: gray;color:white;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($student as $students)
            <tr>
                <td>{{ $loop->index+1 }}</td>
                <td class="text-secondary fw-bold"><i class="fa fa-id-card"></i> {{ $students->name }}</td>
                <td>{{ $students->email }}</td>
                <td><span class="badge bg-danger bg-opacity-10 text-secondary rounded-pill px-2 py-1"
                        style="font-size: 0.9rem;">{{ $students->course->name ?? 'NoData' }}</span></td> {{--course
                name--}}
                <td>
                    @if ($students->course && $students->course->subjects->isNotEmpty())
                        @foreach ($students->course->subjects as $subject)
                        <span class="badge bg-primary bg-opacity-10 text-secondary rounded-pill py-1"
                        style="font-size: 0.8rem;">{{ $subject->name }}</span>
                        @endforeach
                    @else
                    <span class="text-muted">No subjects</span>
                    @endif
                </td>
                <td>
                    <!-- Edit Button that triggers modal with data -->
                    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="{{ $students->id }}"
                        data-name="{{ $students->name }}" data-email="{{ $students->email }}"
                        data-course="{{ $students->course_id }}" data-bs-toggle="modal"
                        data-bs-target="#editStudentModal">
                        <i class="fas fa-edit"></i>
                    </button>

                    <form action="{{ route('students.destroy', $students->id) }}" method="POST" style="display:inline;">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Edit Student Modal (OUTSIDE the foreach loop) -->
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStudentModalLabel">Edit Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('students.update' ,$students->id) }}" method="POST" id="editStudentForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label text-primary fw-bold">Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label text-primary fw-bold">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>

                    <div class="mb-3 col-md-6">
                        <label for="subject" class="form-label text-primary fw-bold ">Select Course</label>
                        <select required class="form-select" name="course_id" id="edit_course">
                            <option value="" selected disabled>-- Choose an option --</option>

                            @foreach ($courses_data as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                            @endforeach

                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all edit buttons
        const editButtons = document.querySelectorAll('.edit-btn');
        
        // Get modal form elements
        const editForm = document.getElementById('editStudentForm');
        const editName = document.getElementById('edit_name');
        const editEmail = document.getElementById('edit_email');
        const editCourse = document.getElementById('edit_course');
        
        // Add click event to each edit button
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Get data from button attributes
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const email = this.getAttribute('data-email');
                const course = this.getAttribute('data-course');
                
                // Set form action URL with the student ID
                editForm.action = `/students/${id}`;
                
                // Populate form fields with student data
                editName.value = name;
                editEmail.value = email;
                editCourse.value = course;
            });
        });

        // Auto dismiss alert after 5 seconds
        setTimeout(function() {
            const alert = document.querySelector('.status-alert');
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            }
        }, 5000);
    });
</script>
@endpush