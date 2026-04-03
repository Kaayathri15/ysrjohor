@extends('layouts.app')

@section('title', 'Home')
@section('description', 'Yayasan Sultanah Rogayah - A Royal Foundation uplifting the Indian Community of Johor through Welfare, Education, and Entrepreneurship.')

@section('content')
<!-- Start Main Slider One -->
<section class="main-slider main-slider-one">
    <div class="main-slider-one__inner">
        <div class="main-slider__carousel owl-carousel owl-theme">
            <div class="main-slider-one__single">
                <div class="main-slider-one__bg" style="background-image: url({{ asset('assets/images/backgrounds/main-slider-v1-img1.jpg') }});"></div>
                <div class="main-slider-one__single-img-bg"></div>
                <div class="main-slider-one__single-img">
                    <img src="{{ asset('assets/images/new/hero-sultan.jpg') }}" alt="H.M. Sultan Ibrahim"> 
                </div>
                
                <div class="container">
                    <div class="main-slider-one__content">
                        <div class="main-slider-one__sub-title">
                            <div class="line"></div>
                            <p>Uplifting the Indian Community of Johor</p>
                        </div>
                        <div class="main-slider-one__title">
                            <h2>A Royal Foundation, <br> A Sacred Mandate</h2>
                        </div>
                        <div class="main-slider-one__text">
                            <p>Over RM 10 Million in Aid Deployed to Empower and Support Bangsa Johor.</p>
                        </div>
                        <div class="main-slider-one__btn">
                            <a href="{{ route('how-to-apply') }}" class="thm-btn">GET HELP <span class="icon-diagonal-arrow1"></span></a>
                            <a href="{{ route('donate-now') }}" class="thm-btn" style="margin-left: 15px; background-color: #ffaa00;">DONATE NOW <span class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Main Slider One -->

<!--Start About One-->
<div class="about-one">
    <div class="shape2 float-bob-y"><img src="{{ asset('assets/images/shapes/about-v1-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-one__img">
                    <div class="shape1"><img src="{{ asset('assets/images/shapes/about-v1-shape1.png') }}" alt=""></div>
                    <div class="about-one__img-inner">
                        <div class="about-one__img1">
                            <div class="inner">
                                <img src="{{ asset('assets/images/new/sultan-potrait-2.jpg') }}" alt="YSR Foundation Launch">
                            </div>
                        </div>
                        <div class="about-one__img2">
                            <img src="{{ asset('assets/images/new/sultan-potrait.jpg') }}" alt="Sultanah Rogayah">
                        </div>
                    </div>
                    <div class="about-one__img-content">
                        <div class="about-one__img-content-inner">
                            <!-- UPDATED SECTION: Smaller text for the Establishment date -->
                            <p style="font-size: 15px; line-height: 1.5; font-weight: 700; color: #ffffff; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                                Established on 23rd March 2015 in conjunction with the coronation of Sultan of Johor.
                            </p>
                            <div class="btn-box">
                                <a href="{{ route('about') }}">Read Our History</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-one__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Who We Are</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">Our Heritage, <br> Our Commitment.</h2>
                    </div>
                    <div class="about-one__content-text">
                        <p>Established on June 26, 2016, by His Majesty Sultan Ibrahim ibni Almarhum Sultan Iskandar, Yayasan Sultanah Rogayah (YSR) is more than a foundation; it is a profound link to history. We hold a unique and sacred mandate: to serve the Indian Community of Johor.</p>
                    </div>

                    <div class="about-one__tab tab-box">
                        <ul class="tabs-button-box clearfix">
                            <li data-tab="#heritage" class="tab-btn-item active-btn">
                                <h3>Our Heritage</h3>
                            </li>
                            <li data-tab="#mandate" class="tab-btn-item">
                                <h3>Royal Mandate</h3>
                            </li>
                            <li data-tab="#vision" class="tab-btn-item">
                                <h3>Our Vision</h3>
                            </li>
                        </ul>

                        <div class="tabs-content tabs-content-box">
                            <div class="tab tab-active" id="heritage">
                                <div class="about-one__single-tab">
                                    <div class="about-one__single-tab-inner">
                                        <div class="about-one__single-tab-text1">
                                            <div class="icon-box">
                                                <span class="icon-checked"></span>
                                            </div>
                                            <div class="text-box">
                                                <p>Named in honour of <span>Sultanah Rogayah</span>, the wife of Almarhum Sultan Ibrahim, who was herself of Indian descent.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab" id="mandate">
                                <div class="about-one__single-tab">
                                    <div class="about-one__single-tab-inner">
                                        <div class="about-one__single-tab-text1">
                                            <div class="icon-box">
                                                <span class="icon-checked"></span>
                                            </div>
                                            <div class="text-box">
                                                <p>Guided by His Majesty's decree that our work must "stand alone," be free of any political agenda, and be focused solely on the people.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab" id="vision">
                                <div class="about-one__single-tab">
                                    <div class="about-one__single-tab-inner">
                                        <div class="about-one__single-tab-text1">
                                            <div class="icon-box">
                                                <span class="icon-checked"></span>
                                            </div>
                                            <div class="text-box">
                                                <p>To enact the vision of <span>Muafakat Bangsa Johor</span>, ensuring the Indian community is supported, uplifted, and united in harmony.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="about-one__content-bottom">
                        <div class="btn-box">
                            <a href="{{ route('about') }}" class="thm-btn">Discover More <span class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--End About One-->

