@extends('layouts.app')

@section('title', 'Home Three')
@section('description', 'Donatix - Using Your Gift, Change Lives. Join our mission to support communities in need. Every donation, every act of kindness, brings hope to someone\'s life.')

@section('content')
<!-- Start Main Slider Three -->
<section class="main-slider main-slider-one main-slider-one--three">
    <div class="main-slider-one--three__inner">
        <div class="swiper-container main-slider-one--three__slider">
            <div class="swiper-wrapper">
                <!-- Start Main Slider One Single-->
                <div class="swiper-slide">
                    <div class="main-slider-one__single">
                        <div class="main-slider-one__bg" style="background-image: url({{ asset('assets/images/backgrounds/main-slider-v3-img1.jpg') }});"></div>
                        <div class="main-slider-one--three__shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape1.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape2"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape2.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape3 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape3.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape4 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape4.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape5 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape5.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape6"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape6.png') }}" alt=""></div>

                        <div class="container">
                            <div class="main-slider-one__content">
                                <div class="main-slider-one__sub-title">
                                    <div class="line"></div>
                                    <p>Be the Change. Make a Difference</p>
                                </div>
                                <div class="main-slider-one__title">
                                    <h2>Using Your Gift, <br> Change <span>Lives</span></h2>
                                </div>
                                <div class="main-slider-one__text">
                                    <p>Join our mission to support communities in need. Every donation, every<br>act of kindness, brings hope to someone's life</p>
                                </div>
                                <div class="main-slider-one__btn">
                                    <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>

                                    <div class="main-slider-one--three__video-btn">
                                        <div class="main-slider-one--three__video">
                                            <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                                                <div class="main-slider-one--three__video-icon">
                                                    <span class="icon-play-button-arrowhead"></span>
                                                    <i class="ripple"></i>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End Main Slider One Single-->

                <!-- Start Main Slider One Single-->
                <div class="swiper-slide">
                    <div class="main-slider-one__single">
                        <div class="main-slider-one__bg" style="background-image: url({{ asset('assets/images/backgrounds/main-slider-v3-img2.jpg') }});"></div>
                        <div class="main-slider-one--three__shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape1.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape2"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape2.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape3 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape3.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape4 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape4.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape5 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape5.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape6"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape6.png') }}" alt=""></div>

                        <div class="container">
                            <div class="main-slider-one__content">
                                <div class="main-slider-one__sub-title">
                                    <div class="line"></div>
                                    <p>Be the Change. Make a Difference</p>
                                </div>
                                <div class="main-slider-one__title">
                                    <h2>Using Your Gift, <br> Change <span>Lives</span></h2>
                                </div>
                                <div class="main-slider-one__text">
                                    <p>Join our mission to support communities in need. Every donation, every<br>act of kindness, brings hope to someone's life</p>
                                </div>
                                <div class="main-slider-one__btn">
                                    <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>

                                    <div class="main-slider-one--three__video-btn">
                                        <div class="main-slider-one--three__video">
                                            <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                                                <div class="main-slider-one--three__video-icon">
                                                    <span class="icon-play-button-arrowhead"></span>
                                                    <i class="ripple"></i>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End Main Slider One Single-->

                <!-- Start Main Slider One Single-->
                <div class="swiper-slide">
                    <div class="main-slider-one__single">
                        <div class="main-slider-one__bg" style="background-image: url({{ asset('assets/images/backgrounds/main-slider-v3-img3.jpg') }});"></div>
                        <div class="main-slider-one--three__shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape1.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape2"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape2.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape3 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape3.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape4 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape4.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape5 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape5.png') }}" alt=""></div>
                        <div class="main-slider-one--three__shape6"><img src="{{ asset('assets/images/shapes/main-slider-v3-shape6.png') }}" alt=""></div>

                        <div class="container">
                            <div class="main-slider-one__content">
                                <div class="main-slider-one__sub-title">
                                    <div class="line"></div>
                                    <p>Be the Change. Make a Difference</p>
                                </div>
                                <div class="main-slider-one__title">
                                    <h2>Using Your Gift, <br> Change <span>Lives</span></h2>
                                </div>
                                <div class="main-slider-one__text">
                                    <p>Join our mission to support communities in need. Every donation, every<br>act of kindness, brings hope to someone's life</p>
                                </div>
                                <div class="main-slider-one__btn">
                                    <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>

                                    <div class="main-slider-one--three__video-btn">
                                        <div class="main-slider-one--three__video">
                                            <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                                                <div class="main-slider-one--three__video-icon">
                                                    <span class="icon-play-button-arrowhead"></span>
                                                    <i class="ripple"></i>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End Main Slider One Single-->
            </div>
        </div>
    </div>

    <div class="main-slider-one--three__wrap">
        <div class="swiper-counter">
            <div id="total"></div>
            <div id="current">01</div>
        </div>
    </div>

    <div class="main-slider-one--three__nav">
        <div class="main-slider-one--three__control banner-slider-button-prev">
            <span><i class="icon-up-arrow1" aria-hidden="true"></i></span>
        </div>
        <div class="main-slider-one--three__control banner-slider-button-next">
            <span><i class="icon-down-arrow" aria-hidden="true"></i></span>
        </div>
    </div>
