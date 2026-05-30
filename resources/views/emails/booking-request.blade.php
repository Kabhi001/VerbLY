<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Booking Request</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4F46E5;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
        }
        .booking-details {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .detail-row {
            margin: 10px 0;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-label {
            font-weight: bold;
            color: #6b7280;
            font-size: 14px;
        }
        .detail-value {
            color: #111827;
            font-size: 16px;
            margin-top: 5px;
        }
        .button {
            display: inline-block;
            background-color: #10b981;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            color: #6b7280;
            font-size: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Booking Request</h1>
    </div>
    
    <div class="content">
        <p>Hello {{ $booking->tutor->name }},</p>
        
        <p>You have received a new booking request from a student on VerbLY!</p>
        
        <div class="booking-details">
            <h2 style="margin-top: 0; color: #4F46E5;">Booking Details</h2>
            
            <div class="detail-row">
                <div class="detail-label">Student Name</div>
                <div class="detail-value">{{ $booking->student->name }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Student Email</div>
                <div class="detail-value">{{ $booking->student->email }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Date & Time</div>
                <div class="detail-value">
                    {{ $booking->start_time->format('l, F j, Y') }}<br>
                    {{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}
                </div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Duration</div>
                <div class="detail-value">{{ $booking->start_time->diffInHours($booking->end_time) }} hour(s)</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Amount</div>
                <div class="detail-value">${{ number_format($booking->amount, 2) }}</div>
            </div>
            
            @if($booking->notes)
            <div class="detail-row">
                <div class="detail-label">Student Notes</div>
                <div class="detail-value">{{ $booking->notes }}</div>
            </div>
            @endif
        </div>
        
        <p style="text-align: center;">
            <a href="{{ route('bookings.show', $booking) }}" class="button">
                View & Approve Booking
            </a>
        </p>
        
        <p style="color: #6b7280; font-size: 14px;">
            Please review this booking request and approve or decline it at your earliest convenience.
        </p>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} VerbLY. All rights reserved.</p>
        <p>This is an automated notification. Please do not reply to this email.</p>
    </div>
</body>
</html>
