@extends('layouts.admin')

@section('title', 'Teachers')
@section('page-title', 'Teachers Management')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Teachers</h4>
    <a href="{{ route('teachers.create') }}" class="btn btn-primary">
        Add New Teacher
    </a>
</div>

@if (session('status'))
<div class="alert status-alert alert-success">{{session('status')}}</div>
@endif

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th class="bg-secondary text-white">ID</th>
                <th class="bg-secondary text-white">Name</th>
                <th class="bg-secondary text-white">Email</th>
                <th class="bg-secondary text-white">Teaching Subjects</th>
                <th class="bg-secondary text-white">Department</th>
                <th class="bg-secondary text-white">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($teachers_data as $data)
            <tr>
                <td>{{$loop->index+1}}</td>
                <td class="text-secondary fw-bold"><i class="fa fa-user"></i> {{$data->name}}</td>
                <td>{{$data->email}}</td>
                <td>
                    @foreach($data->subjects as $subject)
                        <span class="badge bg-primary bg-opacity-10 text-secondary rounded-pill px-2 py-1" >{{ $subject->name }}</span>
                    @endforeach
                </td>
                @php
                $department = $departmentData->where('id', $data->department_id)->first();
                @endphp
                <td><span class="badge bg-info bg-opacity-10 text-secondary rounded-pill px-2 py-1" style="font-size: 0.8rem;">{{ $department->name ?? $data->department_id }}</span></td>
                <td>
                    <div class="d-flex gap-1">
                        <!-- Edit Button with data attributes-->
                        <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="{{$data->id}}"
                            data-name="{{$data->name}}" 
                            data-email="{{$data->email}}" 
                            data-department="{{$data->department_id}}"
                            data-subjects="{{ $data->subjects->pluck('id')->join(',') }}"
                            data-bs-toggle="modal" data-bs-target="#editTeacherModal">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{route('teachers.destroy',$data->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Single Edit Modal for all teachers -->
<div class="modal fade " id="editTeacherModal" tabindex="-1" aria-labelledby="editTeacherModalLabel" aria-hidden="true">
    <div class="modal-dialog ">
        <div class="modal-content ">
            <div class="modal-header">
                <h5 class="modal-title" id="editTeacherModalLabel">Edit Teacher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{route('teachers.update', $data->id)}}" method="POST" id="editTeacherForm">
                @csrf
                @method('PUT')
                <div class="modal-body col-md-12">
                    <div class="mb-3">
                        <label class="form-label text-primary fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-primary fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" id="edit_email" required>
                    </div>

                    {{-- ==== Department --}}
                    <div class="mb-3">
                        <label class="form-label text-primary fw-bold">Department</label>
                        <select required class="form-select" name="department_id" id="edit_department">
                            <option value="" disabled>-- Choose an option --</option>

                            @foreach ($departmentData as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                            @endforeach

                        </select>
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
                    <button type="submit" class="btn btn-primary">Update Teacher</button>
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
        const editForm = document.getElementById('editTeacherForm');
        const editName = document.getElementById('edit_name');
        const editEmail = document.getElementById('edit_email');
        const editDepartment = document.getElementById('edit_department');
        
        // Add click event to each edit button
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Get data from button attributes
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const email = this.getAttribute('data-email');
                const department = this.getAttribute('data-department');
                const subjects = this.getAttribute('data-subjects');
                
                // Set form action URL with the teacher ID
                editForm.action = `/teachers/${id}`;
                
                // Populate form fields with teacher data
                editName.value = name;
                editEmail.value = email;
                editDepartment.value = department;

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

        // Timeout for alert
        setTimeout(function() {
            const alert = document.querySelector('.status-alert');
            if (alert) {
                alert.style.display = 'none';
            }
        }, 5000);
    });
</script>
@endpush