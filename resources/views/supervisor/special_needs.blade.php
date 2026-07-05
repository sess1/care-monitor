@extends('layouts.supervisor')

@section('title', 'Manage Special Needs')
@section('special_needs_active', 'active')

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
        .badge-active {
            background-color: #28a745;
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 11px;
        }
        .badge-inactive {
            background-color: #6c757d;
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 11px;
        }
    </style>
@endsection

@section('content')
    <h2>Manage Special Needs Types</h2>

    <div class="mb-3 d-flex gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ ADD NEW SPECIAL NEED</button>
        <button type="button" class="btn btn-warning" id="editSelectedBtn">✏️ EDIT</button>
        <button type="button" class="btn btn-danger" id="deleteSelectedBtn">🗑️ DELETE SELECTED</button>
    </div>

    <form id="specialNeedForm">
        @csrf
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>ID</th>
                    <th>Special Need Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($specialNeeds as $need)
                <tr>
                    <td><input type="checkbox" class="specialNeedCheckbox" value="{{ $need->id }}"
                        data-id="{{ $need->id }}"
                        data-name="{{ $need->name }}"
                        data-active="{{ $need->isActive }}"></td>
                    <td>{{ $need->id }}</td>
                    <td>{{ $need->name }}</td>
                    <td>
                        @if($need->isActive)
                            <span class="badge-active">Active</span>
                        @else
                            <span class="badge-inactive">Inactive</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No special needs types found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </form>

    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Special Need</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('supervisor.special.needs.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Special Need Type</label>
                            <input type="text" name="name" class="form-control" required>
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

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Special Need</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" name="special_need_id" id="edit_id">
                        <div class="mb-3">
                            <label>Special Need Type</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="isActive" class="form-check-input" id="edit_active" value="1">
                            <label class="form-check-label" for="edit_active">Active</label>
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
                    <h5 class="modal-title">Delete Special Needs</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="deleteCount"></strong> special need(s)?</p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="special_need_ids" id="delete_ids">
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
            document.querySelectorAll('.specialNeedCheckbox').forEach(function(cb) {
                cb.checked = document.getElementById('selectAll').checked;
            });
        });

        // Edit Selected (only one can be edited at a time)
        document.getElementById('editSelectedBtn').addEventListener('click', function() {
            let selected = document.querySelectorAll('.specialNeedCheckbox:checked');
            if (selected.length === 0) {
                alert('Please select a special need to edit.');
                return;
            }
            if (selected.length > 1) {
                alert('Please select only one special need to edit.');
                return;
            }
            
            let need = selected[0];
            document.getElementById('editForm').action = '/supervisor/special-needs/update/' + need.value;
            document.getElementById('edit_id').value = need.dataset.id;
            document.getElementById('edit_name').value = need.dataset.name;
            document.getElementById('edit_active').checked = need.dataset.active == '1';
            
            new bootstrap.Modal(document.getElementById('editModal')).show();
        });

        // Delete Selected (multiple)
        document.getElementById('deleteSelectedBtn').addEventListener('click', function() {
            let selected = document.querySelectorAll('.specialNeedCheckbox:checked');
            if (selected.length === 0) {
                alert('Please select at least one special need to delete.');
                return;
            }
            
            let ids = [];
            selected.forEach(function(cb) {
                ids.push(cb.value);
            });
            document.getElementById('delete_ids').value = ids.join(',');
            document.getElementById('deleteCount').innerText = selected.length;
            document.getElementById('deleteForm').action = '/supervisor/special-needs/bulk-delete';
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    </script>
@endsection