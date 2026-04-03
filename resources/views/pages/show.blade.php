@extends('layouts.app')

@section('title', $metaTitle)
@section('description', $metaDescription)

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }});">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">{{ $page->title }}</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>{{ $page->title }}</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Static Page Content-->
<section class="about-two">
    <div class="container">
        <div class="row">
            <div class="col-xl-12 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1200ms">
                <div class="about-two__content">
                    <div class="about-two__content-text1">
                        <div class="content">
                            {!! $page->content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>
<!--End Static Page Content-->
@endsection


