@extends('layouts.app')

@section('title', 'Team Details - Foundations Digital Platform')
@section('description', 'Learn more about our dedicated volunteer Annette Black and her contributions to our community initiatives.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Volunteers Details</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Volunteers Details</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Team Details-->
<section class="team-details">
    <div class="container">
        <!--Start Team Details Top-->
        <div class="team-details__top">
            <div class="team-details__top-img">
                <img src="{{ asset('assets/images/team/team-details-img1.jpg') }}" alt="">
            </div>

            <div class="team-details__top-content">
                <div class="team-details__top-content-top">
                    <div class="text-box">
                        <h2>Annette Black</h2>
                        <p>Volunteer</p>
                    </div>

                    <div class="social-links">
                        <a href="#" aria-label="Visit Facebook profile"><span class="icon-facebook-app-symbol"></span></a>
                        <a href="#" aria-label="Visit Twitter profile"><span class="icon-twitter"></span></a>
                        <a href="#" aria-label="Visit Instagram profile"><span class="icon-instagram"></span></a>
                        <a href="#" aria-label="Visit Behance profile"><span class="icon-behance"></span></a>
                    </div>
                </div>

                <div class="team-details__top-content-text">
                    <p>Sem consequat mauris conubia inceptos nostra rutrum morbi sagittis pulvinar, commodo
                        curabitur maecenas fermentum magna tempus nisi ullamcorper, ante auctor magnis pretium
                        eu lectus euismod platea.</p>
                </div>

                <div class="team-details__top-content-info-box">
                    <ul class="team-details__top-content-info-list">
                        <li>
                            <div class="icon-box">
                                <span class="icon-user"></span>
                            </div>
                            <div class="content-box">
                                <p>Experience</p>
                                <h4>More Than 15 Years</h4>
                            </div>
                        </li>
                        <li>
                            <div class="icon-box">
                                <span class="icon-email"></span>
                            </div>
                            <div class="content-box">
                                <p>Email Address</p>
                                <h4><a href="mailto:info@donatix24.com">Info@gmail.com</a></h4>
                            </div>
                        </li>
                    </ul>

                    <ul class="team-details__top-content-info-list style2">
                        <li>
                            <div class="icon-box">
                                <span class="icon-telephone-call"></span>
                            </div>
                            <div class="content-box">
                                <p>Phone Number</p>
                                <h4><a href="tel:1234567890">+88 0123 654 99</a></h4>
                            </div>
                        </li>
                        <li>
                            <div class="icon-box">
                                <span class="icon-fax"></span>
                            </div>
                            <div class="content-box">
                                <p>Fax</p>
                                <h4><a href="tel:1234567890">+6325678913</a></h4>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="team-details__top-content-btn">
                    <a href="{{ route('contact') }}" class="thm-btn">Contact Me <span
                            class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>
        </div>
        <!--End Team Details Top-->

        <!--Start Team Details Bottom-->
        <div class="team-details__bottom">
            <div class="row">
                <div class="col-xl-6">
                    <div class="team-details__bottom-left">
                        <h2>About Me</h2>
                        <p class="text1">Volunteers are the backbone of many charitable organizations. They
                            bring enthusiasm, skills, and time, which are crucial for driving the mission
                            forward. Volunteers help in various capacities, from organizing events to directly
                            assisting those in need, making them an indispensable part of the charity ecosystem.
                            Activities may include tutoring, mentoring, serving meals, distributing supplies, or
                            offering companionship to those in need.</p>
                        <p class="text2">Volunteering offers opportunities to develop new skills and gain
                            valuable experience. This can include leadership, communication, project management,
                            and teamwork skills.</p>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="team-details__progress">
                        <h2>Personal Skills</h2>
                        <p>Volunteers are the backbone of many charitable organizations. They enthusiasm,
                            skills, and time, which are crucial for driving the mission forward. </p>

                        <div class="team-details__progress-box">
                            <div class="team-details__progress-single">
                                <div class="title-box">
                                    <p>Donation collect</p>
                                </div>
                                <div class="inner count-box">
                                    <div class="bar">
                                        <div class="bar-inner count-bar" data-percent="90%">
                                            <div class="count-text">90%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="team-details__progress-single">
                                <div class="title-box">
                                    <p>Team Building</p>
                                </div>
                                <div class="inner count-box">
                                    <div class="bar">
                                        <div class="bar-inner count-bar" data-percent="70%">
                                            <div class="count-text">70%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="team-details__progress-single">
                                <div class="title-box">
                                    <p>Successful Events</p>
                                </div>
                                <div class="inner count-box">
                                    <div class="bar">
                                        <div class="bar-inner count-bar" data-percent="85%">
                                            <div class="count-text">85%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--End Team Details Bottom-->
    </div>
</section>
<!--End Team Details-->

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
