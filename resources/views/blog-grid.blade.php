@extends('layouts.app')

@section('title', 'Blog Grid - Foundations Digital Platform')
@section('description', 'Explore our latest blog posts and articles about charity work, volunteer experiences, and community impact.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Blog Grid</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Blog Grid</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Blog One-->
<section class="blog-one blog-one--two blog-page">
    <div class="container">
        <div class="row">
            <!--Start Blog One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6 wow animated fadeInUp" data-wow-delay="0.1s">
                <div class="blog-one__single">
                    <div class="blog-one__single-img">
                        <img src="{{ asset('assets/images/blog/blog-v2-img1.jpg') }}" alt="Volunteer Diaries">
                        <a href="{{ route('blog-details') }}" class="blog-one__link" aria-label="Read more about this blog post"><span class="icon-plus"></span></a>
                    </div>

                    <div class="blog-one__single-content">
                        <div class="blog-one__single-content-top">
                            <div class="date-box">
                                <h2>12 <br> <span>April</span></h2>
                            </div>

                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-user"></span> By Admin</p>
                                </li>
                                <li>
                                    <p><span class="icon-supermarket-left"></span> Education</p>
                                </li>
                            </ul>
                        </div>
                        <h2><a href="{{ route('blog-details') }}">Volunteer Diaries: Feeding 500 Families in One Day</a>
                        </h2>
                        <div class="btn-box">
                            <a href="{{ route('blog-details') }}" class="thm-btn">Read More <span
                                    class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Blog One Single-->

            <!--Start Blog One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6 wow animated fadeInUp" data-wow-delay="0.3s">
                <div class="blog-one__single">
                    <div class="blog-one__single-img">
                        <img src="{{ asset('assets/images/blog/blog-v2-img2.jpg') }}" alt="Clean Water Project">
                        <a href="{{ route('blog-details') }}" class="blog-one__link" aria-label="Read more about this blog post"><span class="icon-plus"></span></a>
                    </div>

                    <div class="blog-one__single-content">
                        <div class="blog-one__single-content-top">
                            <div class="date-box">
                                <h2>15 <br> <span>April</span></h2>
                            </div>

                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-user"></span> By Admin</p>
                                </li>
                                <li>
                                    <p><span class="icon-supermarket-left"></span> Education</p>
                                </li>
                            </ul>
                        </div>
                        <h2><a href="{{ route('blog-details') }}">How Clean Water Changed a Village in Kenya</a></h2>
                        <div class="btn-box">
                            <a href="{{ route('blog-details') }}" class="thm-btn">Read More <span
                                    class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Blog One Single-->

            <!--Start Blog One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6 wow animated fadeInUp" data-wow-delay="0.5s">
                <div class="blog-one__single">
                    <div class="blog-one__single-img">
                        <img src="{{ asset('assets/images/blog/blog-v2-img3.jpg') }}" alt="Support Without Donating">
                        <a href="{{ route('blog-details') }}" class="blog-one__link" aria-label="Read more about this blog post"><span class="icon-plus"></span></a>
                    </div>

                    <div class="blog-one__single-content">
                        <div class="blog-one__single-content-top">
                            <div class="date-box">
                                <h2>20 <br> <span>April</span></h2>
                            </div>

                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-user"></span> By Admin</p>
                                </li>
                                <li>
                                    <p><span class="icon-supermarket-left"></span> Education</p>
                                </li>
                            </ul>
                        </div>
                        <h2><a href="{{ route('blog-details') }}">5 Ways You Can Support Without Donating</a></h2>
                        <div class="btn-box">
                            <a href="{{ route('blog-details') }}" class="thm-btn">Read More <span
                                    class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Blog One Single-->

            <!--Start Blog One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6 wow animated fadeInUp" data-wow-delay="0.1s">
                <div class="blog-one__single">
                    <div class="blog-one__single-img">
                        <img src="{{ asset('assets/images/blog/blog-v2-img1.jpg') }}" alt="Community Impact">
                        <a href="{{ route('blog-details') }}" class="blog-one__link" aria-label="Read more about this blog post"><span class="icon-plus"></span></a>
                    </div>

                    <div class="blog-one__single-content">
                        <div class="blog-one__single-content-top">
                            <div class="date-box">
                                <h2>08 <br> <span>April</span></h2>
                            </div>

                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-user"></span> By Admin</p>
                                </li>
                                <li>
                                    <p><span class="icon-supermarket-left"></span> Education</p>
                                </li>
                            </ul>
                        </div>
                        <h2><a href="{{ route('blog-details') }}">Building Hope: Our Community Center Project</a>
                        </h2>
                        <div class="btn-box">
                            <a href="{{ route('blog-details') }}" class="thm-btn">Read More <span
                                    class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Blog One Single-->

            <!--Start Blog One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6 wow animated fadeInUp" data-wow-delay="0.3s">
                <div class="blog-one__single">
                    <div class="blog-one__single-img">
                        <img src="{{ asset('assets/images/blog/blog-v2-img2.jpg') }}" alt="Education Initiative">
                        <a href="{{ route('blog-details') }}" class="blog-one__link" aria-label="Read more about this blog post"><span class="icon-plus"></span></a>
                    </div>

                    <div class="blog-one__single-content">
                        <div class="blog-one__single-content-top">
                            <div class="date-box">
                                <h2>10 <br> <span>April</span></h2>
                            </div>

                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-user"></span> By Admin</p>
                                </li>
                                <li>
                                    <p><span class="icon-supermarket-left"></span> Education</p>
                                </li>
                            </ul>
                        </div>
                        <h2><a href="{{ route('blog-details') }}">Education for All: Breaking Barriers</a></h2>
                        <div class="btn-box">
                            <a href="{{ route('blog-details') }}" class="thm-btn">Read More <span
                                    class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Blog One Single-->

            <!--Start Blog One Single-->
            <div class="col-xl-4 col-lg-6 col-md-6 wow animated fadeInUp" data-wow-delay="0.5s">
                <div class="blog-one__single">
                    <div class="blog-one__single-img">
                        <img src="{{ asset('assets/images/blog/blog-v2-img3.jpg') }}" alt="Emergency Response">
                        <a href="{{ route('blog-details') }}" class="blog-one__link" aria-label="Read more about this blog post"><span class="icon-plus"></span></a>
                    </div>

                    <div class="blog-one__single-content">
                        <div class="blog-one__single-content-top">
                            <div class="date-box">
                                <h2>25 <br> <span>April</span></h2>
                            </div>

                            <ul class="meta-info">
                                <li>
                                    <p><span class="icon-user"></span> By Admin</p>
                                </li>
                                <li>
                                    <p><span class="icon-supermarket-left"></span> Education</p>
                                </li>
                            </ul>
                        </div>
                        <h2><a href="{{ route('blog-details') }}">Emergency Response: Stories of Resilience</a></h2>
                        <div class="btn-box">
                            <a href="{{ route('blog-details') }}" class="thm-btn">Read More <span
                                    class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Blog One Single-->
        </div>
    </div>
</section>
<!--End Blog One-->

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
