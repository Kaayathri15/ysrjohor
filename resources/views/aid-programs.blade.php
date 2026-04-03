@extends('layouts.app')

@section('title', 'Our Aid Programs')
@section('description', 'Download application forms for our Welfare, Education, and Entrepreneurship aid programs.')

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
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Our Aid Programs</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Get Help</li>
                <li>/</li>
                <li>Aid Programs</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<section class="services-one" style="padding-top: 100px; padding-bottom: 70px;">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Download Forms</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Find the Specific Support <br> You Need</h2>
            <p style="max-width: 700px; margin: 20px auto 0;">Select the program that matches your request. Please ensure you are using the correct form to avoid delays in processing.</p>
        </div>

        <div class="row">
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-first-aid-kit"></span> </div>
                    <h2>Welfare Support</h2>
                    <p>For families and individuals facing financial hardship, medical challenges, or emergencies.</p>
                    <div class="btn-box">
                        <a href="{{ asset('assets/downloads/forms/welfare.pdf') }}" class="thm-btn" target="_blank" download>
                            Download Checklist <span class="icon-pdf"></span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-mortarboard"></span> </div>
                    <h2>Education Aid</h2>
                    <p>For students needing support for fees, laptops, or program funding (Primary to University).</p>
                    <div class="btn-box">
                        <a href="{{ asset('assets/downloads/forms/education.pdf') }}" class="thm-btn" target="_blank" download>
                            Download Checklist <span class="icon-pdf"></span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-briefcase"></span> </div>
                    <h2>Entrepreneurship Aid</h2>
                    <p>For small business owners needing funding for equipment, setup costs, or upgrades.</p>
                    <div class="btn-box">
                        <a href="{{ asset('assets/downloads/forms/entrepreneurship.pdf') }}" class="thm-btn" target="_blank" download>
                            Download Checklist <span class="icon-pdf"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection