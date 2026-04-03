@extends('layouts.app')

@section('title', 'Event List - Foundations Digital Platform')
@section('description', 'Join our upcoming charity events and make a difference in the community. View all our events in list format.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Event List</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Event List</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Event Two-->
<section class="event-two">
    <div class="container">
        <div class="event-two__top">
            <div class="sec-title sec-title-animation animation-style2">
                <div class="sec-title__tagline">
                    <div class="left-line"></div>
                    <div class="text">
                        <h4>Upcoming events</h4>
                    </div>
                </div>
                <h2 class="sec-title__title title-animation">Take Part In Our Most <br> Recent Events.
                </h2>
            </div>

            <div class="btn-box">
                <a href="{{ route('event-grid') }}" class="thm-btn">View All Event <span
                        class="icon-diagonal-arrow1"></span></a>
            </div>
        </div>

        <div class="event-two__bottom">
            <!--Start Event Two Single-->
            <div class="event-two__single wow animated fadeInUp" data-wow-delay="0.1s">
                <div class="event-two__single-date">
                    <h2>14</h2>
                    <p>April, <br> 2025</p>
                </div>

                <div class="event-two__single-content">
                    <h2><a href="{{ route('event-details') }}">Charities working in high impact causes</a></h2>
                    <ul class="meta-info">
                        <li>
                            <p><span class="icon-calendar"></span> Apple Upper West Side, Brooklyn</p>
                        </li>
                        <li>
                            <p><span class="icon-clock"></span> 9:30 am - 17:30 pm</p>
                        </li>
                    </ul>

                    <ul class="event-two__single-content-img">
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img1.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img2.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img3.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="text-box">
                                <div class="shape"></div>
                                <div class="text">
                                    <p><span>Spe</span>akers</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="event-two__single-btn">
                    <a href="{{ route('event-details') }}" class="thm-btn">Event Details <span
                            class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>
            <!--End Event Two Single-->

            <!--Start Event Two Single-->
            <div class="event-two__single wow animated fadeInUp" data-wow-delay="0.1s">
                <div class="event-two__single-date">
                    <h2>04</h2>
                    <p>May, <br> 2025</p>
                </div>

                <div class="event-two__single-content">
                    <h2><a href="{{ route('event-details') }}">Give the blessings of your to children's</a></h2>
                    <ul class="meta-info">
                        <li>
                            <p><span class="icon-calendar"></span> Apple Upper West Side, Brooklyn</p>
                        </li>
                        <li>
                            <p><span class="icon-clock"></span> 9:30 am - 17:30 pm</p>
                        </li>
                    </ul>

                    <ul class="event-two__single-content-img">
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img1.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img2.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img3.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="text-box">
                                <div class="shape"></div>
                                <div class="text">
                                    <p><span>Spe</span>akers</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="event-two__single-btn">
                    <a href="{{ route('event-details') }}" class="thm-btn">Event Details <span
                            class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>
            <!--End Event Two Single-->

            <!--Start Event Two Single-->
            <div class="event-two__single wow animated fadeInUp" data-wow-delay="0.1s">
                <div class="event-two__single-date">
                    <h2>10</h2>
                    <p>May, <br> 2025</p>
                </div>

                <div class="event-two__single-content">
                    <h2><a href="{{ route('event-details') }}">Providing Access to safe water, sanitation</a></h2>
                    <ul class="meta-info">
                        <li>
                            <p><span class="icon-calendar"></span> Apple Upper West Side, Brooklyn</p>
                        </li>
                        <li>
                            <p><span class="icon-clock"></span> 9:30 am - 17:30 pm</p>
                        </li>
                    </ul>

                    <ul class="event-two__single-content-img">
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img1.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img2.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img3.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="text-box">
                                <div class="shape"></div>
                                <div class="text">
                                    <p><span>Spe</span>akers</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="event-two__single-btn">
                    <a href="{{ route('event-details') }}" class="thm-btn">Event Details <span
                            class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>
            <!--End Event Two Single-->

            <!--Start Event Two Single-->
            <div class="event-two__single wow animated fadeInUp" data-wow-delay="0.1s">
                <div class="event-two__single-date">
                    <h2>18</h2>
                    <p>May, <br> 2025</p>
                </div>

                <div class="event-two__single-content">
                    <h2><a href="{{ route('event-details') }}">Supporting education for underprivileged children</a></h2>
                    <ul class="meta-info">
                        <li>
                            <p><span class="icon-calendar"></span> Apple Upper West Side, Brooklyn</p>
                        </li>
                        <li>
                            <p><span class="icon-clock"></span> 9:30 am - 17:30 pm</p>
                        </li>
                    </ul>

                    <ul class="event-two__single-content-img">
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img1.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img2.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img3.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="text-box">
                                <div class="shape"></div>
                                <div class="text">
                                    <p><span>Spe</span>akers</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="event-two__single-btn">
                    <a href="{{ route('event-details') }}" class="thm-btn">Event Details <span
                            class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>
            <!--End Event Two Single-->

            <!--Start Event Two Single-->
            <div class="event-two__single wow animated fadeInUp" data-wow-delay="0.1s">
                <div class="event-two__single-date">
                    <h2>25</h2>
                    <p>May, <br> 2025</p>
                </div>

                <div class="event-two__single-content">
                    <h2><a href="{{ route('event-details') }}">Community health and wellness programs</a></h2>
                    <ul class="meta-info">
                        <li>
                            <p><span class="icon-calendar"></span> Apple Upper West Side, Brooklyn</p>
                        </li>
                        <li>
                            <p><span class="icon-clock"></span> 9:30 am - 17:30 pm</p>
                        </li>
                    </ul>

                    <ul class="event-two__single-content-img">
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img1.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img2.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img3.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="text-box">
                                <div class="shape"></div>
                                <div class="text">
                                    <p><span>Spe</span>akers</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="event-two__single-btn">
                    <a href="{{ route('event-details') }}" class="thm-btn">Event Details <span
                            class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>
            <!--End Event Two Single-->

            <!--Start Event Two Single-->
            <div class="event-two__single wow animated fadeInUp" data-wow-delay="0.1s">
                <div class="event-two__single-date">
                    <h2>02</h2>
                    <p>June, <br> 2025</p>
                </div>

                <div class="event-two__single-content">
                    <h2><a href="{{ route('event-details') }}">Environmental conservation and sustainability</a></h2>
                    <ul class="meta-info">
                        <li>
                            <p><span class="icon-calendar"></span> Apple Upper West Side, Brooklyn</p>
                        </li>
                        <li>
                            <p><span class="icon-clock"></span> 9:30 am - 17:30 pm</p>
                        </li>
                    </ul>

                    <ul class="event-two__single-content-img">
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img1.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img2.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="img-box">
                                <img src="{{ asset('assets/images/resources/event-v2-img3.jpg') }}" alt="">
                            </div>
                        </li>
                        <li>
                            <div class="text-box">
                                <div class="shape"></div>
                                <div class="text">
                                    <p><span>Spe</span>akers</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="event-two__single-btn">
                    <a href="{{ route('event-details') }}" class="thm-btn">Event Details <span
                            class="icon-diagonal-arrow1"></span></a>
                </div>
            </div>
            <!--End Event Two Single-->
        </div>
    </div>
</section>
<!--End Event Two-->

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
