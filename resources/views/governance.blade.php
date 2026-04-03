@extends('layouts.app')

@section('title', 'Governance & Board')
@section('description', 'Meet the distinguished Board of Directors and Governance team behind Yayasan Sultanah Rogayah.')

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
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Governance & Board</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li>About Us</li>
                <li>/</li>
                <li>Governance</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<section class="about-two" style="padding-bottom: 0;">
    <div class="container">
        <div class="sec-title text-center sec-title-animation animation-style1">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text">
                    <h4>Leadership & Integrity</h4>
                </div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title title-animation">Guided by Professionalism, <br> Not Politics.</h2>
            <div class="text" style="max-width: 800px; margin: 30px auto 0;">
                <p>To fulfill our Royal Mandate without a political agenda, His Majesty Sultan Ibrahim appointed a Board of Directors comprised of distinguished professionals, not politicians. Each member is an expert in their field, providing oversight and strategic guidance to ensure our initiatives are effective, transparent, and accountable.</p>
            </div>
        </div>
    </div>
</section>

<section class="team-one" style="padding-top: 100px; padding-bottom: 20px;">
    <div class="container">
        <div class="sec-title text-center">
            <div class="sec-title__tagline center">
                <div class="left-line"></div>
                <div class="text"><h4>Our Inspiration</h4></div>
                <div class="right-line"></div>
            </div>
            <h2 class="sec-title__title">Royal Patron</h2>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                <div class="team-one__single" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modal-tuanku">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/tuanku_suit.jpg') }}" alt="His Majesty Sultan Ibrahim">
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2>His Majesty Sultan Ibrahim</h2>
                                <p class="subtitle">Sultan of Johor</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Start Team Two-->
<section class="team-one" style="padding-top: 0; padding-bottom: 100px;">
    <div class="container">
        <div class="sec-title text-center">
            <h2 class="sec-title__title" style="font-size: 36px;">Board of Directors</h2>
        </div>

        <div class="row justify-content-center mb-4">
            
            <div class="col-xl-5 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                <div class="team-one__single" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modal-chairman">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/DSugu.jpg') }}" alt="Dato' Sugumaran">
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2>SAC(R) Dato' Sugumaran Raman</h2>
                                <p class="subtitle">Chairman</p>
                            </div>
                            <div style="margin-top: 10px; color: var(--donatix-base); font-size: 14px;"><i class="fa fa-info-circle"></i> View Portfolio</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                <div class="team-one__single" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modal-raven">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/Ravin.jpg') }}" alt="YB Raven Kumar">
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2>YB Raven Kumar Krishnasamy</h2>
                                <p class="subtitle">Executive Council</p>
                            </div>
                            <div style="margin-top: 10px; color: var(--donatix-base); font-size: 14px;"><i class="fa fa-info-circle"></i> View Portfolio</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="row justify-content-center">

            <div class="col-xl col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                <div class="team-one__single" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modal-balan">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/DBala.jpg') }}" alt="Dato' Dr. Balan">
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2>Dato' Dr. Subrahmanyam Balan</h2>
                                <p class="subtitle">Director (Health)</p>
                            </div>
                            <div style="margin-top: 10px; color: var(--donatix-base); font-size: 14px;"><i class="fa fa-info-circle"></i> View Portfolio</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="400ms">
                <div class="team-one__single" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modal-raman">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/DRaman.jpg') }}" alt="Dato' Raman Velu">
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2>Dato' Raman Velu</h2>
                                <p class="subtitle">Director (Legal)</p>
                            </div>
                            <div style="margin-top: 10px; color: var(--donatix-base); font-size: 14px;"><i class="fa fa-info-circle"></i> View Portfolio</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="500ms">
                <div class="team-one__single" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modal-srithar">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/Srithar.jpg') }}" alt="Prof Dr Srithar">
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2>Prof Dr Tuan Srithar Rajoo</h2>
                                <p class="subtitle">Director (Education)</p>
                            </div>
                            <div style="margin-top: 10px; color: var(--donatix-base); font-size: 14px;"><i class="fa fa-info-circle"></i> View Portfolio</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="600ms">
                <div class="team-one__single" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modal-anpa">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/Anpa.jpg') }}" alt="N. Anpazagan">
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2>Anpazagan Narayanan</h2>
                                <p class="subtitle">Director (Entrepreneurship)</p>
                            </div>
                            <div style="margin-top: 10px; color: var(--donatix-base); font-size: 14px;"><i class="fa fa-info-circle"></i> View Portfolio</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="700ms">
                <div class="team-one__single" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modal-azali">
                    <div class="team-one__single-img">
                        <img src="{{ asset('assets/images/new/profile/Azali.jpg') }}" alt="Muhammad Azali">
                        <div class="team-one__single-content">
                            <div class="text-box">
                                <h2>Muhammad Azali Kalki</h2>
                                <p class="subtitle">Director (Social)</p>
                            </div>
                            <div style="margin-top: 10px; color: var(--donatix-base); font-size: 14px;"><i class="fa fa-info-circle"></i> View Portfolio</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!--End Team Two-->

