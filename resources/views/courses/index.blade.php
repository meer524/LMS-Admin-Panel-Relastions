@extends('layouts.admin')

@section('title', 'Course')
@section('page-title', 'Course Management')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Subjects</h4>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Course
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
                <th style="background: gray;color:white;">Course Name</th>
                <th style="background: gray;color:white;">Course Subjects</th>
                <th style="background: gray;color:white;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($course as $courses)
            <tr>
                <td>{{ $loop->index+1 }}</td>
                <td class="text-secondary fw-bold">{{ $courses->name }}</td>
                <td>
                    @if($courses->subjects)
                    @foreach($courses->subjects as $subject)
                    <span class="badge bg-primary bg-opacity-10 text-secondary rounded-pill py-1"
                        style="font-size: 0.8rem;">
                        {{ $subject->name }}
                    </span>
                    @endforeach
                    @else
                    <span class="text-muted">No subjects</span>
                    @endif
                </td>
                <td>
                    <!-- Edit Button that triggers modal with data -->
                    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="{{ $courses->id }}"
                        data-name="{{ $courses->name }}"
                        data-subjects="{{ $courses->subjects ? $courses->subjects->pluck('id')->join(',') : '' }}"
                        {{--for update subjects--}} data-bs-toggle="modal" data-bs-target="#editCourseModal">
                        <i class="fas fa-edit"></i> 
                    </button>

                    <form action="{{ route('courses.destroy', $courses->id) }}" method="POST" style="display:inline;">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i> 
                        </button>
                    </form>
                    <a class="btn btn-sm btn-success" href="{{ route('courses.show', $courses->id) }}">
                        <i class="fas fa-eye"></i> View Students </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Edit Subject Modal (OUTSIDE the foreach loop) -->
<div class="modal fade" id="editCourseModal" tabindex="-1" aria-labelledby="editCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCourseModalLabel">Edit Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="editCourseForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label text-primary fw-bold">Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>

                    {{-- ==== Subjects --}}
                    <p class="mb-2 text-primary fw-bold">Select Subjects</p>
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach ($subjects_data as $value)
                        <div class="border p-2 rounded-4 d-flex align-items-center gap-2" style="min-width: 120px;">
                            <input name="subjects[]" type="checkbox" class="form-check-input" value="{{ $value->id }}"
                                id="check{{ $value->id }}">
                            <small><label for="check{{ $value->id }}" class="mb-0">
                                    {{ $value->name }}
                                </label></small>
                        </div>
                        @endforeach
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Course</button>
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
        const editForm = document.getElementById('editCourseForm');
        const editName = document.getElementById('edit_name');
        
        // Add click event to each edit button
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Get data from button attributes
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const subjects = this.getAttribute('data-subjects');
                
                // Set form action URL with the Course ID
                editForm.action = `/courses/${id}`;
                
                // Populate form field with subject data
                editName.value = name;

                // Reset all checkboxes
                document.querySelectorAll('input[name="subjects[]"]').forEach(cb => cb.checked = false);

                 // Check the ones that should be selected
                if (subjects) {
                    subjects.split(',').forEach(id => { 
                    // split(',') breaks a string into an array using commas,Means: ['1,2,3'] to ['1','2','3']
                    
                    const checkbox = document.getElementById('check' + id);//'check' + id joins the text with the ID
                        if (checkbox) {                              // example: For id 1, it check1, for 2, check2
                            checkbox.checked = true; 
                        }
                    });         //so it searches for HTML elements like: <input type="checkbox" id="check1">
                }              //                                        <input type="checkbox" id="check2">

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