@extends('layouts.app')

@section('title', 'Home Two')
@section('description', 'Donatix - Change a Child\'s Life Today. Join our mission to provide food, shelter, education, and hope to communities in need. Every act of kindness brings us closer to a better world.')

@section('content')
<!-- Start Main Slider One -->
<section class="main-slider main-slider-one main-slider-one--two">
    <div class="main-slider-one--two__inner">
        <div class="swiper-container main-slider-one--two__slider">
            <div class="swiper-wrapper">
                <!-- Start Main Slider One Single-->
                <div class="swiper-slide">
                    <div class="main-slider-one__single">
                        <div class="main-slider-one__bg" style="background-image: url({{ asset('assets/images/backgrounds/main-slider-v2-img1.jpg') }});"></div>
                        <div class="shape5 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape1.png') }}" alt=""></div>
                        <div class="shape6 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape2.png') }}" alt=""></div>
                        <div class="shape7 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape3.png') }}" alt=""></div>
                        <div class="shape8 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape4.png') }}" alt=""></div>
                        <div class="shape9 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape5.png') }}" alt=""></div>
                        <div class="shape10 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape6.png') }}" alt=""></div>
                        <div class="shape11 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape7.png') }}" alt=""></div>
                        <div class="shape12 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape8.png') }}" alt=""></div>
                        <div class="shape13 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape9.png') }}" alt=""></div>

                        <div class="container">
                            <div class="main-slider-one__content">
                                <div class="main-slider-one__sub-title">
                                    <div class="line"></div>
                                    <p>Give the Gift of Hope</p>
                                </div>
                                <div class="main-slider-one__title">
                                    <h2>Change a Child's <br> Life Today</h2>
                                </div>
                                <div class="main-slider-one__text">
                                    <p>Join our mission to provide food, shelter, education, and hope to communities in <br> need. Every act of kindness brings us closer to a better world</p>
                                </div>
                                <div class="main-slider-one__btn">
                                    <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>

                                    <div class="btn-two">
                                        <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup thm-btn">
                                            <span class="fa fa-play"></span>
                                            Watch Video
                                        </a>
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
                        <div class="main-slider-one__bg" style="background-image: url({{ asset('assets/images/backgrounds/main-slider-v2-img2.jpg') }});"></div>
                        <div class="shape5 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape1.png') }}" alt=""></div>
                        <div class="shape6 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape2.png') }}" alt=""></div>
                        <div class="shape7 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape3.png') }}" alt=""></div>
                        <div class="shape8 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape4.png') }}" alt=""></div>
                        <div class="shape9 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape5.png') }}" alt=""></div>
                        <div class="shape10 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape6.png') }}" alt=""></div>
                        <div class="shape11 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape7.png') }}" alt=""></div>
                        <div class="shape12 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape8.png') }}" alt=""></div>
                        <div class="shape13 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape9.png') }}" alt=""></div>

                        <div class="container">
                            <div class="main-slider-one__content">
                                <div class="main-slider-one__sub-title">
                                    <div class="line"></div>
                                    <p>Give the Gift of Hope</p>
                                </div>
                                <div class="main-slider-one__title">
                                    <h2>Change a Child's <br> Life Today</h2>
                                </div>
                                <div class="main-slider-one__text">
                                    <p>Join our mission to provide food, shelter, education, and hope to communities in <br> need. Every act of kindness brings us closer to a better world</p>
                                </div>
                                <div class="main-slider-one__btn">
                                    <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>

                                    <div class="btn-two">
                                        <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup thm-btn">
                                            <span class="fa fa-play"></span>
                                            Watch Video
                                        </a>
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
                        <div class="main-slider-one__bg" style="background-image: url({{ asset('assets/images/backgrounds/main-slider-v2-img3.jpg') }});"></div>
                        <div class="shape5 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape1.png') }}" alt=""></div>
                        <div class="shape6 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape2.png') }}" alt=""></div>
                        <div class="shape7 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape3.png') }}" alt=""></div>
                        <div class="shape8 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape4.png') }}" alt=""></div>
                        <div class="shape9 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape5.png') }}" alt=""></div>
                        <div class="shape10 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape6.png') }}" alt=""></div>
                        <div class="shape11 float-bob-x"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape7.png') }}" alt=""></div>
                        <div class="shape12 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape8.png') }}" alt=""></div>
                        <div class="shape13 float-bob-y"><img src="{{ asset('assets/images/shapes/main-slider-v2-shape9.png') }}" alt=""></div>

                        <div class="container">
                            <div class="main-slider-one__content">
                                <div class="main-slider-one__sub-title">
                                    <div class="line"></div>
                                    <p>Give the Gift of Hope</p>
                                </div>
                                <div class="main-slider-one__title">
                                    <h2>Change a Child's <br> Life Today</h2>
                                </div>
                                <div class="main-slider-one__text">
                                    <p>Join our mission to provide food, shelter, education, and hope to communities in <br> need. Every act of kindness brings us closer to a better world</p>
                                </div>
                                <div class="main-slider-one__btn">
                                    <a href="{{ route('contact') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>

                                    <div class="btn-two">
                                        <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup thm-btn">
                                            <span class="fa fa-play"></span>
                                            Watch Video
                                        </a>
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
    <div id="main-slider-one--two__pagination"></div>