<!--Start Cta One-->
<section class="cta-one">
    <div class="cta-one__bg" style="background-image: url({{ asset('assets/images/backgrounds/cta-v1-bg.jpg') }});"></div>
    <div class="container">
        <div class="cta-one__inner">
            <div class="cta-one__content">
                <div class="sec-title sec-title-animation animation-style2">
                    <div class="sec-title__tagline">
                        <div class="left-line"></div>
                        <div class="text">
                            <h4>Join Our Mission</h4>
                        </div>
                    </div>
                    <h2 class="sec-title__title title-animation">Empower a Community. <br> Support Bangsa Johor.</h2>
                </div>

                <div class="btn-box">
                    <a href="{{ route('donate-now') }}" class="thm-btn">DONATE NOW <span class="icon-diagonal-arrow1"></span></a>
                    <a href="{{ route('contact') }}" class="thm-btn" style="background: transparent; border: 2px solid white; margin-left: 10px;">BECOME A VOLUNTEER <span class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Cta One-->

<!--Start Sliding Text One-->
<section class="sliding-text-one">
    <div class="sliding-text-one__wrap">
        <ul class="sliding-text-one__list marquee_mode">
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
        </ul>
    </div>
</section>
<!--End Sliding Text One-->

<!--Start Services One-->
<section class="services-one">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Our Three Pillars of Action</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">We fulfill our mandate through <br> three focused support channels</h2>
        </div>

        <div class="row">
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-solidarity"></span> </div>
                    <h2><a href="{{ route('welfare') }}">WELFARE</a></h2>
                    <p>Providing a vital safety net for B40 families and individuals. We offer direct aid to ease financial burdens and restore dignity, ensuring no one is left behind.</p>
                    <div class="btn-box">
                        <a href="{{ route('welfare') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-mortarboard"></span>
                    </div>
                    <h2><a href="{{ route('education') }}">EDUCATION</a></h2>
                    <p>Unlocking the potential of the next generation. We remove financial barriers by providing funding, and resources for university level.</p>
                    <div class="btn-box">
                        <a href="{{ route('education') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-briefcase"></span> </div>
                    <h2><a href="{{ route('entrepreneurship') }}">ENTREPRENEURSHIP</a></h2>
                    <p>Building a future of self-reliance. We empower small business owners with the equipment and capital needed to launch, grow, and thrive.</p>
                    <div class="btn-box">
                        <a href="{{ route('entrepreneurship') }}">View Details <span class="icon-diagonal-arrow1"></span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Services One-->