</section>
<!-- End Main Slider Three -->

<!--Start Funfact One-->
<section class="funfact-one funfact-one--three">
    <div class="container">
        <div class="funfact-one__inner">
            <ul class="row funfact-one__box">
                <li class="col-xl-3 col-lg-3 col-md-6 funfact-one__single wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="funfact-one__single-inner">
                        <h2><span class="odometer" data-count="25"></span>k<span class="plus icon-plus"></span></h2>
                        <p>Incredible Volunteers</p>
                    </div>
                </li>

                <li class="col-xl-3 col-lg-3 col-md-6 funfact-one__single clr2 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="funfact-one__single-inner">
                        <h2><span class="odometer" data-count="10"></span>k<span class="plus icon-plus"></span></h2>
                        <p>Successful Campaigns</p>
                    </div>
                </li>

                <li class="col-xl-3 col-lg-3 col-md-6 funfact-one__single wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="funfact-one__single-inner">
                        <h2><span class="odometer" data-count="500"></span><span class="plus ml icon-plus"></span></h2>
                        <p>Monthly Donors</p>
                    </div>
                </li>

                <li class="col-xl-3 col-lg-3 col-md-6 funfact-one__single clr2 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="funfact-one__single-inner">
                        <h2><span class="odometer" data-count="45"></span>k<span class="plus icon-plus"></span></h2>
                        <p>Team Support</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>
<!--End Funfact One-->