</section>
<!-- End Main Slider One -->

<!--Start Feature One-->
<section class="feature-one">
    <div class="feature-one__pattern" style="background-image: url({{ asset('assets/images/pattern/feature-v1-pattern.png') }});"></div>
    <div class="container">
        <div class="row">
            <!--Start Feature One Single-->
            <div class="col-xl-5 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="feature-one__single mr40">
                    <div class="feature-one__single-bg" style="background-image: url({{ asset('assets/images/resources/feature-v1-img1.jpg') }});"></div>
                    <div class="shape1"><img src="{{ asset('assets/images/shapes/feature-v1-shape1.png') }}" alt=""></div>
                    <h2><a href="#">Become a volunteer</a></h2>
                    <p>Provide resources such as reports, infogra educational materials related to the charity's cause. Use a clear and intuitive navigation menu to help users </p>
                    <div class="btn-box">
                        <a href="{{ route('about') }}" class="thm-btn">Learn More <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End Feature One Single-->

            <!--Start Feature One Single-->
            <div class="col-xl-2 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="feature-one__client-box">
                    <div class="feature-one__client-box-pattern" style="background-image: url({{ asset('assets/images/pattern/feature-v1-pattern2.png') }});"></div>
                    <div class="feature-one__client-box-inner">
                        <ul class="feature-one__client-img">
                            <li>
                                <div class="img-box">
                                    <img src="{{ asset('assets/images/resources/why-choose-v1-img3.png') }}" alt="">
                                </div>
                            </li>
                            <li>
                                <div class="img-box">
                                    <img src="{{ asset('assets/images/resources/why-choose-v1-img4.png') }}" alt="">
                                </div>
                            </li>
                            <li>
                                <div class="img-box">
                                    <img src="{{ asset('assets/images/resources/why-choose-v1-img5.png') }}" alt="">
                                </div>
                            </li>
                            <li>
                                <div class="img-box">
                                    <img src="{{ asset('assets/images/resources/why-choose-v1-img6.png') }}" alt="">
                                </div>
                            </li>
                            <li>
                                <div class="icon-box">
                                    <a href="#" aria-label="View more details"><span class="icon-plus"></span></a>
                                </div>
                            </li>
                        </ul>
                        <div class="feature-one__client-text">
                            <h2><span class="odometer" data-count="2"></span><span class="txt">k+</span></h2>
                            <p>Happy People</p>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Feature One Single-->

            <!--Start Feature One Single-->
            <div class="col-xl-5 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="feature-one__single style2 ml40">
                    <div class="feature-one__single-bg" style="background-image: url({{ asset('assets/images/resources/feature-v1-img2.jpg') }});"></div>
                    <div class="shape2"><img src="{{ asset('assets/images/shapes/feature-v1-shape2.png') }}" alt=""></div>
                    <h2><a href="#">Join Us volunteer</a></h2>
                    <p>Provide resources such as reports, infogra educational materials related to the charity's cause. Use a clear and intuitive navigation menu to help users </p>
                    <div class="btn-box">
                        <a href="{{ route('contact') }}" class="thm-btn">Join Us Now <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End Feature One Single-->
        </div>
    </div>
