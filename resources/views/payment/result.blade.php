@extends('layouts.app')

@section('title', 'Thank you for your Donation')
@section('description', 'View your payment transaction result and payment advice details')

@push('styles')
<style>
    .payment-result-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 2rem 0;
    }
    
    .result-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        animation: slideInUp 0.8s ease-out;
    }
    
    .result-header {
        padding: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .result-header.success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    
    .result-header.error {
        background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
    }
    
    .result-header.warning {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    }
    
    .result-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: shimmer 3s ease-in-out infinite;
    }
    
    .result-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        animation: bounceIn 1s ease-out 0.3s both;
    }
    
    .result-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .result-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
    }
    
    .result-body {
        padding: 2rem;
        background: white;
    }
    
    .info-section {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #007bff;
        animation: fadeInUp 0.6s ease-out 0.5s both;
    }
    
    .info-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
    }
    
    .info-title i {
        margin-right: 0.5rem;
        color: #007bff;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #e9ecef;
        animation: fadeInLeft 0.6s ease-out both;
    }
    
    .detail-row:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        font-weight: 600;
        color: #495057;
        flex: 1;
    }
    
    .detail-value {
        font-weight: 500;
        color: #212529;
        flex: 1;
        text-align: right;
    }
    
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .amount-highlight {
        font-size: 1.5rem;
        font-weight: 700;
        color: #28a745;
    }
    
    .donation-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border-radius: 15px;
        padding: 1.5rem;
        margin: 1.5rem 0;
        border-left: 4px solid #2196f3;
        animation: fadeInUp 0.6s ease-out 0.7s both;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
        flex-wrap: wrap;
    }
    
    .btn-enhanced {
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-enhanced::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    
    .btn-enhanced:hover::before {
        left: 100%;
    }
    
    .btn-enhanced:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .receipt-section {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 1.5rem;
        border: 2px dashed #dee2e6;
        text-align: center;
        animation: fadeInUp 0.6s ease-out 0.9s both;
    }
    
    .receipt-icon {
        font-size: 3rem;
        color: #495057;
        margin-bottom: 1rem;
    }
    
    .no-payment-card {
        text-align: center;
        padding: 3rem 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .no-payment-icon {
        font-size: 4rem;
        color: #495057;
        margin-bottom: 1rem;
    }
    
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }
        50% {
            opacity: 1;
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes shimmer {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }
    
    .progress-bar {
        height: 4px;
        background: #e9ecef;
        border-radius: 2px;
        overflow: hidden;
        margin: 1rem 0;
    }
    
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #28a745, #20c997);
        border-radius: 2px;
        animation: progressFill 2s ease-out;
    }
    
    @keyframes progressFill {
        from {
            width: 0%;
        }
        to {
            width: 100%;
        }
    }
    
    @media (max-width: 768px) {
        .result-card {
            margin: 1rem;
        }
        
        .result-header {
            padding: 1.5rem;
        }
        
        .result-body {
            padding: 1.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-enhanced {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="payment-result-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                @if(session('success'))
                    <div class="result-card">
                        <div class="result-header success">
                            <div class="result-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h1 class="result-title text-white">Payment Successful!</h1>
                            <p class="result-subtitle text-white">{{ session('success') }}</p>
                            <div class="progress-bar">
                                <div class="progress-fill"></div>
                            </div>
                        </div>
                        
                        <div class="result-body">
                            @if($payment)
                                <div class="info-section">
                                    <h3 class="info-title">
                                        <i class="fas fa-credit-card"></i>
                                        Payment Details
                                    </h3>
                                    <div class="detail-row">
                                        <span class="detail-label">Reference Number:</span>
                                        <span class="detail-value"><code>{{ $payment->reference }}</code></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Amount Paid:</span>
                                        <span class="detail-value amount-highlight">{{ \App\Helpers\CurrencyHelper::format($payment->amount) }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Payment Status:</span>
                                        <span class="detail-value">
                                            <span class="status-badge bg-success text-white">{{ ucfirst($payment->status) }}</span>
                                        </span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Transaction ID:</span>
                                        <span class="detail-value">{{ $payment->transaction_id ?? 'N/A' }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Payment Date:</span>
                                        <span class="detail-value">{{ $payment->completed_at ? $payment->completed_at->format('d/m/Y H:i') : 'N/A' }}</span>
                                    </div>
                                </div>
                                
                                <div class="info-section">
                                    <h3 class="info-title">
                                        <i class="fas fa-user"></i>
                                        Customer Information
                                    </h3>
                                    <div class="detail-row">
                                        <span class="detail-label">Full Name:</span>
                                        <span class="detail-value">{{ $payment->customer_name }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Email Address:</span>
                                        <span class="detail-value">{{ $payment->customer_email }}</span>
                                    </div>
                                    @if($payment->customer_phone)
                                    <div class="detail-row">
                                        <span class="detail-label">Phone Number:</span>
                                        <span class="detail-value">{{ $payment->customer_phone }}</span>
                                    </div>
                                    @endif
                                </div>
                                
                                @if($payment->donation)
                                    <div class="donation-info">
                                        <h3 class="info-title">
                                            <i class="fas fa-heart"></i>
                                            Donation Information
                                        </h3>

                                        <div class="detail-row">
                                            <span class="detail-label">Donation Type:</span>
                                            <span class="detail-value">
                                                @php
                                                    $displayDonation = $payment->donation;
                                                    $isRecurring = $displayDonation->donation_type === 'recurring';
                                                    
                                                    // Check if this is a child transaction of a recurring donation
                                                    if (!$isRecurring && $displayDonation->parent && $displayDonation->parent->donation_type === 'recurring') {
                                                        $isRecurring = true;
                                                        $displayDonation = $displayDonation->parent;
                                                    }
                                                @endphp

                                                @if($isRecurring)
                                                    <span class="badge bg-info text-white">Recurring ({{ ucfirst($displayDonation->recurring_frequency) }})</span>
                                                    <br>
                                                    <small class="text-muted">
                                                        @if(isset($displayDonation->recurring_details['perpetual']) && $displayDonation->recurring_details['perpetual'])
                                                            <i>Until Cancelled (Perpetual)</i>
                                                        @else
                                                            <i>{{ $displayDonation->recurring_details['recurrence_times'] ?? 0 }} Times</i>
                                                        @endif
                                                    </small>
                                                @else
                                                    <span class="badge bg-secondary text-white">One-Time</span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Donation Amount:</span>
                                            <span class="detail-value amount-highlight">{{ \App\Helpers\CurrencyHelper::format($payment->donation->amount) }}</span>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="receipt-section">
                                    <div class="receipt-icon">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <h4>Thank you for your Donation!</h4>
                                    <p class="text-muted">An official tax deductible donation receipt will be sent to you soon in a separate email.</p>
                                </div>
                            @endif
                            
                            <div class="action-buttons">
                               {{--  @if($payment && $payment->donation)
                                    <a href="{{ route('donor.donations.show', $payment->donation->id) }}" class="btn btn-primary btn-enhanced">
                                        <i class="fas fa-eye me-2"></i>View in Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('donor.donations.index') }}" class="btn btn-primary btn-enhanced">
                                        <i class="fas fa-list me-2"></i>View in Dashboard
                                    </a>
                                @endif
                                @if($payment && $payment->donation)
                                    <a href="{{ route('donation.details', $payment->donation->id) }}" class="btn btn-outline-primary btn-enhanced">
                                        <i class="fas fa-file-invoice me-2"></i>View Payment Advice
                                    </a>
                                @endif --}}
                                <a href="{{ route('donate-now') }}" class="btn btn-success btn-enhanced">
                                    <i class="fas fa-heart me-2"></i>Make Another Donation 
                                </a>
                            </div>
                        </div>
                    </div>
                    
                @elseif(session('error'))
                    <div class="result-card">
                        <div class="result-header error">
                            <div class="result-icon">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <h1 class="result-title text-white">Payment Failed</h1>
                            <p class="result-subtitle text-white">{{ session('error') }}</p>
                        </div>
                        
                        <div class="result-body">
                            @if($payment)
                                <div class="info-section">
                                    <h3 class="info-title">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Transaction Details
                                    </h3>
                                    <div class="detail-row">
                                        <span class="detail-label">Reference Number:</span>
                                        <span class="detail-value"><code>{{ $payment->reference }}</code></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Amount:</span>
                                        <span class="detail-value">{{ \App\Helpers\CurrencyHelper::format($payment->amount) }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Status:</span>
                                        <span class="detail-value">
                                            <span class="status-badge bg-danger text-white">{{ ucfirst($payment->status) }}</span>
                                        </span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Attempted Date:</span>
                                        <span class="detail-value">{{ $payment->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                                
                                <div class="info-section">
                                    <h3 class="info-title">
                                        <i class="fas fa-user"></i>
                                        Customer Information
                                    </h3>
                                    <div class="detail-row">
                                        <span class="detail-label">Full Name:</span>
                                        <span class="detail-value">{{ $payment->customer_name }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Email Address:</span>
                                        <span class="detail-value">{{ $payment->customer_email }}</span>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="action-buttons">
                                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-enhanced">
                                    <i class="fas fa-home me-2"></i>Back to Home
                                </a>
                            </div>
                        </div>
                    </div>
                    
                @elseif(session('warning'))
                    <div class="result-card">
                        <div class="result-header warning">
                            <div class="result-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <h1 class="result-title text-white">Payment Cancelled</h1>
                            <p class="result-subtitle text-white">{{ session('warning') }}</p>
                        </div>
                        
                        <div class="result-body">
                            @if($payment)
                                <div class="info-section">
                                    <h3 class="info-title">
                                        <i class="fas fa-ban"></i>
                                        Transaction Details
                                    </h3>
                                    <div class="detail-row">
                                        <span class="detail-label">Reference Number:</span>
                                        <span class="detail-value"><code>{{ $payment->reference }}</code></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Amount:</span>
                                        <span class="detail-value">{{ \App\Helpers\CurrencyHelper::format($payment->amount) }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Status:</span>
                                        <span class="detail-value">
                                            <span class="status-badge bg-warning text-dark">{{ ucfirst($payment->status) }}</span>
                                        </span>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="action-buttons">
                                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-enhanced">
                                    <i class="fas fa-home me-2"></i>Back to Home
                                </a>
                            </div>
                        </div>
                    </div>
                    
                @else
                    <div class="result-card">
                        <div class="no-payment-card">
                            <div class="no-payment-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <h3>No Payment Information</h3>
                            <p class="text-muted mb-4">No payment information available at this time.</p>
                            <a href="{{ route('home') }}" class="btn btn-primary btn-enhanced">
                                <i class="fas fa-home me-2"></i>Back to Home
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add some interactive effects
    const cards = document.querySelectorAll('.result-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Add staggered animation to detail rows
    const detailRows = document.querySelectorAll('.detail-row');
    detailRows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.1}s`;
    });
});
</script>
@endpush