<!--Start Services One-->
<section class="services-one services-one--three">
    <div class="services-one--three__shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/services-v3-shape1.png') }}" alt=""></div>
    <div class="services-one--three__shape2 float-bob-y"><img src="{{ asset('assets/images/shapes/services-v3-shape2.png') }}" alt=""></div>
    <div class="services-one--three__shape3"><img src="{{ asset('assets/images/shapes/services-v3-shape3.png') }}" alt=""></div>
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>How We Make a Difference</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">What We Do to Create Change</h2>
        </div>

        <div class="row">
            <!--Start Services One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="shape1"><img src="{{ asset('assets/images/shapes/services-v1-shape1.png') }}" alt=""></div>
                    <div class="services-one__single-icon">
                        <span class="icon-mortarboard"></span>
                    </div>
                    <h2><a href="{{ route('donation-details') }}">Education</a></h2>
                    <p>Stay updated with the latest news, events, and impact stories from our organization. Subscribe to our newsletter.</p>
                    <div class="btn-box">
                        <a href="{{ route('donation-details') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End Services One Single-->

            <!--Start Services One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="shape1"><img src="{{ asset('assets/images/shapes/services-v1-shape1.png') }}" alt=""></div>
                    <div class="services-one__single-icon">
                        <span class="icon-supplies"></span>
                    </div>
                    <h2><a href="{{ route('donation-details') }}">Food & Water</a></h2>
                    <p>Stay updated with the latest news, events, and impact stories from our organization. Subscribe to our newsletter.</p>
                    <div class="btn-box">
                        <a href="{{ route('donation-details') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End Services One Single-->

            <!--Start Services One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="shape1"><img src="{{ asset('assets/images/shapes/services-v1-shape1.png') }}" alt=""></div>
                    <div class="services-one__single-icon">
                        <span class="icon-first-aid-kit"></span>
                    </div>
                    <h2><a href="{{ route('donation-details') }}">Medical Aid</a></h2>
                    <p>Stay updated with the latest news, events, and impact stories from our organization. Subscribe to our newsletter.</p>
                    <div class="btn-box">
                        <a href="{{ route('donation-details') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End Services One Single-->

            <!--Start Services One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="shape1"><img src="{{ asset('assets/images/shapes/services-v1-shape1.png') }}" alt=""></div>
                    <div class="services-one__single-icon">
                        <span class="icon-team"></span>
                    </div>
                    <h2><a href="{{ route('donation-details') }}">Disaster Relief</a></h2>
                    <p>Stay updated with the latest news, events, and impact stories from our organization. Subscribe to our newsletter.</p>
                    <div class="btn-box">
                        <a href="{{ route('donation-details') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End Services One Single-->
        </div>
    </div>
</section>
<!--End Services One-->

<!--Start Sliding Text One-->
<section class="sliding-text-one sliding-text-one--two">
    <div class="sliding-text-one__wrap marquee_mode">
        <ul class="sliding-text-one__list">
            <li>
                <h2 data-hover="medical" class="sliding-text-one__title"> medical
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt=""></h2>
            </li>
            <li>
                <h2 data-hover="education" class="sliding-text-one__title style2"> education
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt=""></h2>
            </li>
            <li>
                <h2 data-hover="foods" class="sliding-text-one__title"> foods
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt=""></h2>
            </li>
            <li>
                <h2 data-hover="health" class="sliding-text-one__title style2">health
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt=""></h2>
            </li>
            <li>
                <h2 data-hover="support" class="sliding-text-one__title">support
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt=""></h2>
            </li>
            <li>
                <h2 data-hover="donation" class="sliding-text-one__title style2">donation
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt=""></h2>
            </li>
        </ul>
    </div>
</section>
<!--End Sliding Text One-->