</section>
<!--End Feature One-->

<!--Start About Two-->
<section class="about-two">
    <div class="shape3"><img src="{{ asset('assets/images/shapes/about-v2-shape3.png') }}" alt=""></div>
    <div class="container">
        <div class="row">
            <!--Start About Two Img-->
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__img">
                    <div class="shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/about-v2-shape1.png') }}" alt=""></div>
                    <div class="shape2 rotate-me"><img src="{{ asset('assets/images/shapes/about-v2-shape2.png') }}" alt=""></div>
                    <ul class="about-two__img-list1">
                        <li>
                            <div class="about-two__img-list1-img1">
                                <img src="{{ asset('assets/images/about/about-v2-img1.jpg') }}" alt="">
                            </div>
                        </li>

                        <li>
                            <div class="about-two__img-list1-img2">
                                <img src="{{ asset('assets/images/about/about-v2-img2.jpg') }}" alt="">
                            </div>
                        </li>
                    </ul>

                    <ul class="about-two__img-list2">
                        <li>
                            <div class="about-two__img-list1-img3">
                                <img src="{{ asset('assets/images/about/about-v2-img3.jpg') }}" alt="">
                            </div>
                        </li>

                        <li>
                            <div class="about-two__experiences">
                                <div class="about-two__experiences-inner">
                                    <h2><span class="odometer" data-count="25"></span><span class="txt">+</span></h2>
                                    <p>Years of <br> Experiences</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <!--End About Two Img-->

            <!--Start About Two Content-->
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>About Our Charity</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">We're Creating Hope Where It's Needed Most</h2>
                    </div>
                    <div class="about-two__content-text1">
                        <p>Donatix is a nonprofit organization dedicated to supporting underprivileged children and families through education, nutrition, and emergency relief. Since 1999, we've worked with volunteers, donors, and local partners to bring real,</p>
                    </div>

                    <div class="about-two__content-text2">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="about-two__content-text2-single">
                                    <div class="icon-box">
                                        <span class="icon-solidarity"></span>
                                    </div>
                                    <div class="content-box">
                                        <h3>Trusted Organization</h3>
                                        <p>We help companies develop powerful corporate social</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="about-two__content-text2-single">
                                    <div class="icon-box">
                                        <span class="icon-zakat"></span>
                                    </div>
                                    <div class="content-box">
                                        <h3>Start donating</h3>
                                        <p>We help companies develop powerful corporate social</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="about-two__content-text3">
                        <p>We believe every child deserves love, opportunity, and a future worth dreaming about — and that's what we fight for every day.</p>
                    </div>
                    <div class="about-two__content-bottom">
                        <div class="btn-box">
                            <a href="{{ route('about') }}" class="thm-btn">Discover Now <span class="icon-diagonal-arrow1"></span></a>
                        </div>
                        <div class="contact-info">
                            <div class="icon-box">
                                <span class="icon-telephone"></span>
                            </div>

                            <div class="content-box">
                                <p>Call us any time:</p>
                                <h4><a href="tel:1234567890">+88 0123 654 99</a></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End About Two Content-->
        </div>
    </div>
</section>
<!--End About Two-->

