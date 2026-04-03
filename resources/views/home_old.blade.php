@extends('layouts.app')

@section('title', 'Home')
@section('description', 'Donatix - Your Kindness Can Light Up Lives. Join our mission to provide food, shelter, education, and hope to communities in need.')

@section('content')
<!-- Start Main Slider One -->
<section class="main-slider main-slider-one">
    <div class="main-slider-one__inner">
        <div class="main-slider__carousel owl-carousel owl-theme">
            <!-- Start Main Slider One Single-->
            <div class="main-slider-one__single">
                <div class="main-slider-one__bg" style="background-image: url({{ asset('assets/images/backgrounds/main-slider-v1-img1.jpg') }});"></div>

                <div class="main-slider-one__single-img-bg"></div>
                <div class="main-slider-one__single-img">
                    <img src="{{ asset('assets/images/backgrounds/main-slider-v1-img3.jpg') }}" alt="">
                </div>
                <div class="shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape1.png') }}" alt=""></div>
                <div class="shape2"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape2.png') }}" alt=""></div>
                <div class="shape3 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape3.png') }}" alt=""></div>
                <div class="shape4"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape4.png') }}" alt=""></div>

                <div class="container">
                    <div class="main-slider-one__content">
                        <div class="main-slider-one__sub-title">
                            <div class="line"></div>
                            <p>Always Donate For Children's</p>
                        </div>
                        <div class="main-slider-one__title">
                            <h2>Your Kindness Can <br> Light Up Lives</h2>
                        </div>
                        <div class="main-slider-one__text">
                            <p>Join our mission to provide food, shelter, education, and hope to communities in<br>need. Every act of kindness brings us closer to a better world</p>
                        </div>
                        <div class="main-slider-one__btn">
                            <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Main Slider One Single-->

            <!-- Start Main Slider One Single (Slide 2) - Lazy load images -->
            <div class="main-slider-one__single">
                <div class="main-slider-one__bg" data-bg="{{ asset('assets/images/backgrounds/main-slider-v1-img2.jpg') }}"></div>
                <div class="main-slider-one__single-img-bg"></div>
                <div class="main-slider-one__single-img">
                    <img src="{{ asset('assets/images/backgrounds/main-slider-v1-img3.jpg') }}" alt="" loading="lazy">
                </div>
                <div class="shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape1.png') }}" alt="" loading="lazy"></div>
                <div class="shape2"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape2.png') }}" alt="" loading="lazy"></div>
                <div class="shape3 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape3.png') }}" alt="" loading="lazy"></div>
                <div class="shape4"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape4.png') }}" alt="" loading="lazy"></div>

                <div class="container">
                    <div class="main-slider-one__content">
                        <div class="main-slider-one__sub-title">
                            <div class="line"></div>
                            <p>Always Donate For Children's</p>
                        </div>
                        <div class="main-slider-one__title">
                            <h2>Your Kindness Can <br> Light Up Lives</h2>
                        </div>
                        <div class="main-slider-one__text">
                            <p>Join our mission to provide food, shelter, education, and hope to communities in<br>need. Every act of kindness brings us closer to a better world</p>
                        </div>
                        <div class="main-slider-one__btn">
                            <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Main Slider One Single-->

            <!-- Start Main Slider One Single (Slide 3) - Lazy load images -->
            <div class="main-slider-one__single">
                <div class="main-slider-one__bg" data-bg="{{ asset('assets/images/backgrounds/main-slider-v1-img1.jpg') }}"></div>
                <div class="main-slider-one__single-img-bg"></div>
                <div class="main-slider-one__single-img">
                    <img src="{{ asset('assets/images/backgrounds/main-slider-v1-img3.jpg') }}" alt="" loading="lazy">
                </div>
                <div class="shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape1.png') }}" alt="" loading="lazy"></div>
                <div class="shape2"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape2.png') }}" alt="" loading="lazy"></div>
                <div class="shape3 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape3.png') }}" alt="" loading="lazy"></div>
                <div class="shape4"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape4.png') }}" alt="" loading="lazy"></div>

                <div class="container">
                    <div class="main-slider-one__content">
                        <div class="main-slider-one__sub-title">
                            <div class="line"></div>
                            <p>Always Donate For Children's</p>
                        </div>
                        <div class="main-slider-one__title">
                            <h2>Your Kindness Can <br> Light Up Lives</h2>
                        </div>
                        <div class="main-slider-one__text">
                            <p>Join our mission to provide food, shelter, education, and hope to communities in<br>need. Every act of kindness brings us closer to a better world</p>
                        </div>
                        <div class="main-slider-one__btn">
                            <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Main Slider One Single-->

            <!-- Start Main Slider One Single (Slide 4) - Lazy load images -->
            <div class="main-slider-one__single">
                <div class="main-slider-one__bg" data-bg="{{ asset('assets/images/backgrounds/main-slider-v1-img2.jpg') }}"></div>
                <div class="main-slider-one__single-img-bg"></div>
                <div class="main-slider-one__single-img">
                    <img src="{{ asset('assets/images/backgrounds/main-slider-v1-img3.jpg') }}" alt="" loading="lazy">
                </div>
                <div class="shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape1.png') }}" alt="" loading="lazy"></div>
                <div class="shape2"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape2.png') }}" alt="" loading="lazy"></div>
                <div class="shape3 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape3.png') }}" alt="" loading="lazy"></div>
                <div class="shape4"><img src="{{ asset('assets/images/shapes/main-slider-v1-shape4.png') }}" alt="" loading="lazy"></div>

                <div class="container">
                    <div class="main-slider-one__content">
                        <div class="main-slider-one__sub-title">
                            <div class="line"></div>
                            <p>Always Donate For Children's</p>
                        </div>
                        <div class="main-slider-one__title">
                            <h2>Your Kindness Can <br> Light Up Lives</h2>
                        </div>
                        <div class="main-slider-one__text">
                            <p>Join our mission to provide food, shelter, education, and hope to communities in<br>need. Every act of kindness brings us closer to a better world</p>
                        </div>
                        <div class="main-slider-one__btn">
                            <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Main Slider One Single-->
        </div>
    </div>
