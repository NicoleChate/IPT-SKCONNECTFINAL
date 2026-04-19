<!DOCTYPE html>
<html>
<head>
    <title>Registrations Report</title>
    <style>
        body { font-family: sans-serif; }
        h1 { color: #2563eb; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #2563eb; color: white; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <h1>SKConnect - Event Registrations Report</h1>
    <p>Generated on: {{ date('F d, Y h:i A') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Event</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Registered Date</th>
                <th>Attendance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $reg)
            <tr>
                <td>{{ $reg->event->title }}</td>
                <td>{{ $reg->user->name }}</td>
                <td>{{ $reg->user->email }}</td>
                <td>{{ $reg->created_at->format('M d, Y') }}</td>
                <td>{{ ucfirst($reg->attendance_status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>SKConnect - SK Event Management System</p>
    </div>
</body>
</html>