@extends('layouts.app')

@section('title', 'Contact Us')
@section('description', 'Get in touch with Donatix. Contact us for any questions, support, or to learn more about our charitable work and how you can help make a difference.')

@push('styles')
<style>
.page-header {
    position: relative;
    padding: 170px 0 172px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    overflow: hidden;
    z-index: 1;
}

.page-header__bg {
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    background-attachment: scroll;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center center;
    z-index: -1;
}

.page-header__inner {
    text-align: center;
    position: relative;
    z-index: 2;
}

.page-header__inner h2 {
    color: #fff;
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

.thm-breadcrumb {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
}

.thm-breadcrumb li {
    color: #fff;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
}

.thm-breadcrumb li a {
    color: #fff;
    text-decoration: none;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
}

.google-map-one {
    height: 500px;
    width: 100%;
}

.google-map-one__map {
    width: 100%;
    height: 100%;
    border: none;
}
</style>
@endpush

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }});">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Contact Us</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Contact Us</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Contact Page Info-->
<section class="contact-page-info">
    <div class="container">
        <div class="row">
            <!--Start Contact Page Info Single-->
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="contact-page-info__single">
                    <div class="icon-box">
                        <span class="icon-gps"></span>
                    </div>
                    <div class="content-box">
                        <h3>Address</h3>
                        <p>15 Maniel Lane, Front <br> Line Berlin</p>
                    </div>
                </div>
            </div>
            <!--End Contact Page Info Single-->

            <!--Start Contact Page Info Single-->
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="contact-page-info__single">
                    <div class="icon-box">
                        <span class="icon-telephone1"></span>
                    </div>

                    <div class="content-box">
                        <h3>Phone</h3>
                        <p><a href="tel:1234567890">(+58-125) 25-3158</a></p>
                        <p><a href="tel:1234567890">+163-524-4521</a></p>
                    </div>
                </div>
            </div>
            <!--End Contact Page Info Single-->

            <!--Start Contact Page Info Single-->
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="contact-page-info__single">
                    <div class="icon-box">
                        <span class="icon-email-1"></span>
                    </div>

                    <div class="content-box">
                        <h3>Email</h3>
                        <p><a href="mailto:info@donet.com">info@donet.com</a></p>
                        <p><a href="mailto:allinfo@donet.com">allinfo@donet.com</a></p>
                    </div>
                </div>
            </div>
            <!--End Contact Page Info Single-->
        </div>
    </div>
</section>
<!--End Contact Page Info-->

<!--Start Google Map One-->
<section class="google-map-one">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d6209.242755903148!2d-77.04363602434464!3d38.90977276948481!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sus!4v1394992895496"
        class="google-map-one__map">
    </iframe>
</section>
<!--End Google Map One-->

<!--Start Contact Page Form-->
<section class="contact-page-form">
    <div class="container clearfix">
        <div class="contact-page-form__inner">
            <div class="title-box">
                <h3>Get In Touch</h3>
            </div>
            @if(session('success'))
                <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 5px;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 5px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="contact-form" class="contact-form-validated contact-page__form" action="{{ route('contact.store') }}" method="POST">
                @csrf
                <input type="hidden" name="recaptcha_token" id="recaptcha_token" value="">
                <input type="hidden" name="recaptcha_action" id="recaptcha_action" value="contact">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="contact-page__input-box">
                            <input type="text" name="name" placeholder="Your Name" required="">
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="contact-page__input-box">
                            <input type="email" name="email" placeholder="Email Address" required="">
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="contact-page__input-box">
                            <input type="text" placeholder="Phone Number" name="phone" required>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="contact-page__input-box">
                            <input type="text" placeholder="Subject" name="subject">
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <div class="contact-page__input-box text-message-box">
                            <textarea name="message" placeholder="Type Your Message" required></textarea>
                        </div>
                        <div class="contact-page__btn-box">
                            <button type="submit" class="thm-btn contact-page__btn" data-loading-text="Please wait...">
                                Send A Message
                                <span class="icon-diagonal-arrow1"></span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="result"></div>
            </form>
            <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" async defer></script>
            <script>
            (function(){
                try {
                    var form = document.getElementById('contact-form');
                    if (!form) return;
                    form.addEventListener('submit', function(e){
                        var tokenInput = document.getElementById('recaptcha_token');
                        if (tokenInput && tokenInput.value) return;
                        e.preventDefault();
                        var siteKey = '{{ config('services.recaptcha.site_key') }}';
                        if (!window.grecaptcha || !siteKey) { form.submit(); return; }
                        grecaptcha.ready(function(){
                            try {
                                grecaptcha.execute(siteKey, { action: 'contact' }).then(function(token){
                                    var input = document.getElementById('recaptcha_token');
                                    if (input) input.value = token;
                                    var actionInput = document.getElementById('recaptcha_action');
                                    if (actionInput) actionInput.value = 'contact';
                                    form.submit();
                                }).catch(function(){ form.submit(); });
                            } catch(_) { form.submit(); }
                        });
                    });
                } catch(_) {}
            })();
            </script>
        </div>
    </div>
</section>
<!--End Contact Page Form-->

<!--Start Brand One-->
<section class="brand-one">
    <div class="container">
        <div class="brand-one__title">
            <h3><span>2k+</span> Brands Trust Us</h3>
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
