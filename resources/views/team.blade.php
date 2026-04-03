@extends('layouts.app')

@section('title', 'Our Team - Foundations Digital Platform')
@section('description', 'Meet our dedicated volunteers and team members who work tirelessly to make a difference in the community.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Volunteers</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Volunteers</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Team Two-->
<section class="team-one team-one--two">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Our Volunteer</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Meet The Constructive Volunteer
            </h2>
        </div>
        <div class="row">
            <!--Start Team One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <div class="inner">
                            <img src="{{ asset('assets/images/team/team-v1-img2.jpg') }}" alt="">
                        </div>
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2><a href="{{ route('team-details') }}">Daniel Thomas</a></h2>
                                <p>Volunteer</p>
                            </div>
                        </div>
                        <div class="team-two__social">
                            <span class="icon-plus"></span>
                            <ul class="clearfix">
                                <li>
                                    <a href="#" aria-label="Visit Facebook profile">
                                        <i class="icon-facebook-app-symbol"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Twitter profile">
                                        <i class="icon-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Instagram profile">
                                        <i class="icon-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Team One Single-->

            <!--Start Team One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInDown" data-wow-delay=".3s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <div class="inner">
                            <img src="{{ asset('assets/images/team/team-v1-img1.jpg') }}" alt="">
                        </div>
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2><a href="{{ route('team-details') }}">Annette Black</a></h2>
                                <p>Volunteer</p>
                            </div>
                        </div>
                        <div class="team-two__social">
                            <span class="icon-plus"></span>
                            <ul class="clearfix">
                                <li>
                                    <a href="#" aria-label="Visit Facebook profile">
                                        <i class="icon-facebook-app-symbol"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Twitter profile">
                                        <i class="icon-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Instagram profile">
                                        <i class="icon-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Team One Single-->

            <!--Start Team One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <div class="inner">
                            <img src="{{ asset('assets/images/team/team-v1-img3.jpg') }}" alt="">
                        </div>
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2><a href="{{ route('team-details') }}">Albert Flores</a></h2>
                                <p>Volunteer</p>
                            </div>
                        </div>
                        <div class="team-two__social">
                            <span class="icon-plus"></span>
                            <ul class="clearfix">
                                <li>
                                    <a href="#" aria-label="Visit Facebook profile">
                                        <i class="icon-facebook-app-symbol"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Twitter profile">
                                        <i class="icon-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Instagram profile">
                                        <i class="icon-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Team One Single-->

            <!--Start Team One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInDown" data-wow-delay=".3s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <div class="inner">
                            <img src="{{ asset('assets/images/team/team-v1-img4.jpg') }}" alt="">
                        </div>
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2><a href="{{ route('team-details') }}">Jessica Lauren</a></h2>
                                <p>Volunteer</p>
                            </div>
                        </div>
                        <div class="team-two__social">
                            <span class="icon-plus"></span>
                            <ul class="clearfix">
                                <li>
                                    <a href="#" aria-label="Visit Facebook profile">
                                        <i class="icon-facebook-app-symbol"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Twitter profile">
                                        <i class="icon-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Instagram profile">
                                        <i class="icon-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Team One Single-->

            <!--Start Team One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <div class="inner">
                            <img src="{{ asset('assets/images/team/team-v1-img5.jpg') }}" alt="">
                        </div>
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2><a href="{{ route('team-details') }}">Jenny Wilson</a></h2>
                                <p>Volunteer</p>
                            </div>
                        </div>
                        <div class="team-two__social">
                            <span class="icon-plus"></span>
                            <ul class="clearfix">
                                <li>
                                    <a href="#" aria-label="Visit Facebook profile">
                                        <i class="icon-facebook-app-symbol"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Twitter profile">
                                        <i class="icon-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Instagram profile">
                                        <i class="icon-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Team One Single-->

            <!--Start Team One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInDown" data-wow-delay=".3s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <div class="inner">
                            <img src="{{ asset('assets/images/team/team-v1-img6.jpg') }}" alt="">
                        </div>
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2><a href="{{ route('team-details') }}">Robert Fox</a></h2>
                                <p>Volunteer</p>
                            </div>
                        </div>
                        <div class="team-two__social">
                            <span class="icon-plus"></span>
                            <ul class="clearfix">
                                <li>
                                    <a href="#" aria-label="Visit Facebook profile">
                                        <i class="icon-facebook-app-symbol"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Twitter profile">
                                        <i class="icon-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Instagram profile">
                                        <i class="icon-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Team One Single-->

            <!--Start Team One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <div class="inner">
                            <img src="{{ asset('assets/images/team/team-v1-img7.jpg') }}" alt="">
                        </div>
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2><a href="{{ route('team-details') }}">Cameron Williamson</a></h2>
                                <p>Volunteer</p>
                            </div>
                        </div>
                        <div class="team-two__social">
                            <span class="icon-plus"></span>
                            <ul class="clearfix">
                                <li>
                                    <a href="#" aria-label="Visit Facebook profile">
                                        <i class="icon-facebook-app-symbol"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Twitter profile">
                                        <i class="icon-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Instagram profile">
                                        <i class="icon-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Team One Single-->

            <!--Start Team One Single-->
            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInDown" data-wow-delay=".3s">
                <div class="team-one__single">
                    <div class="team-one__single-img">
                        <div class="inner">
                            <img src="{{ asset('assets/images/team/team-v1-img8.jpg') }}" alt="">
                        </div>
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2><a href="{{ route('team-details') }}">Leslie Alexander</a></h2>
                                <p>Volunteer</p>
                            </div>
                        </div>
                        <div class="team-two__social">
                            <span class="icon-plus"></span>
                            <ul class="clearfix">
                                <li>
                                    <a href="#" aria-label="Visit Facebook profile">
                                        <i class="icon-facebook-app-symbol"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Twitter profile">
                                        <i class="icon-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" aria-label="Visit Instagram profile">
                                        <i class="icon-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Team One Single-->
        </div>
    </div>
</section>
<!--End Team Two-->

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
