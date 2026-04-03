<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Cancelled - Yayasan Sultanah Rogayah</title>
    <style>
        /* Base reset */
        body {
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            background-color: #f4f7f9;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #4a4a4a;
        }

        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #f4f7f9;
            padding-bottom: 40px;
        }

        .main {
            background-color: #ffffff;
            margin: 0 auto;
            width: 100%;
            max-width: 600px;
            border-spacing: 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        /* Typography */
        h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1a1a1a;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        /* Branding */
        .header {
            background-color: #ffffff;
            padding: 30px;
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
        }

        /* Details Box */
        .details-box {
            background-color: #fff5f5; /* Light red background for cancellation context */
            border: 1px solid #fed7d7;
            border-radius: 6px;
            padding: 25px;
            margin: 25px 0;
        }
        
        .detail-row {
            margin-bottom: 12px;
            display: block;
        }

        .detail-label {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #718096;
            font-weight: 600;
            display: inline-block;
            width: 100px;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            display: inline-block;
        }

        .footer {
            text-align: center;
            padding: 30px;
            font-size: 13px;
            color: #a0aec0;
            line-height: 1.5;
        }

        .contact-support {
            font-size: 14px;
            color: #718096;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #edf2f7;
        }
    </style>
</head>
<body>
    <center class="wrapper">
        <table class="main" width="100%">
            <!-- Header/Logo -->
            <tr>
                <td class="header">
                    <img src="{{ asset('assets/images/resources/logo-1.png') }}" alt="YSR Johor Logo" width="160" style="max-width: 160px;">
                </td>
            </tr>

            <!-- Content Area -->
            <tr>
                <td class="content" style="padding: 40px 50px;">
                    <h1>Subscription Cancelled</h1>
                    <p>Dear {{ $donation->donor->first_name }},</p>
                    <p>This email is to confirm that your recurring donation subscription has been successfully cancelled as per your request.</p>
                    
                    <!-- Details section -->
                    <div class="details-box">
                        <div class="detail-row">
                            <span class="detail-label">Campaign:</span>
                            <span class="detail-value">{{ $donation->campaign->name ?? 'General Fund' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Amount:</span>
                            <span class="detail-value">{{ number_format($donation->amount, 2) }} {{ config('app.currency', 'MYR') }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Frequency:</span>
                            <span class="detail-value">{{ ucfirst($donation->recurring_frequency) }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Reference:</span>
                            <span class="detail-value" style="font-family: monospace;">{{ $donation->payment_reference ?? 'N/A' }}</span>
                        </div>
                        <div class="detail-row" style="margin-bottom: 0;">
                            <span class="detail-label">Date:</span>
                            <span class="detail-value">{{ now()->format('d M Y') }}</span>
                        </div>
                    </div>

                    <p>We want to thank you for your support thus far. Every contribution makes a difference.</p>

                    <div class="contact-support">
                        <p style="margin-bottom: 5px;"><strong>Did you not authorize this?</strong></p>
                        <p style="font-size: 14px; margin-top: 0;">If you believe this cancellation was a mistake or unauthorized, please contact our support team immediately.</p>
                    </div>

                    <p style="margin-top: 30px; margin-bottom: 0;">Warm regards,<br>
                    <strong>The YSR Team</strong></p>
                </td>
            </tr>

            <!-- Footer Area -->
            <tr>
                <td class="footer">
                    &copy; {{ date('Y') }} Yayasan Sultanah Rogayah. All rights reserved.<br>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>