<!--Start About Three-->
<section class="about-three">
    <div class="shape1"><img src="{{ asset('assets/images/shapes/about-v3-shape1.png') }}" alt=""></div>
    <div class="container">
        <div class="row">
            <!--Start About Three Img-->
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-three__img">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="about-three__img-single">
                                <div class="about-three__img-single-img">
                                    <img src="{{ asset('assets/images/about/about-v3-img1.jpg') }}" alt="">
                                </div>
                            </div>
                            <div class="about-three__img-single">
                                <div class="about-three__img-single-img">
                                    <img src="{{ asset('assets/images/about/about-v3-img2.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="about-three__img-single">
                                <div class="about-three__img-single-img">
                                    <img src="{{ asset('assets/images/about/about-v3-img3.jpg') }}" alt="">
                                </div>
                            </div>
                            <div class="about-three__experiences">
                                <div class="about-three__experiences-inner">
                                    <h2><span class="odometer" data-count="25"></span><span class="txt">+</span></h2>
                                    <p>Years of <br> Experiences</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End About Three Img-->

            <!--Start About Three Content-->
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-three__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>About Our Organization</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">Making a Difference, One <br> Contribution at a Time</h2>
                    </div>
                    <div class="about-three__content-text1">
                        <p>Founded in 1989 Donatix is a non-profit organization committed to improving lives through food, education, clean water, and healthcare. With a passionate team and a global network of supporters,</p>
                    </div>

                    <div class="about-three__content-text2">
                        <div class="about-three__content-text2-single">
                            <div class="about-three__content-text2-single-top">
                                <div class="icon-box">
                                    <span class="icon-solidarity"></span>
                                </div>
                                <div class="title-box">
                                    <h3>Start Helping Team</h3>
                                </div>
                            </div>
                            <div class="about-three__content-text2-single-bottom">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon/icon-1.png') }}" alt="">
                                </div>
                                <div class="text-box">
                                    <p>Discover the inspiring stories of individuals and communities transformed by our programs.</p>
                                </div>
                            </div>
                        </div>

                        <div class="about-three__content-text2-single">
                            <div class="about-three__content-text2-single-top">
                                <div class="icon-box">
                                    <span class="icon-zakat"></span>
                                </div>
                                <div class="title-box">
                                    <h3>Make Donations</h3>
                                </div>
                            </div>
                            <div class="about-three__content-text2-single-bottom">
                                <div class="icon-box">
                                    <img src="{{ asset('assets/images/icon/icon-1.png') }}" alt="">
                                </div>
                                <div class="text-box">
                                    <p>Our success stories highlight the real-life impact of your donations and the resilience of those we help.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="about-three__content-btn">
                        <a href="{{ route('about') }}" class="thm-btn">Discover More <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End About Three Content-->
        </div>
    </div>
</section>
<!--End About Three-->

