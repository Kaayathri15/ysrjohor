@extends('layouts.app')

@section('title', 'Donation Details - Foundations Digital Platform')
@section('description', 'Help us make a difference in these young people\'s lives. Learn about our education charity and how you can contribute.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/resources/logo-1.png') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Donations Details</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Donations Details</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Donations Details -->
<section class="donations-details">
    <div class="container">
        <div class="row">
            <!--Start Donations Details Content-->
            <div class="col-xl-8">
                <div class="donations-details__content">
                    <!--Start Cause One Single-->
                    <div class="cause-one__single">
                        <div class="cause-one__single-inner">
                            <div class="cause-one__single-img">
                                <img src="{{ asset('assets/images/resources/donations-details-img1.jpg') }}" alt="">
                                <div class="overlay-text">
                                    <p>Educations</p>
                                </div>
                            </div>
                            <div class="cause-one__single-content">
                                <h2><a href="{{ route('contact') }}">Help us make a difference in these young <br> people's
                                        lives.</a>
                                </h2>
                                <p>Participate in our fundraising events to help us generate money and awareness
                                    for
                                    particular causes. Take part in special appeals, crowdfunding campaigns, and
                                    seasonal drives to help us reach our objectives and satisfy pressing needs.
                                    Keep
                                    up with our organization's most recent news, happenings, and impact stories.
                                    Get
                                    frequent updates delivered straight to your inbox by subscribing to our
                                    newsletter. Get the first word on new projects and how you can contribute.
                                    Support our cause by speaking up. Find out more about our advocacy work and
                                    how
                                    you can contribute. Your activism can increase our effect and bring about
                                    significant change, </p>
                                <div class="cause-one__single-bottom">
                                    <div class="cause-one__single-bottom-pattern"
                                        style="background-image: url({{ asset('assets/images/pattern/cause-v1-single-bottom-pattern2.jpg') }});">
                                    </div>
                                    <div class="cause-one__rised-and-progress">
                                        <div class="progress-box">
                                            <div class="inner count-box">
                                                <div class="bar">
                                                    <div class="bar-inner count-bar" data-percent="95%">
                                                        <div class="count-text">95%</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="cause-one__rised-and-goals">
                                            <div class="cause-one__raised">
                                                <p><span>Raised -</span> RM 45.000.00</p>
                                            </div>
                                            <div class="cause-one__goals">
                                                <p><span>Goal -</span> RM 60,000.00</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="btn-box">
                                        <a href="{{ route('donate-now') }}" class="thm-btn">Donate Now <span
                                                class="icon-diagonal-arrow1"></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Cause One Single-->

                    <div class="donations-details__content-text1">
                        <h2>About Charity</h2>
                        <p>Participate in our fundraising events to help us generate money and awareness for
                            particular causes. Take part in special appeals, crowdfunding campaigns, and
                            seasonal
                            drives to help us reach our objectives and satisfy pressing needs. Keep up with our
                            organization's most recent news, happenings, and impact stories.</p>
                    </div>

                    <div class="donations-details__content-img1">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="donations-details__content-img1-single">
                                    <img src="{{ asset('assets/images/resources/donations-details-img2.jpg') }}" alt="">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="donations-details__content-img1-single">
                                    <img src="{{ asset('assets/images/resources/donations-details-img3.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="donations-details__content-text2">
                        <h2>Summary</h2>
                        <p>Participate in our fundraising events to help us generate money and awareness for
                            particular causes. Take part in special appeals, crowdfunding campaigns, and
                            seasonal
                            drives to help us reach our objectives and satisfy pressing needs. Keep up with our
                            organization's most recent news, happenings, and impact stories.</p>
                    </div>

                    <div class="donations-details__content-text3">
                        <h2>Challenge</h2>
                        <p>Participate in our fundraising events to help us generate money and awareness for
                            particular causes. Take part in special appeals, crowdfunding campaigns, and
                            seasonal
                            drives to help</p>
                    </div>

                    <div class="donations-details__content-text4">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="donations-details__content-text4-img">
                                    <img src="{{ asset('assets/images/resources/donations-details-img4.jpg') }}" alt="">
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="donations-details__content-text4-text">
                                    <ul>
                                        <li>
                                            <p><i class="icon-checked"></i> We help companies develop social <a
                                                    href="{{ route('contact') }}">Responsibility</a></p>
                                        </li>
                                        <li>
                                            <p><i class="icon-checked"></i> Helped fund 3,265 Project powerful
                                                corpo
                                                poor.</p>
                                        </li>
                                        <li>
                                            <p><i class="icon-checked"></i> I wish to feed the orangutans</p>
                                        </li>
                                        <li>
                                            <p><i class="icon-checked"></i> Get Involved: Upcoming Events</p>
                                        </li>
                                        <li>
                                            <p><i class="icon-checked"></i> I wish to feed the orangutans</p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="donations-details__content-text4-text2">
                            <p>Participate in our fundraising events to help us generate money and awareness for
                                particular causes. Take part in special appeals, crowdfunding campaigns, and
                                seasonal drives to help us reach our objectives and satisfy pressing needs. Keep
                                up
                                with our organization's most recent news, happenings, and impact stories.</p>
                        </div>
                    </div>

                    <div class="donations-details__content-text5">
                        <div class="title-box">
                            <h2>Recent donors</h2>
                        </div>
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-4">
                                <div class="donations-details__content-text5-single">
                                    <div class="donations-details__content-text5-single-img">
                                        <div class="inner">
                                            <img src="{{ asset('assets/images/resources/donations-details-img5.jpg') }}"
                                                alt="">
                                        </div>
                                    </div>

                                    <div class="donations-details__content-text5-single-text">
                                        <h2>Ronald Richards</h2>
                                        <h3>RM 59</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4">
                                <div class="donations-details__content-text5-single">
                                    <div class="donations-details__content-text5-single-img">
                                        <div class="inner">
                                            <img src="{{ asset('assets/images/resources/donations-details-img6.jpg') }}"
                                                alt="">
                                        </div>
                                    </div>

                                    <div class="donations-details__content-text5-single-text">
                                        <h2>Savannah Nguyen</h2>
                                        <h3>RM 159</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4">
                                <div class="donations-details__content-text5-single">
                                    <div class="donations-details__content-text5-single-img">
                                        <div class="inner">
                                            <img src="{{ asset('assets/images/resources/donations-details-img7.jpg') }}"
                                                alt="">
                                        </div>
                                    </div>

                                    <div class="donations-details__content-text5-single-text">
                                        <h2>Kristin Watson</h2>
                                        <h3>RM 90</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="comment-one">
                        <div class="title-box">
                            <h2>Comments <span>(3)</span></h2>
                        </div>

                        <div class="comment-one__single">
                            <div class="comment-one__image">
                                <img src="{{ asset('assets/images/resources/comment-one-img1.png') }}" alt="">
                            </div>
                            <div class="comment-one__content">
                                <h3>Mariya Dsuza</h3>
                                <span>16 Aug, 2025 06:30pm</span>
                                <p>Provide regular updates to donors and supporters through newsletters, social
                                    media, & the charity website, detailing how funds are being used and the
                                    impact
                                    achieved.</p>

                                <div class="comment-one__btn-box">
                                    <a href="{{ route('contact') }}" class="comment-one__btn"><span
                                            class="icon-share"></span>REPLY</a>
                                </div>
                            </div>
                        </div>

                        <div class="comment-one__single ml90">
                            <div class="comment-one__image">
                                <img src="{{ asset('assets/images/resources/comment-one-img2.png') }}" alt="">
                            </div>
                            <div class="comment-one__content">
                                <h3>Michel Phelops</h3>
                                <span>16 Aug, 2025 06:30pm</span>
                                <p>Use metrics and feedback to assess the success of projects and programs, and
                                    share these results with the community to demonstrate accountability and
                                    build
                                    trust.</p>

                                <div class="comment-one__btn-box">
                                    <a href="{{ route('contact') }}" class="comment-one__btn"><span
                                            class="icon-share"></span>REPLY</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="comment-form">
                        <h2 class="comment-form__title">Leave a Reply</h2>
                        <form action="{{ route('comment.store') }}" method="POST" class="comment-one__form contact-form-validated"
                            novalidate="novalidate">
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
                            </div>
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="comment-form__input-box text-message-box">
                                        <textarea name="message" placeholder="Type Your Message" required></textarea>
                                    </div>
                                    <div class="comment-form__btn-box">
                                        <button type="submit" class="thm-btn comment-form__btn">
                                            Submit Comment <span class="icon-diagonal-arrow1"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="result"></div>
                    </div>
                </div>
            </div>
            <!--End Donations Details Content-->

            <!--Start Sidebar-->
            <div class="col-xl-4">
                <div class="sidebar">
                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__organizer">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="sidebar__organizer-inner">
                            <div class="sidebar__organizer-img">
                                <div class="inner">
                                    <img src="{{ asset('assets/images/resources/sidebar-img1.jpg') }}" alt="">
                                </div>
                            </div>

                            <div class="sidebar__organizer-content">
                                <span>Created 20 april, 2025</span>
                                <h2>Wade Warren</h2>
                                <p>Organizer</p>

                                <ul class="meta-box">
                                    <li>
                                        <p><span class="icon-supermarket-left"></span> Education</p>
                                    </li>
                                    <li>
                                        <p><span class="icon-location"></span> New Jersey, USA</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!--End Sidebar Single-->

                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__latest-posts">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="title-box">
                            <h2>Latest posts</h2>
                        </div>
                        <div class="sidebar__latest-posts-inner">
                            <ul class="sidebar__latest-posts-list">
                                <li>
                                    <div class="img-box">
                                        <img src="{{ asset('assets/images/resources/sidebar-img2.jpg') }}" alt="">
                                    </div>
                                    <div class="content-box">
                                        <p>April 1, 2025</p>
                                        <h3><a href="{{ route('contact') }}">There are many vario <br> ns of passages of</a></h3>
                                    </div>
                                </li>
                                <li>
                                    <div class="img-box">
                                        <img src="{{ asset('assets/images/resources/sidebar-img3.jpg') }}" alt="">
                                    </div>
                                    <div class="content-box">
                                        <p>April 1, 2025</p>
                                        <h3><a href="{{ route('contact') }}">There are many vario <br> ns of passages of</a></h3>
                                    </div>
                                </li>
                                <li>
                                    <div class="img-box">
                                        <img src="{{ asset('assets/images/resources/sidebar-img4.jpg') }}" alt="">
                                    </div>
                                    <div class="content-box">
                                        <p>April 1, 2025</p>
                                        <h3><a href="{{ route('contact') }}">There are many vario <br> ns of passages of</a></h3>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!--End Sidebar Single-->
                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__share">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="title-box">
                            <h2>Share</h2>
                        </div>
                        <div class="sidebar__share-inner">
                            <div class="sidebar__share-list">
                                <a href="#" aria-label="Share on Facebook"><span class="icon-facebook-app-symbol"></span></a>
                                <a href="#" aria-label="Share on Twitter"><span class="icon-twitter"></span></a>
                                <a href="#" aria-label="Share on Instagram"><span class="icon-instagram"></span></a>
                                <a href="#" aria-label="Share on YouTube"><span class="icon-youtube"></span></a>
                            </div>
                        </div>
                    </div>
                    <!--End Sidebar Single-->
                </div>
            </div>
            <!--End Sidebar-->
        </div>
    </div>
    <!--End Donations Details Content-->
</section>
<!--End Donations Details -->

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

@push('scripts')
<script>
$(document).ready(function() {
    // Comment form submission
    $('.comment-one__form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = new FormData(this);
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('.result').html('<div class="alert alert-success">Thank you for your comment! It will be reviewed before publishing.</div>');
                form[0].reset();
            },
            error: function(xhr) {
                $('.result').html('<div class="alert alert-danger">There was an error submitting your comment. Please try again.</div>');
            }
        });
    });
});
</script>
@endpush