</section>
<!-- End Main Slider One -->

<!--Start About One-->
<div class="about-one">
    <div class="shape2 float-bob-y"><img src="{{ asset('assets/images/shapes/about-v1-shape2.png') }}" alt="" loading="lazy"></div>
    <div class="container">
        <div class="row">
            <!--Start About One Img-->
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-one__img">
                    <div class="shape1"><img src="{{ asset('assets/images/shapes/about-v1-shape1.png') }}" alt="" loading="lazy"></div>
                    <div class="about-one__img-inner">
                        <div class="about-one__img1">
                            <div class="inner">
                                <img src="{{ asset('assets/images/about/about-v1-img1.jpg') }}" alt="" loading="lazy">
                            </div>
                        </div>
                        <div class="about-one__img2">
                            <img src="{{ asset('assets/images/about/about-v1-img2.jpg') }}" alt="" loading="lazy">
                        </div>
                    </div>
                    <div class="about-one__img-content">
                        <div class="about-one__img-content-inner">
                            <h2>Africa's 186 548+ Children Need School</h2>
                            <div class="btn-box">
                                <a href="{{ route('donor.profile.create') }}">Create Donor Profile</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End About One Img-->

            <!--Start About One Content-->
            <div class="col-xl-6">
                <div class="about-one__content">
                    <div class="sec-title">
                        <div class="sec-title__tagline">
                            <span class="sec-title__tagline__icon">
                                <span class="icon-heart"></span>
                            </span>
                            <h3>About Donatix</h3>
                        </div>
                        <h2 class="sec-title__title">We Are Non-Profit Charity & NGO Organization</h2>
                    </div>
                    <div class="about-one__text">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis.</p>
                    </div>
                    <div class="about-one__feature">
                        <ul class="list-unstyled about-one__feature-list">
                            <li>
                                <div class="icon">
                                    <span class="icon-heart"></span>
                                </div>
                                <div class="text">
                                    <h3>Pure Water</h3>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-heart"></span>
                                </div>
                                <div class="text">
                                    <h3>Medical</h3>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="about-one__btn">
                        <a href="{{ route('about') }}" class="thm-btn">Learn More <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End About One Content-->
        </div>
    </div>
</div>
<!--End About One-->

