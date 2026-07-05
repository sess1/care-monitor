@extends('layouts.supervisor')

@section('title', 'Manage Teacher Info')
@section('teachers_active', 'active')

@section('styles')
    <style>
        .btn-edit {
            background-color: #ffc107;
            color: #000;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
        }
    </style>
@endsection

@section('content')
    <h2>Manage Teacher Information</h2>

    <div class="mb-3 d-flex gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTeacherModal">+ ADD NEW TEACHER</button>
        <button type="button" class="btn btn-warning" id="editSelectedBtn">✏️ EDIT</button>
        <button type="button" class="btn btn-danger" id="deleteSelectedBtn">🗑️ DELETE SELECTED</button>
        <a href="{{ route('supervisor.teachers.export') }}" class="btn btn-secondary">📄 EXPORT TEACHER LIST</a>
    </div>

    <form id="teacherForm">
        @csrf
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>Teacher ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Department</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teachers as $teacher)
                <tr>
                    <td><input type="checkbox" class="teacherCheckbox" value="{{ $teacher->teacherID }}" 
                        data-id="{{ $teacher->teacherID }}"
                        data-name="{{ $teacher->fullName }}"
                        data-email="{{ $teacher->email }}"
                        data-phone="{{ $teacher->phoneNumber }}"
                        data-dept="{{ $teacher->department }}"></td>
                    <td>{{ $teacher->teacherID }}</td>
                    <td>{{ $teacher->fullName }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>{{ $teacher->phoneNumber }}</td>
                    <td>{{ $teacher->department }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </form>

    <!-- Add Teacher Modal -->
    <div class="modal fade" id="addTeacherModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('supervisor.teachers.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="fullName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Phone Number</label>
                            <input type="text" name="phoneNumber" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Department</label>
                            <select name="department" class="form-control" required>
                                <option value="Special Needs">Special Needs</option>
                                <option value="General">General</option>
                            </select>
                        </div>
                        <div class="alert alert-info">
                            <small>Default password: <strong>password123</strong> (Teacher can change after login)</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Teacher Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="teacherID" id="edit_id">
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="fullName" id="edit_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Phone Number</label>
                            <input type="text" name="phoneNumber" id="edit_phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Department</label>
                            <select name="department" id="edit_dept" class="form-control" required>
                                <option value="Special Needs">Special Needs</option>
                                <option value="General">General</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Teachers</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="deleteCount"></strong> teacher(s)?</p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        <input type="hidden" name="teacher_ids" id="delete_ids">
                        <button type="submit" class="btn btn-danger">Confirm Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== SCRIPT DIRECTLY IN CONTENT (NOT IN SCRIPTS SECTION) ===== -->
    <script>
        // Select All
        document.getElementById('selectAll').addEventListener('change', function() {
            document.querySelectorAll('.teacherCheckbox').forEach(function(cb) {
                cb.checked = document.getElementById('selectAll').checked;
            });
        });

        // Edit Selected (only one teacher can be edited at a time)
        document.getElementById('editSelectedBtn').addEventListener('click', function() {
            let selected = document.querySelectorAll('.teacherCheckbox:checked');
            if (selected.length === 0) {
                alert('Please select a teacher to edit.');
                return;
            }
            if (selected.length > 1) {
                alert('Please select only one teacher to edit.');
                return;
            }
            
            let teacher = selected[0];
            document.getElementById('editForm').action = '/supervisor/teachers/update/' + teacher.value;
            document.getElementById('edit_id').value = teacher.dataset.id;
            document.getElementById('edit_name').value = teacher.dataset.name;
            document.getElementById('edit_email').value = teacher.dataset.email;
            document.getElementById('edit_phone').value = teacher.dataset.phone;
            document.getElementById('edit_dept').value = teacher.dataset.dept;
            
            new bootstrap.Modal(document.getElementById('editModal')).show();
        });

        // Delete Selected (multiple teachers)
        document.getElementById('deleteSelectedBtn').addEventListener('click', function() {
            let selected = document.querySelectorAll('.teacherCheckbox:checked');
            if (selected.length === 0) {
                alert('Please select at least one teacher to delete.');
                return;
            }
            
            let ids = [];
            selected.forEach(function(cb) {
                ids.push(cb.value);
            });
            document.getElementById('delete_ids').value = ids.join(',');
            document.getElementById('deleteCount').innerText = selected.length;
            document.getElementById('deleteForm').action = '/supervisor/teachers/delete-multiple';
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    </script>
@endsection