<!--Start Services Two-->
<section class="services-two">
    <div class="shape2"><img src="{{ asset('assets/images/shapes/services-v2-shape2.png') }}" alt=""></div>
    <div class="services-two__pattern" style="background-image: url({{ asset('assets/images/pattern/services-v2-pattern.jpg') }});"></div>
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>What We Do</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Changing lives through care, <br> compassion, and action</h2>
        </div>

        <div class="services-two__carousel owl-carousel owl-theme thm-dot-style2">
            <!--Start Services Two Single-->
            <div class="services-two__single">
                <div class="shape1"><img src="{{ asset('assets/images/shapes/services-v2-shape1.png') }}" alt=""></div>
                <div class="services-two__single-top">
                    <div class="icon-box">
                        <span class="icon-healthy-food"></span>
                    </div>
                    <div class="title-box">
                        <h2><a href="{{ route('donation-details') }}">Healthy Foods</a></h2>
                    </div>
                </div>

                <div class="services-two__single-bottom">
                    <p>Share stories and experi from current volunteers to inspire others to join. Allow user to sign up for volunteer opportunities.</p>
                    <div class="btn-box">
                        <a href="{{ route('donation-details') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End Services Two Single-->
            
            <!--Start Services Two Single-->
            <div class="services-two__single">
                <div class="shape1"><img src="{{ asset('assets/images/shapes/services-v2-shape1.png') }}" alt=""></div>
                <div class="services-two__single-top">
                    <div class="icon-box">
                        <span class="icon-team"></span>
                    </div>
                    <div class="title-box">
                        <h2><a href="{{ route('donation-details') }}">Charity Donate</a></h2>
                    </div>
                </div>

                <div class="services-two__single-bottom">
                    <p>Share stories and experi from current volunteers to inspire others to join. Allow user to sign up for volunteer opportunities.</p>
                    <div class="btn-box">
                        <a href="{{ route('donation-details') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End Services Two Single-->
            
            <!--Start Services Two Single-->
            <div class="services-two__single">
                <div class="shape1"><img src="{{ asset('assets/images/shapes/services-v2-shape1.png') }}" alt=""></div>
                <div class="services-two__single-top">
                    <div class="icon-box">
                        <span class="icon-first-aid-kit"></span>
                    </div>
                    <div class="title-box">
                        <h2><a href="{{ route('donation-details') }}">Treatment Help</a></h2>
                    </div>
                </div>

                <div class="services-two__single-bottom">
                    <p>Share stories and experi from current volunteers to inspire others to join. Allow user to sign up for volunteer opportunities.</p>
                    <div class="btn-box">
                        <a href="{{ route('donation-details') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
            <!--End Services Two Single-->
        </div>
    </div>
</section>
<!--End Services Two-->

<!--Start Help People One-->
<section class="help-people-one">
    <div class="shape1"><img src="{{ asset('assets/images/shapes/help-people-v1-shape1.png') }}" alt=""></div>
    <div class="help-people-one__img1" style="background-image: url({{ asset('assets/images/resources/help-people-v1-img1.jpg') }});">
        <div class="help-people-one__video">
            <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                <div class="help-people-one__video-icon">
                    <span class="icon-play-button-arrowhead"></span>
                    <i class="ripple"></i>
                </div>
            </a>
        </div>

        <div class="help-people-one__img1-title">
            <h2>Watch Now</h2>
        </div>
    </div>
    <div class="container clearfix">
        <div class="help-people-one__inner">
            <div class="help-people-one__content wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="sec-title sec-title-animation animation-style2">
                    <div class="sec-title__tagline">
                        <div class="left-line"></div>
                        <div class="text">
                            <h4>Help the people</h4>
                        </div>
                    </div>
                    <h2 class="sec-title__title title-animation">Donate Now, Give Time, <br> Change Lives</h2>
                </div>
                <div class="help-people-one__content-text1">
                    <p>We help companies develop powerful corporate social responsibility, <br> grantmaking, and employee engagement strategies. Our impact is about <br> more than moving money to where it's needed most</p>
                </div>
                <div class="help-people-one__content-text2">
                    <div class="img-box">
                        <img src="{{ asset('assets/images/resources/help-people-v1-img2.jpg') }}" alt="">
                    </div>
                    <div class="content-box">
                        <h3>Big charity: build school <br> for poor children</h3>
                        <p>Stay informed about our upcoming events and campaigns.</p>

                        <div class="help-people-one__progress">
                            <div class="inner count-box">
                                <div class="bar">
                                    <div class="bar-inner count-bar" data-percent="85%">
                                        <div class="count-text">85%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="help-people-one__rised-and-goals">
                            <div class="help-people-one__raised">
                                <span>RM 5,00.00 Raised</span>
                            </div>
                            <div class="help-people-one__goals">
                                <span>Goal - RM 10,00.00</span>
                            </div>
                        </div>
                        <div class="btn-box">
                            <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Help People One-->