<!--Start Cause One-->
<section class="cause-one">
    <div class="cause-one__pattern" data-bg="{{ asset('assets/images/pattern/cause-v1-pattern.jpg') }}">
    </div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/cause-v1-shape2.png') }}" alt="" loading="lazy"></div>
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h3>Help the people</h3>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Find The Popular Cause And <br> Donate Them
            </h2>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="cause-one__carousel owl-carousel owl-theme thm-dot-style1">
                    <!--Start Cause One Single-->
                    <div class="cause-one__single">
                        <div class="cause-one__single-inner">
                            <div class="shape1"><img src="{{ asset('assets/images/shapes/cause-v1-shape1.png') }}" alt="" loading="lazy">
                            </div>
                            <div class="cause-one__single-img">
                                <img src="{{ asset('assets/images/resources/cause-v1-img1.jpg') }}" alt="" loading="lazy">
                            </div>
                            <div class="cause-one__single-content">
                                <div class="cause-one__rised-and-progress">
                                    <div class="title-box">
                                        <span class="donation-label">Donation</span>
                                    </div>

                                    <div class="progress-box">
                                        <div class="inner count-box">
                                            <div class="bar">
                                                <div class="bar-inner count-bar" data-percent="95%">
                                                    <div class="count-text">95%</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cause-one__rised-and-goals">
                                        <div class="cause-one__raised">
                                            <span>Raised RM 60,050</span>
                                        </div>
                                        <div class="cause-one__goals">
                                            <span>goal RM 55,000</span>
                                        </div>
                                    </div>
                                </div>
                                <h2><a href="{{ route('donation-details') }}">Helping the Homeless During <br>
                                        Hopeless</a></h2>
                                <div class="btn-box">
                                    <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                            class="icon-diagonal-arrow1"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Cause One Single-->

                    <!--Start Cause One Single-->
                    <div class="cause-one__single">
                        <div class="cause-one__single-inner">
                            <div class="shape1"><img src="{{ asset('assets/images/shapes/cause-v1-shape1.png') }}" alt="" loading="lazy">
                            </div>
                            <div class="cause-one__single-img">
                                <img src="{{ asset('assets/images/resources/cause-v1-img2.jpg') }}" alt="" loading="lazy">
                            </div>
                            <div class="cause-one__single-content">
                                <div class="cause-one__rised-and-progress">
                                    <div class="title-box">
                                        <span class="donation-label">Donation</span>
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
                                            <span>Raised RM 50,050</span>
                                        </div>
                                        <div class="cause-one__goals">
                                            <span>goal RM 45,000</span>
                                        </div>
                                    </div>
                                </div>
                                <h2><a href="{{ route('donation-details') }}">Fighting Hunger with Food <br> Distribution
                                    </a></h2>
                                <div class="btn-box">
                                    <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                            class="icon-diagonal-arrow1"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Cause One Single-->

                    <!--Start Cause One Single-->
                    <div class="cause-one__single">
                        <div class="cause-one__single-inner">
                            <div class="shape1"><img src="{{ asset('assets/images/shapes/cause-v1-shape1.png') }}" alt="" loading="lazy">
                            </div>
                            <div class="cause-one__single-img">
                                <img src="{{ asset('assets/images/resources/cause-v1-img3.jpg') }}" alt="" loading="lazy">
                            </div>
                            <div class="cause-one__single-content">
                                <div class="cause-one__rised-and-progress">
                                    <div class="title-box">
                                        <span class="donation-label">Donation</span>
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
                                            <span>Raised RM 40,050</span>
                                        </div>
                                        <div class="cause-one__goals">
                                            <span>goal RM 35,000</span>
                                        </div>
                                    </div>
                                </div>
                                <h2><a href="{{ route('donation-details') }}">Education for Every Child <br> Matters
                                    </a></h2>
                                <div class="btn-box">
                                    <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                            class="icon-diagonal-arrow1"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Cause One Single-->
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Cause One-->

<!--Start Cta One-->
<section class="cta-one">
    <div class="shape1"><img src="{{ asset('assets/images/shapes/cta-v1-shape1.png') }}" alt="" loading="lazy"></div>
    <div class="shape2 float-bob-y"><img src="{{ asset('assets/images/shapes/cta-v1-shape2.png') }}" alt="" loading="lazy"></div>
    <div class="shape3"><img src="{{ asset('assets/images/shapes/cta-v1-shape3.png') }}" alt="" loading="lazy"></div>
    <div class="shape4"><img src="{{ asset('assets/images/shapes/cta-v1-shape4.png') }}" alt="" loading="lazy"></div>
    <div class="cta-one__bg" data-bg="{{ asset('assets/images/backgrounds/cta-v1-bg.jpg') }}"></div>
    <div class="container">
        <div class="cta-one__inner">
            <div class="cta-one__content">
                <div class="sec-title sec-title-animation animation-style2">
                    <div class="sec-title__tagline">
                        <div class="left-line"></div>
                        <div class="text">
                            <h3>Let's Start Something For Them</h3>
                        </div>
                    </div>
                    <h2 class="sec-title__title title-animation">Giving Has Never Caused Anyone <br> To Become
                        Poor.
                    </h2>
                </div>

                <div class="btn-box">
                    <a href="{{ route('donation') }}" class="thm-btn">View All Donations <span
                            class="icon-diagonal-arrow1"></span></a>
                    <a href="{{ route('donate-now') }}" class="thm-btn">Start Donate Now <span
                            class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>

            <div class="cta-one__round-text wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="cta-one__round-text-inner">
                    <div class="cta-one__curved-circle">
                        PLAY VIDEO PLAY VIDEO PLAY VIDEO PLAY VIDEO
                    </div>

                    <div class="cta-one__video-link">
                        <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                            <div class="cta-one__video-icon">
                                <span class="fa fa-play"></span>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!--End Cta One-->

<!--Start Sliding Text One-->
<section class="sliding-text-one">
    <div class="sliding-text-one__wrap marquee_mode">
        <ul class="sliding-text-one__list">
            <li>
                <h2 data-hover="medical" class="sliding-text-one__title"> medical
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt="" loading="lazy"></h2>
            </li>
            <li>
                <h2 data-hover="education" class="sliding-text-one__title style2"> education
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt="" loading="lazy"></h2>
            </li>
            <li>
                <h2 data-hover="foods" class="sliding-text-one__title"> foods
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt="" loading="lazy"></h2>
            </li>
            <li>
                <h2 data-hover="health" class="sliding-text-one__title style2">health
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt="" loading="lazy"></h2>
            </li>
            <li>
                <h2 data-hover="support" class="sliding-text-one__title">support
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt="" loading="lazy"></h2>
            </li>
            <li>
                <h2 data-hover="donation" class="sliding-text-one__title style2">donation
                    <img src="{{ asset('assets/images/shapes/sliding-text-shape-1.png') }}" alt="" loading="lazy"></h2>
            </li>
        </ul>
    </div>
</section>
<!--End Sliding Text One-->

<!--Start Services One-->
<section class="services-one">
    <div class="shape2 float-bob-y"><img src="{{ asset('assets/images/shapes/services-v1-shape2.png') }}" alt="" loading="lazy"></div>
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h3>Our Services</h3>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">We Are Always Ready To Help <br> The Children
            </h2>
        </div>

        <div class="row">
            <!--Start Services One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="services-one__single">
                    <div class="services-one__single-inner">
                        <div class="services-one__single-icon">
                            <span class="icon-heart"></span>
                        </div>
                        <h3><a href="{{ route('contact') }}">Pure Water</a></h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    </div>
                </div>
            </div>
            <!--End Services One Single-->

            <!--Start Services One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="services-one__single">
                    <div class="services-one__single-inner">
                        <div class="services-one__single-icon">
                            <span class="icon-medical"></span>
                        </div>
                        <h3><a href="{{ route('contact') }}">Medical</a></h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    </div>
                </div>
            </div>
            <!--End Services One Single-->

            <!--Start Services One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="services-one__single">
                    <div class="services-one__single-inner">
                        <div class="services-one__single-icon">
                            <span class="icon-education"></span>
                        </div>
                        <h3><a href="{{ route('contact') }}">Education</a></h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    </div>
                </div>
            </div>
            <!--End Services One Single-->

            <!--Start Services One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="services-one__single">
                    <div class="services-one__single-inner">
                        <div class="services-one__single-icon">
                            <span class="icon-food"></span>
                        </div>
                        <h3><a href="{{ route('contact') }}">Food</a></h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    </div>
                </div>
            </div>
            <!--End Services One Single-->
        </div>
    </div>
</section>
<!--End Services One-->

<!--Start Funfact One-->
<section class="funfact-one">
    <div class="funfact-one__bg" data-bg="{{ asset('assets/images/backgrounds/funfact-v1-bg.jpg') }}"></div>
    <div class="container">
        <div class="row">
            <!--Start Funfact One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="funfact-one__single">
                    <div class="funfact-one__single-inner">
                        <div class="funfact-one__single-icon">
                            <span class="icon-heart"></span>
                        </div>
                        <div class="funfact-one__single-content">
                            <h2><span class="odometer" data-count="2"></span>k+</h2>
                            <p>Happy People</p>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Funfact One Single-->

            <!--Start Funfact One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="funfact-one__single">
                    <div class="funfact-one__single-inner">
                        <div class="funfact-one__single-icon">
                            <span class="icon-donation"></span>
                        </div>
                        <div class="funfact-one__single-content">
                            <h2><span class="odometer" data-count="589"></span>k+</h2>
                            <p>Projects</p>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Funfact One Single-->

            <!--Start Funfact One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="funfact-one__single">
                    <div class="funfact-one__single-inner">
                        <div class="funfact-one__single-icon">
                            <span class="icon-global"></span>
                        </div>
                        <div class="funfact-one__single-content">
                            <h2><span class="odometer" data-count="24"></span>+</h2>
                            <p>Countries</p>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Funfact One Single-->

            <!--Start Funfact One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="funfact-one__single">
                    <div class="funfact-one__single-inner">
                        <div class="funfact-one__single-icon">
                            <span class="icon-volunteer"></span>
                        </div>
                        <div class="funfact-one__single-content">
                            <h2><span class="odometer" data-count="45"></span>M+</h2>
                            <p>People Helped</p>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Funfact One Single-->
        </div>
    </div>
</section>
<!--End Funfact One-->

<!--Start Brand One-->
<section class="brand-one">
    <div class="container">
        <div class="brand-one__title">
            <h2><span>2k+</span> Brands Trust Us</h2>
        </div>
        <div class="brand-one__inner">
            <div class="brand-one__carousel owl-carousel owl-theme">
                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#" aria-label="View brand partner">
                            <img src="{{ asset('assets/images/brand/brand-1-7.png') }}" alt="" loading="lazy">
                            <img src="{{ asset('assets/images/brand/brand-1-1.png') }}" alt="" loading="lazy">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#" aria-label="View brand partner">
                            <img src="{{ asset('assets/images/brand/brand-1-8.png') }}" alt="" loading="lazy">
                            <img src="{{ asset('assets/images/brand/brand-1-2.png') }}" alt="" loading="lazy">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#" aria-label="View brand partner">
                            <img src="{{ asset('assets/images/brand/brand-1-9.png') }}" alt="" loading="lazy">
                            <img src="{{ asset('assets/images/brand/brand-1-3.png') }}" alt="" loading="lazy">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#" aria-label="View brand partner">
                            <img src="{{ asset('assets/images/brand/brand-1-10.png') }}" alt="" loading="lazy">
                            <img src="{{ asset('assets/images/brand/brand-1-4.png') }}" alt="" loading="lazy">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#" aria-label="View brand partner">
                            <img src="{{ asset('assets/images/brand/brand-1-11.png') }}" alt="" loading="lazy">
                            <img src="{{ asset('assets/images/brand/brand-1-5.png') }}" alt="" loading="lazy">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->

                <!--Start Brand One Single-->
                <div class="brand-one__single">
                    <div class="brand-one__single-inner">
                        <a href="#" aria-label="View brand partner">
                            <img src="{{ asset('assets/images/brand/brand-1-12.png') }}" alt="" loading="lazy">
                            <img src="{{ asset('assets/images/brand/brand-1-6.png') }}" alt="" loading="lazy">
                        </a>
                    </div>
                </div>
                <!--End Brand One Single-->
            </div>
        </div>
    </div>
</section>
<!--End Brand One-->

