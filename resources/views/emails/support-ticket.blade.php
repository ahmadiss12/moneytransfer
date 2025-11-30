<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Support Request - Money Transfer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .header h1 {
            color: #333;
            font-size: 24px;
        }
        .content {
            padding: 20px 0;
        }
        .field {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #2563eb;
        }
        .field-label {
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .field-value {
            color: #333;
            font-size: 16px;
        }
        .message-field {
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #777;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Money Transfer</h1>
            <h2 style="color: #2563eb; font-size: 20px; margin-top: 10px;">New Support Request</h2>
        </div>
        <div class="content">
            <p>A new support ticket has been submitted:</p>

            <div class="field">
                <div class="field-label">Full Name</div>
                <div class="field-value">{{ $supportTicket->name }}</div>
            </div>

            <div class="field">
                <div class="field-label">Email Address</div>
                <div class="field-value">{{ $supportTicket->email }}</div>
            </div>

            <div class="field">
                <div class="field-label">Phone Number</div>
                <div class="field-value">{{ $supportTicket->phone }}</div>
            </div>

            <div class="field">
                <div class="field-label">Message</div>
                <div class="field-value message-field">{{ $supportTicket->message }}</div>
            </div>

            <p style="margin-top: 30px; color: #666; font-size: 14px;">
                <strong>Ticket ID:</strong> #{{ $supportTicket->id }}<br>
                <strong>Submitted:</strong> {{ $supportTicket->created_at->format('F j, Y \a\t g:i A') }}
            </p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Money Transfer. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

