<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Your Donation</title>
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

        /* Information Box (Uniform with Welcome Email) */
        .info-box {
            background-color: #f8fbff;
            border: 1px solid #e1e8f0;
            border-radius: 6px;
            padding: 25px;
            margin: 25px 0;
        }

        .info-label {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #4a5568;
            margin-bottom: 5px;
            display: block;
            font-weight: bold;
        }

        .info-value {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            word-break: break-all;
        }

        .footer {
            text-align: center;
            padding: 30px;
            font-size: 13px;
            color: #a0aec0;
            line-height: 1.5;
        }

        .divider {
            border-top: 1px solid #edf2f7;
            margin: 30px 0;
        }

        .amount-text {
            font-size: 28px;
            color: #0047AB;
            font-weight: bold;
            margin-top: 10px;
        }

        @media screen and (max-width: 600px) {
            .content {
                padding: 25px !important;
            }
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
                    <h1>Thank You for Your Support</h1>
                    <p>Hi {{ $donation->donor_name }},</p>
                    <p>Your contribution has been received and processed successfully. We are incredibly grateful for your generosity and commitment to our cause.</p>

                    <!-- Transaction Summary section -->
                    <div class="info-box">
                        <p style="margin-top: 0; font-weight: bold; font-size: 14px; color: #2d3748; border-bottom: 1px solid #e1e8f0; padding-bottom: 10px; margin-bottom: 15px;">Donation Summary</p>
                        
                        <span class="info-label">Amount Contributed</span>
                        <div class="amount-text">RM {{ number_format($donation->amount, 2) }}</div>
                        
                        <div style="margin-bottom: 25px;"></div>
                        
                        <span class="info-label">Campaign</span>
                        <div class="info-value">{{ $donation->campaign->title ?? 'General Donation' }}</div>
                        
                        <div style="margin-bottom: 20px;"></div>
                        
                        <span class="info-label">Transaction Reference</span>
                        <div class="info-value" style="font-size: 15px; font-family: monospace;">{{ $donation->transaction_id }}</div>
                        
                        <div style="margin-bottom: 20px;"></div>
                        
                        <span class="info-label">Date & Time</span>
                        <div class="info-value" style="font-size: 15px;">{{ $donation->created_at->format('d/m/Y H:i') }}</div>
                    </div>

                    @if($donation->donor_message)
                    <div style="background-color: #fffaf0; border-left: 4px solid #fbd38d; padding: 15px; margin: 25px 0;">
                        <p style="margin: 0; font-size: 14px; font-style: italic; color: #744210;">"{{ $donation->donor_message }}"</p>
                    </div>
                    @endif

                    <p>An <strong>official tax deductible donation receipt</strong> will be sent to you soon in a separate email.</p>

                    <p>You can also log in to your account at any time to view your transaction history or update your profile.</p>

                    <div class="divider"></div>

                    <p style="margin-bottom: 0;">Warm regards,<br>
                    <strong>The YSR Johor Team</strong></p>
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