@extends('layouts.supervisor')

@section('title', 'Approve Behaviour Report')
@section('approve_active', 'active')

@section('styles')
    <style>
        .action-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        .action-bar .btn {
            padding: 8px 20px;
            font-size: 13px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .action-bar .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .table-container {
            background: #fff;
            border-radius: 12px;
            padding: 0px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .table-container table {
            min-width: 700px;
            width: 100%;
            margin-bottom: 0;
        }
        .table-container table thead th {
            padding: 12px 15px;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #dee2e6;
            white-space: nowrap;
        }
        .table-container table tbody td {
            padding: 10px 15px;
            vertical-align: middle;
            font-size: 14px;
            border-bottom: 1px solid #e9ecef;
        }
        .table-container table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }
        .table-container table tbody tr:last-child td {
            border-bottom: none;
        }
        .table-container table input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
        .badge-high {
            background-color: #dc3545;
            color: #fff;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-medium {
            background-color: #ffc107;
            color: #1a2a3a;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-low {
            background-color: #28a745;
            color: #fff;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
    <h2>Approve Behaviour Reports - PENDING Records</h2>

    <!-- ===== ACTION BAR ===== -->
    <div class="action-bar">
        <button type="button" class="btn btn-success" id="approveBtn">✓ APPROVE SELECTED</button>
        <button type="button" class="btn btn-danger" id="rejectBtn">✗ REJECT SELECTED</button>
    </div>

    <!-- ===== TABLE ===== -->
    <div class="table-container">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Behaviour</th>
                    <th>Severity</th>
                    <th>Description</th>
                    <th>Recorded By</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $pendingRecords = \App\Models\BehaviourRecord::where('status', 'PENDING')
                        ->orderBy('created_at', 'desc')
                        ->get();
                @endphp
                @forelse($pendingRecords as $record)
                @php
                    $student = \App\Models\Student::where('studentID', $record->studentID)->first();
                @endphp
                <tr>
                    <td><input type="checkbox" class="recordCheckbox" name="record_ids[]" value="{{ $record->id }}"></td>
                    <td>{{ $record->date }}</td>
                    <td>{{ $student->name ?? $record->studentID }}</td>
                    <td>{{ $record->behaviourType }}</td>
                    <td>
                        @if($record->severity == 'High')
                            <span class="badge-high">{{ $record->severity }}</span>
                        @elseif($record->severity == 'Medium')
                            <span class="badge-medium">{{ $record->severity }}</span>
                        @else
                            <span class="badge-low">{{ $record->severity }}</span>
                        @endif
                    </td>
                    <td>{{ $record->description ?? '-' }}</td>
                    <td>{{ $record->teacherID }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No pending records found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ===== APPROVE MODAL ===== -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">✓ Approve Records</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to approve <strong id="approveCount"></strong> record(s)?</p>
                    <p class="text-success">This will notify the teacher that the records have been approved.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="submitApprove()">Approve</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== REJECT MODAL ===== -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">✗ Reject Records</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to reject <strong id="rejectCount"></strong> record(s)?</p>
                    <p class="text-danger">This will notify the teacher that the records have been rejected.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="submitReject()">Reject</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== HIDDEN FORM ===== -->
    <form id="actionForm" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="record_ids" id="action_ids">
    </form>

    <!-- ===== JAVASCRIPT ===== -->
    <script>
        // ===== SELECT ALL =====
        document.addEventListener('DOMContentLoaded', function() {
            var selectAll = document.getElementById('selectAll');
            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    var isChecked = this.checked;
                    var checkboxes = document.querySelectorAll('.recordCheckbox');
                    for (var i = 0; i < checkboxes.length; i++) {
                        checkboxes[i].checked = isChecked;
                    }
                });
            }

            // ===== APPROVE BUTTON =====
            document.getElementById('approveBtn').addEventListener('click', function() {
                var selected = document.querySelectorAll('.recordCheckbox:checked');
                if (selected.length === 0) {
                    alert('Please select at least one record to approve.');
                    return;
                }

                var ids = [];
                for (var i = 0; i < selected.length; i++) {
                    ids.push(selected[i].value);
                }
                document.getElementById('approveCount').innerText = selected.length;
                document.getElementById('action_ids').value = ids.join(',');

                var modal = new bootstrap.Modal(document.getElementById('approveModal'));
                modal.show();
            });

            // ===== REJECT BUTTON =====
            document.getElementById('rejectBtn').addEventListener('click', function() {
                var selected = document.querySelectorAll('.recordCheckbox:checked');
                if (selected.length === 0) {
                    alert('Please select at least one record to reject.');
                    return;
                }

                var ids = [];
                for (var i = 0; i < selected.length; i++) {
                    ids.push(selected[i].value);
                }
                document.getElementById('rejectCount').innerText = selected.length;
                document.getElementById('action_ids').value = ids.join(',');

                var modal = new bootstrap.Modal(document.getElementById('rejectModal'));
                modal.show();
            });
        });

        // ===== SUBMIT APPROVE (Global function) =====
        function submitApprove() {
            var form = document.getElementById('actionForm');
            form.action = '{{ route("supervisor.approve") }}';
            form.submit();
        }

        // ===== SUBMIT REJECT (Global function) =====
        function submitReject() {
            var form = document.getElementById('actionForm');
            form.action = '{{ route("supervisor.reject") }}';
            form.submit();
        }
    </script>
@endsection