<!--Start Cause Two-->
<section class="cause-two cause-two--three">
    <div class="cause-two--three__shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/cause-v3-shape1.png') }}" alt=""></div>
    <div class="cause-two--three__shape2 float-bob-x"><img src="{{ asset('assets/images/shapes/cause-v3-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="cause-two--three__top">
            <div class="sec-title sec-title-animation animation-style2">
                <div class="sec-title__tagline">
                    <div class="left-line"></div>
                    <div class="text">
                        <h4>Start donating poor people</h4>
                    </div>
                </div>
                <h2 class="sec-title__title title-animation">Locate the most well-liked <br> cause and make a donation.</h2>
            </div>

            <div class="btn-box">
                <a href="{{ route('donation') }}" class="thm-btn">More Cause <span class="icon-diagonal-arrow1"></span></a>
            </div>
        </div>

        <div class="row">
            <!--Start Cause One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="cause-one__single">
                    <div class="cause-one__single-inner">
                        <div class="cause-one__single-img">
                            <img src="{{ asset('assets/images/resources/cause-v2-img1.jpg') }}" alt="">
                        </div>
                        <div class="cause-one__single-content">
                            <h2><a href="{{ route('donation-details') }}">Big charity: build school for <br> poor children</a></h2>
                            <div class="cause-one__single-bottom">
                                <div class="cause-one__single-bottom-pattern" style="background-image: url({{ asset('assets/images/pattern/cause-v1-single-bottom-pattern.jpg') }});"></div>
                                <div class="cause-one__rised-and-progress">
                                    <div class="title-box">
                                        <h4>Donation</h4>
                                    </div>

                                    <div class="progress-box">
                                        <div class="inner count-box">
                                            <div class="bar">
                                                <div class="bar-inner count-bar" data-percent="85%">
                                                    <div class="count-text">85%</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cause-one__rised-and-goals">
                                        <div class="cause-one__raised">
                                            <span>Raised - 7M</span>
                                        </div>
                                        <div class="cause-one__goals">
                                            <span>Goal - RM 10M</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="btn-box">
                                    <a href="{{ route('donation-details') }}" class="thm-btn">Donate Now <span class="icon-diagonal-arrow1"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Cause One Single-->

            <!--Start Cause One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInDown" data-wow-delay=".3s">
                <div class="cause-one__single">
                    <div class="cause-one__single-inner">
                        <div class="cause-one__single-img">
                            <img src="{{ asset('assets/images/resources/cause-v2-img2.jpg') }}" alt="">
                        </div>
                        <div class="cause-one__single-content">
                            <h2><a href="{{ route('donation-details') }}">Providing Medical Aid to <br> Undeserved Areas</a></h2>
                            <div class="cause-one__single-bottom">
                                <div class="cause-one__single-bottom-pattern" style="background-image: url({{ asset('assets/images/pattern/cause-v1-single-bottom-pattern.jpg') }});"></div>
                                <div class="cause-one__rised-and-progress">
                                    <div class="title-box">
                                        <h4>Donation</h4>
                                    </div>

                                    <div class="progress-box">
                                        <div class="inner count-box">
                                            <div class="bar">
                                                <div class="bar-inner count-bar" data-percent="75%">
                                                    <div class="count-text">75%</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cause-one__rised-and-goals">
                                        <div class="cause-one__raised">
                                            <span>Raised - 5M</span>
                                        </div>
                                        <div class="cause-one__goals">
                                            <span>Goal - RM 10M</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="btn-box">
                                    <a href="{{ route('donation-details') }}" class="thm-btn">Donate Now <span class="icon-diagonal-arrow1"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Cause One Single-->

            <!--Start Cause One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="cause-one__single">
                    <div class="cause-one__single-inner">
                        <div class="cause-one__single-img">
                            <img src="{{ asset('assets/images/resources/cause-v2-img3.jpg') }}" alt="">
                        </div>
                        <div class="cause-one__single-content">
                            <h2><a href="{{ route('donation-details') }}">Fighting Hunger with Food <br> Distribution Drives</a></h2>
                            <div class="cause-one__single-bottom">
                                <div class="cause-one__single-bottom-pattern" style="background-image: url({{ asset('assets/images/pattern/cause-v1-single-bottom-pattern.jpg') }});"></div>
                                <div class="cause-one__rised-and-progress">
                                    <div class="title-box">
                                        <h4>Donation</h4>
                                    </div>

                                    <div class="progress-box">
                                        <div class="inner count-box">
                                            <div class="bar">
                                                <div class="bar-inner count-bar" data-percent="65%">
                                                    <div class="count-text">65%</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cause-one__rised-and-goals">
                                        <div class="cause-one__raised">
                                            <span>Raised - 5M</span>
                                        </div>
                                        <div class="cause-one__goals">
                                            <span>Goal - RM 10M</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="btn-box">
                                    <a href="{{ route('donation-details') }}" class="thm-btn">Donate Now <span class="icon-diagonal-arrow1"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Cause One Single-->
        </div>
    </div>
</section>
<!--End Cause Two-->

<!--Start Brand One-->
<section class="brand-one">
    <div class="shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/brand-v1-shape1.png') }}" alt=""></div>
    <div class="container">
        <div class="brand-one__title">
            <h4><span>2k+</span> Brands Trust Us</h4>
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

<!--Start Cta Two-->
<section class="cta-two">
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/cta-v2-shape1.png') }}" alt=""></div>
    <div class="shape2 float-bob-y"><img src="{{ asset('assets/images/shapes/cta-v2-shape2.png') }}" alt=""></div>
    <div class="shape3 float-bob-x"><img src="{{ asset('assets/images/shapes/cta-v2-shape3.png') }}" alt=""></div>
    <div class="cta-two__bg" style="background-image: url({{ asset('assets/images/backgrounds/cta-v2-bg.jpg') }});"></div>
    <div class="cta-two__bg-overlay" style="background-image: url({{ asset('assets/images/backgrounds/cta-v2-bg-overlay.jpg') }});"></div>
    <div class="container">
        <div class="cta-two__inner">
            <div class="cta-two__content text-center">
                <h2>Join us in pursuing a better future <br> and quality of life.</h2>
                <div class="btn-box">
                    <a href="{{ route('about') }}" class="thm-btn">Discover More <span class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Cta Two-->

@endsection