<!-- Modals -->
<div class="modal fade" id="modal-chairman" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="border-bottom: none; padding: 20px 30px 0;">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background:none; border:none; font-size:30px;">
                    <span aria-hidden="true" style="font-size: 30px; color: var(--donatix-base);">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="padding: 0 40px 40px;">
                <div class="row">
                    
                    <div class="col-lg-5 text-center mb-4 mb-lg-0">
                        <div style="position: relative; display: inline-block;">
                            <img src="{{ asset('assets/images/new/profile/DSugu.jpg') }}" alt="Dato' Sugumaran Raman" style="border-radius: 20px; width: 100%; box-shadow: 0px 10px 30px rgba(0,0,0,0.1);">
                        </div>
                        <h3 style="font-size: 26px; font-weight: 700; margin-top: 25px; margin-bottom: 5px;">Dato' Sugumaran Raman</h3>
                        <p style="color: var(--donatix-base); font-weight: 600; font-size: 16px; text-transform: uppercase;">Chairman</p>
                    </div>

                    <div class="col-lg-7">
                        <div class="bio-content pl-lg-3">
                            <h4 style="font-size: 22px; font-weight: 700; margin-bottom: 20px; color: #1f1f1f; border-bottom: 2px solid #eee; padding-bottom: 10px;">Professional Profile</h4>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Qualification</h5>
                                <p style="font-size: 15px; line-height: 1.6;">Master In Business Administration</p>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Experience</h5>
                                <p style="font-size: 15px; line-height: 1.6;">Retired as a <strong>Senior Assistant Commissioner of Royal Malaysia Police (SAC PDRM)</strong> with 41 years of service.</p>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 10px;">Awards & Honours</h5>
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    <span style="background: #f4f6f8; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #555;">DMIJ</span>
                                    <span style="background: #f4f6f8; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #555;">SMJ</span>
                                    <span style="background: #f4f6f8; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #555;">PSI</span>
                                    <span style="background: #f4f6f8; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #555;">PIS</span>
                                    <span style="background: #f4f6f8; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #555;">PJPN</span>
                                    <span style="background: #f4f6f8; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #555;">PSPP</span>
                                    <span style="background: #f4f6f8; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #555;">AMN</span>
                                </div>
                            </div>

                            <div>
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Current Appointments</h5>
                                <ul style="list-style: none; padding: 0; font-size: 15px; line-height: 1.6;">
                                    <li style="margin-bottom: 8px;">• Chairman, Yayasan Sultanah Rogayah</li>
                                    <li style="margin-bottom: 8px;">• Personal Officer to His Majesty Sultan Of Johor</li>
                                    <li>• Chairman, RESPA Johor</li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-raven" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="border-bottom: none; padding: 20px 30px 0;">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background:none; border:none; font-size:30px;">
                    <span aria-hidden="true" style="font-size: 30px; color: var(--donatix-base);">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="padding: 0 40px 40px;">
                <div class="row">
                    
                    <div class="col-lg-5 text-center mb-4 mb-lg-0">
                        <div style="position: relative; display: inline-block;">
                            <img src="{{ asset('assets/images/new/profile/Ravin.jpg') }}" alt="YB Raven Kumar Krishnasamy" style="border-radius: 20px; width: 100%; box-shadow: 0px 10px 30px rgba(0,0,0,0.1);">
                        </div>
                        <h3 style="font-size: 26px; font-weight: 700; margin-top: 25px; margin-bottom: 5px;">YB Raven Kumar Krishnasamy</h3>
                        <p style="color: var(--donatix-base); font-weight: 600; font-size: 16px; text-transform: uppercase;">Board of Directors</p>
                    </div>

                    <div class="col-lg-7">
                        <div class="bio-content pl-lg-3">
                            <h4 style="font-size: 22px; font-weight: 700; margin-bottom: 20px; color: #1f1f1f; border-bottom: 2px solid #eee; padding-bottom: 10px;">Professional Profile</h4>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Qualification</h5>
                                <p style="font-size: 15px; line-height: 1.6;">LLB Hons</p>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Experience</h5>
                                <ul style="list-style: none; padding: 0; font-size: 15px; line-height: 1.6;">
                                    <li style="margin-bottom: 8px;">• Member of Johore Legislative Assembly (2013 – Present)</li>
                                    <li>• Johor State EXCO (2022 – Present)</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 10px;">Awards & Honours</h5>
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    <span style="background: #f4f6f8; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #555;">KMN</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-balan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="border-bottom: none; padding: 20px 30px 0;">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background:none; border:none; font-size:30px;">
                    <span aria-hidden="true" style="font-size: 30px; color: var(--donatix-base);">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="padding: 0 40px 40px;">
                <div class="row">
                    
                    <div class="col-lg-4 text-center mb-4 mb-lg-0">
                        <div style="position: relative; display: inline-block;">
                            <img src="{{ asset('assets/images/new/profile/DBala.jpg') }}" alt="Dato’ Dr. Subrahmanyam" style="border-radius: 20px; width: 100%; box-shadow: 0px 10px 30px rgba(0,0,0,0.1);">
                        </div>
                        <h3 style="font-size: 24px; font-weight: 700; margin-top: 25px; margin-bottom: 5px;">Dato’ Dr. Subrahmanyam Balan</h3>
                        <p style="color: var(--donatix-base); font-weight: 600; font-size: 15px; text-transform: uppercase;">Board of Directors</p>
                    </div>

                    <div class="col-lg-8">
                        <div class="bio-content pl-lg-3" style="max-height: 600px; overflow-y: auto; padding-right: 10px;">
                            <h4 style="font-size: 22px; font-weight: 700; margin-bottom: 20px; color: #1f1f1f; border-bottom: 2px solid #eee; padding-bottom: 10px;">Professional Profile</h4>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Qualification</h5>
                                <ul style="list-style: none; padding: 0; font-size: 14px; line-height: 1.6;">
                                    <li style="margin-bottom: 5px;">• <strong>Professional Degree (MBBS)</strong>, Kasturba Medical College (Mysore University, India), 1983</li>
                                    <li>• <strong>Specialist Degree (Masters in Anesthesia)</strong>, UKM, 1991
                                        <ul style="padding-left: 20px; font-size: 13px; color: #666; margin-top: 3px;">
                                            <li>1st year: Hospital Kuala Lumpur</li>
                                            <li>2nd year: Institute Jantung Negara</li>
                                            <li>Final year: Royal Prince Alfred Hospital, NSW Australia</li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Specialization</h5>
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    <span style="background: #f0f2f5; padding: 3px 10px; border-radius: 5px; font-size: 13px;">General & Regional Anesthesia</span>
                                    <span style="background: #f0f2f5; padding: 3px 10px; border-radius: 5px; font-size: 13px;">General Intensive Care</span>
                                    <span style="background: #f0f2f5; padding: 3px 10px; border-radius: 5px; font-size: 13px;">Acute Pain Service</span>
                                    <span style="background: #f0f2f5; padding: 3px 10px; border-radius: 5px; font-size: 13px;">Cardiac & Thoracic Anesthesia</span>
                                    <span style="background: #f0f2f5; padding: 3px 10px; border-radius: 5px; font-size: 13px;">Cardio Pulmonary Perfusion</span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Key Career History</h5>
                                <ul style="list-style: none; padding: 0; font-size: 14px; line-height: 1.6;">
                                    <li style="margin-bottom: 5px;"><strong>2006:</strong> Senior Consultant & Head of Dept (General Anaesthesia & ICU), HSAJB</li>
                                    <li style="margin-bottom: 5px;"><strong>1996:</strong> Consultant Cardiac Anaesthetist & Head of Cardiothoracic Unit, HSAJB</li>
                                    <li style="margin-bottom: 5px;"><strong>1993:</strong> Senior Registrar Specialist, Royal Prince Alfred Hospital (Australia)</li>
                                    <li><strong>1992:</strong> Specialist Anaesthetist, HKL & IJN</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Royal Service & Leadership</h5>
                                <ul style="list-style: disc; padding-left: 15px; font-size: 14px; line-height: 1.6;">
                                    <li>Consultant Specialist in attendance for <strong>His Majesty Sultan Ibrahim</strong> (Overseas surgical treatment & Ruler’s Conferences).</li>
                                    <li>Consultant Specialist Coordinator for the Late Sultan Iskandar (1999–2009).</li>
                                    <li>Advisor & Clinical Coordinator for State Anaesthetic & Intensive Care Services Johor.</li>
                                    <li>Member of the Johor State Health Advisory Board.</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Academic & Professional Bodies</h5>
                                <ul style="list-style: disc; padding-left: 15px; font-size: 14px; line-height: 1.6;">
                                    <li>Chief Examiner for Post Basic Intensive Care Course (MOH).</li>
                                    <li>Hon. Lecturer for Masters in Anaesthesiology (UKM, USM, UM).</li>
                                    <li>Member of National Anaesthesia Credentialing Board.</li>
                                    <li>President of the Perfusion Society Johore Bahru (since 2000).</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 10px;">Awards & Honours</h5>
                                <ul style="list-style: none; padding: 0; font-size: 14px; line-height: 1.6;">
                                    <li style="margin-bottom: 5px;">• <strong>SPMJ (Dato’ Seri)</strong> - Conferred by His Majesty Sultan of Johor (2009)</li>
                                    <li style="margin-bottom: 5px;">• <strong>DPMJ (Dato’)</strong> - Conferred by His Majesty Sultan of Johor (2002)</li>
                                    <li style="margin-bottom: 5px;">• <strong>SMJ</strong> - Conferred by His Majesty Sultan of Johor (2000)</li>
                                    <li style="margin-bottom: 5px;">• <strong>Ambassador of Peace</strong> by World Peace Federation (2006/2007)</li>
                                    <li>• <strong>Malaysian Book of Records:</strong> Largest CPR Training Event (2006)</li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-raman" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="border-bottom: none; padding: 20px 30px 0;">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background:none; border:none; font-size:30px;">
                    <span aria-hidden="true" style="font-size: 30px; color: var(--donatix-base);">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="padding: 0 40px 40px;">
                <div class="row">
                    
                    <div class="col-lg-5 text-center mb-4 mb-lg-0">
                        <div style="position: relative; display: inline-block;">
                            <img src="{{ asset('assets/images/new/profile/DRaman.jpg') }}" alt="Dato’ Raman" style="border-radius: 20px; width: 100%; box-shadow: 0px 10px 30px rgba(0,0,0,0.1);">
                        </div>
                        <h3 style="font-size: 26px; font-weight: 700; margin-top: 25px; margin-bottom: 5px;">Dato’ Raman</h3>
                        <p style="color: var(--donatix-base); font-weight: 600; font-size: 16px; text-transform: uppercase;">Board of Directors</p>
                    </div>

                    <div class="col-lg-7">
                        <div class="bio-content pl-lg-3">
                            <h4 style="font-size: 22px; font-weight: 700; margin-bottom: 20px; color: #1f1f1f; border-bottom: 2px solid #eee; padding-bottom: 10px;">Professional Profile</h4>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Qualification</h5>
                                <p style="font-size: 15px; line-height: 1.6;">LLB (Hons) UK, CLP</p>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Experience</h5>
                                <p style="font-size: 15px; line-height: 1.6;">Advocate & Solicitor practicing for 22 years.</p>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 10px;">Awards & Honours</h5>
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    <span style="background: #f4f6f8; padding: 4px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #555;">DIMP (Sultan of Pahang)</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Other Positions</h5>
                                <ul style="list-style: none; padding: 0; font-size: 15px; line-height: 1.6;">
                                    <li style="margin-bottom: 8px;">• Past President of Rotary Club of Tebrau</li>
                                    <li>• Former Enforcement Officer in the Custom Department Malaysia</li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-srithar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="border-bottom: none; padding: 20px 30px 0;">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background:none; border:none; font-size:30px;">
                    <span aria-hidden="true" style="font-size: 30px; color: var(--donatix-base);">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="padding: 0 40px 40px;">
                <div class="row">
                    
                    <div class="col-lg-4 text-center mb-4 mb-lg-0">
                        <div style="position: relative; display: inline-block;">
                            <img src="{{ asset('assets/images/new/profile/Srithar.jpg') }}" alt="Prof. Dr. Tuan Srithar Rajoo" style="border-radius: 20px; width: 100%; box-shadow: 0px 10px 30px rgba(0,0,0,0.1);">
                        </div>
                        <h3 style="font-size: 24px; font-weight: 700; margin-top: 25px; margin-bottom: 5px;">Prof. Dr. Tuan Srithar Rajoo</h3>
                        <p style="color: var(--donatix-base); font-weight: 600; font-size: 15px; text-transform: uppercase;">Board of Directors</p>
                    </div>

                    <div class="col-lg-8">
                        <div class="bio-content pl-lg-3" style="max-height: 600px; overflow-y: auto; padding-right: 10px;">
                            <h4 style="font-size: 22px; font-weight: 700; margin-bottom: 20px; color: #1f1f1f; border-bottom: 2px solid #eee; padding-bottom: 10px;">Professional Profile</h4>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Qualification</h5>
                                <ul style="list-style: none; padding: 0; font-size: 14px; line-height: 1.6;">
                                    <li style="margin-bottom: 5px;">• <strong>PhD (Mech. Engr.)</strong>, Imperial College London, 2007</li>
                                    <li style="margin-bottom: 5px;">• <strong>M.Eng (Mech. Engr.)</strong>, Universiti Teknologi Malaysia, 2001</li>
                                    <li style="margin-bottom: 5px;">• <strong>M.Eng (Engr. Mgmt.)</strong>, Universiti Teknologi Malaysia, 1999</li>
                                    <li>• <strong>B.Eng (Mech. Engr.)</strong>, Universiti Teknologi Malaysia, 1998</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Experience</h5>
                                <ul style="list-style: none; padding: 0; font-size: 14px; line-height: 1.6;">
                                    <li style="margin-bottom: 8px;"><strong>2002 – Present:</strong> Lecturer to Professor, Universiti Teknologi Malaysia (UTM)</li>
                                    <li style="margin-bottom: 8px;"><strong>2014 – Present:</strong> Director, UTM-LoCARtic Research Centre</li>
                                    <li style="margin-bottom: 8px;"><strong>2008 – Present:</strong> Visiting Academic, Imperial College London</li>
                                    <li><strong>2019 – Present:</strong> Director, Locartic Sdn Bhd</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Awards & Honours</h5>
                                <ul style="list-style: disc; padding-left: 15px; font-size: 14px; line-height: 1.6;">
                                    <li style="margin-bottom: 8px;"><strong>Elsevier 3D Printing Grand Challenge</strong> (2018) – Winning Paper</li>
                                    <li style="margin-bottom: 8px;"><strong>Dugald Clerk Prize 2011</strong> – IMechE UK (Internal Combustion Engine Research)</li>
                                    <li style="margin-bottom: 8px;"><strong>2008 UNWIN Prize</strong> – Best Mechanical Engineering Ph.D thesis, Imperial College London</li>
                                    <li style="margin-bottom: 8px;"><strong>Invited Speaker:</strong> IMechE Turbocharger Conf (Singapore 2019), FPC UK (2014), ASGE Singapore (2013)</li>
                                    <li><strong>Invited Lecture:</strong> Shanghai Jiao Tong University (2017)</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Patents</h5>
                                <ul style="list-style: none; padding: 0; font-size: 13px; line-height: 1.6; color: #555;">
                                    <li style="margin-bottom: 10px; border-left: 3px solid var(--donatix-base); padding-left: 10px;">
                                        <strong>Flow Control Device for a Turbocharger</strong><br>
                                        Pub No: WO/2006/061588 | European Patent EP1828561
                                    </li>
                                    <li style="margin-bottom: 10px; border-left: 3px solid var(--donatix-base); padding-left: 10px;">
                                        <strong>Passively Controlled Turbocharger</strong><br>
                                        Pub No: WO/2008/129274
                                    </li>
                                    <li style="border-left: 3px solid var(--donatix-base); padding-left: 10px;">
                                        <strong>Variable Flow-Restricting Turbine Assembly</strong><br>
                                        Pub No: WO/2014/184542
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-anpa" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="border-bottom: none; padding: 20px 30px 0;">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background:none; border:none; font-size:30px;">
                    <span aria-hidden="true" style="font-size: 30px; color: var(--donatix-base);">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="padding: 0 40px 40px;">
                <div class="row">
                    
                    <div class="col-lg-5 text-center mb-4 mb-lg-0">
                        <div style="position: relative; display: inline-block;">
                            <img src="{{ asset('assets/images/new/profile/Anpa.jpg') }}" alt="Mr. N. Anpazagan Narayanan" style="border-radius: 20px; width: 100%; box-shadow: 0px 10px 30px rgba(0,0,0,0.1);">
                        </div>
                        <h3 style="font-size: 26px; font-weight: 700; margin-top: 25px; margin-bottom: 5px;">Mr. N. Anpazagan Narayanan</h3>
                        <p style="color: var(--donatix-base); font-weight: 600; font-size: 16px; text-transform: uppercase;">Board of Directors</p>
                    </div>

                    <div class="col-lg-7">
                        <div class="bio-content pl-lg-3">
                            <h4 style="font-size: 22px; font-weight: 700; margin-bottom: 20px; color: #1f1f1f; border-bottom: 2px solid #eee; padding-bottom: 10px;">Professional Profile</h4>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Qualification</h5>
                                <p style="font-size: 15px; line-height: 1.6;">Vocational Education</p>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Experience</h5>
                                <ul style="list-style: none; padding: 0; font-size: 15px; line-height: 1.6;">
                                    <li style="margin-bottom: 15px;">
                                        <strong>Solid Based Resources Sdn Bhd</strong> (Current)<br>
                                        <span style="color: #555; font-size: 14px;">Position: Business Development</span>
                                    </li>
                                    <li>
                                        <strong>Parexgroup Sdn Bhd</strong> (Retired)<br>
                                        <span style="color: #555; font-size: 14px;">Position: Operation Manager</span>
                                        <p style="font-size: 13px; color: #666; margin-top: 5px; line-height: 1.5;">
                                            30 Years’ Experience in Waterproofing Product Manufacturing, Tile Adhesives, and Related Building Products in Malaysia.
                                        </p>
                                    </li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 10px;">Awards & Honours</h5>
                                <ul style="list-style: disc; padding-left: 15px; font-size: 14px; line-height: 1.6;">
                                    <li>Asian Business Excellence Awards</li>
                                    <li>International Business Federation (IBF)</li>
                                    <li>Indian Entrepreneurs Chambers Malaysia</li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-azali" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
            
            <div class="modal-header" style="border-bottom: none; padding: 20px 30px 0;">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background:none; border:none; font-size:30px;">
                    <span aria-hidden="true" style="font-size: 30px; color: var(--donatix-base);">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="padding: 0 40px 40px;">
                <div class="row">
                    
                    <div class="col-lg-5 text-center mb-4 mb-lg-0">
                        <div style="position: relative; display: inline-block;">
                            <img src="{{ asset('assets/images/new/profile/Azali.jpg') }}" alt="Mr. Muhammad Azali" style="border-radius: 20px; width: 100%; box-shadow: 0px 10px 30px rgba(0,0,0,0.1);">
                        </div>
                        <h3 style="font-size: 26px; font-weight: 700; margin-top: 25px; margin-bottom: 5px;">Mr. Muhammad Azali</h3>
                        <p style="color: var(--donatix-base); font-weight: 600; font-size: 16px; text-transform: uppercase;">Board of Directors</p>
                    </div>

                    <div class="col-lg-7">
                        <div class="bio-content pl-lg-3" style="max-height: 600px; overflow-y: auto; padding-right: 10px;">
                            <h4 style="font-size: 22px; font-weight: 700; margin-bottom: 20px; color: #1f1f1f; border-bottom: 2px solid #eee; padding-bottom: 10px;">Professional Profile</h4>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Qualification</h5>
                                <ul style="list-style: none; padding: 0; font-size: 15px; line-height: 1.6;">
                                    <li>• M.Ed. Psychology</li>
                                    <li>• B.Ed. TESL</li>
                                    <li>• Dip. In. Edu</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Experience & Contributions</h5>
                                <ul style="list-style: none; padding: 0; font-size: 14px; line-height: 1.6;">
                                    <li style="margin-bottom: 8px;"><strong>1994-2004:</strong> Secretary, PEMADAM Johor Bahru</li>
                                    <li style="margin-bottom: 8px;"><strong>2004-2016:</strong> Chairman, Drugs Rehabilitation Committee AADK Johor Bahru</li>
                                    <li style="margin-bottom: 8px;"><strong>2012-2016:</strong> Deputy Chairman, Skuad 1 Malaysia AADK Johor</li>
                                    <li style="margin-bottom: 8px;"><strong>2014-2016:</strong> Deputy Chairman, Board of Visitors PUSPEN, AADK Johor</li>
                                    <li style="margin-bottom: 8px;">• Presented papers at <em>Asean Workshop On Community Against Drugs</em></li>
                                    <li style="margin-bottom: 8px;">• Former Columnist <em>Suara Johor</em> (1997-2000)</li>
                                    <li>• Special Officer to the District Officer on drugs matters</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <h5 style="font-size: 16px; font-weight: 700; color: var(--donatix-base); margin-bottom: 5px;">Professional Affiliations</h5>
                                <ul style="list-style: disc; padding-left: 15px; font-size: 14px; line-height: 1.6;">
                                    <li>Certified Professional Coloured Brain Psychology Trainer</li>
                                    <li>Certified Professional Trainer (TTT) HRDC</li>
                                    <li>Associate Member, Malaysian Institute of Management (MIM)</li>
                                    <li>Member, Institute of Management Sarawak (Massa)</li>
                                    <li>Associate Member, Malaysian Association of Professional Speakers</li>
                                    <li>Chairman, Malaysian Very Exclusive Authors Group (Mavearo)</li>
                                    <li>Board Member of Justices Malaysian Prisons</li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modals -->

@endsection