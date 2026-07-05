<!DOCTYPE html>
<html>
<head>
    <title>Teacher List - Care Monitor</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; color: #28a745; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #28a745; color: white; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <h2>Care Monitor - Teacher List</h2>
    <p>Generated on: {{ date('d/m/Y') }}</p>

    <table>
        <thead>
            <tr><th>Teacher ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Department</th></tr>
        </thead>
        <tbody>
            @foreach($teachers as $teacher)
            <tr>
                <td>{{ $teacher->teacherID }}</td>
                <td>{{ $teacher->fullName }}</td>
                <td>{{ $teacher->email }}</td>
                <td>{{ $teacher->phoneNumber }}</td>
                <td>{{ $teacher->department }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Care Monitor - Behaviour Monitoring System</p>
    </div>
</body>
</html>