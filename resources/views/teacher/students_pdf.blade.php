<!DOCTYPE html>
<html>
<head>
    <title>Student List - Care Monitor</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; color: #1E88E5; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #1E88E5; color: white; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <h2>Care Monitor - Student List</h2>
    <p>Generated on: {{ date('d/m/Y') }}</p>

    <table>
        <thead>
            <tr>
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

    <div class="footer">
        <p>Care Monitor - Behaviour Monitoring System</p>
    </div>
</body>
</html>