@push('scripts')
<script>
    // Lazy load background images - Optimized for main thread
    (function() {
        var imageObserver = null;
        var observedElements = new WeakSet();
        
        function lazyLoadBackgrounds() {
            if (!('IntersectionObserver' in window)) {
                // Fallback for older browsers
                var elements = document.querySelectorAll('[data-bg]');
                elements.forEach(function(element) {
                    if (!element.classList.contains('bg-loaded')) {
                        var bgUrl = element.getAttribute('data-bg');
                        if (bgUrl) {
                            var img = new Image();
                            img.onload = function() {
                                element.style.backgroundImage = 'url(' + bgUrl + ')';
                                element.classList.add('bg-loaded');
                            };
                            img.src = bgUrl;
                        }
                    }
                });
                return;
            }
            
            // Create observer once and reuse
            if (!imageObserver) {
                imageObserver = new IntersectionObserver(function(entries) {
                    // Process entries in batches using requestIdleCallback
                    var processEntries = function() {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                var element = entry.target;
                                var bgUrl = element.getAttribute('data-bg');
                                
                                if (bgUrl && !element.classList.contains('bg-loaded')) {
                                    // Preload image asynchronously
                                    var img = new Image();
                                    img.onload = function() {
                                        // Use requestAnimationFrame for DOM updates
                                        requestAnimationFrame(function() {
                                            element.style.backgroundImage = 'url(' + bgUrl + ')';
                                            element.classList.add('bg-loaded');
                                        });
                                    };
                                    img.src = bgUrl;
                                    imageObserver.unobserve(element);
                                }
                            }
                        });
                    };
                    
                    // Use requestIdleCallback if available
                    if ('requestIdleCallback' in window) {
                        requestIdleCallback(processEntries, { timeout: 100 });
                    } else {
                        requestAnimationFrame(processEntries);
                    }
                }, {
                    rootMargin: '50px',
                    threshold: 0.01
                });
            }
            
            // Batch observe elements
            var elements = document.querySelectorAll('[data-bg]:not(.bg-loaded)');
            elements.forEach(function(element) {
                if (!observedElements.has(element)) {
                    imageObserver.observe(element);
                    observedElements.add(element);
                }
            });
        }

        // Run when DOM is ready - use requestIdleCallback
        function initLazyLoading() {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    if ('requestIdleCallback' in window) {
                        requestIdleCallback(lazyLoadBackgrounds, { timeout: 2000 });
                    } else {
                        setTimeout(lazyLoadBackgrounds, 100);
                    }
                });
            } else {
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(lazyLoadBackgrounds, { timeout: 2000 });
                } else {
                    setTimeout(lazyLoadBackgrounds, 0);
                }
            }
        }
        
        initLazyLoading();

        // Handle Owl Carousel slide changes - debounced
        var carouselDebounce = null;
        function handleCarouselChange(event) {
            if (carouselDebounce) {
                clearTimeout(carouselDebounce);
            }
            
            carouselDebounce = setTimeout(function() {
                if (typeof jQuery !== 'undefined') {
                    var activeSlide = jQuery(event.target).find('.owl-item.active .main-slider-one__bg[data-bg]');
                    if (activeSlide.length && !activeSlide.hasClass('bg-loaded')) {
                        var bgUrl = activeSlide.attr('data-bg');
                        if (bgUrl) {
                            var img = new Image();
                            img.onload = function() {
                                requestAnimationFrame(function() {
                                    activeSlide.css('background-image', 'url(' + bgUrl + ')').addClass('bg-loaded');
                                });
                            };
                            img.src = bgUrl;
                        }
                    }
                }
            }, 100);
        }

        // Setup carousel listener - delayed to avoid blocking
        document.addEventListener('DOMContentLoaded', function() {
            if ('requestIdleCallback' in window) {
                requestIdleCallback(function() {
                    setTimeout(function() {
                        if (typeof jQuery !== 'undefined' && jQuery('.main-slider__carousel').length) {
                            jQuery('.main-slider__carousel').on('changed.owl.carousel', handleCarouselChange);
                        }
                    }, 1000);
                }, { timeout: 3000 });
            } else {
                setTimeout(function() {
                    if (typeof jQuery !== 'undefined' && jQuery('.main-slider__carousel').length) {
                        jQuery('.main-slider__carousel').on('changed.owl.carousel', handleCarouselChange);
                    }
                }, 1000);
            }
        });
    })();
</script>
@endpush

@endsection
