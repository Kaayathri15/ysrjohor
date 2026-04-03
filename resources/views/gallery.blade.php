@extends('layouts.app')

@section('title', 'Gallery - Foundations Digital Platform')
@section('description', 'Explore our photo gallery showcasing our charity work, events, and community impact through beautiful images.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Gallery</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Gallery</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Gallery Page-->
<section class="gallery-page">
    <div class="auto-container clearfix">
        <div class="row">
            <!--Start Gallery Page Single-->
            <div class="col-xl-4">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img1.jpg') }}" alt="Community Event">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img1.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-2">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img2.jpg') }}" alt="Volunteer Work">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img2.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-3">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img3.jpg') }}" alt="Charity Event">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img3.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-3">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img4.jpg') }}" alt="Fundraising Event">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img4.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-3">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img5.jpg') }}" alt="Community Support">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img5.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-3">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img6.jpg') }}" alt="Volunteer Team">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img6.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-2">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img7.jpg') }}" alt="Community Outreach">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img7.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-4">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img8.jpg') }}" alt="Charity Mission">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img8.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-4">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img9.jpg') }}" alt="Community Impact">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img9.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-2">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img10.jpg') }}" alt="Volunteer Activities">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img10.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-3">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img11.jpg') }}" alt="Community Development">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img11.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->

            <!--Start Gallery Page Single-->
            <div class="col-xl-3">
                <div class="gallery-page__single">
                    <div class="gallery-page__single-img">
                        <img src="{{ asset('assets/images/resources/gallery-page-img12.jpg') }}" alt="Charity Success">
                        <div class="gallery-page__single-icon">
                            <a class="img-popup" href="{{ asset('assets/images/resources/gallery-page-img12.jpg') }}"><span
                                    class="icon-view"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Gallery Page Single-->
        </div>
    </div>
</section>
<!--End Gallery Page-->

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
