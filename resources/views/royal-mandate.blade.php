@extends('layouts.app')

@section('title', 'Our Royal Mandate')
@section('description', 'Discover the Royal Mandate behind Yayasan Sultanah Rogayah, charged by His Majesty Sultan Ibrahim to support the Indian community in Johor.')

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
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Our Royal Mandate</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>About Us</li>
                <li>/</li>
                <li>Royal Mandate</li>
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
                        <img src="{{ asset('assets/images/new/tuanku-2.jpg') }}" alt="His Majesty Sultan Ibrahim" style="border-radius: 20px; max-width: 100%;">
                    </div>
                </div>
            </div>

            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>The Origin</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">A Mandate of <br> Royal Compassion</h2>
                    </div>
                    <div class="about-two__content-text1">
                        <p>At the foundation's launch, <strong>His Majesty Sultan Ibrahim ibni Almarhum Sultan Iskandar</strong> articulated his hope: to maintain good relations and harmony for all people under his rule.</p>
                        <br>
                        <p>Recognizing specific gaps in welfare, His Majesty <em>"felt that such initiatives were important to help the Indian community in need"</em> and charged Yayasan Sultanah Rogayah (YSR) with this specific duty.</p>
                    </div>

                    <div class="about-two__content-text3">
                        <p style="font-weight: 700; color: #ffaa00; font-size: 18px;">This is not just a request, but a Royal Mandate.</p>
                        <p>We are charged to act with specific duty, ensuring that the Indian community, as a vital part of <em>Bangsa Johor</em>, is supported and uplifted.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End About Two-->

<!--Start Why Choose One-->
<section class="why-choose-one">
    <div class="why-choose-one__pattern" style="background-image: url({{ asset('assets/images/pattern/why-choose-v1-pattern.jpg') }});"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="why-choose-one__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Our Role</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">Acting as the Bridge <br> for Bangsa Johor</h2>
                    </div>

                    <div class="why-choose-one__content-text1">
                        <p>We are entrusted to act as a bridge between the Johor State Government and the Indian community, ensuring support, education, and opportunity flow to all. His Majesty's vision of a <strong>non-political, impact-driven foundation</strong> is the guiding principle for every decision we make.</p>
                    </div>

                    <div class="why-choose-one__content-text3">
                        <ul class="row">
                            <li class="col-xl-6 col-lg-6 col-md-6 why-choose-one__content-text3-single">
                                <div class="why-choose-one__content-text3-single-inner">
                                    <div class="icon-box">
                                        <span class="icon-solidarity"></span>
                                    </div>
                                    <div class="text-box">
                                        <h3>"Stand Alone"</h3>
                                        <p>Free of political agenda, focused solely on the people.</p>
                                    </div>
                                </div>
                            </li>

                            <li class="col-xl-6 col-lg-6 col-md-6 why-choose-one__content-text3-single">
                                <div class="why-choose-one__content-text3-single-inner">
                                    <div class="icon-box">
                                        <span class="icon-checked"></span>
                                    </div>
                                    <div class="text-box">
                                        <h3>Expert Led</h3>
                                        <p>Governed by professionals to ensure transparency.</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="why-choose-one__img clearfix">
                    <div class="why-choose-one__img1">
                        <div class="inner">
                            <img src="{{ asset('assets/images/new/tuanku-3.jpg') }}" alt="Bridging the Community">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Why Choose One-->

@endsection