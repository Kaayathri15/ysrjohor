@extends('layouts.app')

@section('title', 'Donor Profile Created')

@section('content')
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})"></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1200ms">Welcome to our donor community</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1200ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Profile Created</li>
            </ul>
        </div>
    </div>
</section>

<section class="donor-success">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="success-card wow fadeInUp" data-wow-duration="1200ms">
                    <div class="success-confetti" aria-hidden="true"></div>
                    <div class="success-icon">
                        <span class="icon-check"></span>
                    </div>
                    <h3 class="success-title">Your donor profile is ready!</h3>
                    <p class="success-subtitle">Thank you for joining as a donor. Your account is active and you’re now signed in.</p>

                    @if (session('success'))
                        <div class="alert alert-success mb-3">{{ session('success') }}</div>
                    @endif

                    <div class="success-actions">
                        <a href="{{ route('donate-now') }}" class="thm-btn">
                            <i class="icon-heart"></i> Make Your First Donation
                        </a>
                        <a href="{{ route('home') }}" class="thm-btn thm-btn--alt">
                            <span class="icon-diagonal-arrow1"></span> Go to Homepage
                        </a>
                    </div>

                    <div class="success-details">
                        <div class="detail">
                            <span class="detail-label">What’s next?</span>
                            <span class="detail-value">Choose an amount and payment method on the Donate Now page.</span>
                        </div>
                        <div class="detail">
                            <span class="detail-label">Need a Payment Advice?</span>
                            <span class="detail-value">We’ll email payment advice automatically after each successful donation.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.donor-success { padding: 60px 0 90px; }
.success-card {
    position: relative;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
    padding: 40px 28px;
    overflow: hidden;
    text-align: center;
}
.success-confetti::before, .success-confetti::after {
    content: "";
    position: absolute;
    inset: -20px;
    background: radial-gradient(circle at 20% 20%, rgba(206,17,38,0.08) 0 25%, transparent 26%),
                radial-gradient(circle at 80% 30%, rgba(12,185,103,0.10) 0 22%, transparent 23%),
                radial-gradient(circle at 40% 80%, rgba(255,193,7,0.12) 0 18%, transparent 19%);
    pointer-events: none;
}
.success-icon {
    width: 84px; height: 84px; margin: 0 auto 16px; border-radius: 50%;
    background: #e9f8f1; display: grid; place-items: center; border: 2px solid #d1f2e3;
}
.success-icon .icon-check { color: #0cb967; font-size: 38px; line-height: 1; }
.success-title { font-size: 26px; font-weight: 700; margin: 10px 0 8px; }
.success-subtitle { color: #495057; margin-bottom: 22px; }
.success-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-bottom: 18px; }
.thm-btn--alt { background: #ffffff; color: #CE1126; border: 1px solid #f0d1d5; }
.thm-btn--alt:hover { background: #fff5f6; }
.success-details { display: grid; gap: 10px; margin-top: 8px; }
.detail { display: grid; gap: 4px; justify-items: center; }
.detail-label { font-weight: 600; color: #111827; }
.detail-value { color: #495057; }

@media (max-width: 575px) {
    .success-card { padding: 28px 18px; }
    .success-title { font-size: 22px; }
}
</style>
@endpush


