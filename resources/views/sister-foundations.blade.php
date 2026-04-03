@extends('layouts.app')

@section('title', 'Sister Foundations')
@section('description', 'Discover the ecosystem of Johor Royal Foundations working together to serve Bangsa Johor.')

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
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Sister Foundations</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>About Us</li>
                <li>/</li>
                <li>Sister Foundations</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start About Two-->
<section class="about-two" style="padding-bottom: 0;">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>The Royal Ecosystem</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">One Royal Family, <br> Five Pillars of Philanthropy.</h2>
            <div class="text" style="max-width: 800px; margin: 30px auto 0;">
                <p>YSR is a proud part of the coordinated ecosystem of five Johor Royal Foundations. Each foundation was established by the Johor Royal Family with a precise mandate, ensuring all segments of <strong>Bangsa Johor</strong> are served. Together, we create a holistic network of support, education, and care for the people.</p>
            </div>
        </div>
    </div>
</section>
<!--End About Two-->

<!--Start Services One-->
<section class="services-one" style="padding-top: 50px;">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="400ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-supplies"></span>
                    </div>
                    <h2>Yayasan Sultan Ibrahim Johor</h2>
                    <p>Providing broad public welfare, housing aid, and disaster relief for <strong>all Bangsa Johor</strong>.</p>
                </div>
            </div>
            
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="300ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-mortarboard"></span>
                    </div>
                    <h2>Yayasan Raja Zarith Sofiah</h2>
                    <p>Focused on advancing <strong>education</strong>, academia, and fostering interfaith dialogue.</p>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-first-aid-kit"></span>
                    </div>
                    <h2>Tunku Laksamana Johor Cancer Foundation</h2>
                    <p>Providing aid, medical support, and comfort to <strong>cancer patients</strong> and their families.</p>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-solidarity"></span>
                    </div>
                    <h2>Yayasan Sultanah Rogayah (YSR)</h2>
                    <p>Dedicated to serving the <strong>Johor Indian Community</strong> through welfare, education, and entrepreneurship.</p>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInDown" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-team"></span>
                    </div>
                    <h2>Sultanah Fatimah Foundation (YSF)</h2>
                    <p>Dedicated to serving the <strong>Johor Chinese Community</strong>, ensuring their specific welfare needs are met.</p>
                </div>
            </div>

        </div>
    </div>
</section>
<!--End Services One-->
@endsection