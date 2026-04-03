<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Yayasan Sultanah Rogayah</title>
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

        /* Credentials Box */
        .credential-box {
            background-color: #f8fbff;
            border: 1px solid #e1e8f0;
            border-radius: 6px;
            padding: 25px;
            margin: 25px 0;
        }

        .credential-label {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #718096;
            margin-bottom: 5px;
            display: block;
        }

        .credential-value {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            word-break: break-all;
        }

        /* Button */
        .button-container {
            text-align: center;
            padding: 10px 0 30px;
        }

        .btn {
            background-color: #0047AB; /* Standard Professional Blue */
            color: #ffffff !important;
            padding: 16px 32px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 700;
            display: inline-block;
            font-size: 16px;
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

        @media screen and (max-width: 600px) {
            .content {
                padding: 20px !important;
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
                    <h1>Welcome to Yayasan Sultanah Rogayah</h1>
                    <p>Dear {{ $name }},</p>
                    <p>Thank you for your generous support. We have created a donor portal account for you so you can easily manage your contributions and download your payment advice whenever you need them.</p>

                    <!-- Credentials section -->
                    <div class="credential-box">
                        <p style="margin-top: 0; font-weight: bold;">Account Details</p>
                        
                        <span class="credential-label">Login Email: </span>
                        <div class="credential-value">{{ $email }}</div>
                        
                        <div style="margin-bottom: 25px;"></div>
                        
                        <span class="credential-label">Temporary Password: </span>
                        <div class="credential-value">{{ $tempPassword }}</div>
                    </div>

                    <p style="font-size: 14px; color: #718096; italic;">* For your security, you will be prompted to set a permanent password immediately after your first login.</p>

                    <!-- Button -->
                    <div class="button-container">
                        <a href="{{ $loginUrl }}" class="btn">Log In to Your Account</a>
                    </div>

                    <div class="divider"></div>

                    <p style="margin-bottom: 0;">Warm regards,<br>
                    <strong>The YSR  Team</strong></p>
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