<!--Start Work Process One-->
<section class="work-process-one">
    <div class="shape1 float-bob-y"><img src="{{ asset('assets/images/shapes/work-process-v1-shape3.png') }}" alt=""></div>
    <div class="shape2 float-bob-x"><img src="{{ asset('assets/images/shapes/work-process-v1-shape4.png') }}" alt=""></div>
    <div class="shape3 float-bob-x"><img src="{{ asset('assets/images/shapes/work-process-v1-shape5.png') }}" alt=""></div>
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Work Process</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">How We Proceed with Donations</h2>
        </div>
        <div class="row">
            <!--Start Work Process One Single-->
            <div class="col-xl-3 col-lg-3 col-md-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="work-process-one__single mb0 text-center">
                    <div class="shape4"></div>
                    <div class="work-process-one__single-count-text">
                        <h2>01</h2>
                    </div>
                    <h2><a href="#">Identify the Need</a></h2>
                    <p>To inform and engage potential donors and supporters about the charity's and the cause it supports.</p>
                    <div class="work-process-one__single-icon">
                        <div class="work-process-one__single-icon-bg" style="background-image: url({{ asset('assets/images/shapes/work-process-v1-shape1.png') }});"></div>
                        <div class="work-process-one__single-icon-inner">
                            <span class="icon-charity"></span>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Work Process One Single-->
            
            <!--Start Work Process One Single-->
            <div class="col-xl-3 col-lg-3 col-md-6 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="work-process-one__single style2 text-center">
                    <div class="shape5"></div>
                    <div class="work-process-one__single-icon">
                        <div class="work-process-one__single-icon-bg" style="background-image: url({{ asset('assets/images/shapes/work-process-v1-shape2.png') }});"></div>
                        <div class="work-process-one__single-icon-inner">
                            <span class="icon-donation"></span>
                        </div>
                    </div>
                    <div class="work-process-one__single-count-text">
                        <h2>02</h2>
                    </div>
                    <h2><a href="#">Plan the Program</a></h2>
                    <p>To inform and engage potential donors and supporters about the charity's and the cause it supports.</p>
                </div>
            </div>
            <!--End Work Process One Single-->
            
            <!--Start Work Process One Single-->
            <div class="col-xl-3 col-lg-3 col-md-6 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="work-process-one__single mb0 text-center">
                    <div class="shape6"></div>
                    <div class="work-process-one__single-count-text">
                        <h2>03</h2>
                    </div>
                    <h2><a href="#">Deliver the Help</a></h2>
                    <p>To inform and engage potential donors and supporters about the charity's and the cause it supports.</p>
                    <div class="work-process-one__single-icon">
                        <div class="work-process-one__single-icon-bg" style="background-image: url({{ asset('assets/images/shapes/work-process-v1-shape1.png') }});"></div>
                        <div class="work-process-one__single-icon-inner">
                            <span class="icon-delivery-service"></span>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Work Process One Single-->
            
            <!--Start Work Process One Single-->
            <div class="col-xl-3 col-lg-3 col-md-6 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="work-process-one__single style2 text-center">
                    <div class="work-process-one__single-icon">
                        <div class="work-process-one__single-icon-bg" style="background-image: url({{ asset('assets/images/shapes/work-process-v1-shape2.png') }});"></div>
                        <div class="work-process-one__single-icon-inner">
                            <span class="icon-money"></span>
                        </div>
                    </div>
                    <div class="work-process-one__single-count-text">
                        <h2>04</h2>
                    </div>
                    <h2><a href="#">Monitor & Grow</a></h2>
                    <p>To inform and engage potential donors and supporters about the charity's and the cause it supports.</p>
                </div>
            </div>
            <!--End Work Process One Single-->
        </div>
    </div>
</section>
<!--End Work Process One-->

<!--Start Funfact One-->
<section class="funfact-one funfact-one--two">
    <div class="shape2 float-bob-y"><img src="{{ asset('assets/images/shapes/funfact-v2-shape1.png') }}" alt=""></div>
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

<!--Start Brand One-->
<section class="brand-one">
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

@endsection
