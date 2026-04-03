@extends('layouts.app')

@section('title', 'Major Projects')
@section('description', 'Our flagship initiatives, including the Final Rites Construction Project, addressing profound community needs.')

@push('styles')
<style>
.page-header {
    position: relative;
    padding: 170px 0 172px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    overflow: hidden;
    z-index: 1;
}

.page-header__bg {
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    background-attachment: scroll;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center center;
    z-index: -1;
}

.page-header__inner {
    text-align: center;
    position: relative;
    z-index: 2;
}

.page-header__inner h2 {
    color: #fff;
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

.thm-breadcrumb {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
}

.thm-breadcrumb li {
    color: #fff;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
}

.thm-breadcrumb li a {
    color: #fff;
    text-decoration: none;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
}

.sec-title.center {
    text-align: center;
}

.sec-title__tagline.center {
    justify-content: center;
}

.sec-title__tagline.center .left-line,
.sec-title__tagline.center .right-line {
    flex: 1;
    height: 1px;
    background-color: #ddd;
}

.sec-title__tagline.center .text {
    padding: 0 20px;
}
</style>
@endpush

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }});">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Major Projects</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Major Projects</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start About Two-->
<section class="about-two">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__img">
                    <div class="shape2 rotate-me"><img src="{{ asset('assets/images/shapes/about-v2-shape2.png') }}" alt=""></div>
                    
                    <div class="about-two__img-list1" style="display: block; text-align: center;">
                        <img src="{{ asset('assets/images/new/final-rites.jpg') }}" alt="Final Rites Project Render" style="border-radius: 20px; max-width: 100%;">
                    </div>
                </div>
            </div>

            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="about-two__content">
                    <div class="sec-title sec-title-animation animation-style2">
                        <div class="sec-title__tagline">
                            <div class="left-line"></div>
                            <div class="text">
                                <h4>Our Legacy Commitment</h4>
                            </div>
                        </div>
                        <h2 class="sec-title__title title-animation">The Final Rites <br> Construction Project</h2>
                    </div>
                    
                    <div class="about-two__content-text1">
                        <p><strong>Location:</strong> Lot PTD 250801, Mukim Plentong, Johor Bahru</p>
                        
                        <div class="map-buttons" style="margin-top: 20px; margin-bottom: 25px; display: flex; flex-wrap: wrap; gap: 10px;">
                            <a href="https://maps.app.goo.gl/sg3DVt3a5DDDJJSd7" target="_blank" class="thm-btn" style="padding: 12px 25px; font-size: 14px; display: inline-flex; align-items: center;">
                                <i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i> Google Maps
                            </a>
                            
                            <a href="https://www.waze.com/en/live-map/directions?latlng=1.470912%2C103.855657" target="_blank" class="thm-btn" style="padding: 12px 25px; font-size: 14px; background-color: #33ccff; border-color: #33ccff; display: inline-flex; align-items: center;">
                                <i class="fab fa-waze" style="margin-right: 8px;"></i> Waze
                            </a>
                        </div>
                        <p>Beyond our core pillars, YSR undertakes significant, long-term capital projects to address profound community needs. This flagship initiative answers the long-held prayers of the Johor Hindu community, pledging a modern, dignified, and respectful facility for families to conduct final rites.</p>
                    </div>

                    <div class="about-two__content-text3">
                        <p>We are managing this project with full transparency and accountability, ensuring every brick laid honors the sanctity of our mandate.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End About Two-->

<section class="services-one" style="background-color: #f4f6f8; padding-top: 100px; padding-bottom: 70px;">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Project Timeline</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">From Vision to Reality</h2>
        </div>

        <div class="row justify-content-center">
            
            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-setting"></span> 
                    </div>
                    <h2>June 2025</h2>
                    <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 15px;">Scaffolding Erected</h3>
                    <p>Vertical construction begins as scaffolding covers the main structure area.</p>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-implements"></span> 
                    </div>
                    <h2>March 2025</h2>
                    <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 15px;">Piling Works Begin</h3>
                    <p>Heavy machinery moves in to lay the deep foundations required for the facility.</p>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-nature"></span> 
                    </div>
                    <h2>October 2024</h2>
                    <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 15px;">Site Clearing</h3>
                    <p>Initial site clearing works and soil testing completed to ensure safety standards.</p>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                <div class="services-one__single text-center">
                    <div class="services-one__single-icon">
                        <span class="icon-ribbon"></span> 
                    </div>
                    <h2>August 2024</h2>
                    <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 15px;">Project Groundbreaking</h3>
                    <p>Official ceremony marking the start of this historic project.</p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection