@extends('layouts.app')

@section('title', 'Event Details - Foundations Digital Platform')
@section('description', 'Join our upcoming charity event and make a difference in the community. Get detailed information about the event, speakers, and registration.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Event Details</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Event Details</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Event Details-->
<section class="event-details">
    <div class="container">
        <div class="row">
            <!--Start Event Details Content-->
            <div class="col-xl-8">
                <div class="event-details__content">
                    <div class="event-details__content-img1">
                        <img src="{{ asset('assets/images/resources/event-details-img1.jpg') }}" alt="">
                        <div class="text-box">
                            25 April 2025
                        </div>
                    </div>

                    <div class="event-details__content-text1">
                        <ul class="meta-info">
                            <li>
                                <p><span class="icon-location"></span> Apple Upper West Side, Brooklyn</p>
                            </li>
                            <li>
                                <p><span class="icon-clock"></span> 9:30 am - 17:30 pm</p>
                            </li>
                        </ul>

                        <h2>Give the blessings of your to children's</h2>
                        <p class="text1">Poor address a range of simply application and infrastructure this of
                            passages of available, but the majority have suffered poor in some form.Lorem Ipsum
                            is simply dummy text of the printing and industry has been the industry's standard
                            dummy text ever since the 1500s, when this poor man an unknown printer took a galley
                            of type and scrambled it to make a type specimen book. It has survived not only </p>

                        <p class="text2">
                            Five centuries, but also the leap into electronic typesetting, remaining essentially
                            unchanged. It was popularised in the 1960s with the release of Letraset sheets
                            containing Lorem Ipsum passages, and more recently with desktop.</p>
                    </div>

                    <div class="event-details__content-img2">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="event-details__content-img2-single">
                                    <img src="{{ asset('assets/images/resources/event-details-img2.jpg') }}" alt="">
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="event-details__content-img2-single">
                                    <img src="{{ asset('assets/images/resources/event-details-img3.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="event-details__content-text2">
                        <p>Poor address a range of simply application and infrastructure this of passages of
                            available, but the majority have suffered poor in some form.Lorem Ipsum is simply
                            dummy text of the printing and industry has been the industry's standard dummy text
                            ever since the 1500s, when this poor man an unknown printer took a galley of type
                            and scrambled it to make a type specimen book. It has survived not only</p>

                        <ul class="event-details__content-text2-list">
                            <li>
                                <p>All the generators on the Internet tend to repeat predefined chunks</p>
                            </li>
                            <li>
                                <p>Embarrassing generators on the Internet tend to repeat predefined as
                                    necessary,</p>
                            </li>
                            <li>
                                <p>Generators on the Internet tend to repeat predefined chunks as necessary,</p>
                            </li>
                        </ul>

                        <div class="event-details__content-text2-contact-box">
                            <div class="btn-box">
                                <a href="{{ route('contact') }}" class="thm-btn">Register Now <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                            <div class="contact-info">
                                <div class="icon-box">
                                    <span class="icon-telephone"></span>
                                </div>
                                <div class="content-box">
                                    <p>Call us any time:</p>
                                    <h3><a href="tel:88012365499">+88 0123 654 99</a></h3>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="event-details__event-speaker">
                        <div class="title-box">
                            <h2>Event speaker's</h2>
                        </div>

                        <div class="event-details__event-speaker-single">
                            <div class="event-details__event-speaker-single-img">
                                <img src="{{ asset('assets/images/resources/event-details-img4.jpg') }}" alt="">
                            </div>
                            <div class="event-details__event-speaker-single-content">
                                <div class="event-details__event-speaker-single-content-top">
                                    <div class="text-box">
                                        <h2>Darrell Steward</h2>
                                        <p>Walkers Ridge</p>
                                    </div>
                                    <div class="social-links">
                                        <a href="#" aria-label="Visit Facebook profile"><span class="icon-facebook-app-symbol"></span></a>
                                        <a href="#" aria-label="Visit Twitter profile"><span class="icon-twitter"></span></a>
                                        <a href="#" aria-label="Visit Instagram profile"><span class="icon-instagram"></span></a>
                                        <a href="#" aria-label="Visit YouTube profile"><span class="icon-youtube"></span></a>
                                    </div>
                                </div>
                                <div class="event-details__event-speaker-single-content-bottom">
                                    <p>Poor address a range of simply application and infrastructure this of
                                        passages of available, but the majority have suffered poor in some
                                        form.Lorem Ipsum is simply dummy text of the printing and industry has
                                        been the industry'</p>
                                </div>
                            </div>
                        </div>

                        <div class="event-details__event-speaker-single">
                            <div class="event-details__event-speaker-single-img">
                                <img src="{{ asset('assets/images/resources/event-details-img5.jpg') }}" alt="">
                            </div>
                            <div class="event-details__event-speaker-single-content">
                                <div class="event-details__event-speaker-single-content-top">
                                    <div class="text-box">
                                        <h2>Kristin Watson</h2>
                                        <p>Walkers Ridge</p>
                                    </div>
                                    <div class="social-links">
                                        <a href="#" aria-label="Visit Facebook profile"><span class="icon-facebook-app-symbol"></span></a>
                                        <a href="#" aria-label="Visit Twitter profile"><span class="icon-twitter"></span></a>
                                        <a href="#" aria-label="Visit Instagram profile"><span class="icon-instagram"></span></a>
                                        <a href="#" aria-label="Visit YouTube profile"><span class="icon-youtube"></span></a>
                                    </div>
                                </div>
                                <div class="event-details__event-speaker-single-content-bottom">
                                    <p>Poor address a range of simply application and infrastructure this of
                                        passages of available, but the majority have suffered poor in some
                                        form.Lorem Ipsum is simply dummy text of the printing and industry has
                                        been the industry'</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Event Details Content-->

            <!--Start Sidebar-->
            <div class="col-xl-4">
                <div class="sidebar">
                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__event-info">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="title-box">
                            <h2>Event Info</h2>
                        </div>
                        <div class="sidebar__event-info-inner">
                            <ul class="sidebar__event-info-list">
                                <li>
                                    <div class="icon-box">
                                        <span class="icon-telephone"></span>
                                    </div>
                                    <div class="content-box">
                                        <p>Call us any time:</p>
                                        <h3><a href="tel:88012365499">+88 0123 654 99</a></h3>
                                    </div>
                                </li>

                                <li>
                                    <div class="icon-box">
                                        <span class="icon-location"></span>
                                    </div>
                                    <div class="content-box">
                                        <p>Address</p>
                                        <h3>901 N Pitt Str., Suite 170</h3>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!--End Sidebar Single-->

                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__map">
                        <div class="sidebar__map-inner">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d6209.242755903148!2d-77.04363602434464!3d38.90977276948481!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sus!4v1394992895496"
                                class="sidebar__map1">
                            </iframe>
                        </div>
                    </div>
                    <!--End Sidebar Single-->
                </div>
            </div>
            <!--End Sidebar-->
        </div>
    </div>
</section>
<!--End Event Details-->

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
