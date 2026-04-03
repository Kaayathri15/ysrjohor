@extends('layouts.app')

@section('title', 'Welfare Support')
@section('description', 'Our welfare initiatives provide a critical safety net for B40 families and individuals in the Johor Indian community.')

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
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Welfare Support</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Our Impact</li>
                <li>/</li>
                <li>Welfare</li>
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
                        <img src="{{ asset('assets/images/new/welfare.jpg') }}" alt="Compassion in Action" style="border-radius: 20px; max-width: 100%;">
                    </div>
                </div>
            </div>

            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Compassion in Action</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">Strengthening Our <br> Community's Foundation</h2>
                    </div>
                    <div class="about-two__content-text1">
                        <p>Our Welfare pillar is the heartbeat of our mission. It provides a critical safety net for <strong>B40 families and individuals</strong> in the Johor Indian community, ensuring no one is left behind.</p>
                        <br>
                        <p>We provide direct, immediate support to ease financial burdens, address health challenges, and restore dignity when it is needed most.</p>
                    </div>

                    <div class="about-two__content-bottom">
                        <div class="btn-box">
                            <!-- Note: Ensure the 'aid-programs' route exists or update this link -->
                            <a href="{{ url('aid-programs') }}" class="thm-btn">Apply for Aid <span class="icon-diagonal-arrow1"></span></a>
                        </div>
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
                    <h4>What We Do</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Our Welfare Initiatives</h2>
        </div>

        <div class="row justify-content-center">
            
            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-zakat"></span> 
                    </div>
                    <h2>YSR Welfare Fund</h2>
                    <p>Providing direct financial assistance to individuals and families facing sudden hardship, ensuring they have the resources to weather the storm.</p>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-first-aid-kit"></span> 
                    </div>
                    <h2>Medical & Mobility Aid</h2>
                    <p>Supplying wheelchairs, prosthetic limbs, and other essential medical equipment to those who cannot afford them, restoring mobility and independence.</p>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-solidarity"></span> 
                    </div>
                    <h2>Community NGO Support</h2>
                    <p>Partnering with and supporting vital community organizations like the Malaysia Hindu Sangam Negeri Johor to extend our reach.</p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection