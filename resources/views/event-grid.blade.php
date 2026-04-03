@extends('layouts.app')

@section('title', 'Event Grid - Foundations Digital Platform')
@section('description', 'Join our upcoming charity events and make a difference in the community. View all our events in grid format.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Event Grid</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Event Grid</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Event One-->
<section class="event-one event-one--event-grid">
    <div class="container">
        <div class="row">
            <!--Start Event One Single-->
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="event-one__single">
                    <div class="event-one__single-inner">
                        <div class="event-one__single-img">
                            <img src="{{ asset('assets/images/resources/event-v1-img1.jpg') }}" alt="">
                        </div>
                        <div class="event-one__single-content">
                            <h3><a href="{{ route('event-details') }}">Give the blessings of your hun boa to
                                    children's</a></h3>
                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-calendar"></span> 24, Mar -2025</p>
                                </li>
                                <li>
                                    <p><span class="icon-clock"></span> 10:00 AM – 2.00 PM</p>
                                </li>
                            </ul>
                            <p>Donatix is non-profit organization committed to improving lives through food,
                                education,</p>
                            <div class="event-one__single-content-bottom">
                                <div class="btn-box">
                                    <a href="{{ route('event-details') }}">Event Details <span
                                            class="icon-diagonal-arrow1"></span></a>
                                </div>

                                <div class="author-box">
                                    <div class="img-box">
                                        <img src="{{ asset('assets/images/resources/event-v1-img3.jpg') }}" alt="">
                                    </div>
                                    <div class="text-box">
                                        <h4>Parker Roben</h4>
                                        <p>Author</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Event One Single-->

            <!--Start Event One Single-->
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="event-one__single">
                    <div class="event-one__single-inner">
                        <div class="event-one__single-img">
                            <img src="{{ asset('assets/images/resources/event-v1-img2.jpg') }}" alt="">
                        </div>
                        <div class="event-one__single-content">
                            <h3><a href="{{ route('event-details') }}">Distribute your hun blessings to children's</a>
                            </h3>
                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-calendar"></span> 24, Mar -2025</p>
                                </li>
                                <li>
                                    <p><span class="icon-clock"></span> 10:00 AM – 2.00 PM</p>
                                </li>
                            </ul>
                            <p>Donatix is non-profit organization committed to improving lives through food,
                                education,</p>
                            <div class="event-one__single-content-bottom">
                                <div class="btn-box">
                                    <a href="{{ route('event-details') }}">Event Details <span
                                            class="icon-diagonal-arrow1"></span></a>
                                </div>

                                <div class="author-box">
                                    <div class="img-box">
                                        <img src="{{ asset('assets/images/resources/event-v1-img3.jpg') }}" alt="">
                                    </div>
                                    <div class="text-box">
                                        <h4>Parker Roben</h4>
                                        <p>Author</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Event One Single-->

            <!--Start Event One Single-->
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="event-one__single">
                    <div class="event-one__single-inner">
                        <div class="event-one__single-img">
                            <img src="{{ asset('assets/images/resources/event-v1-img4.jpg') }}" alt="">
                        </div>
                        <div class="event-one__single-content">
                            <h3><a href="{{ route('event-details') }}">Bring your hun boa's blessings <br> to the
                                    children's</a></h3>
                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-calendar"></span> 20, Mar -2025</p>
                                </li>
                                <li>
                                    <p><span class="icon-clock"></span> 10:00 AM – 2.00 PM</p>
                                </li>
                            </ul>
                            <p>Donatix is non-profit organization committed to improving lives through food,
                                education,</p>
                            <div class="event-one__single-content-bottom">
                                <div class="btn-box">
                                    <a href="{{ route('event-details') }}">Event Details <span
                                            class="icon-diagonal-arrow1"></span></a>
                                </div>

                                <div class="author-box">
                                    <div class="img-box">
                                        <img src="{{ asset('assets/images/resources/event-v1-img3.jpg') }}" alt="">
                                    </div>
                                    <div class="text-box">
                                        <h4>Parker Roben</h4>
                                        <p>Author</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Event One Single-->

            <!--Start Event One Single-->
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="event-one__single">
                    <div class="event-one__single-inner">
                        <div class="event-one__single-img">
                            <img src="{{ asset('assets/images/resources/event-v1-img5.jpg') }}" alt="">
                        </div>
                        <div class="event-one__single-content">
                            <h3><a href="{{ route('event-details') }}">Bestow your hun blessings on <br> children's</a>
                            </h3>
                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-calendar"></span> 25, May -2025</p>
                                </li>
                                <li>
                                    <p><span class="icon-clock"></span> 10:00 AM – 2.00 PM</p>
                                </li>
                            </ul>
                            <p>Donatix is non-profit organization committed to improving lives through food,
                                education,</p>
                            <div class="event-one__single-content-bottom">
                                <div class="btn-box">
                                    <a href="{{ route('event-details') }}">Event Details <span
                                            class="icon-diagonal-arrow1"></span></a>
                                </div>

                                <div class="author-box">
                                    <div class="img-box">
                                        <img src="{{ asset('assets/images/resources/event-v1-img3.jpg') }}" alt="">
                                    </div>
                                    <div class="text-box">
                                        <h4>Parker Roben</h4>
                                        <p>Author</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Event One Single-->

            <!--Start Event One Single-->
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="event-one__single">
                    <div class="event-one__single-inner">
                        <div class="event-one__single-img">
                            <img src="{{ asset('assets/images/resources/event-v1-img6.jpg') }}" alt="">
                        </div>
                        <div class="event-one__single-content">
                            <h3><a href="{{ route('event-details') }}">Share your hun blessings with <br> children's</a>
                            </h3>
                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-calendar"></span> 15, Jun -2025</p>
                                </li>
                                <li>
                                    <p><span class="icon-clock"></span> 9:00 AM – 3.00 PM</p>
                                </li>
                            </ul>
                            <p>Donatix is non-profit organization committed to improving lives through food,
                                education,</p>
                            <div class="event-one__single-content-bottom">
                                <div class="btn-box">
                                    <a href="{{ route('event-details') }}">Event Details <span
                                            class="icon-diagonal-arrow1"></span></a>
                                </div>

                                <div class="author-box">
                                    <div class="img-box">
                                        <img src="{{ asset('assets/images/resources/event-v1-img3.jpg') }}" alt="">
                                    </div>
                                    <div class="text-box">
                                        <h4>Parker Roben</h4>
                                        <p>Author</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Event One Single-->

            <!--Start Event One Single-->
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="event-one__single">
                    <div class="event-one__single-inner">
                        <div class="event-one__single-img">
                            <img src="{{ asset('assets/images/resources/event-v1-img7.jpg') }}" alt="">
                        </div>
                        <div class="event-one__single-content">
                            <h3><a href="{{ route('event-details') }}">Extend your hun blessings to <br> children's</a>
                            </h3>
                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-calendar"></span> 10, Jul -2025</p>
                                </li>
                                <li>
                                    <p><span class="icon-clock"></span> 11:00 AM – 4.00 PM</p>
                                </li>
                            </ul>
                            <p>Donatix is non-profit organization committed to improving lives through food,
                                education,</p>
                            <div class="event-one__single-content-bottom">
                                <div class="btn-box">
                                    <a href="{{ route('event-details') }}">Event Details <span
                                            class="icon-diagonal-arrow1"></span></a>
                                </div>

                                <div class="author-box">
                                    <div class="img-box">
                                        <img src="{{ asset('assets/images/resources/event-v1-img3.jpg') }}" alt="">
                                    </div>
                                    <div class="text-box">
                                        <h4>Parker Roben</h4>
                                        <p>Author</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Event One Single-->
        </div>
    </div>
</section>
<!--End Event One-->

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