<!--Start Why Choose One-->
<section class="why-choose-one">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="why-choose-one__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>A Flagship Commitment</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">The Final Rites <br> Construction Project</h2>
                    </div>

                    <div class="why-choose-one__content-text1">
                        <p>YSR is undertaking the construction of a modern, dignified Final Rites site in Mukim Plentong. This monumental project answers a long-held prayer of the community, demonstrating our deep, long-term commitment to serving its most profound needs.</p>
                    </div>

                    <div class="why-choose-one__content-text3">
                        <div class="btn-box">
                            <a href="{{ route('major-projects') }}" class="thm-btn">VIEW PROJECT PROGRESS <span class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="why-choose-one__img clearfix">
                    <div class="why-choose-one__img1">
                        <div class="inner">
                            <img src="{{ asset('assets/images/new/final-rites.jpg') }}" alt="Final Rites Project">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Why Choose One-->

<!--Start Approch One-->
<section class="approch-one">
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/approch-v1-shape1.png') }}" alt=""></div>
    <div class="shape2 float-bob-y"><img src="{{ asset('assets/images/shapes/approch-v1-shape2.png') }}" alt=""></div>
    <div class="shape3 float-bob-y"><img src="{{ asset('assets/images/shapes/approch-v1-shape3.png') }}" alt=""></div>
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Our Guiding Principles</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Guided by Royal Mandate, <br> Governed by Integrity</h2>
        </div>

        <div class="approch-one__tab tab-box-two">
            <ul class="tabs-button-box clearfix">
                <li data-tab="#non-political" class="tab-btn-item active-btn">
                    <h3>Non-Political Mandate</h3>
                </li>
                <li data-tab="#expert-board" class="tab-btn-item">
                    <h3>Expert Leadership</h3>
                </li>
                <li data-tab="#transparency" class="tab-btn-item">
                    <h3>Transparency</h3>
                </li>
            </ul>

            <div class="approch-one__tabs-content-inner">
                <div class="tabs-content tabs-content-box">
                    
                    <div class="tab tab-active" id="non-political">
                        <div class="approch-one__single-tab">
                            <div class="approch-one__single-tab-inner">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="approch-one__single-content">
                                            <div class="approch-one__single-content-text1">
                                                <h2>Standing Alone for the People</h2>
                                                <p>As decreed by His Majesty, YSR stands independent. We are free from political agendas, focusing solely on the welfare of the Indian community in Johor. Our work "stands alone" to ensure aid is distributed fairly and respectfully.</p>
                                            </div>
                                            <div class="approch-one__single-content-text2">
                                                <div class="row">
                                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                                        <ul class="approch-one__single-content-text2-list">
                                                            <li><p><span class="icon-checked-1"></span> Independent Operation</p></li>
                                                            <li><p><span class="icon-checked-1"></span> Unbiased Support</p></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                                        <ul class="approch-one__single-content-text2-list">
                                                            <li><p><span class="icon-checked-1"></span> Community Focused</p></li>
                                                            <li><p><span class="icon-checked-1"></span> Royal Oversight</p></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="approch-one__single-content-btn">
                                                <a href="#" class="thm-btn">Read the Mandate <span class="icon-diagonal-arrow1"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="approch-one__single-img">
                                            <img src="{{ asset('assets/images/new/standalone.jpg') }}" alt="Royal Mandate">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab" id="expert-board">
                        <div class="approch-one__single-tab">
                            <div class="approch-one__single-tab-inner">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="approch-one__single-content">
                                            <div class="approch-one__single-content-text1">
                                                <h2>Led by Professionals, Not Politicians</h2>
                                                <p>Our Board of Directors is comprised of distinguished professionals, doctors, and lawyers—not politicians. This ensures that every strategic decision is made with expert oversight, integrity, and a focus on effective results.</p>
                                            </div>
                                            <div class="approch-one__single-content-text2">
                                                <div class="row">
                                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                                        <ul class="approch-one__single-content-text2-list">
                                                            <li><p><span class="icon-checked-1"></span> Subject Matter Experts</p></li>
                                                            <li><p><span class="icon-checked-1"></span> Strategic Oversight</p></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                                        <ul class="approch-one__single-content-text2-list">
                                                            <li><p><span class="icon-checked-1"></span> Ethical Governance</p></li>
                                                            <li><p><span class="icon-checked-1"></span> Professional Staff</p></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="approch-one__single-content-btn">
                                                <a href="{{ route('governance') }}" class="thm-btn">Meet the Board <span class="icon-diagonal-arrow1"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="approch-one__single-img">
                                            <img src="{{ asset('assets/images/new/experts.jpg') }}" alt="Board of Directors">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab" id="transparency">
                        <div class="approch-one__single-tab">
                            <div class="approch-one__single-tab-inner">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="approch-one__single-content">
                                            <div class="approch-one__single-content-text1">
                                                <h2>Accountability in Action</h2>
                                                <p>We execute our mission with efficiency and full transparency. We act as a bridge between the State Government and the community, ensuring that every ringgit is managed to maximize impact for the Bangsa Johor.</p>
                                            </div>
                                            <div class="approch-one__single-content-text2">
                                                <div class="row">
                                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                                        <ul class="approch-one__single-content-text2-list">
                                                            <li><p><span class="icon-checked-1"></span> Audited Financials</p></li>
                                                            <li><p><span class="icon-checked-1"></span> Direct Aid Deployment</p></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-6">
                                                        <ul class="approch-one__single-content-text2-list">
                                                            <li><p><span class="icon-checked-1"></span> Accountable Management</p></li>
                                                            <li><p><span class="icon-checked-1"></span> Impact Reporting</p></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="approch-one__single-content-btn">
                                                <a href="#" class="thm-btn">Our Management <span class="icon-diagonal-arrow1"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="approch-one__single-img">
                                            <img src="{{ asset('assets/images/new/accounts.jpg') }}" alt="Transparency in Action">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Approch One-->

