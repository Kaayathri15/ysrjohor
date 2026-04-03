@extends('layouts.app')

@section('title', 'How to Apply & Eligibility')
@section('description', 'A guide to applying for aid from Yayasan Sultanah Rogayah, including eligibility criteria for the B40 group and Johor residents.')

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

.sec-title.center {
    text-align: center;
}

.sec-title__tagline.center {
    justify-content: center;
}

.sec-title__tagline.center .left-line,
.sec-title__tagline.center .right-line {
    flex: 1;
    height: 1px;
    background-color: #ddd;
}

.sec-title__tagline.center .text {
    padding: 0 20px;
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
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">How to Apply</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Get Help</li>
                <li>/</li>
                <li>How to Apply</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start About Two-->
<section class="about-two">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__img">
                    <div class="shape2 rotate-me"><img src="{{ asset('assets/images/shapes/about-v2-shape2.png') }}" alt=""></div>
                    <div class="about-two__img-list1" style="display: block; text-align: center;">
                        <img src="{{ asset('assets/images/new/eligibility.jpg') }}" alt="Eligibility Guide" style="border-radius: 20px; max-width: 100%;">
                    </div>
                </div>
            </div>

            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Who is Eligible?</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">A Simple, Respectful <br> Guide to Assistance</h2>
                    </div>
                    <div class="about-two__content-text1">
                        <p>We are committed to making our process as clear and accessible as possible. Our Royal Mandate is specifically to serve the <strong>Indian Community in Johor</strong>.</p>
                        <br>
                        <p>Our primary focus is on providing assistance to the <strong>B40 group</strong> and those facing significant hardship, or students and entrepreneurs in genuine need of resources to advance their lives.</p>
                    </div>

                    <div class="about-two__content-text2">
                        <ul class="row">
                            <li class="col-xl-6 col-lg-6 col-md-6">
                                <div class="about-two__content-text2-single">
                                    <div class="icon-box"><span class="icon-checked"></span></div>
                                    <div class="content-box">
                                        <h3>Johor Resident</h3>
                                        <p>Must be residing in Johor.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="col-xl-6 col-lg-6 col-md-6">
                                <div class="about-two__content-text2-single">
                                    <div class="icon-box"><span class="icon-checked"></span></div>
                                    <div class="content-box">
                                        <h3>B40 Group</h3>
                                        <p>Priority for low-income families.</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End About Two-->

<section class="services-one" style="background-color: #f4f6f8; padding-top: 100px; padding-bottom: 70px;">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>The Process</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">How to Apply: <br> 3 Simple Steps</h2>
        </div>

        <div class="row">
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-search-interface-symbol"></span> </div>
                    <h2>1. Identify Your Need</h2>
                    <p>Review our three aid programs (Welfare, Education, Entrepreneurship) to see which one fits your situation.</p>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInDown" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-pdf"></span> </div>
                    <h2>2. Download the Form</h2>
                    <p>Visit our "Our Aid Programs" page to download the correct application form relevant to your request.</p>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-paper-plane"></span> </div>
                    <h2>3. Submit Application</h2>
                    <p>Complete the form and attach required documents (ID copy, quotes, etc.). Submit via email or at our office.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection