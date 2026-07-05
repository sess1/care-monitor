<!DOCTYPE html>
<html>
<head>
    <title>All Behaviour Reports - Care Monitor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            text-align: center;
            color: #28a745;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        th {
            background-color: #28a745;
            color: white;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 10px;
            color: #666;
        }
        .badge-pending { color: #ffc107; font-weight: bold; }
        .badge-approved { color: #28a745; font-weight: bold; }
        .badge-rejected { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Care Monitor - All Behaviour Reports</h2>
    <p>Generated on: {{ date('d/m/Y H:i:s') }}</p>
    <p>Filters Applied: 
        @if(request('status') && request('status') != 'all') Status: {{ request('status') }}, @endif
        @if(request('start_date')) From: {{ request('start_date') }}, @endif
        @if(request('end_date')) To: {{ request('end_date') }}, @endif
        @if(request('teacher_id')) Teacher: {{ request('teacher_id') }}, @endif
        @if(request('student_id')) Student: {{ request('student_id') }}, @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Student ID</th>
                <th>Student Name</th>
                <th>Behaviour</th>
                <th>Severity</th>
                <th>Status</th>
                <th>Recorded By</th>
                <th>Approved By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
            @php
                $student = \App\Models\Student::where('studentID', $record->studentID)->first();
                $approvedBy = $record->approvedBy ? \App\Models\Supervisor::where('supervisorID', $record->approvedBy)->first() : null;
            @endphp
            <tr>
                <td>{{ $record->date }}</td>
                <td>{{ $record->studentID }}</td>
                <td>{{ $student->name ?? $record->studentID }}</td>
                <td>{{ $record->behaviourType }}</td>
                <td>{{ $record->severity }}</td>
                <td>
                    @if($record->status == 'PENDING') PENDING
                    @elseif($record->status == 'APPROVED') APPROVED
                    @else REJECTED
                    @endif
                </td>
                <td>{{ $record->teacherID }}</td>
                <td>{{ $approvedBy ? $approvedBy->fullName . ' (' . $record->approvedBy . ')' : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Care Monitor - Behaviour Monitoring System | Total Records: {{ $records->count() }}</p>
    </div>
</body>
</html>