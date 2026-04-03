@extends('layouts.app')

@section('title', 'Entrepreneurship Program')
@section('description', 'Fostering sustainable self-reliance through capital, equipment, and support for aspiring business owners.')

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
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Entrepreneurship Program</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Our Impact</li>
                <li>/</li>
                <li>Entrepreneurship</li>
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
                        <img src="{{ asset('assets/images/new/mechanic.jpg') }}" alt="Building Self Reliance" style="border-radius: 20px; max-width: 100%;">
                    </div>
                </div>
            </div>

            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Building Self-Reliance</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">Powering Small <br> Business Success</h2>
                    </div>
                    <div class="about-two__content-text1">
                        <p>We believe in the power of entrepreneurship to foster sustainable self-reliance and create generational wealth. This pillar provides aspiring business owners with the <strong>capital, equipment, and support</strong> needed to thrive.</p>
                        <br>
                        <p>Whether you are launching a new venture or upgrading an existing one, we are here to help you excel in your craft.</p>
                    </div>

                    <div class="about-two__content-bottom">
                        <div class="btn-box">
                            <a href="{{ url('aid-programs') }}" class="thm-btn">Apply for Grant <span class="icon-diagonal-arrow1"></span></a>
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
                    <h4>How We Support</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Our Entrepreneurship Initiatives</h2>
        </div>

        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-setting"></span> </div>
                    <h2>Equipment Aid</h2>
                    <p>Providing modern tools and equipment to help local mechanics and tradesmen expand their business capacity.</p>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-grocery"></span> </div>
                    <h2>Catering & Food Service</h2>
                    <p>Supplying commercial-grade kitchen equipment to catering start-ups and home-based food businesses to boost production.</p>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-shop"></span> </div>
                    <h2>Business Upgrades</h2>
                    <p>Assisting operators, such as college canteen owners, with new equipment to better serve students and improve efficiency.</p>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-presentation"></span> </div>
                    <h2>Skills Development Grants</h2>
                    <p>Providing funds for Women's Skill Learning Centres and Science Learning Centres to invest in community-wide skills.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection