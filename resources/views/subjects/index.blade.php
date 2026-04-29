@extends('layouts.admin')

@section('title', 'Subjects')
@section('page-title', 'Subjects Management')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Subjects</h4>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Subject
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
                <th style="background: gray;color:white;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subject as $subjects)
            <tr>
                <td>{{ $loop->index+1 }}</td>
                <td>{{ $subjects->name }}</td>
                <td>
                    <!-- Edit Button that triggers modal with data -->
                    <button type="button" class="btn btn-sm btn-warning edit-btn" 
                        data-id="{{ $subjects->id }}"
                        data-name="{{ $subjects->name }}"
                        data-bs-toggle="modal" data-bs-target="#editSubjectModal">
                        <i class="fas fa-edit"></i> 
                    </button>
                    
                    <form action="{{ route('subjects.destroy', $subjects->id) }}" method="POST" style="display:inline;">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i> 
                        </button>
                    </form>
                    <a class="btn btn-sm btn-success" href="{{ route('subjects.show', $subjects->id) }}">
                        <i class="fas fa-eye"></i> View Teacher {{-- send subjects id to subjects.show view file --}}
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Edit Subject Modal (OUTSIDE the foreach loop) -->
<div class="modal fade" id="editSubjectModal" tabindex="-1" aria-labelledby="editSubjectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSubjectModalLabel">Edit Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="editSubjectForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label text-primary fw-bold">Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Subject</button>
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
        const editForm = document.getElementById('editSubjectForm');
        const editName = document.getElementById('edit_name');
        
        // Add click event to each edit button
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Get data from button attributes
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                
                // Set form action URL with the subject ID
                editForm.action = `/subjects/${id}`;
                
                // Populate form field with subject data
                editName.value = name;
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