@extends('layouts.app')

@section('title', 'Management Team')
@section('description', 'Meet the dedicated management team driving the mission of Yayasan Sultanah Rogayah.')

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
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Our Management Team</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>About Us</li>
                <li>/</li>
                <li>Management</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<section class="about-two" style="padding-bottom: 0;">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Operational Excellence</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">The Dedicated Team <br> Driving Our Daily Mission.</h2>
            <div class="text" style="max-width: 800px; margin: 30px auto 0;">
                <p>Our strategy is executed every day by a professional management team committed to efficiency, transparency, and, above all, impactful service to the community. They act as the primary point of contact for beneficiaries and partners, ensuring our Royal Mandate is translated into real-world action.</p>
            </div>
        </div>
    </div>
</section>

<!--Start Team Two-->
<section class="team-one page-team">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".1s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/Arvin.jpg') }}" alt="Arvindran K Pakiasamy">
                    </div>
                    <div class="team-one__single-content">
                        <div class="text-box">
                            <h2>Arvindran K Pakiasamy</h2>
                            <p class="subtitle">General Manager</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInDown" data-wow-delay=".2s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/Raman.jpg') }}" alt="Ramacchandaran Periasamy">
                    </div>
                    <div class="team-one__single-content">
                        <div class="text-box">
                            <h2>Ramacchandaran Periasamy</h2>
                            <p class="subtitle">Secretary & Finance</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/ros.png') }}" alt="Roslind Yesudian">
                    </div>
                    <div class="team-one__single-content">
                        <div class="text-box">
                            <h2>Roslind Yesudian</h2>
                            <p class="subtitle">Human Resources, Admin & Management</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!--End Team Two-->
@endsection