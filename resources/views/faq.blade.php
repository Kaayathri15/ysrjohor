@extends('layouts.app')

@section('title', 'FAQ - Foundations Digital Platform')
@section('description', 'Find answers to frequently asked questions about our charity initiatives, donations, and volunteer opportunities.')

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">FAQ</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>FAQ</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Faq Page-->
<section class="faq-page">
    <div class="container">
        <div class="row">
            <!--Start Faq Page Content-->
            <div class="col-xl-6">
                <div class="faq-page__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Frequently Asked Questions</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">Key Questions Answered <br> About Our
                            Charity <br> Initiatives
                        </h2>
                    </div>

                    <div class="faq-page__content__text">
                        <p>Partner with us to make a greater impact. Our corporate sponsorship program offers
                            businesses the opportunity to support our mission while gaining visibility and
                            fulfilling corporate social responsibility goals.</p>
                    </div>
                    <div class="faq-page__content__text2">
                        <div class="faq-page__content__text2-top">
                            <div class="icon-box">
                                <div class="inner">
                                    <span class="icon-question"></span>
                                </div>
                            </div>

                            <div class="content-box">
                                <h2>Still Have Questions?</h2>
                                <p>Get the answers you need, quickly!</p>
                            </div>
                        </div>
                        <div class="faq-page__content__text2-btn">
                            <a href="{{ route('contact') }}" class="thm-btn">Contact Us <span
                                    class="icon-diagonal-arrow1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Faq Page Content-->

            <!--Start Faq Page Faq-->
            <div class="col-xl-6">
                <div class="faq-page-faq">
                    <div class="faq-one__content-faq">
                        <div class="accrodion-grp faq-one-accrodion" data-grp-name="faq-one-accrodion-1">
                            <div class="accrodion active">
                                <div class="accrodion-title">
                                    <h4>Can I choose which cause or child to support?</h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, absolutely! You can choose to support specific causes or children through our platform. When making a donation, you'll have the option to select from our various programs including education, healthcare, emergency relief, and community development initiatives. You can also sponsor a specific child and receive regular updates about their progress.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h4>How do you ensure donations reach the right people?</h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>We maintain complete transparency in our donation process. All donations are tracked through our secure system, and we provide regular reports showing exactly how funds are used. We work directly with local partners and communities to ensure donations reach their intended recipients, and we conduct regular audits to verify proper fund distribution.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h4>How do I know the impact of my donation?</h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>We provide detailed impact reports for all our programs. You'll receive regular updates via email showing the specific outcomes of your donation, including photos, stories, and measurable results. Our online dashboard also allows you to track the progress of projects you've supported in real-time.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h4>Can I choose where my donation goes?</h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, you have full control over where your donation goes. You can choose from our various programs, specific projects, or even designate funds for particular regions or causes. If you prefer, you can also make a general donation that we'll allocate to our most urgent needs.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h4>Is my donation tax-deductible?</h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, all donations to our organization are tax-deductible. We are a registered 501(c)(3) nonprofit organization, and you'll receive a tax receipt for your donation that you can use for tax deduction purposes. The receipt will be sent to your email immediately after your donation is processed.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h4>What payment methods do you accept?</h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>We accept all major credit cards (Visa, MasterCard, American Express), PayPal, bank transfers, and cryptocurrency donations. All payments are processed securely through our encrypted payment system to ensure your financial information is protected.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h4>How can I become a volunteer?</h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>We welcome volunteers from all backgrounds! You can apply through our volunteer application form on the website, or contact us directly. We have opportunities for both local and remote volunteering, including event planning, fundraising, administrative support, and direct community service.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h4>Can I set up recurring donations?</h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Absolutely! We offer flexible recurring donation options. You can set up monthly, quarterly, or annual donations, and you can modify or cancel your recurring donations at any time through your account dashboard or by contacting our support team.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End Faq Page Faq-->
        </div>
    </div>
</section>
<!--End Faq Page-->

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