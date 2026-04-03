@extends('layouts.app')

@section('title', 'Create Donor Profile - Foundations Digital Platform')
@section('description', 'Create your donor profile to start making a difference. Join our community of generous supporters and help us make a positive impact.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Create Donor Profile</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Create Donor Profile</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Donor Profile Creation Page-->
<section class="donor-profile-page become-volunteer-page">
    <div class="container">
        <div class="row">
            <!--Start Donor Profile Creation Content-->
            <div class="col-xl-6">
                <div class="donor-profile-page__content become-volunteer-page__content">
                    <div class="become-volunteer-page__content-text1">
                        <h2>Join our community <br>
                            of generous donors</h2>
                        <div class="img-box">
                            <img src="{{ asset('assets/images/resources/become-volunteer-page-img1.jpg') }}" alt="">
                        </div>
                    </div>

                    <div class="donor-profile-page__content-text2 become-volunteer-page__content-text2">
                        <h2>Why Create a Donor Profile?</h2>
                        <p>Creating a donor profile helps us provide you with a personalized experience and keeps you updated on the impact of your contributions.</p>
                        <div class="become-volunteer-page__content-text2-quote">
                            <p>Track your donations, receive updates on projects you support, and join thousands of donors making a real difference in communities worldwide.</p>
                        </div>
                        <ul class="donor-profile-page__content-text2-list become-volunteer-page__content-text2-list">
                            <li>
                                <p>Personalized donation tracking and history</p>
                            </li>
                            <li>
                                <p>Regular updates on project impact and progress</p>
                            </li>
                            <li>
                                <p>Exclusive access to special campaigns and events</p>
                            </li>
                            <li>
                                <p>Tax receipts and donation documentation</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--End Donor Profile Creation Content-->

            <!--Start Donor Profile Creation Form-->
            <div class="col-xl-6">
                <div class="donor-profile-page__form become-volunteer-page__form">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif


                    <form action="{{ route('donor.profile.store') }}" method="POST" class="comment-one__form" autocomplete="on" novalidate>
                        @csrf
                        <!-- Honeypot field to catch bots -->
                        <div style="position: absolute; left: -9999px; opacity: 0; pointer-events: none; visibility: hidden; width: 0; height: 0; overflow: hidden;" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off" value="" style="display: none;" />
                        </div>
                        <!-- Additional security token -->
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <!-- Personal Information Section -->
                        <div class="form-section">
                            <h4 class="form-section-title">Personal Information</h4>
                            
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="First Name *" name="first_name" value="{{ old('first_name') }}" required maxlength="255" pattern="[a-zA-Z\s\-'\.]+" title="Only letters, spaces, hyphens, apostrophes, and periods are allowed">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Last Name *" name="last_name" value="{{ old('last_name') }}" required maxlength="255" pattern="[a-zA-Z\s\-'\.]+" title="Only letters, spaces, hyphens, apostrophes, and periods are allowed">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="comment-form__input-box">
                                        <input type="email" placeholder="Email Address *" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Phone Number *" name="phone" value="{{ old('phone') }}" required maxlength="20" pattern="[\+]?[0-9\s\-\(\)]+" title="Please enter a valid phone number" autocomplete="tel">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box date-field-container">
                                        <input type="date" placeholder="Date of Birth *" name="date_of_birth" value="{{ old('date_of_birth') }}" required max="{{ date('Y-m-d', strtotime('-13 years')) }}" min="1900-01-01" autocomplete="bday">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box">
                                        <div class="select-box">
                                            <select class="selectmenu wide" name="gender" required>
                                                <option value="">Gender *</option>
                                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                                <option value="prefer_not_to_say" {{ old('gender') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address Information Section -->
                        <div class="form-section">
                            <h4 class="form-section-title">Address Information</h4>
                            
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Street Address *" name="address" value="{{ old('address') }}" required maxlength="500" pattern="[a-zA-Z0-9\s\-'\.\,\#\/]+" title="Address contains invalid characters" autocomplete="street-address">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="City *" name="city" value="{{ old('city') }}" required maxlength="255" pattern="[a-zA-Z\s\-'\.]+" title="City name contains invalid characters" autocomplete="address-level2">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="State/Province *" name="state" value="{{ old('state') }}" required maxlength="255" pattern="[a-zA-Z\s\-'\.]+" title="State/Province contains invalid characters" autocomplete="address-level1">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Country *" name="country" value="{{ old('country') }}" required maxlength="255" pattern="[a-zA-Z\s\-'\.]+" title="Country name contains invalid characters" autocomplete="country">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Postal Code *" name="postal_code" value="{{ old('postal_code') }}" required maxlength="20" pattern="[a-zA-Z0-9\s\-]+" title="Postal code contains invalid characters" autocomplete="postal-code">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Information Section -->
                        <div class="form-section">
                            <h4 class="form-section-title">Professional Information</h4>
                            
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Occupation" name="occupation" value="{{ old('occupation') }}" maxlength="255" pattern="[a-zA-Z0-9\s\-'\.\,\&]+" title="Occupation contains invalid characters" autocomplete="organization-title">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Company" name="company" value="{{ old('company') }}" maxlength="255" pattern="[a-zA-Z0-9\s\-'\.\,\&]+" title="Company name contains invalid characters" autocomplete="organization">
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Account Credentials Section -->
                        <div class="form-section">
                            <h4 class="form-section-title">Account Credentials</h4>
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box password-field-container">
                                        <input type="password" placeholder="Password *" name="password" required minlength="8" autocomplete="new-password">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="comment-form__input-box password-field-container">
                                        <input type="password" placeholder="Confirm Password *" name="password_confirmation" required minlength="8" autocomplete="new-password">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information Section -->
                        <div class="form-section">
                            <h4 class="form-section-title">Additional Information</h4>
                            
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="comment-form__input-box text-message-box">
                                        <textarea name="notes" placeholder="Any additional notes or information you'd like to share with us" rows="4" maxlength="1000" title="Notes cannot exceed 1000 characters">{{ old('notes') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="recaptcha_token" id="recaptcha_token" value="">
                            <input type="hidden" name="recaptcha_action" id="recaptcha_action" value="donor_profile">
                        </div>

                        <div class="row">
                            <div class="col-xl-12">
                                <div class="comment-form__btn-box">
                                    <button type="submit" class="thm-btn comment-form__btn">
                                        Create Profile <span class="icon-diagonal-arrow1"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" async defer></script>
                    <div class="result"></div>
                </div>
            </div>
            <!--End Donor Profile Creation Form-->
        </div>
    </div>
</section>
<!--End Donor Profile Creation Page-->

<!--Start Brand One-->
<section class="brand-one">
    <div class="container">
        <div class="brand-one__title">
            <h4><span>2k+</span> Donors Trust Us</h4>
        </div>
        <div class="brand-one__inner">
            <div class="brand-one__carousel owl-carousel owl-theme">
                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#">
                            <img src="{{ asset('assets/images/brand/brand-1-7.png') }}" alt="">
                            <img src="{{ asset('assets/images/brand/brand-1-1.png') }}" alt="">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#">
                            <img src="{{ asset('assets/images/brand/brand-1-8.png') }}" alt="">
                            <img src="{{ asset('assets/images/brand/brand-1-2.png') }}" alt="">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#">
                            <img src="{{ asset('assets/images/brand/brand-1-9.png') }}" alt="">
                            <img src="{{ asset('assets/images/brand/brand-1-3.png') }}" alt="">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#">
                            <img src="{{ asset('assets/images/brand/brand-1-10.png') }}" alt="">
                            <img src="{{ asset('assets/images/brand/brand-1-4.png') }}" alt="">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#">
                            <img src="{{ asset('assets/images/brand/brand-1-11.png') }}" alt="">
                            <img src="{{ asset('assets/images/brand/brand-1-5.png') }}" alt="">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#">
                            <img src="{{ asset('assets/images/brand/brand-1-12.png') }}" alt="">
                            <img src="{{ asset('assets/images/brand/brand-1-6.png') }}" alt="">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->
            </div>
        </div>
    </div>
</section>
<!--End Brand One-->
@endsection

@push('styles')
<style>
.form-section {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.form-section:last-child {
    border-bottom: none;
}

.form-section-title {
    color: #CE1126;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #CE1126;
}

.checkbox-group {
    margin-bottom: 15px;
}

.checkbox-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 14px;
    color: #555;
    margin-bottom: 10px;
}

.checkbox-label input[type="checkbox"] {
    margin-right: 10px;
    width: 18px;
    height: 18px;
}

.form-label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: #333;
}

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
}

.alert-danger {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
}

.alert ul {
    margin: 0;
    padding-left: 20px;
}

/* Enhanced Date Field Styling */
input[type="date"] {
    position: relative;
    background-color: #fff;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 14px;
    color: #333;
    transition: all 0.3s ease;
    cursor: pointer;
    width: 100%;
    box-sizing: border-box;
}

/* Password field styling consistent with date input */
.password-field-container {
    position: relative;
}

.password-field-container input[type="password"] {
    position: relative;
    background-color: #fff;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 14px;
    color: #333;
    transition: all 0.3s ease;
    width: 100%;
    box-sizing: border-box;
}

.password-field-container input[type="password"]:focus {
    outline: none;
    border-color: #CE1126;
    box-shadow: 0 0 0 3px rgba(206, 17, 38, 0.1);
    transform: translateY(-1px);
}

/* Removed lock icon for password fields */

input[type="date"]:focus {
    outline: none;
    border-color: #CE1126;
    box-shadow: 0 0 0 3px rgba(206, 17, 38, 0.1);
    transform: translateY(-1px);
}

input[type="date"]:hover {
    border-color: #CE1126;
    box-shadow: 0 2px 8px rgba(206, 17, 38, 0.1);
}

/* Custom date picker icon */
input[type="date"]::-webkit-calendar-picker-indicator {
    background: transparent;
    bottom: 0;
    color: transparent;
    cursor: pointer;
    height: auto;
    left: 0;
    position: absolute;
    right: 0;
    top: 0;
    width: auto;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23CE1126'%3e%3cpath fill-rule='evenodd' d='M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z' clip-rule='evenodd'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 20px;
    padding-right: 40px;
}

input[type="date"]::-webkit-calendar-picker-indicator:hover {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23a00e1f'%3e%3cpath fill-rule='evenodd' d='M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z' clip-rule='evenodd'/%3e%3c/svg%3e");
}

/* Firefox date input styling */
input[type="date"]::-moz-calendar-picker-indicator {
    background: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23CE1126'%3e%3cpath fill-rule='evenodd' d='M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z' clip-rule='evenodd'/%3e%3c/svg%3e") no-repeat center;
    background-size: 20px;
    border: none;
    cursor: pointer;
    width: 20px;
    height: 20px;
    margin-right: 8px;
}

/* Date field label enhancement */
.date-field-container {
    position: relative;
}

.date-field-container::before {
    content: "📅";
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    color: #CE1126;
    pointer-events: none;
    z-index: 1;
}

.date-field-container input[type="date"] {
    padding-left: 45px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    input[type="date"] {
        padding: 10px 12px;
        font-size: 16px; /* Prevents zoom on iOS */
    }
    
    .date-field-container::before {
        left: 10px;
        font-size: 14px;
    }
    
    .date-field-container input[type="date"] {
        padding-left: 40px;
    }
}

/* Form validation styles */
.is-valid {
    border-color: #28a745 !important;
}

.is-invalid {
    border-color: #dc3545 !important;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Debug: Log that jQuery is loaded
    console.log('jQuery loaded, form ready');
    
    // Remove any existing form handlers that might be interfering
    $('.comment-one__form').off('submit');
    
    // Attach reCAPTCHA v3 token on submit
    var form = document.querySelector('.comment-one__form');
    if (!form) return;
    form.addEventListener('submit', function(e) {
        var tokenInput = document.getElementById('recaptcha_token');
        if (tokenInput && tokenInput.value) return; // already has token
        e.preventDefault();
        var siteKey = '{{ config('services.recaptcha.site_key') }}';
        if (!window.grecaptcha || !siteKey) { form.submit(); return; }
        grecaptcha.ready(function() {
            try {
                grecaptcha.execute(siteKey, { action: 'donor_profile' }).then(function(token) {
                    var input = document.getElementById('recaptcha_token');
                    if (input) input.value = token;
                    var actionInput = document.getElementById('recaptcha_action');
                    if (actionInput) actionInput.value = 'donor_profile';
                    form.submit();
                }).catch(function(){ form.submit(); });
            } catch(_) { form.submit(); }
        });
    });

});
</script>
@endpush
