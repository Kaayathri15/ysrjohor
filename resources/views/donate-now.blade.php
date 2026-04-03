@extends('layouts.app')

@section('title', 'Donate Now - Foundations Digital Platform')
@section('description', 'Make a donation to help those in need. Choose your amount and payment method to support our cause.')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/module-css/donation.css') }}" />
<style>
/* Global Error and Success Message Styles */
.global-error-section,
.global-success-section {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.global-error-section .alert,
.global-success-section .alert {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border-left-width: 4px;
}

.global-error-section .alert {
    border-left-color: #dc3545;
}

.global-success-section .alert {
    border-left-color: #28a745;
}

.error-header button,
.success-header button {
    transition: opacity 0.2s ease;
}

.error-header button:hover,
.success-header button:hover {
    opacity: 0.7;
}

/* Payment Methods Selection Styles */
.payment-methods-selection {
    margin-top: 20px;
}

.payment-methods-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 12px;
    margin-top: 12px;
}

.payment-methods-tabs {
    border-bottom: 2px solid #e0e0e0;
}

.payment-methods-tabs .nav-link {
    color: #555;
    border: none;
    border-bottom: 2px solid transparent;
    padding: 12px 20px;
    margin-bottom: -2px;
    transition: all 0.3s ease;
}

.payment-methods-tabs .nav-link:hover {
    color: #dc3545;
    border-bottom-color: #dc3545;
}

.payment-methods-tabs .nav-link.active {
    color: #dc3545;
    border-bottom-color: #dc3545;
    background-color: transparent;
    font-weight: 600;
}

.payment-methods-tabs .nav-link i {
    font-size: 14px;
}

.payment-method-card {
    display: block;
    cursor: pointer;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 12px;
    text-align: center;
    transition: all 0.3s ease;
    background: #fff;
    position: relative;
}

.payment-method-card:hover {
    border-color: #dc3545;
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.15);
    transform: translateY(-2px);
}

.payment-method-card input[type="radio"] {
    display: none;
}

/* Style selected payment method card */
.payment-method-card.selected {
    border-color: #dc3545;
    background-color: #fff5f5;
}

.payment-method-card input[type="radio"]:checked + .payment-method-content {
    color: #dc3545;
}

.payment-method-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.payment-method-content i {
    font-size: 24px;
    color: #555;
}

.payment-method-card input[type="radio"]:checked + .payment-method-content i {
    color: #dc3545;
}

.payment-method-content span {
    font-size: 13px;
    font-weight: 500;
    color: #333;
    line-height: 1.3;
}

.payment-method-card input[type="radio"]:checked + .payment-method-content span {
    color: #dc3545;
    font-weight: 600;
}

/* Add visual indication when payment method card is selected */
.payment-method-card:focus-within {
    border-color: #dc3545;
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.15);
}

.payment-category-title {
    font-size: 14px;
    font-weight: 600;
    color: #555;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.donate-now__payment-method-subtitle {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
}

@media (max-width: 768px) {
    .payment-methods-grid {
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: 10px;
    }
    
    .payment-method-card {
        padding: 10px;
    }
    
    .payment-method-content i {
        font-size: 20px;
    }
    
    .payment-method-content span {
        font-size: 12px;
    }
}

/* Fee Recovery Styles */
.donate-now__fee-recovery-field {
    margin-bottom: 20px;
}

.fee-recovery-checkbox {
    display: flex;
    align-items: center;
    cursor: pointer;
    margin-bottom: 10px;
    gap: 8px;
}

.fee-recovery-checkbox input[type="checkbox"] {
    display: none;
}

.checkbox-mark {
    width: 20px;
    height: 20px;
    border: 2px solid #ddd;
    border-radius: 4px;
    position: relative;
    background: #fff;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.fee-recovery-checkbox input[type="checkbox"]:checked + .checkbox-mark {
    background: #dc3545;
    border-color: #dc3545;
}

.fee-recovery-checkbox input[type="checkbox"]:checked + .checkbox-mark::after {
    content: '✓';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #fff;
    font-size: 14px;
    font-weight: bold;
}

.checkbox-text {
    font-size: 16px;
    color: #333;
    flex: 1;
    display: flex;
    align-items: center;
    gap: 4px;
}

.tooltip-icon {
    cursor: help;
    position: relative;
    display: inline-block;
    margin-left: 6px;
    vertical-align: middle;
}

.tooltip-icon i {
    color: #495057;
    font-size: 14px;
    transition: color 0.3s ease;
}

.tooltip-icon:hover i {
    color: #dc3545;
}

.tooltip-icon[data-tooltip]:hover::after {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: #333;
    color: #fff;
    padding: 10px 14px;
    border-radius: 6px;
    font-size: 13px;
    line-height: 1.4;
    max-width: 250px;
    width: max-content;
    white-space: normal;
    text-align: center;
    z-index: 1000;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.tooltip-icon[data-tooltip]:hover::before {
    content: '';
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    border: 5px solid transparent;
    border-top-color: #333;
    z-index: 1000;
}

.fee-recovery-details {
    margin-top: 10px;
    padding: 15px;
    background: #fff;
    border-radius: 6px;
    border: 1px solid #e9ecef;
}

.fee-breakdown {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.fee-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 0;
}

.fee-item.total-fee {
    border-top: 2px solid #dc3545;
    padding-top: 10px;
    margin-top: 5px;
    font-weight: 600;
}

.fee-label {
    font-size: 14px;
    color: #555;
}

.fee-value {
    font-size: 14px;
    color: #333;
    font-weight: 500;
}

.fee-item.total-fee .fee-label,
.fee-item.total-fee .fee-value {
    color: #dc3545;
    font-size: 16px;
}

/* Sidebar Other Campaigns Styles */
.sidebar__other-campaigns {
    margin-bottom: 30px;
}

.sidebar__single-title {
    margin-bottom: 20px;
}

.sidebar__single-title h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0;
    padding-bottom: 15px;
    border-bottom: 2px solid #dc3545;
}

.sidebar__other-campaigns-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.sidebar__campaign-item {
    background: #fff;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.sidebar__campaign-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
}

.sidebar__campaign-img {
    width: 100%;
    height: 120px;
    border-radius: 6px;
    overflow: hidden;
    margin-bottom: 15px;
}

.sidebar__campaign-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sidebar__campaign-content h4 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 8px;
    line-height: 1.3;
}

.sidebar__campaign-content h4 a {
    color: #1a1a1a;
    text-decoration: none;
    transition: color 0.3s ease;
}

.sidebar__campaign-content h4 a:hover {
    color: #dc3545;
}

.sidebar__campaign-content p {
    font-size: 14px;
    color: #555;
    line-height: 1.4;
    margin-bottom: 12px;
}

.sidebar__campaign-progress {
    margin-bottom: 12px;
}

.progress-bar {
    width: 100%;
    height: 6px;
    background: #e9ecef;
    border-radius: 3px;
    overflow: hidden;
    margin-bottom: 5px;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #dc3545, #ff6b6b);
    border-radius: 3px;
    transition: width 0.3s ease;
}

.progress-text {
    font-size: 12px;
    color: #555;
    text-align: right;
}

.sidebar__campaign-amounts {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    font-size: 14px;
}

.sidebar__campaign-amounts .raised {
    font-weight: 600;
    color: #dc3545;
}

.sidebar__campaign-amounts .goal {
    color: #555;
}

.sidebar__campaign-btn {
    text-align: center;
}

.thm-btn--small {
    padding: 8px 16px;
    font-size: 14px;
    min-width: auto;
}


/* Responsive adjustments */
@media (max-width: 768px) {
    .global-error-section,
    .global-success-section {
        margin-left: -15px;
        margin-right: -15px;
    }
    
    .error-header,
    .success-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .error-header button,
    .success-header button {
        margin-top: 10px;
        align-self: flex-end;
    }
    
    .tooltip-icon[data-tooltip]:hover::after {
        max-width: 250px;
        font-size: 13px;
    }
    
    .sidebar__campaign-item {
        padding: 12px;
    }
    
    .sidebar__campaign-img {
        height: 100px;
    }
}
/* Campaign Description Style */
.cause-one__single-bottom {
    padding: 20px 25px 25px !important;
}

.cause-one__single-bottom-pattern {
    border-radius: 15px;
}

.cause-one__single-description {
    margin: 0 0 18px 0;
    padding: 0;
    position: relative;
    z-index: 1;
}

.cause-one__single-description p {
    font-size: 15px;
    line-height: 1.7;
    color: #555;
    margin: 0;
    padding: 0;
    text-align: left;
}

.cause-one__single-bottom .btn-box {
    margin-top: 0;
    position: relative;
    z-index: 1;
    text-align: left;
}

@media (max-width: 768px) {
    .cause-one__single-bottom {
        padding: 18px 20px 22px !important;
    }
    
    .cause-one__single-description {
        margin-bottom: 15px;
    }
    
    .cause-one__single-description p {
        font-size: 14px;
        line-height: 1.6;
    }
}

</style>
@endpush

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Donate Now</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Donate Now</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Donate Now-->
<section class="donate-now-page">
    <div class="container">
        <div class="row">
            <!--Start Donate Now Left-->
            <div class="col-xl-8">
                <div class="donate-now-page__left">
                    <!--<div class="donate-now-page__left-notice">
                        <div class="icon-box">
                            <span class="icon-warning"></span>
                        </div>
                        <div class="text-box">
                            <p><span>Notice:</span> Test mode is enabled. While in test mode no live donations
                                are processed.</p>
                        </div>
                    </div>-->
                    <div class="donate-now-page__left-inner">
                        <!-- Centralized Error Message Section -->
                        <div id="globalErrorMessage" class="global-error-section" style="display: none; margin-bottom: 20px;">
                            <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb;">
                                <div class="error-header" style="display: flex; justify-content: space-between; align-items: center;">
                                    <h3 style="margin: 0; font-weight: bold;">
                                        <i class="fa fa-exclamation-triangle" style="margin-right: 8px;"></i>
                                        <span id="errorTitle">Error</span>
                                    </h3>
                                    <button type="button" onclick="hideGlobalError()" aria-label="Close error message" style="background: none; border: none; color: #721c24; font-size: 18px; cursor: pointer; padding: 0; margin: 0;">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                                <div id="errorContent" style="margin-top: 10px;">
                                    <!-- Error content will be inserted here -->
                                </div>
                                <div id="errorDetails" style="margin-top: 10px; font-size: 14px; color: #495057;">
                                    <!-- Additional error details will be inserted here -->
                                </div>
                            </div>
                        </div>

                        <!-- Centralized Success Message Section -->
                        <div id="globalSuccessMessage" class="global-success-section" style="display: none; margin-bottom: 20px;">
                            <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb;">
                                <div class="success-header" style="display: flex; justify-content: space-between; align-items: center;">
                                    <h3 style="margin: 0; font-weight: bold;">
                                        <i class="fa fa-check-circle" style="margin-right: 8px;"></i>
                                        <span id="successTitle">Success</span>
                                    </h3>
                                    <button type="button" onclick="hideGlobalSuccess()" aria-label="Close success message" style="background: none; border: none; color: #155724; font-size: 18px; cursor: pointer; padding: 0; margin: 0;">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                                <div id="successContent" style="margin-top: 10px;">
                                    <!-- Success content will be inserted here -->
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('donation.store') }}" method="POST" class="comment-one__form contact-form-validated" id="donationForm" enctype="multipart/form-data" novalidate="novalidate">
                            @csrf
                            <input type="hidden" name="recaptcha_token" id="recaptcha_token" value="">
                            <input type="hidden" name="recaptcha_action" id="recaptcha_action" value="donation">
                            <!-- Honeypot field to catch bots -->
                            <div style="position: absolute; left: -9999px; opacity: 0; pointer-events: none; visibility: hidden; width: 0; height: 0; overflow: hidden;" aria-hidden="true">
                                <input type="text" name="website" tabindex="-1" autocomplete="off" value="" style="display: none;" />
                            </div>
                            <!-- Hidden campaign field -->
                            @if($campaign)
                                <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                                <input type="hidden" name="campaign_slug" value="{{ $campaign->slug }}">
                            @endif
                            <!-- Hidden amount field -->
                            <input type="hidden" name="amount" id="donationAmount" value="" required>
                            <!-- Hidden fee recovery fields -->
                            <input type="hidden" name="fee_recovery_enabled" id="feeRecoveryEnabled" value="0">
                            <input type="hidden" name="processing_fee" id="processingFee" value="0">
                            <input type="hidden" name="total_payment" id="totalPayment" value="">
                            <div class="donate-now__donation-type-box">
                                <h3 class="donate-now__donation-type-title">Donation Type</h3>
                                <div class="donate-now__quote-radio">
                                    <label class="custom-radio">
                                        <input type="radio" name="donation_type" value="one_time" checked>
                                        <span class="radio-dot"></span>
                                        <span class="radio-text">One-Time Donation</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="radio" name="donation_type" value="recurring">
                                        <span class="radio-dot"></span>
                                        <span class="radio-text">Recurring Donation</span>
                                    </label>
                                </div>
                            </div>

                                <!-- Recurring Payment Options -->
                            <!-- Recurring Payment Options -->
                             <div id="recurringOptions" class="donate-now__recurring-options-box" style="display: none; margin-top: 30px; padding: 40px; background: #f8f9fa; border-radius: 20px; margin-bottom: 30px;">
                                <h3 class="donate-now__payment-method-title" style="font-size: 20px; margin-bottom: 25px; font-weight: 700;">Recurring Payment Details</h3>
                                
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4">
                                        <div class="comment-form__input-box">
                                            <label for="recurringFrequency" style="display: block; margin-bottom: 10px; font-weight: 600; color: #1a1a1a;">Frequency <span style="color: #dc3545;">*</span></label>
                                            <select name="recurring_frequency" id="recurringFrequency" required>
                                                <option value="monthly" selected>Monthly</option>
                                                <option value="quarterly">Quarterly</option>
                                                <option value="yearly">Yearly</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4">
                                        <div class="comment-form__input-box">
                                            <label for="recurringStartDate" style="display: block; margin-bottom: 10px; font-weight: 600; color: #1a1a1a;">Start Date</label>
                                            <input type="date" name="recurring_start_date" id="recurringStartDate"
                                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                   value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                   style="padding-right: 20px;">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4">
                                        <div class="comment-form__input-box">
                                            <label for="recurringRecurrence" style="display: block; margin-bottom: 10px; font-weight: 600; color: #1a1a1a;">Recurrence</label>
                                            <input type="number" name="recurrence_times" id="recurringRecurrence" 
                                                   placeholder="0 for Perpetual" min="0" value="0">
                                            <small style="display: block; margin-top: 8px; font-size: 13px; color: #787878;">"0" for Until Cancelled.</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                     <div class="recurring-info-message" style="margin-top: 20px; padding: 15px; background-color: #e9ecef; border-left: 4px solid #17a2b8; border-radius: 4px; font-size: 14px; color: #495057;">
                                        <i class="fa fa-info-circle" style="color: #17a2b8; margin-right: 5px;"></i>
                                        <strong>Note:</strong> Your card will be charged automatically at the selected frequency. You can cancel this recurring payment at any time.
                                    </div>
                                </div>
                                <input type="hidden" name="recurring_perpetual" id="recurringPerpetualHidden" value="1">
                            </div>

                            <div class="donate-now-page__donation">
                                <div class="title-box">
                                    <h3>Let's Get started</h3>
                                </div>
                                <div class="donation-one__donate-box">
                                    <div class="donate-now">
                                        <input type="text" class="addAmount-value" placeholder="Need Amount" id="customAmount" inputmode="decimal">
                                    </div>
                                    <div class="donate-amount">
                                        <button type="button" class="amount-btn" onclick="setAmount100()">{{ \App\Helpers\CurrencyHelper::symbol() }} 100</button>
                                        <button type="button" class="amount-btn" onclick="setAmount300()">{{ \App\Helpers\CurrencyHelper::symbol() }} 300</button>
                                        <button type="button" class="amount-btn" onclick="setAmount600()">{{ \App\Helpers\CurrencyHelper::symbol() }} 600</button>
                                        <button type="button" class="amount-btn" onclick="setAmount900()">{{ \App\Helpers\CurrencyHelper::symbol() }} 900</button>
                                        <button type="button" class="amount-btn" onclick="setAmount1200()">{{ \App\Helpers\CurrencyHelper::symbol() }} 1,200</button>
                                        <button type="button" class="amount-btn active" id="customAmountBtn" onclick="setCustomAmount()">Custom Amount</button>
                                    </div>
                                </div>
                            </div>

                            <div class="donate-now__payment-method-box">
                                <h3 class="donate-now__payment-method-title">Select Payment Method</h3>
                                
                                <!-- Payment Method Type Selection -->
                                <div class="donate-now__quote-radio mb-4">
                                    <label class="custom-radio">
                                        <input type="radio" name="payment_method" value="credit" checked onchange="handlePaymentMethodTypeChange()">
                                        <span class="radio-dot"></span>
                                        <span class="radio-text">Online Payment</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="radio" name="payment_method" value="offline" onchange="handlePaymentMethodTypeChange()">
                                        <span class="radio-dot"></span>
                                        <span class="radio-text">Offline Donation</span>
                                    </label>
                                </div>
                                
                                <!-- Online Payment Method Selection (shown when payment_method is 'credit') -->
                                <div id="onlinePaymentMethods" class="payment-methods-selection" style="display: block;">
                                    <h4 class="donate-now__payment-method-subtitle mb-3">Choose Your Payment Option</h4>
                                    
                                    @if(isset($paymentMethods) && $paymentMethods->count() > 0)
                                        @php
                                            // Combine online_banking and fpx_banks
                                            $combinedBankingMethods = collect();
                                            if (isset($paymentMethods['online_banking'])) {
                                                $combinedBankingMethods = $combinedBankingMethods->merge($paymentMethods['online_banking']);
                                            }
                                            if (isset($paymentMethods['fpx_banks'])) {
                                                $combinedBankingMethods = $combinedBankingMethods->merge($paymentMethods['fpx_banks']);
                                            }
                                            
                                            // Combine qr and other
                                            $combinedOtherMethods = collect();
                                            if (isset($paymentMethods['qr'])) {
                                                $combinedOtherMethods = $combinedOtherMethods->merge($paymentMethods['qr']);
                                            }
                                            if (isset($paymentMethods['other'])) {
                                                $combinedOtherMethods = $combinedOtherMethods->merge($paymentMethods['other']);
                                            }
                                            
                                            // Get unique categories excluding combined ones
                                            $displayCategories = collect($paymentMethods)->keys()
                                                ->reject(function($cat) {
                                                    return in_array($cat, ['online_banking', 'fpx_banks', 'qr', 'other']);
                                                });
                                        @endphp
                                        
                                        <!-- Tab Navigation for Payment Method Categories -->
                                        <ul class="nav nav-tabs payment-methods-tabs mb-4" role="tablist">
                                            @if(isset($popularMethods) && $popularMethods->count() > 0)
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="popular-tab" data-bs-toggle="tab" 
                                                            data-bs-target="#popular-pane" type="button" role="tab" 
                                                            aria-controls="popular-pane" aria-selected="true">
                                                        <i class="fa fa-star me-1"></i>
                                                        Popular
                                                    </button>
                                                </li>
                                            @endif
                                            
                                            @foreach($displayCategories as $category)
                                                @if(isset($paymentMethods[$category]) && $paymentMethods[$category]->count() > 0)
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link" id="{{ $category }}-tab" data-bs-toggle="tab" 
                                                                data-bs-target="#{{ $category }}-pane" type="button" role="tab" 
                                                                aria-controls="{{ $category }}-pane" aria-selected="false">
                                                            @if($category === 'cards')
                                                                <i class="fa fa-credit-card me-1"></i>
                                                            @elseif($category === 'e_wallets')
                                                                <i class="fa fa-mobile-alt me-1"></i>
                                                            @else
                                                                <i class="fa fa-wallet me-1"></i>
                                                            @endif
                                                            {{ config("payment_methods.categories.{$category}", ucfirst(str_replace('_', ' ', $category))) }}
                                                        </button>
                                                    </li>
                                                @endif
                                            @endforeach
                                            
                                            @if($combinedBankingMethods->count() > 0)
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="banking-tab" data-bs-toggle="tab" 
                                                            data-bs-target="#banking-pane" type="button" role="tab" 
                                                            aria-controls="banking-pane" aria-selected="false">
                                                        <i class="fa fa-university me-1"></i>
                                                        Online Banking
                                                    </button>
                                                </li>
                                            @endif
                                            
                                            @if($combinedOtherMethods->count() > 0)
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="other-tab" data-bs-toggle="tab" 
                                                            data-bs-target="#other-pane" type="button" role="tab" 
                                                            aria-controls="other-pane" aria-selected="false">
                                                        <i class="fa fa-qrcode me-1"></i>
                                                        Other
                                                    </button>
                                                </li>
                                            @endif
                                        </ul>
                                        
                                        <!-- Tab Content -->
                                        <div class="tab-content" id="paymentMethodsTabContent">
                                            <!-- Popular Methods Tab -->
                                            @if(isset($popularMethods) && $popularMethods->count() > 0)
                                                <div class="tab-pane fade show active" id="popular-pane" role="tabpanel" 
                                                     aria-labelledby="popular-tab" tabindex="0">
                                                    <div class="payment-methods-grid">
                                                        @php
                                                            $firstPopular = true;
                                                        @endphp
                                                        @foreach($popularMethods as $method)
                                                            <label class="payment-method-card {{ $firstPopular ? 'selected' : '' }}">
                                                                <input type="radio" name="payment_code" value="{{ $method->code }}" 
                                                                       data-fee-type="{{ $method->fee_type ?? '' }}"
                                                                       data-fee-amount="{{ $method->fee_amount ?? '' }}"
                                                                       {{ $firstPopular ? 'checked' : '' }} 
                                                                       onchange="updatePaymentMethodCard(this); handlePaymentMethodFeeChange(this);">
                                                                <div class="payment-method-content">
                                                                    @if($method->icon)
                                                                        <i class="fa fa-{{ $method->icon }}"></i>
                                                                    @else
                                                                        <i class="fa fa-wallet"></i>
                                                                    @endif
                                                                    <span>{{ $method->name }}</span>
                                                                </div>
                                                            </label>
                                                            @php $firstPopular = false; @endphp
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            <!-- Individual Category Tabs -->
                                            @php
                                                $firstCategory = !isset($popularMethods) || $popularMethods->count() == 0;
                                            @endphp
                                            @foreach($displayCategories as $category)
                                                @if(isset($paymentMethods[$category]) && $paymentMethods[$category]->count() > 0)
                                                    <div class="tab-pane fade {{ $firstCategory ? 'show active' : '' }}" 
                                                         id="{{ $category }}-pane" role="tabpanel" 
                                                         aria-labelledby="{{ $category }}-tab" tabindex="0">
                                                        <div class="payment-methods-grid">
                                                            @foreach($paymentMethods[$category] as $method)
                                                                <label class="payment-method-card">
                                                                    <input type="radio" name="payment_code" value="{{ $method->code }}" 
                                                                           data-fee-type="{{ $method->fee_type ?? '' }}"
                                                                           data-fee-amount="{{ $method->fee_amount ?? '' }}"
                                                                           onchange="updatePaymentMethodCard(this); handlePaymentMethodFeeChange(this);">
                                                                    <div class="payment-method-content">
                                                                        @if($method->icon)
                                                                            <i class="fa fa-{{ $method->icon }}"></i>
                                                                        @else
                                                                            <i class="fa fa-wallet"></i>
                                                                        @endif
                                                                        <span>{{ $method->name }}</span>
                                                                        @if($method->description)
                                                                            <small class="d-block mt-1 text-muted">{{ $method->description }}</small>
                                                                        @endif
                                                                    </div>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    @php $firstCategory = false; @endphp
                                                @endif
                                            @endforeach
                                            
                                            <!-- Combined Online Banking Tab (online_banking + fpx_banks) -->
                                            @if($combinedBankingMethods->count() > 0)
                                                <div class="tab-pane fade {{ $firstCategory ? 'show active' : '' }}" 
                                                     id="banking-pane" role="tabpanel" 
                                                     aria-labelledby="banking-tab" tabindex="0">
                                                    <div class="payment-methods-grid">
                                                        @foreach($combinedBankingMethods as $method)
                                                            <label class="payment-method-card">
                                                                <input type="radio" name="payment_code" value="{{ $method->code }}" 
                                                                       data-fee-type="{{ $method->fee_type ?? '' }}"
                                                                       data-fee-amount="{{ $method->fee_amount ?? '' }}"
                                                                       onchange="updatePaymentMethodCard(this); handlePaymentMethodFeeChange(this);">
                                                                <div class="payment-method-content">
                                                                    @if($method->icon)
                                                                        <i class="fa fa-{{ $method->icon }}"></i>
                                                                    @else
                                                                        <i class="fa fa-university"></i>
                                                                    @endif
                                                                    <span>{{ $method->name }}</span>
                                                                    @if($method->description)
                                                                        <small class="d-block mt-1 text-muted">{{ $method->description }}</small>
                                                                    @endif
                                                                </div>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                @php $firstCategory = false; @endphp
                                            @endif
                                            
                                            <!-- Combined Other Methods Tab (qr + other) -->
                                            @if($combinedOtherMethods->count() > 0)
                                                <div class="tab-pane fade {{ $firstCategory ? 'show active' : '' }}" 
                                                     id="other-pane" role="tabpanel" 
                                                     aria-labelledby="other-tab" tabindex="0">
                                                    <div class="payment-methods-grid">
                                                        @foreach($combinedOtherMethods as $method)
                                                            <label class="payment-method-card">
                                                                <input type="radio" name="payment_code" value="{{ $method->code }}" 
                                                                       data-fee-type="{{ $method->fee_type ?? '' }}"
                                                                       data-fee-amount="{{ $method->fee_amount ?? '' }}"
                                                                       onchange="updatePaymentMethodCard(this); handlePaymentMethodFeeChange(this);">
                                                                <div class="payment-method-content">
                                                                    @if($method->icon)
                                                                        <i class="fa fa-{{ $method->icon }}"></i>
                                                                    @else
                                                                        <i class="fa fa-wallet"></i>
                                                                    @endif
                                                                    <span>{{ $method->name }}</span>
                                                                    @if($method->description)
                                                                        <small class="d-block mt-1 text-muted">{{ $method->description }}</small>
                                                                    @endif
                                                                </div>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                @php $firstCategory = false; @endphp
                                            @endif
                                        </div>
                                    @else
                                        <div class="alert alert-warning">
                                            <i class="fa fa-exclamation-triangle me-2"></i>
                                            No payment methods are currently available. Please contact support.
                                        </div>
                                    @endif
                                </div>
                            </div>



                            <!-- Fee Recovery Field -->
                            <div class="donate-now__fee-recovery-field" style="display: none;">
                                <label class="fee-recovery-checkbox">
                                    <input type="checkbox" name="fee_recovery" id="feeRecoveryCheckbox" onchange="handleFeeRecoveryChange()">
                                    <span class="checkbox-mark"></span>
                                    <span class="checkbox-text">
                                        Fee Recovery 
                                        <span class="tooltip-icon" id="feeRecoveryTooltip" data-tooltip="Cover the transaction processing fee so 100% of your donation goes to the cause.">
                                            <i class="fa fa-info-circle"></i>
                                        </span>
                                    </span>
                                </label>
                                <div id="feeRecoveryDetails" class="fee-recovery-details" style="display: none;">
                                    <div class="fee-breakdown">
                                        <div class="fee-item">
                                            <span class="fee-label">Donation Amount:</span>
                                            <span class="fee-value" id="donationAmountDisplay">{{ \App\Helpers\CurrencyHelper::symbol() }} 0.00</span>
                                        </div>
                                        <div class="fee-item">
                                            <span class="fee-label" id="processingFeeLabel">Processing Fee:</span>
                                            <span class="fee-value" id="processingFeeDisplay">{{ \App\Helpers\CurrencyHelper::symbol() }} 0.00</span>
                                        </div>
                                        <div class="fee-item total-fee">
                                            <span class="fee-label">Total Payment:</span>
                                            <span class="fee-value" id="totalPaymentDisplay">{{ \App\Helpers\CurrencyHelper::symbol() }} 0.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Slip Upload Section (Only for Offline Payment) -->
                            <div id="paymentSlipSection" class="donate-now__payment-slip-box" style="display: none; margin-bottom: 30px;">
                                <h3 class="donate-now__payment-slip-title">Upload Payment Slip</h3>
                                <p class="donate-now__payment-slip-description" style="color: #555; margin-bottom: 20px;">
                                    Please upload a clear photo, scan, or document of your payment slip (bank transfer receipt, cheque, bank statement, etc.) to complete your offline donation. Supported formats: Images (JPEG, PNG, GIF), PDF, or Documents (DOC, DOCX, TXT, RTF). Maximum file size: 2MB.
                                </p>
                                <div class="comment-form__input-box">
                                    <input type="file" 
                                           name="payment_slip" 
                                           id="paymentSlip" 
                                           accept="image/*,.pdf,.doc,.docx,.txt,.rtf" 
                                           style="padding: 10px; border: 2px dashed #ddd; border-radius: 8px; width: 100%; background: #f9f9f9;"
                                           onchange="handlePaymentSlipChange(this)">
                                    <div id="paymentSlipError" style="color: #dc3545; margin-top: 5px; display: none;"></div>
                                    <div id="paymentSlipPreview" style="margin-top: 10px; display: none;">
                                        <img id="paymentSlipImage" src="" alt="Payment Slip Preview" style="max-width: 200px; max-height: 200px; border-radius: 4px; border: 1px solid #ddd;">
                                        <p id="paymentSlipFileName" style="margin-top: 5px; font-size: 14px; color: #555;"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="donate-now-page__form">
                                @auth
                                <!-- Account Actions for Authenticated Users -->
                                <div class="donate-now__account-actions" style="margin-bottom: 30px;">
                                    <h3 class="comment-form__title" style="margin-bottom: 20px;">Account Actions</h3>
                                    
                                    <!-- Account Details -->
                                    <div class="account-details" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc3545;">
                                        <h4 style="margin: 0 0 10px 0; color: #dc3545;">Logged in as:</h4>
                                        <div style="margin-bottom: 8px;">
                                            <strong>Name:</strong> <span id="displayUserName">{{ auth()->user()->name }}</span>
                                        </div>
                                        <div style="margin-bottom: 8px;">
                                            <strong>Email:</strong> <span id="displayUserEmail">{{ auth()->user()->email }}</span>
                                        </div>
                                        <div style="margin-bottom: 0;">
                                            <strong>Phone:</strong> <span id="displayUserPhone">{{ auth()->user()->phone ?? 'Not provided' }}</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="comment-form__btn-box">
                                                <button type="button" id="logoutBtn" class="thm-btn comment-form__btn" onclick="handleLogout()" style="background: #dc3545; border-color: #dc3545;">
                                                    Logout <span class="icon-diagonal-arrow1"></span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="comment-form__btn-box">
                                                <button type="button" id="proceedBtn" class="thm-btn comment-form__btn" onclick="proceedToPayment()">
                                                    Proceed to Payment <span class="icon-diagonal-arrow1"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden fields for authenticated users -->
                                <input type="hidden" name="first_name" id="finalFirstName" value="{{ auth()->user()->name }}">
                                <input type="hidden" name="last_name" id="finalLastName" value="">
                                <input type="hidden" name="email" id="finalEmail" value="{{ auth()->user()->email }}">
                                <input type="hidden" name="phone" id="finalPhone" value="{{ auth()->user()->phone ?? '' }}">
                                @else
                                <!-- Guest User Section -->
                                <!-- Account Options -->
                                <div class="donate-now__account-options" style="margin-bottom: 30px;">
                                    <h3 class="comment-form__title" style="margin-bottom: 20px;">Account Options</h3>
                                    <div class="donate-now__quote-radio">
                                        <label class="custom-radio" style="cursor: pointer;">
                                            <input type="radio" name="accountOption" value="login" checked onchange="toggleAccountFlow(this.value)">
                                            <span class="radio-dot"></span>
                                            <span class="radio-text">Log In</span>
                                        </label>
                                        <label class="custom-radio" style="cursor: pointer;">
                                            <input type="radio" name="accountOption" value="create" onchange="toggleAccountFlow(this.value)">
                                            <span class="radio-dot"></span>
                                            <span class="radio-text">Create Account</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Login Form -->
                                <div id="loginForm" class="account-form-section">
                                    <h3 class="comment-form__title">Log In</h3>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="comment-form__input-box">
                                                <input type="email" placeholder="Email Address" name="login_email" id="loginEmail" maxlength="255" autocomplete="email">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="comment-form__input-box">
                                                <input type="password" placeholder="Password" name="login_password" id="loginPassword" maxlength="255" autocomplete="current-password">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="comment-form__input-box">
                                                @if ($errors->has('recaptcha_token'))
                                                    <div class="text-danger small mt-2">{{ $errors->first('recaptcha_token') }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="comment-form__btn-box">
                                                <button type="button" id="loginBtn" class="thm-btn comment-form__btn" onclick="handleLogin()">
                                                    Log In <span class="icon-diagonal-arrow1"></span>
                                                </button>
                                                <div id="loginMessage" style="margin-top: 15px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Create Account Form -->
                                <div id="createAccountForm" class="account-form-section" style="display: none;">
                                    <h3 class="comment-form__title">Create Account</h3>
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="comment-form__input-box">
                                                <input type="text" placeholder="First Name *" name="create_first_name" id="createFirstName" required maxlength="255" pattern="[a-zA-Z\s\-'\.]+" title="Only letters, spaces, hyphens, apostrophes, and periods are allowed" autocomplete="given-name">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="comment-form__input-box">
                                                <input type="text" placeholder="Last Name (Optional)" name="create_last_name" id="createLastName" maxlength="255" pattern="[a-zA-Z\s\-'\.]*" title="Only letters, spaces, hyphens, apostrophes, and periods are allowed" autocomplete="family-name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="comment-form__input-box">
                                                <input type="email" placeholder="Email Address *" name="create_email" id="createEmail" required maxlength="255" autocomplete="email">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="comment-form__input-box">
                                                <input type="tel" placeholder="Phone Number" name="create_phone" id="createPhone" maxlength="20" pattern="[\+]?[0-9\s\-\(\)]+" title="Please enter a valid phone number" autocomplete="tel">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="comment-form__input-box text-message-box">
                                                <textarea name="create_message" placeholder="Message (Optional)" maxlength="1000" title="Message cannot exceed 1000 characters"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="comment-form__btn-box">
                                                <button type="button" id="createAccountBtn" class="thm-btn comment-form__btn" onclick="proceedToPayment()">
                                                    Create Account & Proceed <span class="icon-diagonal-arrow1"></span>
                                                </button>
                                                <div id="createAccountMessage" style="margin-top: 15px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="comment-form__input-box">
                                                @if ($errors->has('recaptcha_token'))
                                                    <div class="text-danger small mt-2">{{ $errors->first('recaptcha_token') }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden fields for form submission -->
                                <input type="hidden" name="first_name" id="finalFirstName">
                                <input type="hidden" name="last_name" id="finalLastName">
                                <input type="hidden" name="email" id="finalEmail">
                                <input type="hidden" name="phone" id="finalPhone">
                                <input type="hidden" name="message" id="finalMessage">
                                @endauth
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="comment-form__btn-box" style="text-align: right !important; display: flex; justify-content: flex-end;">
                                                <div class="total-donation" style="text-align: right !important;">
                                                    <h3 style="text-align: right !important; margin: 0;">Donation Total: {{ \App\Helpers\CurrencyHelper::symbol() }} <span id="donationTotal">0</span></h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <div class="result" id="formResult"></div>
                            </div>
                        </form>
                        <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" async defer></script>
                        <script>
                        (function(){
                            try {
                                var form = document.getElementById('donationForm');
                                if (!form) return;

                                // Get site key once and validate
                                var siteKey = '{{ config('services.recaptcha.site_key') }}';
                                
                                // Validate site key - check if it's empty or contains the literal config path (means not configured)
                                if (!siteKey || siteKey.trim() === '' || siteKey.includes('services.recaptcha.site_key') || siteKey.length < 10) {
                                    // Site key not configured - prevent form submission
                                    form.addEventListener('submit', function(e){
                                        e.preventDefault();
                                        showRecaptchaError('reCAPTCHA is not properly configured. Please contact support.');
                                        return false;
                                    });
                                    return; // Exit early if site key is invalid
                                }

                                function showRecaptchaError(message){
                                    try {
                                        var container = document.getElementById('formResult') || form;
                                        // Remove existing error messages first
                                        var existingErrors = container.querySelectorAll('.alert-danger');
                                        for (var i = 0; i < existingErrors.length; i++) {
                                            existingErrors[i].remove();
                                        }
                                        
                                        var el = document.createElement('div');
                                        el.className = 'alert alert-danger';
                                        el.style.marginTop = '10px';
                                        el.textContent = message || 'Unable to verify reCAPTCHA. Please try again.';
                                        container.parentNode.insertBefore(el, container);
                                        
                                        // Scroll to error
                                        el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                                    } catch(_) {}
                                }

                                function ensureApiScript(){
                                    if (!document.querySelector('script[src*="google.com/recaptcha/api.js?render="]')) {
                                        var s = document.createElement('script');
                                        s.src = 'https://www.google.com/recaptcha/api.js?render=' + siteKey;
                                        s.async = true; 
                                        s.defer = true;
                                        s.onerror = function() {
                                            showRecaptchaError('Failed to load reCAPTCHA script. Please refresh the page.');
                                        };
                                        document.head.appendChild(s);
                                    }
                                }

                                function executeOrWait(){
                                    var start = Date.now();
                                    var timeoutMs = 10000; // Increased to 10 seconds
                                    var tokenInput = document.getElementById('recaptcha_token');
                                    
                                    // Check if token already exists and is valid
                                    if (tokenInput && tokenInput.value && tokenInput.value.trim() !== '') {
                                        return form.submit();
                                    }

                                    var tryExec = function(){
                                        if (window.grecaptcha && typeof window.grecaptcha.ready === 'function') {
                                            try {
                                                grecaptcha.ready(function(){
                                                    try {
                                                        grecaptcha.execute(siteKey, { action: 'donation' }).then(function(token){
                                                            if (!token || token.trim() === '') {
                                                                showRecaptchaError('reCAPTCHA token is empty. Please try again.');
                                                                return;
                                                            }
                                                            
                                                            var input = document.getElementById('recaptcha_token');
                                                            if (input) {
                                                                input.value = token;
                                                            } else {
                                                                showRecaptchaError('reCAPTCHA token field not found. Please refresh the page.');
                                                                return;
                                                            }
                                                            
                                                            var actionInput = document.getElementById('recaptcha_action');
                                                            if (actionInput) actionInput.value = 'donation';
                                                            
                                                            // Submit form
                                                            form.submit();
                                                        }).catch(function(err){
                                                            var errorMsg = 'reCAPTCHA failed to run. Please reload and try again.';
                                                            if (err && err.message) {
                                                                errorMsg = 'reCAPTCHA error: ' + err.message;
                                                            }
                                                            showRecaptchaError(errorMsg);
                                                        });
                                                    } catch(ex) {
                                                        showRecaptchaError('reCAPTCHA execution error. Please refresh the page.');
                                                    }
                                                });
                                            } catch(ex) {
                                                showRecaptchaError('reCAPTCHA initialization error. Please refresh the page.');
                                            }
                                            return;
                                        }
                                        
                                        if (Date.now() - start >= timeoutMs) {
                                            showRecaptchaError('reCAPTCHA is taking too long to load. Please refresh the page and try again.');
                                            return;
                                        }
                                        
                                        setTimeout(tryExec, 100);
                                    };
                                    tryExec();
                                }

                                ensureApiScript();

                                // Prefetch a token on load to avoid missed intercepts
                                (function prefetchToken(){
                                    var tokenInput = document.getElementById('recaptcha_token');
                                    if (!window.grecaptcha || !siteKey || !tokenInput) {
                                        // Retry after a delay if grecaptcha is not ready yet
                                        setTimeout(prefetchToken, 500);
                                        return;
                                    }
                                    try {
                                        grecaptcha.ready(function(){
                                            try {
                                                grecaptcha.execute(siteKey, { action: 'donation' }).then(function(token){
                                                    if (token && token.trim() !== '') {
                                                        tokenInput.value = token;
                                                        var actionInput = document.getElementById('recaptcha_action');
                                                        if (actionInput) actionInput.value = 'donation';
                                                    }
                                                }).catch(function(err){
                                                    // Silent fail on prefetch - will try again on submit
                                                });
                                            } catch(_) {}
                                        });
                                    } catch(_) {}
                                })();

                                // Refresh token periodically (v3 tokens expire ~2 mins)
                                setInterval(function(){
                                    var tokenInput = document.getElementById('recaptcha_token');
                                    if (!window.grecaptcha || !siteKey || !tokenInput) return;
                                    try {
                                        grecaptcha.ready(function(){
                                            try {
                                                grecaptcha.execute(siteKey, { action: 'donation' }).then(function(token){
                                                    if (token && token.trim() !== '') {
                                                        tokenInput.value = token;
                                                    }
                                                }).catch(function(err){
                                                    // Silent fail on refresh
                                                });
                                            } catch(_) {}
                                        });
                                    } catch(_) {}
                                }, 90000);

                                form.addEventListener('submit', function(e){
                                    var tokenInput = document.getElementById('recaptcha_token');
                                    var tokenValue = tokenInput ? tokenInput.value : '';
                                    
                                    // Check if token exists and is not empty
                                    if (tokenInput && tokenValue && tokenValue.trim() !== '') {
                                        // Token is present, allow form submission
                                        return true;
                                    }
                                    
                                    // No valid token - prevent submission and generate one
                                    e.preventDefault();
                                    e.stopPropagation();
                                    executeOrWait();
                                    return false;
                                });
                            } catch(ex) {
                                // If there's an error, at least show a message
                                var form = document.getElementById('donationForm');
                                if (form) {
                                    var errorDiv = document.getElementById('formResult');
                                    if (errorDiv) {
                                        errorDiv.innerHTML = '<div class="alert alert-danger">An error occurred initializing reCAPTCHA. Please refresh the page.</div>';
                                    }
                                }
                            }
                        })();
                        </script>
                    </div>
                </div>
            </div>
            <!--End Donate Now Left-->

            <!--Start Sidebar-->
            <div class="col-xl-4">
                <div class="sidebar">
                    @if($campaign)
                    <!--Start Selected Campaign Details-->
                    <div class="sidebar__single sidebar__cause">
                        <div class="sidebar__cause-inner">
                            <div class="cause-one__single">
                                <div class="cause-one__single-inner">
                                    <div class="cause-one__single-img">
                                        <img src="{{ $campaign->featured_image ? asset('storage/' . $campaign->featured_image) : asset('assets/images/resources/sidebar-img5.jpg') }}" alt="{{ $campaign->name }}">
                                    </div>
                                    <div class="cause-one__single-content">
                                        <h3><a href="{{ route('campaigns.show', $campaign->slug) }}">{{ $campaign->name }}</a></h3>
                                        <div class="cause-one__single-bottom">
                                            <div class="cause-one__single-bottom-pattern"
                                                style="background-image: url({{ asset('assets/images/pattern/cause-v1-single-bottom-pattern.jpg') }});">
                                            </div>
                                            @if($campaign->short_description)
                                                <div class="cause-one__single-description">
                                                    <p>{{ \Illuminate\Support\Str::limit($campaign->short_description, 150) }}</p>
                                                </div>
                                            @endif
                                            <div class="btn-box">
                                                <a href="{{ route('campaigns.show', $campaign->slug) }}" class="thm-btn">View Campaign <span class="icon-diagonal-arrow1"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Selected Campaign Details-->
                    @else
                    <!--Start Default Campaign Display-->
                    <div class="sidebar__single sidebar__cause">
                        <div class="sidebar__cause-inner">
                            <div class="cause-one__single">
                                <div class="cause-one__single-inner">
                                    <div class="cause-one__single-img">
                                        <img src="{{ asset('assets/images/resources/sidebar-img5.jpg') }}" alt="">
                                    </div>
                                    <div class="cause-one__single-content">
                                        <h3><a href="{{ route('contact') }}">Providing Medical Aid to <br> Undeserved Areas</a></h3>
                                        <div class="cause-one__single-bottom">
                                            <div class="cause-one__single-bottom-pattern"
                                                style="background-image: url({{ asset('assets/images/pattern/cause-v1-single-bottom-pattern.jpg') }});">
                                            </div>
                                            <div class="btn-box">
                                                <a href="{{ route('contact') }}" class="thm-btn">Donate Now <span class="icon-diagonal-arrow1"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Default Campaign Display-->
                    @endif

                    <!--Start Other Campaigns-->
                    <div class="sidebar__single sidebar__other-campaigns">
                        <div class="sidebar__single-title">
                            <h3>Other Campaigns</h3>
                        </div>
                        <div class="sidebar__other-campaigns-list">
                            @php
                                $otherCampaigns = \App\Models\Campaign::where('status', 'active')
                                    ->when($campaign, function($query) use ($campaign) {
                                        return $query->where('id', '!=', $campaign->id);
                                    })
                                    ->orderBy('is_featured', 'desc')
                                    ->orderBy('created_at', 'desc')
                                    ->limit(3)
                                    ->get();
                            @endphp
                            
                            @forelse($otherCampaigns as $otherCampaign)
                            <div class="sidebar__campaign-item">
                                <div class="sidebar__campaign-img">
                                    <img src="{{ $otherCampaign->featured_image ? asset('storage/' . $otherCampaign->featured_image) : asset('assets/images/resources/sidebar-img5.jpg') }}" alt="{{ $otherCampaign->name }}">
                                </div>
                                <div class="sidebar__campaign-content">
                                    <h4><a href="{{ route('campaigns.show', $otherCampaign->slug) }}">{{ \Illuminate\Support\Str::limit($otherCampaign->name, 50) }}</a></h4>
                                    <div class="sidebar__campaign-btn">
                                        <a href="{{ route('donate-now', ['campaign' => $otherCampaign->slug]) }}" class="thm-btn thm-btn--small">Donate Now <span class="icon-diagonal-arrow1"></span></a>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="sidebar__campaign-item">
                                <div class="sidebar__campaign-content">
                                    <p>No other campaigns available at the moment.</p>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                    <!--End Other Campaigns-->

                    <!--Start Share Section-->
                    <div class="sidebar__single sidebar__share">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="title-box">
                            <h3>Share Campaign</h3>
                        </div>
                        <div class="sidebar__share-inner">
                            <div class="sidebar__share-list">
                                <a href="#" onclick="shareOnFacebook(); return false;">
                                    <span class="icon-facebook-app-symbol"></span>
                                </a>
                                <a href="#" onclick="shareOnTwitter(); return false;">
                                    <span class="icon-twitter"></span>
                                </a>
                                <a href="#" onclick="shareOnWhatsApp(); return false;">
                                    <span class="icon-instagram"></span>
                                </a>
                                <a href="#" onclick="copyCampaignLink(); return false;">
                                    <span class="icon-youtube"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!--End Share Section-->

                </div>
            </div>
            <!--End Sidebar-->
        </div>
    </div>
</section>
<!--End Donate Now-->
@endsection

@push('scripts')
<script>
// CSRF Token Management
function refreshCsrfToken() {
    return fetch('{{ route("donate-now") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html'
        }
    })
    .then(response => response.text())
    .then(html => {
        var parser = new DOMParser();
        var doc = parser.parseFromString(html, 'text/html');
        var newToken = doc.querySelector('meta[name="csrf-token"]');
        if (newToken) {
            var currentToken = document.querySelector('meta[name="csrf-token"]');
            if (currentToken) {
                currentToken.setAttribute('content', newToken.getAttribute('content'));
                return newToken.getAttribute('content');
            }
        }
        return null;
    })
    .catch(error => {
        console.error('Failed to refresh CSRF token:', error);
        return null;
    });
}

// Global Error and Success Message Management Functions
function showGlobalError(title, message, details) {
    // Hide success message if visible
    hideGlobalSuccess();
    
    // Set error content
    document.getElementById('errorTitle').textContent = title || 'Error';
    document.getElementById('errorContent').innerHTML = message || 'An error occurred.';
    
    // Set details if provided
    var detailsElement = document.getElementById('errorDetails');
    if (details) {
        detailsElement.innerHTML = details;
        detailsElement.style.display = 'block';
    } else {
        detailsElement.style.display = 'none';
    }
    
    // Show error message
    document.getElementById('globalErrorMessage').style.display = 'block';
    
    // Auto-hide after 10 seconds
    setTimeout(function() {
        hideGlobalError();
    }, 10000);
    
    // Scroll to error message
    document.getElementById('globalErrorMessage').scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function hideGlobalError() {
    document.getElementById('globalErrorMessage').style.display = 'none';
}

function showGlobalSuccess(title, message) {
    // Hide error message if visible
    hideGlobalError();
    
    // Set success content
    document.getElementById('successTitle').textContent = title || 'Success';
    document.getElementById('successContent').innerHTML = message || 'Operation completed successfully.';
    
    // Show success message
    document.getElementById('globalSuccessMessage').style.display = 'block';
    
    // Auto-hide after 5 seconds
    setTimeout(function() {
        hideGlobalSuccess();
    }, 5000);
    
    // Scroll to success message
    document.getElementById('globalSuccessMessage').scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function hideGlobalSuccess() {
    document.getElementById('globalSuccessMessage').style.display = 'none';
}

// Override any existing conflicting code
(function() {
    'use strict';
    
    // Wait for DOM to be fully loaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAmountButtons);
    } else {
        initAmountButtons();
    }
    
    function initAmountButtons() {
        // Remove any existing event listeners and add our own
        var buttons = document.querySelectorAll('.amount-btn');
        buttons.forEach(function(btn) {
            // Clone the button to remove all event listeners
            var newBtn = btn.cloneNode(true);
            btn.parentNode.replaceChild(newBtn, btn);
        });
    }
})();

// Specific functions for each amount button - with conflict prevention
window.setAmount100 = function() {
    console.log('Setting amount to 100');
    event.preventDefault();
    event.stopPropagation();
    setAmountValue(100);
};

window.setAmount300 = function() {
    console.log('Setting amount to 300');
    event.preventDefault();
    event.stopPropagation();
    setAmountValue(300);
};

window.setAmount600 = function() {
    console.log('Setting amount to 600');
    event.preventDefault();
    event.stopPropagation();
    setAmountValue(600);
};

window.setAmount900 = function() {
    console.log('Setting amount to 900');
    event.preventDefault();
    event.stopPropagation();
    setAmountValue(900);
};

window.setAmount1200 = function() {
    console.log('Setting amount to 1200');
    event.preventDefault();
    event.stopPropagation();
    setAmountValue(1200);
};

// Helper function to format numbers with commas as thousand separators
function formatNumber(number) {
    if (number === '' || number === null || number === undefined) {
        return '0';
    }
    return parseFloat(number).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// Helper function to set amount value
function setAmountValue(amount) {
    console.log('Setting amount value to:', amount);
    
    // Update donation total display
    var donationTotal = document.getElementById('donationTotal');
    var feeRecoveryCheckbox = document.getElementById('feeRecoveryCheckbox');
    
    if (donationTotal) {
        if (amount === '') {
            donationTotal.textContent = '0';
        } else {
            // Check if fee recovery is enabled
            if (feeRecoveryCheckbox && feeRecoveryCheckbox.checked && currentPaymentMethodFee.type) {
                var processingFee = calculateProcessingFee(parseFloat(amount));
                var totalPayment = parseFloat(amount) + processingFee;
                donationTotal.textContent = formatNumber(totalPayment);
            } else {
                donationTotal.textContent = formatNumber(amount);
            }
        }
        console.log('Updated donation total to:', amount);
    }
    
    // Update hidden amount field for form submission
    var hiddenAmountField = document.getElementById('donationAmount');
    if (hiddenAmountField) {
        hiddenAmountField.value = amount;
        console.log('Updated hidden amount field to:', amount);
    }
    
    // Update custom amount input field
    var customAmountInput = document.getElementById('customAmount');
    if (customAmountInput) {
        // Set the value (empty string for custom amount, or numeric value for others)
        if (amount === '') {
            // For custom amount button - just clear and focus
            customAmountInput.value = '';
            customAmountInput.focus();
        } else {
            // For amount buttons - set numeric value
            customAmountInput.value = amount.toString();
        }
        
        // Force trigger input event to ensure it's processed
        customAmountInput.dispatchEvent(new Event('input', { bubbles: true }));
        
        console.log('Updated custom amount input to:', customAmountInput.value);
        
        // Double-check and fix if something else modified it (only for numeric values)
        if (amount !== '') {
            setTimeout(function() {
                if (customAmountInput.value !== amount.toString()) {
                    console.log('Value was modified, fixing it...');
                    customAmountInput.value = amount.toString();
                }
            }, 10);
        }
    }
    
    // Update button states
    var amountButtons = document.querySelectorAll('.amount-btn');
    amountButtons.forEach(function(btn) {
        btn.classList.remove('active');
    });
    
    // Find and activate the clicked button
    var clickedButton = event.target;
    clickedButton.classList.add('active');
}

window.setCustomAmount = function() {
    console.log('Setting custom amount - clearing field');
    event.preventDefault();
    event.stopPropagation();
    setAmountValue(''); // Pass empty string to clear the field
};

// Handle custom amount input changes
document.addEventListener('DOMContentLoaded', function() {
    var customAmountInput = document.getElementById('customAmount');
    if (customAmountInput) {
        // Set focus on custom amount input on page load
        customAmountInput.focus();
        
        // Only allow numbers and one decimal point
        customAmountInput.addEventListener('input', function() {
            var value = this.value;
            console.log('Custom amount input changed to:', value);
            
            // Remove any non-numeric characters except decimal point
            var sanitized = value.replace(/[^0-9.]/g, '');
            
            // Ensure only one decimal point
            var parts = sanitized.split('.');
            if (parts.length > 2) {
                sanitized = parts[0] + '.' + parts.slice(1).join('').replace(/\./g, '');
            }
            
            // Limit to 2 decimal places
            sanitized = sanitized.replace(/(\.[0-9]{2}).*/,'$1');
            
            // Update the input value if it was changed
            if (sanitized !== value) {
                this.value = sanitized;
            }
            
            // Update donation total and hidden field
            var donationTotal = document.getElementById('donationTotal');
            var hiddenAmountField = document.getElementById('donationAmount');
            var feeRecoveryCheckbox = document.getElementById('feeRecoveryCheckbox');
            
            if (sanitized && !isNaN(sanitized) && parseFloat(sanitized) > 0) {
                if (donationTotal) {
                    // Check if fee recovery is enabled
                    if (feeRecoveryCheckbox && feeRecoveryCheckbox.checked && currentPaymentMethodFee.type) {
                        var processingFee = calculateProcessingFee(parseFloat(sanitized));
                        var totalPayment = parseFloat(sanitized) + processingFee;
                        donationTotal.textContent = formatNumber(totalPayment);
                    } else {
                        donationTotal.textContent = formatNumber(sanitized);
                    }
                }
                if (hiddenAmountField) {
                    hiddenAmountField.value = sanitized;
                }
                
                // Update fee recovery display if checkbox is checked
                if (feeRecoveryCheckbox && feeRecoveryCheckbox.checked) {
                    updateFeeRecoveryDisplay();
                }
            } else {
                if (donationTotal) {
                    donationTotal.textContent = '0';
                }
                if (hiddenAmountField) {
                    hiddenAmountField.value = '';
                }
            }
            
            // Update button states - keep custom amount button active
            var amountButtons = document.querySelectorAll('.amount-btn');
            amountButtons.forEach(function(btn) {
                btn.classList.remove('active');
            });
            var customBtn = document.getElementById('customAmountBtn');
            if (customBtn) {
                customBtn.classList.add('active');
            }
        });
        
        // Prevent non-numeric characters on keydown
        customAmountInput.addEventListener('keydown', function(e) {
            // Allow: backspace, delete, tab, escape, enter, arrow keys
            if ([8, 9, 27, 13, 46, 37, 38, 39, 40].indexOf(e.keyCode) !== -1 ||
                // Allow: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
                (e.keyCode === 65 && e.ctrlKey === true) ||
                (e.keyCode === 67 && e.ctrlKey === true) ||
                (e.keyCode === 86 && e.ctrlKey === true) ||
                (e.keyCode === 88 && e.ctrlKey === true)) {
            return;
        }
        
            // Allow numbers (0-9) on both regular and numpad
            if ((e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode >= 96 && e.keyCode <= 105)) {
            return;
        }
        
            // Allow decimal point (both . and numpad .)
            if (e.keyCode === 190 || e.keyCode === 110) {
                // Check if decimal point already exists
                if (this.value.indexOf('.') !== -1) {
                    e.preventDefault();
                }
            return;
        }
        
            // Block everything else
            e.preventDefault();
        });
        
        // Prevent pasting non-numeric content
        customAmountInput.addEventListener('paste', function(e) {
            e.preventDefault();
            var paste = (e.clipboardData || window.clipboardData).getData('text');
            var sanitized = paste.replace(/[^0-9.]/g, '');
            var parts = sanitized.split('.');
            if (parts.length > 2) {
                sanitized = parts[0] + '.' + parts.slice(1).join('').replace(/\./g, '');
            }
            sanitized = sanitized.replace(/(\.[0-9]{2}).*/,'$1');
            this.value = sanitized;
            
            // Trigger input event to update donation total
            this.dispatchEvent(new Event('input'));
        });
    }
});

// Check authentication state on page load
document.addEventListener('DOMContentLoaded', function() {
    // Check if user is already authenticated (account actions section exists)
    var accountActions = document.querySelector('.account-details');
    if (accountActions) {
        console.log('User is already authenticated on page load');
        // User is already logged in, no need to do anything
        // The Blade template already shows the correct UI
    } else {
        console.log('User is not authenticated on page load');
        // User is not logged in, show guest UI
    }
    
    // Add event listeners for payment method radio buttons
    var paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
    paymentMethodRadios.forEach(function(radio) {
        radio.addEventListener('change', handlePaymentMethodChange);
    });
    
    // Add event listeners for donation type radio buttons
    var donationTypeRadios = document.querySelectorAll('input[name="donation_type"]');
    donationTypeRadios.forEach(function(radio) {
        radio.addEventListener('change', handleDonationTypeChange);
    });
    
    // Initialize payment method display on page load
    handlePaymentMethodChange();
    handleDonationTypeChange();
});

// Form is now display-only, no submission handling needed

// Form validation and submission functions removed - form is now display-only

// Email validation function
function isValidEmail(email) {
    var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return emailRegex.test(email);
}

// Custom ValidationError class for handling backend validation errors
function ValidationError(data) {
    this.name = 'ValidationError';
    this.data = data;
    this.message = data.message || 'Validation failed';
}
ValidationError.prototype = Object.create(Error.prototype);
ValidationError.prototype.constructor = ValidationError;

// Handle payment method type change (credit/offline) to show/hide online payment methods and payment slip
function handlePaymentMethodTypeChange() {
    var paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    var paymentSlipSection = document.getElementById('paymentSlipSection');
    var onlinePaymentMethods = document.getElementById('onlinePaymentMethods');
    
    if (paymentMethod && paymentMethod.value === 'offline') {
        // Show payment slip section for offline payments
        if (paymentSlipSection) {
        paymentSlipSection.style.display = 'block';
        }
        
        // Hide online payment method selection
        if (onlinePaymentMethods) {
            onlinePaymentMethods.style.display = 'none';
        }
        
        // Clear payment_code selection for offline payments
        var paymentCodeInputs = document.querySelectorAll('input[name="payment_code"]');
        paymentCodeInputs.forEach(function(input) {
            input.checked = false;
        });
        
        // Disable recurring donation option for offline payments
        var recurringRadio = document.querySelector('input[name="donation_type"][value="recurring"]');
        if (recurringRadio) {
            recurringRadio.disabled = true;
            recurringRadio.parentElement.style.opacity = '0.5';
            
            // If recurring is currently selected, switch to one-time
            if (recurringRadio.checked) {
                var oneTimeRadio = document.querySelector('input[name="donation_type"][value="one_time"]');
                if (oneTimeRadio) {
                    oneTimeRadio.checked = true;
                }
            }
        }
    } else {
        // Hide payment slip section for online payments
        if (paymentSlipSection) {
        paymentSlipSection.style.display = 'none';
        }
        
        // Show online payment method selection
        if (onlinePaymentMethods) {
            onlinePaymentMethods.style.display = 'block';
        }
        
        // Ensure a payment code is selected (default to CC if none selected)
        var selectedPaymentCode = document.querySelector('input[name="payment_code"]:checked');
        if (!selectedPaymentCode) {
            var defaultPaymentCode = document.querySelector('input[name="payment_code"][value="CC"]');
            if (defaultPaymentCode) {
                defaultPaymentCode.checked = true;
                handlePaymentMethodFeeChange(defaultPaymentCode);
            }
        } else {
            handlePaymentMethodFeeChange(selectedPaymentCode);
        }
        
        // Clear the file input when hiding
        var paymentSlipInput = document.getElementById('paymentSlip');
        if (paymentSlipInput) {
            paymentSlipInput.value = '';
            hidePaymentSlipPreview();
        }
        
        // Re-enable recurring donation option for online payment methods
        var recurringRadio = document.querySelector('input[name="donation_type"][value="recurring"]');
        if (recurringRadio) {
            recurringRadio.disabled = false;
            recurringRadio.parentElement.style.opacity = '1';
        }
    }
}

// Handle payment method selection change (for fee calculation)
function handlePaymentMethodFeeChange(radioInput) {
    if (!radioInput || !radioInput.checked) {
        return;
    }
    
    var feeType = radioInput.getAttribute('data-fee-type') || '';
    var feeAmount = radioInput.getAttribute('data-fee-amount') || '';
    
    currentPaymentMethodFee.type = feeType || null;
    currentPaymentMethodFee.amount = feeAmount ? parseFloat(feeAmount) : null;
    
    // Update fee recovery checkbox visibility
    var feeRecoverySection = document.querySelector('.donate-now__fee-recovery-field');
    var feeRecoveryCheckbox = document.getElementById('feeRecoveryCheckbox');
    
    if (feeRecoverySection && feeRecoveryCheckbox) {
        if (currentPaymentMethodFee.type) {
            // Show fee recovery option if payment method has a fee
            feeRecoverySection.style.display = 'block';
            feeRecoveryCheckbox.disabled = false;
            
            // Update tooltip and label with actual fee info
            updateFeeLabel();
        } else {
            // Hide fee recovery option if no fee
            feeRecoverySection.style.display = 'none';
            feeRecoveryCheckbox.checked = false;
            feeRecoveryCheckbox.disabled = true;
            
            // Reset fee recovery display
            var feeRecoveryDetails = document.getElementById('feeRecoveryDetails');
            if (feeRecoveryDetails) {
                feeRecoveryDetails.style.display = 'none';
            }
        }
    }
    
    // Update fee display if fee recovery is already checked
    if (feeRecoveryCheckbox && feeRecoveryCheckbox.checked && currentPaymentMethodFee.type) {
        // Recalculate donation total with new payment method fee
        var donationAmount = document.getElementById('donationAmount').value;
        if (donationAmount && parseFloat(donationAmount) > 0) {
            var donationTotal = document.getElementById('donationTotal');
            if (donationTotal) {
                var amount = parseFloat(donationAmount);
                var processingFee = calculateProcessingFee(amount);
                var totalPayment = amount + processingFee;
                donationTotal.textContent = formatNumber(totalPayment);
            }
        }
        updateFeeRecoveryDisplay();
    } else {
        // Reset donation total if fee recovery is disabled
        var donationTotal = document.getElementById('donationTotal');
        var donationAmount = document.getElementById('donationAmount').value;
        if (donationTotal && donationAmount) {
            donationTotal.textContent = formatNumber(donationAmount);
        }
    }
}

// Keep handlePaymentMethodChange for backward compatibility
function handlePaymentMethodChange() {
    handlePaymentMethodTypeChange();
}

// Update payment method card visual state when selection changes
function updatePaymentMethodCard(radioInput) {
    // Remove selected class from all payment method cards
    var allCards = document.querySelectorAll('.payment-method-card');
    allCards.forEach(function(card) {
        card.classList.remove('selected');
    });
    
    // Add selected class to the parent card of the checked radio
    if (radioInput && radioInput.checked) {
        var parentCard = radioInput.closest('.payment-method-card');
        if (parentCard) {
            parentCard.classList.add('selected');
        }
    }
}

// Initialize payment method card states on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add onchange handlers to all payment_code radio inputs
    var paymentCodeInputs = document.querySelectorAll('input[name="payment_code"]');
    paymentCodeInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            updatePaymentMethodCard(this);
            handlePaymentMethodFeeChange(this);
        });
    });
    
    // Set initial selected state
    var checkedPaymentCode = document.querySelector('input[name="payment_code"]:checked');
    if (checkedPaymentCode) {
        updatePaymentMethodCard(checkedPaymentCode);
        handlePaymentMethodFeeChange(checkedPaymentCode);
    }
    
    // Initialize Bootstrap tabs if they exist
    if (typeof bootstrap !== 'undefined') {
        var tabElementList = [].slice.call(document.querySelectorAll('.payment-methods-tabs button[data-bs-toggle="tab"]'));
        tabElementList.forEach(function (tabEl) {
            tabEl.addEventListener('shown.bs.tab', function (event) {
                // Update payment method cards when tab changes
                var activeTab = document.querySelector('.payment-methods-tabs .nav-link.active');
                if (activeTab) {
                    var tabPaneId = activeTab.getAttribute('data-bs-target');
                    var tabPane = document.querySelector(tabPaneId);
                    if (tabPane) {
                        var firstRadio = tabPane.querySelector('input[type="radio"]');
                        if (firstRadio && !firstRadio.checked) {
                            firstRadio.checked = true;
                            updatePaymentMethodCard(firstRadio);
                        }
                    }
                }
            });
        });
    }
});

// Handle donation type change
// Handle donation type change
function handleDonationTypeChange() {
    var donationType = document.querySelector('input[name="donation_type"]:checked');
    var isRecurring = donationType && donationType.value === 'recurring';
    var recurringOptions = document.getElementById('recurringOptions');
    
    // Toggle Recurring Options visibility
    if (recurringOptions) {
        recurringOptions.style.display = isRecurring ? 'block' : 'none';
    }

    var offlineRadio = document.querySelector('input[name="payment_method"][value="offline"]');
    var creditRadio = document.querySelector('input[name="payment_method"][value="credit"]');
    
    if (isRecurring) {
        // --- RECURRING LOGIC ---
        
        // 1. Force "Online Payment" type
        if (creditRadio) {
            creditRadio.checked = true;
            if (typeof handlePaymentMethodTypeChange === 'function') {
                handlePaymentMethodTypeChange();
            }
        }
        
        // 2. Disable "Offline Donation"
        if (offlineRadio) {
            offlineRadio.disabled = true;
            if (offlineRadio.parentElement) offlineRadio.parentElement.style.opacity = '0.5';
        }

        // 3. Handle Online Payment Methods (Restrict to Cards)
        // Hide all tabs except "Cards"
        var allTabItems = document.querySelectorAll('.payment-methods-tabs .nav-item');
        var cardsTabBtn = document.getElementById('cards-tab');
        
        allTabItems.forEach(function(item) {
            var link = item.querySelector('.nav-link');
            if (link && link.id === 'cards-tab') {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
        
        // Switch to Cards tab
        if (cardsTabBtn) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Tab && bootstrap.Tab.getOrCreateInstance) {
                var tabInstance = bootstrap.Tab.getOrCreateInstance(cardsTabBtn);
                tabInstance.show();
            } else {
                cardsTabBtn.click();
            }
            
            // Select first card input
            var cardsPane = document.getElementById('cards-pane');
            if (cardsPane) {
                var firstCardInput = cardsPane.querySelector('input[type="radio"]');
                if (firstCardInput && !firstCardInput.checked) {
                    firstCardInput.checked = true;
                    if (typeof updatePaymentMethodCard === 'function') updatePaymentMethodCard(firstCardInput);
                    if (typeof handlePaymentMethodFeeChange === 'function') handlePaymentMethodFeeChange(firstCardInput);
                }
            }
        }

    } else {
        // --- ONE-TIME LOGIC ---
        
        // 1. Enable "Offline Donation"
        if (offlineRadio) {
            offlineRadio.disabled = false;
            if (offlineRadio.parentElement) offlineRadio.parentElement.style.opacity = '1';
        }
        
        // 2. Restore all tabs
        var allTabItems = document.querySelectorAll('.payment-methods-tabs .nav-item');
        allTabItems.forEach(function(item) {
            item.style.display = 'block';
        });
        
        // 3. Switch back to "Popular" tab if it exists
        var popularTabBtn = document.getElementById('popular-tab');
        if (popularTabBtn) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Tab && bootstrap.Tab.getOrCreateInstance) {
                var tabInstance = bootstrap.Tab.getOrCreateInstance(popularTabBtn);
                tabInstance.show();
            } else {
                 popularTabBtn.click();
            }
        }
    }
}

