@extends('layouts.supervisor')

@section('title', 'Manage Behaviour Options')
@section('behaviour_options_active', 'active')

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
    <h2>Manage Behaviour Options</h2>

    <div class="mb-3 d-flex gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ ADD NEW BEHAVIOUR</button>
        <button type="button" class="btn btn-warning" id="editSelectedBtn">✏️ EDIT</button>
        <button type="button" class="btn btn-danger" id="deleteSelectedBtn">🗑️ DELETE SELECTED</button>
    </div>

    <form id="behaviourForm">
        @csrf
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>ID</th>
                    <th>Behaviour Type</th>
                    <th>Default Severity</th>
                    <th>Applicable For</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($options as $option)
                <tr>
                    <td><input type="checkbox" class="behaviourCheckbox" value="{{ $option->id }}"
                        data-id="{{ $option->id }}"
                        data-behaviour="{{ $option->behaviourType }}"
                        data-severity="{{ $option->severityLevel }}"
                        data-special="{{ $option->special_need_type_id }}"
                        data-active="{{ $option->isActive }}"></td>
                    <td>{{ $option->id }}</td>
                    <td>{{ $option->behaviourType }}</td>
                    <td>{{ $option->severityLevel }}</td>
                    <td>{{ $option->specialNeedType->name ?? 'N/A' }}</td>
                    <td>
                        @if($option->isActive)
                            <span class="badge-active">Active</span>
                        @else
                            <span class="badge-inactive">Inactive</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">No behaviour options found.</td>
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
                    <h5 class="modal-title">Add New Behaviour Option</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('supervisor.behaviour.options.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Behaviour Type</label>
                            <input type="text" name="behaviourType" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Default Severity Level</label>
                            <select name="severityLevel" class="form-control" required>
                                <option value="Low">Low</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Applicable For (Special Need)</label>
                            <select name="special_need_type_id" class="form-control" required>
                                <option value="">-- Select Special Need --</option>
                                @foreach($specialNeeds as $need)
                                    <option value="{{ $need->id }}">{{ $need->name }}</option>
                                @endforeach
                            </select>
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
                    <h5 class="modal-title">Edit Behaviour Option</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" name="behaviour_id" id="edit_id">
                        <div class="mb-3">
                            <label>Behaviour Type</label>
                            <input type="text" name="behaviourType" id="edit_behaviour" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Default Severity Level</label>
                            <select name="severityLevel" id="edit_severity" class="form-control" required>
                                <option value="Low">Low</option>
                                <option value="Medium">Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Applicable For (Special Need)</label>
                            <select name="special_need_type_id" id="edit_special" class="form-control" required>
                                @foreach($specialNeeds as $need)
                                    <option value="{{ $need->id }}">{{ $need->name }}</option>
                                @endforeach
                            </select>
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
                    <h5 class="modal-title">Delete Behaviour Options</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="deleteCount"></strong> behaviour option(s)?</p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="behaviour_ids" id="delete_ids">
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
            document.querySelectorAll('.behaviourCheckbox').forEach(function(cb) {
                cb.checked = document.getElementById('selectAll').checked;
            });
        });

        // Edit Selected (only one can be edited at a time)
        document.getElementById('editSelectedBtn').addEventListener('click', function() {
            let selected = document.querySelectorAll('.behaviourCheckbox:checked');
            if (selected.length === 0) {
                alert('Please select a behaviour to edit.');
                return;
            }
            if (selected.length > 1) {
                alert('Please select only one behaviour to edit.');
                return;
            }
            
            let behaviour = selected[0];
            document.getElementById('editForm').action = '/supervisor/behaviour-options/update/' + behaviour.value;
            document.getElementById('edit_id').value = behaviour.dataset.id;
            document.getElementById('edit_behaviour').value = behaviour.dataset.behaviour;
            document.getElementById('edit_severity').value = behaviour.dataset.severity;
            document.getElementById('edit_special').value = behaviour.dataset.special;
            document.getElementById('edit_active').checked = behaviour.dataset.active == '1';
            
            new bootstrap.Modal(document.getElementById('editModal')).show();
        });

        // Delete Selected (multiple)
        document.getElementById('deleteSelectedBtn').addEventListener('click', function() {
            let selected = document.querySelectorAll('.behaviourCheckbox:checked');
            if (selected.length === 0) {
                alert('Please select at least one behaviour to delete.');
                return;
            }
            
            let ids = [];
            selected.forEach(function(cb) {
                ids.push(cb.value);
            });
            document.getElementById('delete_ids').value = ids.join(',');
            document.getElementById('deleteCount').innerText = selected.length;
            document.getElementById('deleteForm').action = '/supervisor/behaviour-options/bulk-delete';
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    </script>
@endsection