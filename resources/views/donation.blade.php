@extends('layouts.app')

@section('title', 'Donations - Foundations Digital Platform')
@section('description', 'Find The Popular Cause And Donate Them - Help the people through our donation platform')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Donations</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Donations</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Cause One-->
<section class="cause-one cause-one--cause">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Help the people</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Find The Popular Cause And <br> Donate Them
            </h2>
        </div>

        <div class="row">

            <!--Start Cause One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="cause-one__single">
                    <div class="cause-one__single-inner">
                        <div class="shape1"><img src="{{ asset('assets/images/shapes/cause-v1-shape1.png') }}" alt="">
                        </div>
                        <div class="cause-one__single-img">
                            <img src="{{ asset('assets/images/resources/cause-v1-img1.jpg') }}" alt="">
                        </div>
                        <div class="cause-one__single-content">
                            <h2><a href="{{ route('contact') }}">Helping the Homeless During <br> Hopeless</a>
                            </h2>
                            <div class="btn-box">
                                <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Cause One Single-->

            <!--Start Cause One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="cause-one__single">
                    <div class="cause-one__single-inner">
                        <div class="shape1"><img src="{{ asset('assets/images/shapes/cause-v1-shape1.png') }}" alt="">
                        </div>
                        <div class="cause-one__single-img">
                            <img src="{{ asset('assets/images/resources/cause-v1-img2.jpg') }}" alt="">
                        </div>
                        <div class="cause-one__single-content">
                            <h2><a href="{{ route('contact') }}">Fighting Hunger with Food <br> Distribution
                                    Drives</a></h2>
                            <div class="btn-box">
                                <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Cause One Single-->

            <!--Start Cause One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="cause-one__single">
                    <div class="cause-one__single-inner">
                        <div class="shape1"><img src="{{ asset('assets/images/shapes/cause-v1-shape1.png') }}" alt="">
                        </div>
                        <div class="cause-one__single-img">
                            <img src="{{ asset('assets/images/resources/cause-v1-img3.jpg') }}" alt="">
                        </div>
                        <div class="cause-one__single-content">
                            <h2><a href="{{ route('contact') }}">Providing Medical Aid to <br> Undeserved Areas
                                </a></h2>
                            <div class="btn-box">
                                <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Cause One Single-->

            <!--Start Cause One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="cause-one__single">
                    <div class="cause-one__single-inner">
                        <div class="shape1"><img src="{{ asset('assets/images/shapes/cause-v1-shape1.png') }}" alt="">
                        </div>
                        <div class="cause-one__single-img">
                            <img src="{{ asset('assets/images/resources/cause-v1-img4.jpg') }}" alt="">
                        </div>
                        <div class="cause-one__single-content">
                            <h2><a href="{{ route('contact') }}">Assisting the Homeless in <br> Times of
                                    Hopelessness</a></h2>
                            <div class="btn-box">
                                <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Cause One Single-->

            <!--Start Cause One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="cause-one__single">
                    <div class="cause-one__single-inner">
                        <div class="shape1"><img src="{{ asset('assets/images/shapes/cause-v1-shape1.png') }}" alt="">
                        </div>
                        <div class="cause-one__single-img">
                            <img src="{{ asset('assets/images/resources/cause-v1-img5.jpg') }}" alt="">
                        </div>
                        <div class="cause-one__single-content">
                            <h2><a href="{{ route('contact') }}">Aiding the Homeless When <br> Things Seem
                                    Hopeless</a></h2>
                            <div class="btn-box">
                                <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Cause One Single-->

            <!--Start Cause One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="cause-one__single">
                    <div class="cause-one__single-inner">
                        <div class="shape1"><img src="{{ asset('assets/images/shapes/cause-v1-shape1.png') }}" alt="">
                        </div>
                        <div class="cause-one__single-img">
                            <img src="{{ asset('assets/images/resources/cause-v1-img6.jpg') }}" alt="">
                        </div>
                        <div class="cause-one__single-content">
                            <h2><a href="{{ route('contact') }}">While Hopeless, Assisting the <br> Homeless
                                </a></h2>
                            <div class="btn-box">
                                <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Cause One Single-->
        </div>
    </div>
</section>
<!--End Cause One-->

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