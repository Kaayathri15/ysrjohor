@extends('layouts.app')

@section('title', 'All Campaigns - Foundations Digital Platform')
@section('description', 'Find The Popular Cause And Donate Them - Help the people through our donation platform')

@php
  use Illuminate\Support\Str;
@endphp

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">All Campaigns</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>Campaigns</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Cause One-->
<section class="cause-one cause-one--cause">
<div class="container">
<div class="sec-title text-center sec-title-animation animation-style1">
<div class="sec-title__tagline center">
<div class="left-line"></div>
<div class="text">
<h4>Our Impactful Initiatives</h4>
</div>
<div class="right-line"></div>
</div>
<h2 class="sec-title__title title-animation" style="perspective: 400px;"><div class="split-line" style="display: block; text-align: center; position: relative;"><div style="position:relative;display:inline-block;"><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">S</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">u</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">p</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">p</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">o</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">r</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">t</div></div> <div style="position:relative;display:inline-block;"><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">T</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">h</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">e</div></div> <div style="position:relative;display:inline-block;"><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">I</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">n</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">i</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">t</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">i</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">a</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">t</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">i</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">v</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">e</div></div> <div style="position:relative;display:inline-block;"><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">T</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">h</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">a</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">t</div></div> <div style="position:relative;display:inline-block;"><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">M</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">a</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">t</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">t</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">e</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">r</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">s</div></div> <div style="position:relative;display:inline-block;"><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">M</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">o</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">s</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">t</div></div> </div><div class="split-line" style="display: block; text-align: center; position: relative;"><div style="position:relative;display:inline-block;"> <div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">T</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">o</div></div> <div style="position:relative;display:inline-block;"><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">Y</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">o</div><div style="position: relative; display: inline-block; transform: translate(0px, 0px); opacity: 1;">u</div></div></div></h2>
</div>
<div class="row">
@forelse($campaigns as $campaign)
<div class="col-xl-6 col-lg-6 col-md-6">
    <div class="cause-one__single">
        <div class="cause-one__single-inner">
            <div class="shape1">
                <img src="{{ asset('assets/images/shapes/cause-v1-shape11.png') }}" alt="">
            </div>
            <div class="cause-one__single-img">
                @if($campaign->featured_image)
                    <img src="{{ asset('storage/' . $campaign->featured_image) }}" alt="{{ $campaign->name }}">
                @else
                    <img src="{{ asset('assets/images/resources/cause-v1-img1.jpg') }}" alt="{{ $campaign->name }}">
                @endif
            </div>
            <div class="cause-one__single-content">
                <h2><a href="{{ route('campaigns.show', $campaign->slug) }}">{{ $campaign->name }}</a></h2>
                <p style="font-size: 0.8em; color: #666; text-align: left; margin-top: 10px;">{{ Str::limit($campaign->short_description, 150) }}</p>
                <div class="btn-box">
                    <a href="{{ route('campaigns.show', $campaign->slug) }}" class="thm-btn">Donate Now <span class="icon-diagonal-arrow1"></span></a>
                    <p style="font-size: 0.6em; color: #666; text-align: left; margin-top: 30px;">Disclaimer: We've partnered with <strong>Webhaus</strong> to securely process your donation. Our new payment gateway will be available soon.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="col-12">
    <div class="text-center py-5">
        <h4>No Active Campaigns</h4>
        <p class="text-muted">There are currently no active campaigns. Please check back later.</p>
        <a href="{{ route('home') }}" class="thm-btn">Go Home <span class="icon-diagonal-arrow1"></span></a>
    </div>
</div>
@endforelse
</div>
</div>
</section>
<!--End Cause One-->

@endsection

@push('styles')
<style>
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 50px;
}

.pagination-list {
    display: flex;
    align-items: center;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.pagination-item {
    display: flex;
    align-items: center;
}

.pagination-link {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 45px;
    height: 45px;
    padding: 0 15px;
    font-family: var(--donatix-font-two, "Nunito", sans-serif);
    font-size: 16px;
    font-weight: 600;
    color: var(--donatix-gray, #797E88);
    background-color: var(--donatix-white, #ffffff);
    border: 2px solid #E5E5E5;
    border-radius: var(--donatix-bdr-radius, 30px);
    text-decoration: none;
    transition: all 500ms ease;
    cursor: pointer;
}

.pagination-link:hover {
    color: var(--donatix-white, #ffffff);
    background-color: var(--donatix-base, #CE1126);
    border-color: var(--donatix-base, #CE1126);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(206, 17, 38, 0.3);
}

.pagination-item.active .pagination-link {
    color: var(--donatix-white, #ffffff);
    background-color: var(--donatix-base, #CE1126);
    border-color: var(--donatix-base, #CE1126);
    box-shadow: 0 4px 15px rgba(206, 17, 38, 0.4);
}

.pagination-item.disabled .pagination-link {
    color: #495057;
    background-color: #F8F8F8;
    border-color: #E5E5E5;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.pagination-item.disabled .pagination-link:hover {
    color: #495057;
    background-color: #F8F8F8;
    border-color: #E5E5E5;
    transform: none;
    box-shadow: none;
}

.pagination-link i {
    font-size: 14px;
    font-weight: 600;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .pagination-link {
        min-width: 40px;
        height: 40px;
        padding: 0 12px;
        font-size: 14px;
    }
    
    .pagination-list {
        gap: 5px;
    }
}

@media (max-width: 576px) {
    .pagination-wrapper {
        margin-top: 30px;
    }
    
    .pagination-link {
        min-width: 35px;
        height: 35px;
        padding: 0 10px;
        font-size: 13px;
    }
    
    .pagination-list {
        gap: 3px;
    }
    
    /* Hide page numbers on very small screens, keep only prev/next and current */
    .pagination-item:not(.pagination-item:first-child):not(.pagination-item:last-child):not(.pagination-item.active) .pagination-link {
        display: none;
    }
    
    .pagination-item:not(.pagination-item:first-child):not(.pagination-item:last-child):not(.pagination-item.active) {
        display: none;
    }
}
</style>
@endpush
