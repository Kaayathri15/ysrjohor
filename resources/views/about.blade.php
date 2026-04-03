@extends('layouts.app')

@section('title', 'Our Heritage & Tribute')
@section('description', 'Learn about the heritage of Yayasan Sultanah Rogayah and pay tribute to the leaders who shaped our mission.')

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
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Our Heritage</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>About Us</li>
                <li>/</li>
                <li>Tribute</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start About Two (Tribute)-->
<section class="about-two">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__img">
                    <div class="shape2 rotate-me"><img src="{{ asset('assets/images/shapes/about-v2-shape2.png') }}" alt=""></div>
                    <div class="about-two__img-list1" style="display: block; text-align: center;">
                        <img src="{{ asset('assets/images/new/heritage.jpg') }}" alt="Founding Chairman" style="border-radius: 20px; max-width: 100%; box-shadow: 0px 10px 30px rgba(0,0,0,0.1);">
                    </div>
                </div>
            </div>

            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Our Gratitude</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">Tribute to the <br>Founding Chairman</h2>
                    </div>
                    
                    <div class="about-two__content-text1">
                        <blockquote style="background: #f9f9f9; border-left: 5px solid var(--donatix-base); padding: 30px; font-style: italic; color: #555; font-size: 18px; line-height: 1.8;">
                            "We would like to express our sincere gratitude and thanks for guidances on the establishments and the administration of this foundation."
                        </blockquote>
                        <br>
                        <h4 style="font-weight: 700; color: var(--donatix-black); margin-top: 10px;">- YSR Board of Directors</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End About Two-->

<!--Start Leadership Legacy (Missing Section)-->
<section class="team-one" style="padding-top: 50px; padding-bottom: 100px; background-color: #f4f6f8;">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1" style="margin-bottom: 60px;">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Leadership Legacy</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Honoring Our Past Leaders</h2>
        </div>

        <div class="row justify-content-center">
            
            <div class="col-xl-6 col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="100ms">
                <div class="team-one__single" style="background: #fff; padding: 40px; border-radius: 20px; height: 100%;">
                    <div class="row align-items-center">
                        <div class="col-md-5 text-center">
                            <div style="border-radius: 50%; overflow: hidden; width: 180px; height: 180px; margin: 0 auto 20px; border: 5px solid var(--donatix-gray-bg);">
                                <img src="{{ asset('assets/images/new/asojan.jpg') }}" alt="Datuk M. Asojan" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <h3 style="font-size: 22px; font-weight: 700; color: var(--donatix-black); margin-bottom: 5px;">Datuk M. Asojan A/L Muniyandy</h3>
                            <p style="color: var(--donatix-base); font-weight: 600; margin-bottom: 15px;">(AMN, DPSM)</p>
                            
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 10px; font-size: 15px; line-height: 1.6;">
                                    <strong>Former State Assemblyman for Gambir</strong><br>
                                    <span style="color: #777;">(Mac 2004 – May 2018)</span>
                                </li>
                                <li style="margin-bottom: 10px; font-size: 15px; line-height: 1.6;">
                                    <strong>Former Johor State EXCO</strong><br>
                                    <span style="color: #777;">(2008 – 2013)</span>
                                </li>
                                <li style="margin-bottom: 10px; font-size: 15px; line-height: 1.6;">
                                    <strong>Former Johor State MIC Chairman</strong><br>
                                    <span style="color: #777;">(Sept 2015 – Oct 2018)</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="200ms">
                <div class="team-one__single" style="background: #fff; padding: 40px; border-radius: 20px; height: 100%;">
                    <div class="row align-items-center">
                        <div class="col-md-5 text-center">
                            <div style="border-radius: 50%; overflow: hidden; width: 180px; height: 180px; margin: 0 auto 20px; border: 5px solid var(--donatix-gray-bg);">
                                <img src="{{ asset('assets/images/new/vidhya.png') }}" alt="YB Vidyananthan" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <h3 style="font-size: 22px; font-weight: 700; color: var(--donatix-black); margin-bottom: 5px;">YB Vidyananthan A/L Ramanadhan</h3>
                            <p style="color: var(--donatix-base); font-weight: 600; margin-bottom: 15px;">(AMN, PSI)</p>
                            
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 10px; font-size: 15px; line-height: 1.6;">
                                    <strong>Current State Assemblyman for Kahang</strong><br>
                                    <span style="color: #777;">(2008 – Now)</span>
                                </li>
                                <li style="margin-bottom: 10px; font-size: 15px; line-height: 1.6;">
                                    <strong>Current Johor State MIC Chairman</strong><br>
                                    <span style="color: #777;">(2018 – Now)</span>
                                </li>
                                <li style="margin-bottom: 10px; font-size: 15px; line-height: 1.6;">
                                    <strong>Former Johor State EXCO</strong><br>
                                    <span style="color: #777;">(2013 – 2018) & (2020 – 2022)</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!--End Leadership Legacy-->

@endsection