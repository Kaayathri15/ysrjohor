@extends('layouts.app')

@section('title', 'Blog Details - Foundations Digital Platform')
@section('description', 'Read the full article about how clean water changed a village in Kenya and learn about our charity impact.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Blog Details</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Blog Details</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Blog Details-->
<section class="blog-details">
    <div class="container">
        <div class="row">
            <!--Start Blog Standard Page Content-->
            <div class="col-xl-8">
                <div class="blog-details__content">
                    <div class="blog-one__single">
                        <div class="blog-one__single-img">
                            <img src="{{ asset('assets/images/blog/blog-details-img1.jpg') }}" alt="Clean Water Project">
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
                            <h2>How Clean Water Changed a Village in Kenya</h2>
                            <p>Explore the variety of volunteer opportunities available. From event planning and
                                fundraising to field administrative support, there are many ways to lend your
                                talents. Find the perfect fit for your skills and interests. Volunteers are the
                                heart of our organization. Join our team to make a hands-on difference in your
                                community. Whether you have a few hours or a few days, your time and skills </p>
                        </div>
                    </div>

                    <div class="blog-details__content-text1">
                        <div class="blog-details__content-text1-icon">
                            <span class="icon-double-quotes2"></span>
                        </div>
                        <div class="blog-details__content-text1-inner">
                            <p>Specialized cleaning to remove construction dust, debris, and residues left after
                                <br>
                                renovation or remodeling projects.</p>
                        </div>
                        <div class="blog-details__content-text1-btn">
                            <a href="#">Annette Black</a>
                        </div>
                    </div>

                    <div class="blog-details__content-text2">
                        <p class="text1">They bring enthusiasm, skills, and time, which are crucial for driving
                            the mission forward. Volunteers help in various capacities, from organizing events
                            to directly assistin those in need, making them indispensable part of the charity
                            ecosystem. Activities may include tutoring, mentoring,</p>
                        <div class="blog-details__content-text2-img">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="blog-details__content-text2-img-single">
                                        <img src="{{ asset('assets/images/blog/blog-details-img2.jpg') }}" alt="Community Impact">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="blog-details__content-text2-img-single">
                                        <img src="{{ asset('assets/images/blog/blog-details-img3.jpg') }}" alt="Volunteer Work">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="text2">Explore the variety of volunteer opportunities available. From event
                            planning and fundraising to field administrative support, there are many ways to
                            lend your talents. Find the perfect fit for your skills and interests. Volunteers
                            are the heart of our organization. Join our team to make a hands-on difference</p>
                    </div>

                    <div class="blog-details__content-text3">
                        <div class="blog-details__content-text3-tag">
                            <div class="title-box">
                                <h2>Tags:</h2>
                            </div>

                            <ul>
                                <li><a href="#">Donations</a></li>
                                <li><a href="#">Educations</a></li>
                            </ul>
                        </div>

                        <div class="blog-details__content-text3-share">
                            <div class="title-box">
                                <h2>Share:</h2>
                            </div>

                            <ul>
                                <li><a href="#" aria-label="Share on Facebook"><span class="icon-facebook-app-symbol"></span></a></li>
                                <li><a href="#" aria-label="Share on Twitter"><span class="icon-twitter"></span></a></li>
                                <li><a href="#" aria-label="Share on Instagram"><span class="icon-instagram"></span></a></li>
                                <li><a href="#" aria-label="Share on LinkedIn"><span class="icon-linkedin-big-logo"></span></a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="comment-one">
                        <div class="title-box">
                            <h2>Comments <span>(3)</span></h2>
                        </div>

                        <div class="comment-one__single">
                            <div class="comment-one__image">
                                <img src="{{ asset('assets/images/resources/comment-one-img1.png') }}" alt="Mariya Dsuza">
                            </div>
                            <div class="comment-one__content">
                                <h3>Mariya Dsuza</h3>
                                <span>16 Aug, 2025 06:30pm</span>
                                <p>Provide regular updates to donors and supporters through newsletters, social
                                    media, & the charity website, detailing how funds are being used and the
                                    impact
                                    achieved.</p>

                                <div class="comment-one__btn-box">
                                    <a href="{{ route('blog-details') }}" class="comment-one__btn"><span
                                            class="icon-share"></span>REPLY</a>
                                </div>
                            </div>
                        </div>

                        <div class="comment-one__single ml90">
                            <div class="comment-one__image">
                                <img src="{{ asset('assets/images/resources/comment-one-img2.png') }}" alt="Michel Phelops">
                            </div>
                            <div class="comment-one__content">
                                <h3>Michel Phelops</h3>
                                <span>16 Aug, 2025 06:30pm</span>
                                <p>Use metrics and feedback to assess the success of projects and programs, and
                                    share these results with the community to demonstrate accountability and
                                    build
                                    trust.</p>

                                <div class="comment-one__btn-box">
                                    <a href="{{ route('blog-details') }}" class="comment-one__btn"><span
                                            class="icon-share"></span>REPLY</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="comment-form">
                        <h2 class="comment-form__title">Leave a Reply</h2>
                        <form action="{{ route('comment.store') }}" class="comment-one__form contact-form-validated"
                            method="POST" novalidate="novalidate">
                            @csrf
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Your Name" name="name" required>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <input type="email" placeholder="Email Address" name="email" required>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="comment-form__input-box">
                                        <textarea name="message" placeholder="Write a Comment" required></textarea>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="comment-form__btn-box">
                                        <button type="submit" class="thm-btn comment-form__btn">Post Comment <span
                                                class="icon-diagonal-arrow1"></span></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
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
<!--End Blog Details-->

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