// Attach listeners for donation type
document.addEventListener('DOMContentLoaded', function() {
    var donationTypeInputs = document.querySelectorAll('input[name="donation_type"]');
    donationTypeInputs.forEach(function(input) {
        input.addEventListener('change', handleDonationTypeChange);
    });
    
    // Initial check
    setTimeout(handleDonationTypeChange, 100);
});

// Toggle End Date visibility based on Perpetual checkbox
function toggleEndDate(checkbox) {
    var endDateContainer = document.getElementById('recurringEndDateContainer');
    if (endDateContainer) {
        endDateContainer.style.display = checkbox.checked ? 'none' : 'block';
    }
}

// Handle payment slip file change
function handlePaymentSlipChange(input) {
    var file = input.files[0];
    var errorDiv = document.getElementById('paymentSlipError');
    var previewDiv = document.getElementById('paymentSlipPreview');
    var imagePreview = document.getElementById('paymentSlipImage');
    var fileNameDiv = document.getElementById('paymentSlipFileName');
    
    // Clear previous errors
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';
    
    if (!file) {
        hidePaymentSlipPreview();
        return;
    }
    
    // Validate file type
    var allowedTypes = [
        'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 
        'application/pdf',
        'application/msword',  // .doc
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',  // .docx
        'text/plain',  // .txt
        'application/rtf'  // .rtf
    ];
    if (!allowedTypes.includes(file.type)) {
        errorDiv.textContent = 'Please upload image files (JPEG, PNG, GIF), PDF files, or document files (DOC, DOCX, TXT, RTF).';
        errorDiv.style.display = 'block';
        input.value = '';
        hidePaymentSlipPreview();
        return;
    }
    
    // Validate file size (max 2MB)
    var maxSize = 2 * 1024 * 1024; // 2MB in bytes
    if (file.size > maxSize) {
        errorDiv.textContent = 'File size must be less than 2MB.';
        errorDiv.style.display = 'block';
        input.value = '';
        hidePaymentSlipPreview();
        return;
    }
    
    // Show preview for images
    if (file.type.startsWith('image/')) {
        var reader = new FileReader();
        reader.onload = function(e) {
            imagePreview.src = e.target.result;
            fileNameDiv.textContent = 'File: ' + file.name;
            previewDiv.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        // For documents (PDF, DOC, DOCX, TXT, RTF), show file icon and name
        imagePreview.style.display = 'none';
        fileNameDiv.innerHTML = '<strong>📄</strong> File: ' + file.name + '<br><small>Document uploaded successfully</small>';
        previewDiv.style.display = 'block';
    }
}

// Hide payment slip preview
function hidePaymentSlipPreview() {
    var previewDiv = document.getElementById('paymentSlipPreview');
    var imagePreview = document.getElementById('paymentSlipImage');
    var fileNameDiv = document.getElementById('paymentSlipFileName');
    
    if (previewDiv) previewDiv.style.display = 'none';
    if (imagePreview) imagePreview.src = '';
    if (fileNameDiv) fileNameDiv.textContent = '';
}

// Toggle between login and create account forms
function toggleAccountFlow(option) {
    console.log('toggleAccountFlow called with option:', option);
    
    var loginForm = document.getElementById('loginForm');
    var createAccountForm = document.getElementById('createAccountForm');
    
    console.log('loginForm found:', !!loginForm);
    console.log('createAccountForm found:', !!createAccountForm);
    
    if (option === 'login') {
        if (loginForm) loginForm.style.display = 'block';
        if (createAccountForm) createAccountForm.style.display = 'none';
        console.log('Showing login form');
    } else if (option === 'create') {
        if (loginForm) loginForm.style.display = 'none';
        if (createAccountForm) createAccountForm.style.display = 'block';
        console.log('Showing create account form');
    }
}

// Handle login functionality
function handleLogin() {
    var email = document.getElementById('loginEmail').value.trim();
    var password = document.getElementById('loginPassword').value.trim();
    var loginMessage = document.getElementById('loginMessage');
    
    // Basic validation
    if (!email || !password) {
        showGlobalError('Login Error', 'Please enter both email and password.');
        return;
    }
    
    if (!isValidEmail(email)) {
        showGlobalError('Login Error', 'Please enter a valid email address.');
        return;
    }
    
    // Show loading state
    var loginBtn = document.getElementById('loginBtn');
    var originalText = loginBtn.innerHTML;
    loginBtn.innerHTML = 'Logging In...';
    loginBtn.disabled = true;
    
    // Get CSRF token
    var csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        showGlobalError('Login Error', 'CSRF token not found. Please refresh the page and try again.');
        loginBtn.innerHTML = originalText;
        loginBtn.disabled = false;
        return;
    }
    
    // Create login data
    var loginData = new FormData();
    loginData.append('login_email', email);
    loginData.append('login_password', password);
    loginData.append('_token', csrfToken.getAttribute('content'));
    
    // Send login request
    fetch('{{ route("donation.login") }}', {
        method: 'POST',
        body: loginData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (response.status === 419) {
            // CSRF token mismatch - refresh token and retry
            return refreshCsrfToken().then(() => {
                throw new Error('CSRF token expired. Please try again.');
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Store user data in hidden fields for form submission (with null checks)
            var finalFirstName = document.getElementById('finalFirstName');
            var finalLastName = document.getElementById('finalLastName');
            var finalEmail = document.getElementById('finalEmail');
            var finalPhone = document.getElementById('finalPhone');
            var finalMessage = document.getElementById('finalMessage');
            
            if (finalFirstName) finalFirstName.value = data.user.first_name || '';
            if (finalLastName) finalLastName.value = data.user.last_name || '';
            if (finalEmail) finalEmail.value = data.user.email || '';
            if (finalPhone) finalPhone.value = data.user.phone || '';
            if (finalMessage) finalMessage.value = '';
            
            // Replace Account Options section with account details and action buttons
            var accountOptions = document.querySelector('.donate-now__account-options');
            if (accountOptions) {
                accountOptions.innerHTML = `
                    <h3 class="comment-form__title" style="margin-bottom: 20px;">Account Actions</h3>
                    
                    <!-- Account Details -->
                    <div class="account-details" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc3545;">
                        <h4 style="margin: 0 0 10px 0; color: #dc3545;">Logged in as:</h4>
                        <div style="margin-bottom: 8px;">
                            <strong>Name:</strong> <span id="displayUserName">${data.user.name || data.user.first_name || 'N/A'}</span>
                        </div>
                        <div style="margin-bottom: 8px;">
                            <strong>Email:</strong> <span id="displayUserEmail">${data.user.email || 'N/A'}</span>
                        </div>
                        <div style="margin-bottom: 0;">
                            <strong>Phone:</strong> <span id="displayUserPhone">${data.user.phone || 'Not provided'}</span>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="comment-form__btn-box">
                                <button type="button" id="logoutBtn" class="thm-btn comment-form__btn" onclick="handleLogout()" style="background: #dc3545; border-color: #dc3545;">
                                    Logout <span class="icon-diagonal-arrow1"></span>
                                </button>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="comment-form__btn-box">
                                <button type="button" id="proceedBtn" class="thm-btn comment-form__btn" onclick="proceedToPayment()">
                                    Proceed to Payment <span class="icon-diagonal-arrow1"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            // Hide login form after successful login
            var loginForm = document.getElementById('loginForm');
            if (loginForm) {
                loginForm.style.display = 'none';
            }
            
            // Update CSRF token after successful login
            if (data.csrf_token) {
                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                if (csrfMeta) {
                    csrfMeta.setAttribute('content', data.csrf_token);
                }
            } else {
                // Fallback: refresh CSRF token if not provided in response
                refreshCsrfToken();
            }
            
            // Show success message
            showGlobalSuccess('Login Successful', 'You have been logged in successfully. You can now proceed with your donation.');
            
        } else {
            // Show error message
            showGlobalError('Login Failed', data.message || 'Login failed. Please check your credentials and try again.');
        }
    })
    .catch(error => {
        console.error('Login error:', error);
        
        // Handle different types of errors
        var errorMessage = 'An error occurred during login. Please try again.';
        if (error.message.includes('Failed to fetch')) {
            errorMessage = 'Network error. Please check your connection and try again.';
        } else if (error.message.includes('CSRF')) {
            errorMessage = 'Security token expired. Please refresh the page and try again.';
        } else if (error.message) {
            errorMessage += ' Error: ' + error.message;
        }
        
        showGlobalError('Login Error', errorMessage);
    })
    .finally(() => {
        // Restore button state
        loginBtn.innerHTML = originalText;
        loginBtn.disabled = false;
    });
}

// Handle logout functionality
function handleLogout() {
    // Show loading state
    var logoutBtn = document.getElementById('logoutBtn');
    var originalText = logoutBtn.innerHTML;
    logoutBtn.innerHTML = 'Logging Out...';
    logoutBtn.disabled = true;
    
    // Get CSRF token
    var csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        showGlobalError('Logout Error', 'CSRF token not found. Please refresh the page and try again.');
        logoutBtn.innerHTML = originalText;
        logoutBtn.disabled = false;
        return;
    }
    
    // Send logout request to server
    fetch('{{ route("donation.logout") }}', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content')
        }
    })
    .then(response => {
        console.log('Logout response status:', response.status);
        if (response.status === 419) {
            // CSRF token mismatch - refresh token and retry
            return refreshCsrfToken().then(() => {
                throw new Error('CSRF token expired. Please try again.');
            });
        }
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Clear user data from hidden fields (with null checks)
            var finalFirstName = document.getElementById('finalFirstName');
            var finalLastName = document.getElementById('finalLastName');
            var finalEmail = document.getElementById('finalEmail');
            var finalPhone = document.getElementById('finalPhone');
            var finalMessage = document.getElementById('finalMessage');
            
            if (finalFirstName) finalFirstName.value = '';
            if (finalLastName) finalLastName.value = '';
            if (finalEmail) finalEmail.value = '';
            if (finalPhone) finalPhone.value = '';
            if (finalMessage) finalMessage.value = '';
            
            // Reset Account Options section to original state
            var accountOptions = document.querySelector('.donate-now__account-options');
            if (accountOptions) {
                accountOptions.innerHTML = `
                    <h3 class="comment-form__title" style="margin-bottom: 20px;">Account Options</h3>
                    <div class="donate-now__quote-radio">
                        <label class="custom-radio" style="cursor: pointer;">
                            <input type="radio" name="accountOption" value="login" checked onchange="toggleAccountFlow(this.value)">
                            <span class="radio-dot"></span>
                            <span class="radio-text">Log In</span>
                        </label>
                        <label class="custom-radio" style="cursor: pointer;">
                            <input type="radio" name="accountOption" value="create" onchange="toggleAccountFlow(this.value)">
                            <span class="radio-dot"></span>
                            <span class="radio-text">Create Account</span>
                        </label>
                    </div>
                `;
            }
            
            // Show login form
            var loginForm = document.getElementById('loginForm');
            if (loginForm) {
                loginForm.style.display = 'block';
            }
            
            // Hide create account form
            var createAccountForm = document.getElementById('createAccountForm');
            if (createAccountForm) {
                createAccountForm.style.display = 'none';
            }
            
            // Clear login message
            var loginMessage = document.getElementById('loginMessage');
            if (loginMessage) {
                loginMessage.innerHTML = '';
            }
            
            // Clear form fields (with null checks)
            var loginEmail = document.getElementById('loginEmail');
            var loginPassword = document.getElementById('loginPassword');
            if (loginEmail) loginEmail.value = '';
            if (loginPassword) loginPassword.value = '';
            
            // Update CSRF token after successful logout
            if (data.csrf_token) {
                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                if (csrfMeta) {
                    csrfMeta.setAttribute('content', data.csrf_token);
                }
            } else {
                // Fallback: refresh CSRF token if not provided in response
                refreshCsrfToken();
            }
            
            // Show success message
            showGlobalSuccess('Logout Successful', 'You have been logged out successfully.');
            
            // Refresh the page after a short delay to show the success message
            setTimeout(() => {
                window.location.reload();
            }, 2000);
            
        } else {
            showGlobalError('Logout Error', data.message || 'An error occurred during logout. Please try again.');
        }
    })
    .catch(error => {
        console.error('Logout error:', error);
        console.error('Error details:', {
            message: error.message,
            stack: error.stack
        });
        
        // Handle different types of errors
        var errorMessage = 'Unable to logout at this time. Please try again.';
        if (error.message.includes('Failed to fetch')) {
            errorMessage = 'Network error. Please check your connection and try again.';
        } else if (error.message.includes('CSRF')) {
            errorMessage = 'Security token expired. Please refresh the page and try again.';
        } else if (error.message) {
            errorMessage += ' Error: ' + error.message;
        }
        
        showGlobalError('Logout Error', errorMessage);
    })
    .finally(() => {
        // Restore button state
        logoutBtn.innerHTML = originalText;
        logoutBtn.disabled = false;
    });
}

// Fee Recovery Functions
function handleFeeRecoveryChange() {
    var checkbox = document.getElementById('feeRecoveryCheckbox');
    var detailsDiv = document.getElementById('feeRecoveryDetails');
    var donationAmount = document.getElementById('donationAmount').value;
    var feeRecoveryEnabled = document.getElementById('feeRecoveryEnabled');
    var donationTotal = document.getElementById('donationTotal');
    
    if (!donationAmount || parseFloat(donationAmount) <= 0) {
        // No donation amount entered yet
        if (detailsDiv) detailsDiv.style.display = 'none';
        if (feeRecoveryEnabled) feeRecoveryEnabled.value = '0';
        return;
    }
    
    if (checkbox.checked && currentPaymentMethodFee.type) {
        // Fee recovery enabled - show details and update total
        if (detailsDiv) detailsDiv.style.display = 'block';
        updateFeeLabel();
        if (feeRecoveryEnabled) feeRecoveryEnabled.value = '1';
        
        // Calculate and update donation total with fee
        var amount = parseFloat(donationAmount);
        var processingFee = calculateProcessingFee(amount);
        var totalPayment = amount + processingFee;
        
        if (donationTotal) {
            donationTotal.textContent = formatNumber(totalPayment);
        }
        
        // Update fee recovery display
        updateFeeRecoveryDisplay();
    } else {
        // Fee recovery disabled - hide details and reset total
        if (detailsDiv) detailsDiv.style.display = 'none';
        if (feeRecoveryEnabled) feeRecoveryEnabled.value = '0';
        
        // Reset donation total to original amount (without fee)
        if (donationTotal) {
            donationTotal.textContent = formatNumber(donationAmount);
        }
        
        // Clear fee fields
        var processingFeeField = document.getElementById('processingFee');
        var totalPaymentField = document.getElementById('totalPayment');
        if (processingFeeField) processingFeeField.value = '';
        if (totalPaymentField) totalPaymentField.value = '';
    }
}

// Store current payment method fee info
var currentPaymentMethodFee = {
    type: null,
    amount: null
};


// Update fee label based on current payment method
function updateFeeLabel() {
    var feeLabel = document.getElementById('processingFeeLabel');
    var tooltip = document.getElementById('feeRecoveryTooltip');
    var currencySymbol = '{{ \App\Helpers\CurrencyHelper::symbol() }}';
    
    if (!currentPaymentMethodFee.type) {
        if (tooltip) {
            tooltip.setAttribute('data-tooltip', 'Cover the transaction processing fee so 100% of your donation goes to the cause.');
        }
        return;
    }
    
    var feeDescription = '';
    if (currentPaymentMethodFee.type === 'percentage') {
        feeDescription = currentPaymentMethodFee.amount + '%';
    } else if (currentPaymentMethodFee.type === 'fixed') {
        feeDescription = currencySymbol + ' ' + currentPaymentMethodFee.amount.toFixed(2);
    }
    
    // Update fee label
    if (feeLabel) {
        var feeText = 'Processing Fee: ' + feeDescription;
        feeLabel.textContent = feeText;
    }
    
    // Update tooltip with dynamic fee information
    if (tooltip) {
        var tooltipText = 'Cover the transaction processing fee so 100% of your donation goes to the cause.';
        tooltip.setAttribute('data-tooltip', tooltipText);
        tooltip.setAttribute('title', tooltipText); // Also set title attribute for better browser support
    }
}

// Calculate fee based on payment method
function calculateProcessingFee(donationAmount) {
    if (!currentPaymentMethodFee.type || !currentPaymentMethodFee.amount || donationAmount <= 0) {
        return 0;
    }
    
    var amount = parseFloat(donationAmount);
    var fee = 0;
    
    if (currentPaymentMethodFee.type === 'percentage') {
        fee = (amount * currentPaymentMethodFee.amount) / 100;
    } else if (currentPaymentMethodFee.type === 'fixed') {
        fee = currentPaymentMethodFee.amount;
    }
    
    return parseFloat(fee.toFixed(4));
}

function updateFeeRecoveryDisplay() {
    var donationAmount = document.getElementById('donationAmount').value;
    var donationTotal = document.getElementById('donationTotal');
    
    if (!donationAmount || parseFloat(donationAmount) <= 0) {
        return;
    }
    
    if (!currentPaymentMethodFee.type) {
        // No fee for this payment method
        if (donationTotal) {
            donationTotal.textContent = formatNumber(donationAmount);
        }
        return;
    }
    
    var amount = parseFloat(donationAmount);
    
    // Calculate processing fee based on payment method
    var processingFee = calculateProcessingFee(amount);
    var totalPayment = amount + processingFee;
    
    // Update display elements
    var donationAmountDisplay = document.getElementById('donationAmountDisplay');
    var processingFeeDisplay = document.getElementById('processingFeeDisplay');
    var totalPaymentDisplay = document.getElementById('totalPaymentDisplay');
    
    if (donationAmountDisplay) {
        donationAmountDisplay.textContent = '{{ \App\Helpers\CurrencyHelper::symbol() }} ' + formatNumber(amount);
    }
    
    if (processingFeeDisplay) {
        processingFeeDisplay.textContent = '{{ \App\Helpers\CurrencyHelper::symbol() }} ' + formatNumber(processingFee);
    }
    
    if (totalPaymentDisplay) {
        totalPaymentDisplay.textContent = '{{ \App\Helpers\CurrencyHelper::symbol() }} ' + formatNumber(totalPayment);
    }
    
    // Update the main donation total display if fee recovery is enabled
    var feeRecoveryCheckbox = document.getElementById('feeRecoveryCheckbox');
    var processingFeeField = document.getElementById('processingFee');
    var totalPaymentField = document.getElementById('totalPayment');
    
    // Always update the donation total if fee recovery checkbox is checked
    if (feeRecoveryCheckbox && feeRecoveryCheckbox.checked) {
        if (donationTotal) {
            donationTotal.textContent = formatNumber(totalPayment);
        }
        if (processingFeeField) {
            processingFeeField.value = processingFee.toFixed(2);
        }
        if (totalPaymentField) {
            totalPaymentField.value = totalPayment.toFixed(2);
        }
    } else if (donationTotal) {
        // If fee recovery is not checked, ensure donation total shows original amount
        donationTotal.textContent = formatNumber(amount);
    }
}

// Handle proceed to payment functionality
function proceedToPayment() {
    // Clear any existing error messages
    hideGlobalError();
    hideGlobalSuccess();
    
    // Validate donation amount
    var amount = document.getElementById('donationAmount').value;
    var feeRecoveryCheckbox = document.getElementById('feeRecoveryCheckbox');
    var finalAmount = amount;
    
    if (!amount || amount <= 0) {
        showGlobalError('Validation Error', 'Please select a donation amount before proceeding to payment.');
        return;
    }
    
    // Validate amount format (must be numeric and positive)
    if (isNaN(amount) || parseFloat(amount) <= 0) {
        showGlobalError('Validation Error', 'Please enter a valid donation amount.');
        return;
    }
    
    // Validate minimum amount
    if (parseFloat(amount) < 1) {
        showGlobalError('Validation Error', 'Minimum donation amount is {{ \App\Helpers\CurrencyHelper::symbol() }} 1.');
        return;
    }
    
    // Validate maximum amount
    if (parseFloat(amount) > 999999.99) {
        showGlobalError('Validation Error', 'Maximum donation amount is {{ \App\Helpers\CurrencyHelper::symbol() }} 999,999.99.');
        return;
    }
    
    // Calculate final amount (total payment) including fee recovery if enabled
    // Note: We keep donationAmount as base amount, backend will calculate fee and total_amount
    var totalPaymentAmount = parseFloat(amount);
    if (feeRecoveryCheckbox && feeRecoveryCheckbox.checked && currentPaymentMethodFee.type) {
        var processingFee = calculateProcessingFee(parseFloat(amount));
        totalPaymentAmount = parseFloat(amount) + processingFee;
        
        // Validate that total payment doesn't exceed maximum
        if (totalPaymentAmount > 999999.99) {
            showGlobalError('Validation Error', 'Total payment amount (including processing fee) cannot exceed {{ \App\Helpers\CurrencyHelper::symbol() }} 999,999.99.');
            return;
        }
    }
    
    // Keep finalAmount for display/logging purposes
    finalAmount = totalPaymentAmount;
    
    // Validate donation type
    var donationType = document.querySelector('input[name="donation_type"]:checked');
    if (!donationType) {
        showGlobalError('Validation Error', 'Please select a donation type before proceeding to payment.');
        return;
    }
    
    // Validate donation type value
    var validDonationTypes = ['one_time', 'recurring'];
    if (!validDonationTypes.includes(donationType.value)) {
        showGlobalError('Validation Error', 'Please select a valid donation type.');
        return;
    }
    
    // Validate payment method
    var paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    if (!paymentMethod) {
        showGlobalError('Validation Error', 'Please select a payment method before proceeding to payment.');
        return;
    }
    
    // Validate payment method value
    var validPaymentMethods = ['credit', 'offline'];
    if (!validPaymentMethods.includes(paymentMethod.value)) {
        showGlobalError('Validation Error', 'Please select a valid payment method.');
        return;
    }
    
    // Validate payment_code is selected for online payments
    if (paymentMethod.value === 'credit') {
        var paymentCode = document.querySelector('input[name="payment_code"]:checked');
        if (!paymentCode) {
            showGlobalError('Validation Error', 'Please select a specific payment method for online payment.');
            return;
        }
    }
    
    // Validate recurring donations can only use online payment
    if (donationType.value === 'recurring') {
        if (paymentMethod.value !== 'credit') {
             showGlobalError('Validation Error', 'Recurring donations can only be processed through online payment (KiplePay).');
             return;
        }

        // Validate Frequency is selected
        var recurringFrequency = document.getElementById('recurringFrequency');
        if (!recurringFrequency || !recurringFrequency.value) {
            showGlobalError('Validation Error', 'Please select a frequency for your recurring donation.');
            return;
        }
    }
    
    // Validate payment slip for offline payments
    if (paymentMethod.value === 'offline') {
        var paymentSlipInput = document.getElementById('paymentSlip');
        if (!paymentSlipInput || !paymentSlipInput.files || paymentSlipInput.files.length === 0) {
            showGlobalError('Validation Error', 'Please upload a payment slip for offline donations.');
            return;
        }
        
        var file = paymentSlipInput.files[0];
        var allowedTypes = [
            'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 
            'application/pdf',
            'application/msword',  // .doc
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',  // .docx
            'text/plain',  // .txt
            'application/rtf'  // .rtf
        ];
        if (!allowedTypes.includes(file.type)) {
            showGlobalError('Validation Error', 'Please upload image files (JPEG, PNG, GIF), PDF files, or document files (DOC, DOCX, TXT, RTF).');
            return;
        }
        
        var maxSize = 2 * 1024 * 1024; // 2MB in bytes
        if (file.size > maxSize) {
            showGlobalError('Validation Error', 'Payment slip file size must be less than 2MB.');
            return;
        }
    }
    
    // Validate user information
    var accountOptions = document.querySelector('.donate-now__account-options');
    var accountActions = document.querySelector('.account-details');
    
    // If user is already logged in (account actions section exists), validate logged-in user data
    if (accountActions) {
        // User is logged in, validate the hidden form fields
        var firstName = document.getElementById('finalFirstName').value.trim();
        var email = document.getElementById('finalEmail').value.trim();
        
        if (!firstName) {
            showGlobalError('Validation Error', 'User name is required. Please refresh the page and try again.');
            return;
        }
        
        if (!email || !isValidEmail(email)) {
            showGlobalError('Validation Error', 'Valid email address is required. Please refresh the page and try again.');
            return;
        }
        
        console.log('User is already logged in, proceeding with payment');
    } else if (accountOptions) {
        // User is not logged in, check if they have filled account information
        var accountOption = document.querySelector('input[name="accountOption"]:checked');
        if (!accountOption) {
            showGlobalError('Account Required', 'Please select an account option (Log In or Create Account) before proceeding to payment.');
            return;
        }
        
        if (accountOption.value === 'login') {
            // Validate login form
            var loginEmail = document.getElementById('loginEmail').value.trim();
            var loginPassword = document.getElementById('loginPassword').value.trim();
            
            if (!loginEmail) {
                showGlobalError('Login Required', 'Please enter your email address.');
                return;
            }
            
            if (!isValidEmail(loginEmail)) {
                showGlobalError('Login Required', 'Please enter a valid email address.');
                return;
            }
            
            if (!loginPassword) {
                showGlobalError('Login Required', 'Please enter your password.');
                return;
            }
            
            if (loginPassword.length < 8) {
                showGlobalError('Login Required', 'Password must be at least 8 characters long.');
                return;
            }
            
            // For login, we need to authenticate first before proceeding
            // The login will populate the hidden fields after successful authentication
            showGlobalError('Login Required', 'Please log in first by clicking the "Log In" button before proceeding to payment.');
            return;
            
        } else if (accountOption.value === 'create') {
            // Validate create account form
            var firstName = document.getElementById('createFirstName').value.trim();
            var lastName = document.getElementById('createLastName').value.trim();
            var email = document.getElementById('createEmail').value.trim();
            var phone = document.getElementById('createPhone').value.trim();
            var message = document.querySelector('textarea[name="create_message"]') ? document.querySelector('textarea[name="create_message"]').value.trim() : '';
            
            if (!firstName) {
                showGlobalError('Registration Required', 'First name is required.');
                return;
            }
            
            if (firstName.length < 2) {
                showGlobalError('Registration Required', 'First name must be at least 2 characters long.');
                return;
            }
            
            if (firstName.length > 255) {
                showGlobalError('Registration Required', 'First name cannot exceed 255 characters.');
                return;
            }
            
            // Validate first name contains only letters, spaces, hyphens, apostrophes, and periods
            var namePattern = /^[a-zA-Z\s\-'\.]+$/;
            if (!namePattern.test(firstName)) {
                showGlobalError('Registration Required', 'First name can only contain letters, spaces, hyphens, apostrophes, and periods.');
                return;
            }
            
            if (lastName && lastName.length > 255) {
                showGlobalError('Registration Required', 'Last name cannot exceed 255 characters.');
                return;
            }
            
            if (lastName && !namePattern.test(lastName)) {
                showGlobalError('Registration Required', 'Last name can only contain letters, spaces, hyphens, apostrophes, and periods.');
                return;
            }
            
            if (!email) {
                showGlobalError('Registration Required', 'Email address is required.');
                return;
            }
            
            if (!isValidEmail(email)) {
                showGlobalError('Registration Required', 'Please enter a valid email address.');
                return;
            }
            
            if (email.length > 255) {
                showGlobalError('Registration Required', 'Email address cannot exceed 255 characters.');
                return;
            }
            
            if (phone && phone.length > 20) {
                showGlobalError('Registration Required', 'Phone number cannot exceed 20 characters.');
                return;
            }
            
            if (phone) {
                var phonePattern = /^[\+]?[0-9\s\-\(\)]+$/;
                if (!phonePattern.test(phone)) {
                    showGlobalError('Registration Required', 'Please enter a valid phone number.');
                    return;
                }
            }
            
            // Populate hidden form fields with create account form data
            var finalFirstName = document.getElementById('finalFirstName');
            var finalLastName = document.getElementById('finalLastName');
            var finalEmail = document.getElementById('finalEmail');
            var finalPhone = document.getElementById('finalPhone');
            var finalMessage = document.getElementById('finalMessage');
            
            if (finalFirstName) finalFirstName.value = firstName;
            if (finalLastName) finalLastName.value = lastName;
            if (finalEmail) finalEmail.value = email;
            if (finalPhone) finalPhone.value = phone;
            if (finalMessage) finalMessage.value = message;
            
            console.log('Populated hidden form fields for create account:', {
                firstName: firstName,
                lastName: lastName,
                email: email,
                phone: phone,
                message: message
            });
        }
    } else {
        // No account options or actions found - this shouldn't happen
        showGlobalError('System Error', 'Unable to determine user account status. Please refresh the page and try again.');
        return;
    }
    
    // Show loading message
    showGlobalSuccess('Processing Payment', 'Preparing your donation and redirecting to payment gateway...');
    
    // Disable submit buttons to prevent double click
    var proceedBtn = document.getElementById('proceedBtn');
    var createAccountBtn = document.getElementById('createAccountBtn');
    var originalProceedText = proceedBtn ? proceedBtn.innerHTML : '';
    var originalCreateText = createAccountBtn ? createAccountBtn.innerHTML : '';
    
    if (proceedBtn) {
        proceedBtn.disabled = true;
        proceedBtn.innerHTML = 'Processing...';
    }
    if (createAccountBtn) {
        createAccountBtn.disabled = true;
        createAccountBtn.innerHTML = 'Processing...';
    }

    // Get the form and payment method
    var form = document.getElementById('donationForm');
    var paymentMethodInput = document.querySelector('input[name="payment_method"]:checked');
    if (!paymentMethodInput) {
        // This should already be caught by validation above, but just in case
        if (proceedBtn) {
            proceedBtn.disabled = false;
            proceedBtn.innerHTML = originalProceedText;
        }
        if (createAccountBtn) {
            createAccountBtn.disabled = false;
            createAccountBtn.innerHTML = originalCreateText;
        }
        return;
    }
    var paymentMethod = paymentMethodInput.value;
    
    // IMPORTANT: Keep donationAmount as base amount (without fees)
    // The backend will calculate fees and total_amount based on fee_recovery checkbox
    // Do NOT update donationAmountField to include fees - backend handles that!
    var donationAmountField = document.getElementById('donationAmount');
    if (donationAmountField) {
        // Ensure it contains the base amount (already set, don't change it)
        console.log('Submitting donation with base amount:', donationAmountField.value);
        console.log('Fee recovery enabled:', feeRecoveryCheckbox && feeRecoveryCheckbox.checked);
        console.log('Total payment amount (for display):', finalAmount);
    }
    
    // For credit payments, submit form normally to allow server redirect
    if (paymentMethod === 'credit') {
        // Submit form normally for credit payments (allows server redirect to payment gateway)
        form.submit();
    } else {
        // For offline payments, use AJAX to handle JSON responses
        var formData = new FormData(form);
        
        // Show processing message
        showGlobalSuccess('Processing Payment', 'Submitting your donation...');
        
        // Submit via AJAX to handle errors
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (response.ok) {
                return response.json();
            } else if (response.status === 422) {
                // Handle validation errors
                return response.json().then(data => {
                    throw new ValidationError(data);
                });
            } else {
                throw new Error('Network response was not ok');
            }
        })
        .then(data => {
            if (data.success) {
                // Check if backend requested a redirect
                if (data.redirect_url) {
                    showGlobalSuccess('Redirecting...', 'Connecting to payment gateway...');
                    window.location.href = data.redirect_url;
                    return;
                }

                // Check if backend provided a form to submit
                if (data.redirect_html) {
                    showGlobalSuccess('Redirecting...', 'Connecting to secure payment gateway...');
                    var div = document.createElement('div');
                    div.style.display = 'none';
                    div.innerHTML = data.redirect_html;
                    document.body.appendChild(div);
                    
                    // Trigger the form submission
                    var redirectForm = div.querySelector('form');
                    if (redirectForm) {
                        redirectForm.submit();
                        return;
                    }
                }

                showGlobalSuccess('Donation Successful', data.message || 'Your donation has been processed successfully.');
                
                // If it's a duplicate, we don't need to reload immediately, let them read the message
                var delay = data.is_duplicate ? 5000 : 3000;
                
                setTimeout(() => {
                    window.location.reload();
                }, delay);
            } else {
                showGlobalError('Payment Error', data.message || 'An error occurred while processing your payment. Please try again.');
                // Restore buttons on business logic error
                if (proceedBtn) { proceedBtn.disabled = false; proceedBtn.innerHTML = originalProceedText; }
                if (createAccountBtn) { createAccountBtn.disabled = false; createAccountBtn.innerHTML = originalCreateText; }
            }
        })
        .catch(error => {
            console.error('Payment error:', error);
            
            // Restore buttons on technical error
            if (proceedBtn) { proceedBtn.disabled = false; proceedBtn.innerHTML = originalProceedText; }
            if (createAccountBtn) { createAccountBtn.disabled = false; createAccountBtn.innerHTML = originalCreateText; }

            if (error instanceof ValidationError) {
                // Handle validation errors from backend
                var errorMessage = error.data.message || 'Please correct the following errors:';
                var errorDetails = '';
                
                if (error.data.errors) {
                    var errorList = [];
                    for (var field in error.data.errors) {
                        if (error.data.errors[field] && error.data.errors[field].length > 0) {
                            errorList.push(error.data.errors[field][0]);
                        }
                    }
                    if (errorList.length > 0) {
                        errorDetails = '<ul style="margin: 10px 0; padding-left: 20px;">';
                        errorList.forEach(function(err) {
                            errorDetails += '<li>' + err + '</li>';
                        });
                        errorDetails += '</ul>';
                    }
                }
                
                showGlobalError('Validation Error', errorMessage, errorDetails);
            } else {
                showGlobalError('Payment Error', 'Unable to process your payment at this time. Please check your connection and try again.');
            }
        });
    }
}

// Share functionality
function shareOnFacebook() {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent('{{ $campaign ? addslashes($campaign->name) : "Donate Now - Foundation" }}');
    const facebookUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}&quote=${title}`;
    window.open(facebookUrl, 'facebook-share', 'width=600,height=400');
}

function shareOnTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('{{ $campaign ? "Check out this campaign: " . addslashes($campaign->name) : "Support our cause by making a donation" }}');
    const twitterUrl = `https://twitter.com/intent/tweet?url=${url}&text=${text}`;
    window.open(twitterUrl, 'twitter-share', 'width=600,height=400');
}

function shareOnWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('{{ $campaign ? "Check out this campaign: " . addslashes($campaign->name) . " - " . addslashes($campaign->short_description ?? $campaign->description) : "Support our cause by making a donation" }}');
    const whatsappUrl = `https://wa.me/?text=${text}%20${url}`;
    window.open(whatsappUrl, 'whatsapp-share');
}

function copyCampaignLink() {
    event.preventDefault();
    const url = window.location.href;
    
    if (navigator.clipboard && window.isSecureContext) {
        // Use modern clipboard API
        navigator.clipboard.writeText(url).then(function() {
            showGlobalSuccess('Link Copied', 'Campaign link has been copied to your clipboard!');
        }).catch(function(err) {
            console.error('Could not copy text: ', err);
            fallbackCopyTextToClipboard(url);
        });
    } else {
        // Fallback for older browsers
        fallbackCopyTextToClipboard(url);
    }
}

function fallbackCopyTextToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    
    // Avoid scrolling to bottom
    textArea.style.top = "0";
    textArea.style.left = "0";
    textArea.style.position = "fixed";
    
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        const successful = document.execCommand('copy');
        if (successful) {
            showGlobalSuccess('Link Copied', 'Campaign link has been copied to your clipboard!');
        } else {
            showGlobalError('Copy Failed', 'Unable to copy link. Please try selecting and copying manually.');
        }
    } catch (err) {
        console.error('Fallback: Oops, unable to copy', err);
        showGlobalError('Copy Failed', 'Unable to copy link. Please try selecting and copying manually.');
    }
    
    document.body.removeChild(textArea);
}
</script>
@endpush
