<!DOCTYPE html>
<html>
<head>
    <title>Event Registration Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e5e7eb; border-radius: 10px;">
        
       
        <div style="text-align: center; border-bottom: 2px solid #2563eb; padding-bottom: 15px; margin-bottom: 20px;">
            <h1 style="color: #2563eb; margin: 0;">🎉 SKConnect 🎉</h1>
            <p style="color: #6b7280; margin: 5px 0 0;">Sangguniang Kabataan Event Management System</p>
        </div>
        
        
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="color: #374151;">Registration Confirmed! ✅</h2>
            <p style="font-size: 16px; color: #4b5563;">Hello <strong style="color: #2563eb;">{{ $user->name }}</strong>,</p>
        </div>
        
       
        <div style="background-color: #f3f4f6; padding: 20px; border-radius: 10px; margin: 15px 0;">
            <h3 style="margin: 0 0 15px 0; color: #1f2937;">📌 Event Details</h3>
            <p style="margin: 8px 0;"><strong>🎪 Event:</strong> {{ $event->title }}</p>
            <p style="margin: 8px 0;"><strong>📅 Date:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}</p>
            <p style="margin: 8px 0;"><strong>📍 Venue:</strong> {{ $event->venue }}</p>
            <p style="margin: 8px 0;"><strong>⏰ Time:</strong> 8:00 AM - 5:00 PM</p>
        </div>
        
        <!-- QR Code Message -->
        <div style="text-align: center; margin: 20px 0;">
            <p style="font-size: 16px; color: #4b5563;">📱 Your QR ticket is attached to this email.</p>
            <p style="font-size: 14px; color: #6b7280;">Please present this QR code on the event day for entry.</p>
        </div>
        
        <!-- Reminders -->
        <div style="background-color: #fef3c7; padding: 15px; border-radius: 10px; margin: 15px 0;">
            <p style="margin: 0; color: #92400e;">⚠️ <strong>Reminders:</strong></p>
            <ul style="margin: 10px 0 0 20px; color: #92400e;">
                <li>Please arrive 30 minutes before the event starts</li>
                <li>Bring a valid ID for verification</li>
                <li>Present your QR code (printed or on phone)</li>
                <li>Follow health and safety protocols</li>
            </ul>
        </div>
        
      
        <div style="text-align: center; margin: 20px 0;">
            <p style="font-size: 16px; color: #2563eb;">🎊 Thank you for registering!</p>
            <p style="font-size: 14px; color: #6b7280;">See you at the event! 🇵🇭</p>
        </div>
        
     
        <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; margin-top: 20px; text-align: center;">
            <p style="color: #9ca3af; font-size: 12px;">SKConnect - SK Event Management System</p>
            <p style="color: #9ca3af; font-size: 11px;">For concerns, please contact your SK Officials</p>
        </div>
        
    </div>
</body>
</html>