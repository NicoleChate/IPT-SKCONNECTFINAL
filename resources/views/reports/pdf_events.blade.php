<!DOCTYPE html>
<html>
<head>
    <title>Events Report</title>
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
    <h1>SKConnect - Events Report</h1>
    <p>Generated on: {{ date('F d, Y h:i A') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Venue</th>
                <th>Registrations</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
            <tr>
                <td>{{ $event->title }}</td>
                <td>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</td>
                <td>{{ $event->venue }}</td>
                <td>{{ $event->registrations_count }}</td>
                <td>{{ ucfirst($event->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>SKConnect - SK Event Management System</p>
    </div>
</body>
</html>