<!--Start Funfact One-->
<section class="funfact-one">
    <div class="container">
        <div class="funfact-one__inner">
            <ul class="row funfact-one__box">
                <li class="col-xl-4 col-lg-4 col-md-6 funfact-one__single wow fadeInLeft">
                    <div class="funfact-one__single-inner">
                        <h2>RM <span class="odometer" data-count="10"></span>M<span class="plus">+</span></h2>
                        <p>Aid Deployed</p>
                    </div>
                </li>

                <li class="col-xl-4 col-lg-4 col-md-6 funfact-one__single clr2 wow fadeInRight">
                    <div class="funfact-one__single-inner">
                        <h2><span class="odometer" data-count="2016"></span></h2>
                        <p>Established Year</p>
                    </div>
                </li>

                <li class="col-xl-4 col-lg-4 col-md-6 funfact-one__single wow fadeInLeft">
                    <div class="funfact-one__single-inner">
                        <h2><span class="odometer" data-count="3"></span></h2>
                        <p>Core Pillars</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>
<!--End Funfact One-->

<!--Start Testimonial One-->
<section class="testimonial-one">
    <div class="testimonial-one__pattern" style="background-image: url({{ asset('assets/images/pattern/testimonial-v1-pattern.jpg') }});"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-5 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="testimonial-one__img">
                    <div class="testimonial-one__img-inner">
                        <img src="{{ asset('assets/images/new/tuanku-vision.jpg') }}" alt="His Majesty Sultan Ibrahim">
                    </div>
                </div>
            </div>

            <div class="col-xl-7">
                <div class="testimonial-one__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Our Guiding Philosophy</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">The Vision of <br> His Majesty Sultan Ibrahim</h2>
                    </div>

                    <div class="testimonial-one__single">
                        <div class="testimonial-one__single-quote">
                            <span class="icon-ux"></span>
                        </div>
                        <p>“As I always remind all the people of Johor, I am firm with the nature of the Muafakat Bangsa Johor (Johor Unity Consensus)... Do not let anyone or any party divide this Muafakat Johor.”</p>
                        
                        <div class="author-info">
                            <div class="text-box">
                                <h2>His Majesty Sultan Ibrahim</h2>
                                <p>ibni Almarhum Sultan Iskandar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Testimonial One-->


@endsection