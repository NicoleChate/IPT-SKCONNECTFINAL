<!DOCTYPE html>
<html>
<head>
    <title>Reply to Your Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e5e7eb; border-radius: 10px;">
        
        <div style="text-align: center; border-bottom: 2px solid #2563eb; padding-bottom: 15px; margin-bottom: 20px;">
            <h1 style="color: #2563eb; margin: 0;"> SKConnect</h1>
            <p style="color: #6b7280; margin: 5px 0 0;">Sangguniang Kabataan Support</p>
        </div>
        
        <h2 style="color: #374151;">Hello {{ $user->name }},</h2>
        
        <p>You have received a reply to your inquiry:</p>
        
        <div style="background-color: #f3f4f6; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 0 0 10px 0;"><strong>Your inquiry:</strong></p>
            <p style="margin: 0;">{{ $inquiry->message }}</p>
        </div>
        
        <div style="background-color: #dcfce7; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 0 0 10px 0;"><strong>Admin's reply:</strong></p>
            <p style="margin: 0;">{{ $inquiry->reply }}</p>
        </div>
        
        <p style="margin-top: 20px;">If you have more questions, feel free to send another inquiry.</p>
        
        <p>Thank you for reaching out!</p>
        
        <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; margin-top: 20px; text-align: center;">
            <p style="color: #9ca3af; font-size: 12px;">SKConnect - SK Event Management System</p>
        </div>
        
    </div>
</body>
</html>