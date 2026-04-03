<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset - Foundation Digital Platform</title>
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
        }
        .header {
            background: linear-gradient(135deg, #CE1126 0%, #a00e1f 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .reset-highlight {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .reset-highlight .icon {
            font-size: 48px;
            color: #CE1126;
            margin-bottom: 10px;
        }
        .reset-highlight h3 {
            margin: 0 0 10px 0;
            color: #CE1126;
            font-size: 20px;
        }
        .reset-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .reset-details h3 {
            margin: 0 0 15px 0;
            color: #CE1126;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 5px 0;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
        }
        .detail-value {
            color: #333;
        }
        .security-note {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
        }
        .security-note h4 {
            margin: 0 0 10px 0;
            color: #1565c0;
        }
        .security-note p {
            margin: 0;
            color: #1565c0;
        }
        .expiry-note {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
        }
        .expiry-note h4 {
            margin: 0 0 10px 0;
            color: #856404;
        }
        .expiry-note p {
            margin: 0;
            color: #856404;
        }
        .cta-button {
            display: inline-block;
            background: #CE1126;
            color: white !important;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
            font-size: 16px;
        }
        .cta-button:visited {
            color: white !important;
        }
        .cta-button:hover {
            color: white !important;
            background: #a00e1f;
        }
        .url-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            font-family: monospace;
            word-break: break-all;
            border: 1px solid #e9ecef;
            margin: 15px 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 5px 0;
            color: #555;
            font-size: 14px;
        }
        .contact-info {
            color: #CE1126;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>Password Reset Request</h1>
            <p>Foundation Digital Platform</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p>Dear {{ $user->name }},</p>
            
            <p>We received a request to reset your password for your Foundation Digital Platform account. Your security is important to us, so we've generated a secure reset link for you.</p>

            <!-- Reset Highlight -->
            <div class="reset-highlight">
                <div class="icon">🔐</div>
                <h3>Secure Password Reset</h3>
                <p>Click the button below to create your new password</p>
            </div>

            <!-- Reset Details -->
            <div class="reset-details">
                <h3>Reset Request Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Account:</span>
                    <span class="detail-value">{{ $user->email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Requested:</span>
                    <span class="detail-value">{{ now()->format('F j, Y \a\t g:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Expires:</span>
                    <span class="detail-value">{{ now()->addMinutes(60)->format('F j, Y \a\t g:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">IP Address:</span>
                    <span class="detail-value">{{ request()->ip() ?? 'Unknown' }}</span>
                </div>
            </div>

            <p>To reset your password, please click the button below:</p>

            <div style="text-align: center;">
                <a href="{{ $resetUrl }}" class="cta-button">Reset My Password</a>
            </div>

            <div class="expiry-note">
                <h4>⏰ Important Timing Information</h4>
                <p>This password reset link will expire in <strong>60 minutes</strong> for security reasons. Please complete your password reset before then.</p>
            </div>

            <p>If the button above doesn't work, you can copy and paste the following link into your browser:</p>
            <div class="url-box">{{ $resetUrl }}</div>

            <div class="security-note">
                <h4>🛡️ Security Notice</h4>
                <p>If you didn't request this password reset, please ignore this email. Your password will remain unchanged. For additional security, this link can only be used once.</p>
            </div>

            <p>If you're having trouble with the reset process or have any questions, please don't hesitate to contact our support team.</p>

            <p>Best regards,<br>
            <strong>Foundation Digital Platform Team</strong></p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Foundation Digital Platform</strong></p>
            <p>Secure Account Management</p>
            <p class="contact-info">Questions? Contact us at info@foundation.org or (555) 123-4567</p>
            <p>123 Charity Street, City, State 12345</p>
        </div>
    </div>
</body>
</html>
