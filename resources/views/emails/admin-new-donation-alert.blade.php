<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alert: New Donation Received</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .email-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            padding: 30px;
        }
        .header {
            border-bottom: 2px solid #CE1126;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #CE1126;
            font-size: 20px;
        }
        .summary-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .detail-row {
            margin-bottom: 8px;
            display: flex;
        }
        .detail-label {
            font-weight: bold;
            width: 140px;
            flex-shrink: 0;
            color: #555;
        }
        .detail-value {
            color: #333;
        }
        .cta-button {
            display: inline-block;
            background: #CE1126;
            color: white !important;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 15px;
        }
        .footer {
            margin-top: 30px;
            font-size: 14px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h2>Alert: New Donation Received</h2>
        </div>

        <p>Hi Admin,</p>

        <p>This is to let you know that a new donation has just been successfully processed through the portal.</p>

        <div class="summary-box">
            <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 16px;">Donation Summary:</h3>
            
            <div class="detail-row">
                <div class="detail-label">Donor Name:</div>
                <div class="detail-value">{{ $donorName }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Campaign:</div>
                <div class="detail-value">{{ $campaignName }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Amount:</div>
                <div class="detail-value">RM {{ number_format($amount, 2) }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Date & Time:</div>
                <div class="detail-value">{{ $date }}</div>
            </div>
        </div>

        <p>You can view the full transaction history or manually sync the status in the Admin Panel here:</p>
        
        <p><a href="{{ $transactionLink }}" class="cta-button">View Transaction Details</a></p>

        <div class="footer">
            Regards,<br>
            YSR Notification System
        </div>
    </div>
</body>
</html>
