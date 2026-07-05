@extends('layouts.teacher')

@section('title', 'View Behaviour History')
@section('history_active', 'active')

@section('styles')
    <style>
        .filter-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .badge-pending {
            background-color: #ffc107;
            color: #000;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .badge-approved {
            background-color: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .badge-rejected {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .table th {
            background-color: #f1f5f9;
        }
    </style>
@endsection

@section('content')
    <h2>Behaviour History</h2>

    <!-- Filter Section -->
    <div class="filter-card">
        <form method="GET" action="{{ route('teacher.behaviour.history') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search by Student</label>
                <select name="student_id" class="form-control">
                    <option value="">All Students</option>
                    @foreach($students as $student)
                        <option value="{{ $student->studentID }}" {{ request('student_id') == $student->studentID ? 'selected' : '' }}>
                            {{ $student->name }} ({{ $student->studentID }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date From</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date To</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All</option>
                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                    <option value="APPROVED" {{ request('status') == 'APPROVED' ? 'selected' : '' }}>Approved</option>
                    <option value="REJECTED" {{ request('status') == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">SEARCH</button>
            </div>
        </form>
    </div>

    <!-- Records Table -->
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Special Needs</th>
                    <th>Behaviour</th>
                    <th>Severity</th>
                    <th>Status</th>
                    <th>Recorded By</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                @php
                    $student = \App\Models\Student::where('studentID', $record->studentID)->first();
                @endphp
                <tr>
                    <td>{{ $record->date }}</td>
                    <td>{{ $record->studentID }}</td>
                    <td>{{ $student->name ?? $record->studentID }}</td>
                    <td>{{ $student->specialNeedType ?? '-' }}</td>
                    <td>{{ $record->behaviourType }}</td>
                    <td>{{ $record->severity }}</td>
                    <td>
                        @if($record->status == 'PENDING')
                            <span class="badge-pending">PENDING</span>
                        @elseif($record->status == 'APPROVED')
                            <span class="badge-approved">APPROVED</span>
                        @else
                            <span class="badge-rejected">REJECTED</span>
                        @endif
                    </td>
                    <td>{{ $record->teacherID }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">No behaviour records found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $records->appends(request()->query())->links() }}
    </div>
@endsection