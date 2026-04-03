@extends('layouts.app')

@section('title', 'Blog Standard - Foundations Digital Platform')
@section('description', 'Read our latest blog posts and articles about charity work, volunteer experiences, and community impact in standard layout.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Blog Standard</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Blog Standard</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Blog Standard Page-->
<section class="blog-standard-page">
    <div class="container">
        <div class="row">
            <!--Start Blog Standard Page Content-->
            <div class="col-xl-8">
                <div class="blog-standard-page__content">
                    <!--Start Blog Standard Page Single-->
                    <div class="blog-one__single">
                        <div class="blog-one__single-img">
                            <img src="{{ asset('assets/images/blog/blog-standard-page-img1.jpg') }}" alt="Clean Water Project">
                        </div>

                        <div class="blog-one__single-content">
                            <div class="blog-one__single-content-top">
                                <ul class="meta-info">
                                    <li>
                                        <p><span class="icon-calendar"></span> April 16, 2025</p>
                                    </li>
                                    <li>
                                        <p><span class="icon-supermarket-left"></span> Education</p>
                                    </li>
                                    <li>
                                        <p><span class="icon-chat"></span> Comments (03)</p>
                                    </li>
                                </ul>
                            </div>
                            <h2><a href="{{ route('blog-details') }}">How Clean Water Changed a Village in Kenya</a></h2>
                            <p>They bring enthusiasm, skills, and time, which are crucial for driving the
                                mission forward. Volunteers help in various capacities, from organizing events
                                to directly assistin those in need, making them indispensable part of the
                                charity ecosystem. Activities may include tutoring, mentoring,</p>
                            <div class="btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn">Read More <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                        </div>
                    </div>
                    <!--End Blog Standard Page Single-->

                    <!--Start Blog Standard Page Single-->
                    <div class="blog-one__single">
                        <div class="blog-one__single-img-outer">
                            <div class="blog-one__single-img-carosul owl-carousel owl-theme">
                                <div class="blog-one__single-img">
                                    <img src="{{ asset('assets/images/blog/blog-standard-page-img2.jpg') }}" alt="Volunteer Diaries">
                                </div>
                                <div class="blog-one__single-img">
                                    <img src="{{ asset('assets/images/blog/blog-standard-page-img1.jpg') }}" alt="Community Impact">
                                </div>
                                <div class="blog-one__single-img">
                                    <img src="{{ asset('assets/images/blog/blog-standard-page-img3.jpg') }}" alt="Charity Work">
                                </div>
                            </div>
                        </div>

                        <div class="blog-one__single-content">
                            <div class="blog-one__single-content-top">
                                <ul class="meta-info">
                                    <li>
                                        <p><span class="icon-calendar"></span> April 16, 2025</p>
                                    </li>
                                    <li>
                                        <p><span class="icon-supermarket-left"></span> Education</p>
                                    </li>
                                    <li>
                                        <p><span class="icon-chat"></span> Comments (03)</p>
                                    </li>
                                </ul>
                            </div>
                            <h2><a href="{{ route('blog-details') }}">Volunteer Diaries: Feeding 500 Families in One
                                    Day</a></h2>
                            <p>They bring enthusiasm, skills, and time, which are crucial for driving the
                                mission forward. Volunteers help in various capacities, from organizing events
                                to directly assistin those in need, making them indispensable part of the
                                charity ecosystem. Activities may include tutoring, mentoring,</p>
                            <div class="btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn">Read More <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                        </div>
                    </div>
                    <!--End Blog Standard Page Single-->

                    <!--Start Blog Standard Page Single-->
                    <div class="blog-one__single">
                        <div class="blog-one__single-img">
                            <img src="{{ asset('assets/images/blog/blog-standard-page-img3.jpg') }}" alt="Support Without Donating">

                            <div class="blog-standard__video">
                                <a href="https://www.youtube.com/watch?v=Get7rqXYrbQ" class="video-popup">
                                    <div class="blog-standard__video-icon">
                                        <span class="icon-play-button-arrowhead"></span>
                                        <i class="ripple"></i>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="blog-one__single-content">
                            <div class="blog-one__single-content-top">
                                <ul class="meta-info">
                                    <li>
                                        <p><span class="icon-calendar"></span> April 16, 2025</p>
                                    </li>
                                    <li>
                                        <p><span class="icon-supermarket-left"></span> Education</p>
                                    </li>
                                    <li>
                                        <p><span class="icon-chat"></span> Comments (03)</p>
                                    </li>
                                </ul>
                            </div>
                            <h2><a href="{{ route('blog-details') }}">5 Ways You Can Support Without Donating</a></h2>
                            <p>They bring enthusiasm, skills, and time, which are crucial for driving the
                                mission forward. Volunteers help in various capacities, from organizing events
                                to directly assistin those in need, making them indispensable part of the
                                charity ecosystem. Activities may include tutoring, mentoring,</p>
                            <div class="btn-box">
                                <a href="{{ route('blog-details') }}" class="thm-btn">Read More <span
                                        class="icon-diagonal-arrow1"></span></a>
                            </div>
                        </div>
                    </div>
                    <!--End Blog Standard Page Single-->

                    <ul class="styled-pagination clearfix">
                        <li class="arrow prev active"><a href="#"><span class="icon-right-chevron"></span></a>
                        </li>
                        <li><a href="#">01</a></li>
                        <li><a href="#">02</a></li>
                        <li><a href="#">03</a></li>
                        <li class="arrow next"><a href="#"><span class="icon-right-chevron1"></span></a>
                        </li>
                    </ul>
                </div>
            </div>
            <!--End Blog Standard Page Content-->

            <!--Start Sidebar-->
            <div class="col-xl-4">
                <div class="sidebar">
                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__search">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <form action="#" class="sidebar__search-form">
                            <input type="search" placeholder="Enter Keyword">
                            <button type="submit"><span class="icon-search-interface-symbol"></span></button>
                        </form>
                    </div>
                    <!--End Sidebar Single-->

                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__categories">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="sidebar__single-title">
                            <h2>Categories</h2>
                        </div>
                        <ul class="sidebar__single-categories-list">
                            <li><a href="#">Education <span>(12)</span></a></li>
                            <li><a href="#">Health Care <span>(08)</span></a></li>
                            <li><a href="#">Emergency Relief <span>(15)</span></a></li>
                            <li><a href="#">Community Development <span>(20)</span></a></li>
                            <li><a href="#">Volunteer Stories <span>(25)</span></a></li>
                        </ul>
                    </div>
                    <!--End Sidebar Single-->

                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__recent-post">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="sidebar__single-title">
                            <h2>Recent Posts</h2>
                        </div>
                        <ul class="sidebar__single-recent-post-list">
                            <li>
                                <div class="img-box">
                                    <img src="{{ asset('assets/images/blog/sidebar-recent-post-img1.jpg') }}" alt="">
                                </div>
                                <div class="text-box">
                                    <h3><a href="{{ route('blog-details') }}">How Clean Water Changed a Village</a></h3>
                                    <p>April 16, 2025</p>
                                </div>
                            </li>
                            <li>
                                <div class="img-box">
                                    <img src="{{ asset('assets/images/blog/sidebar-recent-post-img2.jpg') }}" alt="">
                                </div>
                                <div class="text-box">
                                    <h3><a href="{{ route('blog-details') }}">Volunteer Diaries: Feeding Families</a></h3>
                                    <p>April 15, 2025</p>
                                </div>
                            </li>
                            <li>
                                <div class="img-box">
                                    <img src="{{ asset('assets/images/blog/sidebar-recent-post-img3.jpg') }}" alt="">
                                </div>
                                <div class="text-box">
                                    <h3><a href="{{ route('blog-details') }}">5 Ways to Support Without Donating</a></h3>
                                    <p>April 14, 2025</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <!--End Sidebar Single-->

                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__tags">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="sidebar__single-title">
                            <h2>Tags</h2>
                        </div>
                        <ul class="sidebar__single-tags-list">
                            <li><a href="#">Donations</a></li>
                            <li><a href="#">Education</a></li>
                            <li><a href="#">Health</a></li>
                            <li><a href="#">Volunteer</a></li>
                            <li><a href="#">Community</a></li>
                            <li><a href="#">Support</a></li>
                            <li><a href="#">Impact</a></li>
                            <li><a href="#">Change</a></li>
                        </ul>
                    </div>
                    <!--End Sidebar Single-->
                </div>
            </div>
            <!--End Sidebar-->
        </div>
    </div>
</section>
<!--End Blog Standard Page-->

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
