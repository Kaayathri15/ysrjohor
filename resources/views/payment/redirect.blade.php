@extends('layouts.app')

@section('title', 'Redirecting to Payment Gateway')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    
                    <h4 class="mb-3">Redirecting to Payment Gateway</h4>
                    <p class="text-muted mb-4">
                        Please wait while we redirect you to KiplePay secure payment gateway...
                    </p>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-shield-alt me-2"></i>
                        <strong>Secure Payment:</strong> Your payment information is encrypted and secure.
                    </div>
                    
                    <p class="small text-muted">
                        If you are not redirected automatically, please click the button below.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for automatic submission -->
<form id="paymentForm" method="POST" action="{{ $gatewayUrl }}" style="display: none;">
    @foreach($paymentData as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit the form after a short delay
    setTimeout(function() {
        document.getElementById('paymentForm').submit();
    }, 2000);
    
    // Also provide a manual submit button as fallback
    const cardBody = document.querySelector('.card-body');
    const manualButton = document.createElement('button');
    manualButton.type = 'button';
    manualButton.className = 'btn btn-primary mt-3';
    manualButton.innerHTML = '<i class="fas fa-credit-card me-2"></i>Continue to Payment';
    manualButton.onclick = function() {
        document.getElementById('paymentForm').submit();
    };
    
    setTimeout(function() {
        cardBody.appendChild(manualButton);
    }, 3000);
});
</script>
@endpush
