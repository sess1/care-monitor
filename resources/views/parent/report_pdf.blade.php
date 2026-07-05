<!DOCTYPE html>
<html>
<head>
    <title>Behaviour Report - Care Monitor</title>
    <link rel="stylesheet" href="{{ public_path('css/report.css') }}">
</head>
<body>

    <!-- ===== HEADER ===== -->
    <div class="report-header">
        <h1>Care Monitor</h1>
        <p>Dyslexia Ampang Enrichment Care Centre</p>
        <h2>Behaviour Report</h2>
        <p>Report #: {{ date('Ymd') }}{{ $student->studentID ?? '000' }}</p>
    </div>

    <!-- ===== STUDENT INFORMATION ===== -->
    <div class="student-info">
        <table>
            <tr>
                <td><strong>Student Name:</strong> {{ $student->name ?? 'N/A' }}</td>
                <td><strong>Student ID:</strong> {{ $student->studentID ?? 'N/A' }}</td>
                <td><strong>Age:</strong> {{ $student->age ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><strong>Special Need:</strong> {{ $student->specialNeedType ?? 'N/A' }}</td>
                <td><strong>Severity:</strong> {{ $student->severityLevel ?? 'N/A' }}</td>
                <td><strong>Teacher:</strong> {{ $teacher_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><strong>Report Period:</strong> {{ $start_date ?? 'N/A' }} to {{ $end_date ?? 'N/A' }}</td>
                <td><strong>Generated:</strong> {{ $generated_date ?? date('d/m/Y H:i:s') }}</td>
                <td><strong>Total Records:</strong> {{ $records->count() ?? 0 }}</td>
            </tr>
        </table>
    </div>

    <!-- ===== BEHAVIOUR SUMMARY ===== -->
    <div class="summary-section">
        <h3>Behaviour Summary</h3>
        <table>
            <tr>
                <th>Total Incidents</th>
                <th>High Severity</th>
                <th>Medium Severity</th>
                <th>Low Severity</th>
                <th>Most Common</th>
            </tr>
            <tr>
                @php
                    $total = $records->count();
                    $mostCommon = $records->groupBy('behaviourType')->sortByDesc(function($group) {
                        return $group->count();
                    })->keys()->first();
                    $high = $records->where('severity', 'High')->count();
                    $medium = $records->where('severity', 'Medium')->count();
                    $low = $records->where('severity', 'Low')->count();
                @endphp
                <td><strong>{{ $total }}</strong></td>
                <td><strong>{{ $high }}</strong></td>
                <td><strong>{{ $medium }}</strong></td>
                <td><strong>{{ $low }}</strong></td>
                <td><strong>{{ $mostCommon ?? 'N/A' }}</strong></td>
            </tr>
        </table>
    </div>

    <!-- ===== BEHAVIOUR RECORDS ===== -->
    <div class="records-section">
        <h3>Behaviour Records</h3>
        @if($records->isEmpty())
            <p>No approved behaviour records found for this period.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Behaviour Type</th>
                        <th>Severity</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                    <tr>
                        <td>{{ date('d/m/Y', strtotime($record->date)) }}</td>
                        <td>{{ $record->behaviourType }}</td>
                        <td>
                            @if($record->severity == 'High')
                                High
                            @elseif($record->severity == 'Medium')
                                Medium
                            @else
                                Low
                            @endif
                        </td>
                        <td>{{ $record->description ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- ===== SEVERITY SCALE ===== -->
    <div class="scale-section">
        <h3>Severity Scale</h3>
        <ul>
            <li><strong>High:</strong> Severe behaviour that requires immediate attention</li>
            <li><strong>Medium:</strong> Moderate behaviour that needs monitoring</li>
            <li><strong>Low:</strong> Mild behaviour that can be managed with guidance</li>
        </ul>
    </div>

    <!-- ===== TEACHER'S NOTES ===== -->
    <div class="notes-section">
        <h3>Teacher's Notes</h3>
        @if(isset($teacher_notes) && $teacher_notes && $teacher_notes != 'No additional notes provided.')
            <p>{{ nl2br(e($teacher_notes)) }}</p>
        @else
            <p>No additional notes provided.</p>
        @endif
    </div>

    <!-- ===== SIGNATURES ===== -->
    <div class="signatures-section">
        <table>
            <tr>
                <td>
                    <div class="signature-line"></div>
                    <p><strong>Teacher Signature</strong></p>
                    <p>{{ $teacher_name ?? 'N/A' }}</p>
                </td>
                <td>
                    <div class="signature-line"></div>
                    <p><strong>Parent Signature</strong></p>
                    <p>_________________________</p>
                </td>
                <td>
                    <div class="signature-line"></div>
                    <p><strong>Supervisor Signature</strong></p>
                    <p>_________________________</p>
                </td>
            </tr>
        </table>
    </div>

    <!-- ===== FOOTER ===== -->
    <div class="report-footer">
        <p>
            <strong>Care Monitor</strong> — Behaviour Monitoring System
            <br>
            Dyslexia Ampang Enrichment Care Centre
            <br>
            +60 11-0685 697 | caremonitor@dyslexiaampang.edu
            <br>
            This report was generated automatically.
        </p>
    </div>

</body>
</html>