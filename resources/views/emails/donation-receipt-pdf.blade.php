<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Advice</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 10px;
            background-color: white;
            color: #333;
            font-size: 12px;
        }
        .receipt-container {
            max-width: 100%;
            margin: 0;
            background: white;
            border: 1px solid #ddd;
        }
        .header {
            background: #CE1126;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            opacity: 0.9;
        }
        .receipt-number {
            background: #f8f9fa;
            padding: 8px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
        }
        .receipt-number h2 {
            margin: 0;
            color: #CE1126;
            font-size: 16px;
        }
        .content {
            padding: 15px;
        }
        .donor-info, .donation-info {
            margin-bottom: 15px;
        }
        .section-title {
            color: #CE1126;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            border-bottom: 1px solid #CE1126;
            padding-bottom: 3px;
        }
        .info-grid {
            display: table;
            width: 100%;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            font-weight: bold;
            padding: 3px 10px 3px 0;
            width: 25%;
            color: #555;
            font-size: 11px;
        }
        .info-value {
            display: table-cell;
            padding: 3px 0;
            color: #333;
            font-size: 11px;
        }
        .amount-highlight {
            background: #f8f9fa;
            border: 1px solid #CE1126;
            padding: 10px;
            text-align: center;
            margin: 10px 0;
        }
        .amount-highlight .label {
            font-size: 12px;
            color: #555;
            margin-bottom: 3px;
        }
        .amount-highlight .amount {
            font-size: 24px;
            font-weight: bold;
            color: #CE1126;
        }
        .message-section {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 8px;
            margin: 10px 0;
        }
        .message-section h4 {
            margin: 0 0 5px 0;
            color: #856404;
            font-size: 12px;
        }
        .message-section p {
            margin: 0;
            color: #856404;
            font-style: italic;
            font-size: 11px;
        }
        .footer {
            background: #f8f9fa;
            padding: 10px;
            text-align: center;
            border-top: 1px solid #e9ecef;
            color: #555;
        }
        .footer p {
            margin: 2px 0;
            font-size: 10px;
        }
        .tax-info {
            background: #e8f5e8;
            border: 1px solid #c3e6c3;
            padding: 8px;
            margin: 10px 0;
        }
        .tax-info h4 {
            margin: 0 0 5px 0;
            color: #2d5a2d;
            font-size: 12px;
        }
        .tax-info p {
            margin: 0;
            color: #2d5a2d;
            font-size: 10px;
        }
        .signature-section {
            margin-top: 15px;
            text-align: center;
        }
        .signature-line {
            border-bottom: 1px solid #333;
            width: 200px;
            margin: 0 auto 3px auto;
        }
        .signature-label {
            font-size: 10px;
            color: #555;
        }
        .two-column {
            display: table;
            width: 100%;
        }
        .column {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 10px;
        }
        .column:last-child {
            padding-right: 0;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <!-- Header -->
        <div class="header">
            <h1>Your Foundation</h1>
            <p>Making a Difference Together</p>
        </div>

        <!-- Receipt Number -->
        <div class="receipt-number">
            <h2>PAYMENT ADVICE #{{ $donation->receipt_number }}</h2>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Two Column Layout -->
            <div class="two-column">
                <!-- Left Column - Donor Information -->
                <div class="column">
                    <div class="donor-info">
                        <h3 class="section-title">Donor Information</h3>
                        <div class="info-grid">
                            <div class="info-row">
                                <div class="info-label">Name:</div>
                                <div class="info-value">{{ $donor->first_name }} {{ $donor->last_name }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Email:</div>
                                <div class="info-value">{{ $donor->email }}</div>
                            </div>
                            @if($donor->phone)
                            <div class="info-row">
                                <div class="info-label">Phone:</div>
                                <div class="info-value">{{ $donor->phone }}</div>
                            </div>
                            @endif
                            @if($donor->address)
                            <div class="info-row">
                                <div class="info-label">Address:</div>
                                <div class="info-value">
                                    {{ $donor->address }}<br>
                                    @if($donor->city){{ $donor->city }}, @endif
                                    @if($donor->state){{ $donor->state }} @endif
                                    @if($donor->postal_code){{ $donor->postal_code }}@endif
                                    @if($donor->country)<br>{{ $donor->country }}@endif
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column - Donation Information -->
                <div class="column">
                    <div class="donation-info">
                        <h3 class="section-title">Donation Details</h3>
                        <div class="amount-highlight">
                            <div class="label">Donation Amount</div>
                            <div class="amount">${{ number_format($donation->amount, 2) }}</div>
                        </div>
                        <div class="info-grid">
                            <div class="info-row">
                                <div class="info-label">Payment Advice #:</div>
                                <div class="info-value">{{ $donation->receipt_number }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Date:</div>
                                <div class="info-value">{{ ($donation->processed_at ?? $donation->created_at)->format('d/m/Y') }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Time:</div>
                                <div class="info-value">{{ ($donation->processed_at ?? $donation->created_at)->format('H:i') }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Payment:</div>
                                <div class="info-value">{{ ucfirst($donation->payment_method) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Campaign Information -->
            @if($donation->campaign)
            <div class="campaign-section" style="background: #f8f9fa; border: 1px solid #e9ecef; padding: 12px; margin: 15px 0;">
                <h3 class="section-title">Campaign Information</h3>
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Campaign:</div>
                        <div class="info-value">{{ strip_tags($donation->campaign->name) }}</div>
                    </div>
                    @if($donation->campaign->short_description)
                    <div class="info-row">
                        <div class="info-label">Description:</div>
                        <div class="info-value">{{ strip_tags($donation->campaign->short_description) }}</div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-label">Campaign Type:</div>
                        <div class="info-value">{{ ucfirst($donation->campaign->campaign_type ?? 'General') }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Status:</div>
                        <div class="info-value">{{ ucfirst($donation->campaign->status) }}</div>
                    </div>
                    @if($donation->campaign->start_date)
                    <div class="info-row">
                        <div class="info-label">Start Date:</div>
                        <div class="info-value">{{ $donation->campaign->start_date->format('d/m/Y') }}</div>
                    </div>
                    @endif
                    @if($donation->campaign->end_date)
                    <div class="info-row">
                        <div class="info-label">End Date:</div>
                        <div class="info-value">{{ $donation->campaign->end_date->format('d/m/Y') }}</div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-label">Goal Amount:</div>
                        <div class="info-value">{{ \App\Helpers\CurrencyHelper::format($donation->campaign->goal_amount) }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Current Amount:</div>
                        <div class="info-value">{{ \App\Helpers\CurrencyHelper::format($donation->campaign->current_amount) }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Progress:</div>
                        <div class="info-value">{{ round($donation->campaign->progress_percentage) }}% funded</div>
                    </div>
                    @if($donation->campaign->impact_description)
                    <div class="info-row">
                        <div class="info-label">Impact:</div>
                        <div class="info-value">{{ strip_tags($donation->campaign->impact_description) }}</div>
                    </div>
                    @endif
                    @if($donation->campaign->target_beneficiaries && count($donation->campaign->target_beneficiaries) > 0)
                    <div class="info-row">
                        <div class="info-label">Beneficiaries:</div>
                        <div class="info-value">{{ implode(', ', $donation->campaign->target_beneficiaries) }}</div>
                    </div>
                    @endif
                    @if($donation->campaign->is_featured || $donation->campaign->is_urgent)
                    <div class="info-row">
                        <div class="info-label">Special:</div>
                        <div class="info-value">
                            @if($donation->campaign->is_featured)Featured @endif
                            @if($donation->campaign->is_featured && $donation->campaign->is_urgent), @endif
                            @if($donation->campaign->is_urgent)Urgent @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Donor Message -->
            @if($donation->donor_message)
            <div class="message-section">
                <h4>Your Message:</h4>
                <p>"{{ $donation->donor_message }}"</p>
            </div>
            @endif

            <!-- Tax Information and Footer Combined -->
            <div class="tax-info">
                <h4>Tax Deductible Information</h4>
                <p>This donation is tax-deductible to the full extent allowed by law. Your Foundation is a registered 501(c)(3) nonprofit organization. Please keep this payment advice for your tax records.</p>
            </div>

            <!-- Signature Section -->
            <div class="signature-section">
                <div class="signature-line"></div>
                <div class="signature-label">Authorized Signature</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Thank you for your generous support!</strong> | Generated: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>
</body>
</html>