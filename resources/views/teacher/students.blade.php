@extends('layouts.teacher')

@section('title', 'Manage Student Info')
@section('students_active', 'active')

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
    @php
        $specialNeeds = \App\Models\SpecialNeedType::where('isActive', true)->orderBy('name')->get();
    @endphp

    <h2>Manage Student Information</h2>

    <div class="mb-3 d-flex gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">+ ADD NEW STUDENT</button>
        <button type="button" class="btn btn-warning" id="editSelectedBtn">✏️ EDIT</button>
        <button type="button" class="btn btn-danger" id="deleteSelectedBtn">🗑️ DELETE</button>
        <a href="{{ url('/teacher/students/export-pdf') }}" class="btn btn-secondary">📄 GENERATE STUDENT LIST</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th><input type="checkbox" id="selectAll"></th>
                <th>Student ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Date of Birth</th>
                <th>Special Needs</th>
                <th>Severity</th>
                <th>Teacher</th>
                <th>Parent Name</th>
                <th>Parent Phone</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td><input type="checkbox" class="studentCheckbox" value="{{ $student->studentID }}" 
                    data-studentid="{{ $student->studentID }}"
                    data-name="{{ $student->name }}"
                    data-age="{{ $student->age }}"
                    data-dob="{{ $student->dateOfBirth }}"
                    data-special="{{ $student->specialNeedType }}"
                    data-severity="{{ $student->severityLevel }}"
                    data-teacher="{{ $student->teacherID }}"
                    data-parentname="{{ $student->parentName }}"
                    data-parentphone="{{ $student->parentPhone }}"></td>
                <td>{{ $student->studentID }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->age }}</td>
                <td>{{ $student->dateOfBirth ?? '-' }}</td>
                <td>{{ $student->specialNeedType }}</td>
                <td>{{ $student->severityLevel }}</td>
                <td>{{ $student->teacherID }}</td>
                <td>{{ $student->parentName ?? '-' }}</td>
                <td>{{ $student->parentPhone ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Single Edit Modal (reused for all students) -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="studentID" id="edit_studentID">
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Age</label>
                            <input type="number" name="age" id="edit_age" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Date of Birth</label>
                            <input type="date" name="dateOfBirth" id="edit_dob" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Special Need Type</label>
                            <select name="specialNeedType" id="edit_special" class="form-control" required>
                                @foreach($specialNeeds as $need)
                                    <option value="{{ $need->name }}">{{ $need->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Severity Level</label>
                            <select name="severityLevel" id="edit_severity" class="form-control" required>
                                <option value="Mild">Mild</option>
                                <option value="Moderate">Moderate</option>
                                <option value="Severe">Severe</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Teacher Assigned</label>
                            <select name="teacherID" id="edit_teacher" class="form-control" required>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->teacherID }}">{{ $teacher->fullName }} ({{ $teacher->teacherID }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Parent Name</label>
                            <input type="text" name="parentName" id="edit_parentName" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Parent Phone</label>
                            <input type="text" name="parentPhone" id="edit_parentPhone" class="form-control">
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

    <!-- Add Student Modal -->
    <div class="modal fade" id="addStudentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ url('/teacher/students/store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Age</label>
                            <input type="number" name="age" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Date of Birth</label>
                            <input type="date" name="dateOfBirth" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Special Need Type</label>
                            <select name="specialNeedType" class="form-control" required>
                                @foreach($specialNeeds as $need)
                                    <option value="{{ $need->name }}">{{ $need->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Severity Level</label>
                            <select name="severityLevel" class="form-control" required>
                                <option value="Mild">Mild</option>
                                <option value="Moderate">Moderate</option>
                                <option value="Severe">Severe</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Teacher Assigned</label>
                            <select name="teacherID" class="form-control" required>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->teacherID }}">{{ $teacher->fullName }} ({{ $teacher->teacherID }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Parent Name</label>
                            <input type="text" name="parentName" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Parent Phone</label>
                            <input type="text" name="parentPhone" class="form-control">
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

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Students</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="deleteCount"></strong> student(s)?</p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" action="{{ url('/teacher/students/delete-multiple') }}">
                        @csrf
                        <input type="hidden" name="student_ids" id="delete_ids">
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
            document.querySelectorAll('.studentCheckbox').forEach(function(cb) {
                cb.checked = document.getElementById('selectAll').checked;
            });
        });

        // Edit Selected (top button)
        document.getElementById('editSelectedBtn').addEventListener('click', function() {
            let selected = document.querySelectorAll('.studentCheckbox:checked');
            if (selected.length === 0) {
                alert('Please select a student to edit.');
                return;
            }
            if (selected.length > 1) {
                alert('Please select only one student to edit.');
                return;
            }
            
            let student = selected[0];
            
            // Set form action
            document.getElementById('editForm').action = '/teacher/students/update/' + student.dataset.studentid;
            
            // Populate form fields
            document.getElementById('edit_studentID').value = student.dataset.studentid;
            document.getElementById('edit_name').value = student.dataset.name;
            document.getElementById('edit_age').value = student.dataset.age;
            document.getElementById('edit_dob').value = student.dataset.dob || '';
            document.getElementById('edit_special').value = student.dataset.special;
            document.getElementById('edit_severity').value = student.dataset.severity;
            document.getElementById('edit_teacher').value = student.dataset.teacher;
            document.getElementById('edit_parentName').value = student.dataset.parentname || '';
            document.getElementById('edit_parentPhone').value = student.dataset.parentphone || '';
            
            // Show modal
            new bootstrap.Modal(document.getElementById('editModal')).show();
        });

        // Delete Selected (top button)
        document.getElementById('deleteSelectedBtn').addEventListener('click', function() {
            let selected = document.querySelectorAll('.studentCheckbox:checked');
            if (selected.length === 0) {
                alert('Please select at least one student to delete.');
                return;
            }
            
            let ids = [];
            selected.forEach(function(cb) {
                ids.push(cb.value);
            });
            document.getElementById('delete_ids').value = ids.join(',');
            document.getElementById('deleteCount').innerText = selected.length;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    </script>
@endsection