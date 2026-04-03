<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') || {{ config('app.name', 'Laravel') }}</title>
    
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicons/favicon-32x32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicons/favicon-16x16.png') }}" />
    <link rel="manifest" href="{{ asset('assets/images/favicons/site.webmanifest') }}" />
    <meta name="description" content="@yield('description', 'Donatix HTML 5 Template')" />

    <!-- Resource Hints for Performance -->
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com/" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>

    <!-- LoadCSS polyfill for browsers that don't support preload - Must load early -->
    <script>
        /*! loadCSS. [c]2017 Filament Group, Inc. MIT License */
        (function(w){"use strict";if(!w.loadCSS){w.loadCSS=function(href,rel,media){var doc=w.document;var ss=doc.createElement("link");var ref;if(rel){ss.rel=rel;}else{ref=doc.getElementsByTagName("script")[0];ss.rel="stylesheet";}ss.href=href;ss.media=media||"only x";function onloadcssdefined(cb){var resolvedHref=ss.href;var sheets=doc.styleSheets;for(var i=0;i<sheets.length;i++){if(sheets[i].href===resolvedHref){return cb();}}setTimeout(function(){onloadcssdefined(cb);});}function enableStylesheet(){if(ss.addEventListener){ss.removeEventListener("load",enableStylesheet);}ss.media=media||"all";}if(ss.addEventListener){ss.addEventListener("load",enableStylesheet);}ss.onloadcssdefined=onloadcssdefined;onloadcssdefined(enableStylesheet);ref?ref.parentNode.insertBefore(ss,ref):doc.head.appendChild(ss);return ss;};}})(window);
    </script>

    <!-- Fonts - Load asynchronously with preload -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&amp;family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&amp;family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&amp;family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&amp;family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;display=swap" rel="stylesheet"></noscript>
    
    <!-- Preload critical font files -->
    <link rel="preload" href="{{ asset('assets/fonts/fa-solid-900.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/fa-regular-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/fa-brands-400.woff2') }}" as="font" type="font/woff2" crossorigin>

    <!-- Critical CSS - Bootstrap loads async, style.css loads async -->
    <link rel="preload" href="{{ asset('assets/css/bootstrap.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" /></noscript>
    
    <!-- Main stylesheet - Load async (non-critical for initial render) -->
    <link rel="preload" href="{{ asset('assets/css/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" /></noscript>
    
    <!-- Responsive CSS - Load async -->
    <link rel="preload" href="{{ asset('assets/css/responsive.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" /></noscript>
    
    <!-- Dark theme CSS - Load async -->
    <link rel="preload" href="{{ asset('assets/css/dark.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/dark.css') }}" /></noscript>

    <!-- Non-Critical CSS - Load asynchronously -->
    <link rel="preload" href="{{ asset('assets/css/animate.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/custom-animate.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/custom-animate.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/swiper.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/swiper.min.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/font-awesome-all.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/font-awesome-all.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/jarallax.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/jarallax.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/jquery.magnific-popup.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/jquery.magnific-popup.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/flaticon.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/owl.carousel.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/owl.theme.default.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/nice-select.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/jquery-ui.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/aos.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/odometer.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/odometer.min.css') }}" /></noscript>

    <!-- Module CSS - Load asynchronously (especially large files) -->
    <link rel="preload" href="{{ asset('assets/css/module-css/slider.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/slider.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/footer.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/footer.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/why-choose.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/why-choose.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/cta.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/cta.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/cause.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/cause.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/approch.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/approch.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/testimonial.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/testimonial.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/about.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/about.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/contact.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/contact.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/event.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/event.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/blog.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/blog.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/service.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/service.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/project.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/project.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/team.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/team.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/video.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/video.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/feature.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/feature.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/counter.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/counter.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/brand.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/brand.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/pricing.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/pricing.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/sliding-text.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/sliding-text.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/faq.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/faq.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/page-header.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/page-header.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/error.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/error.css') }}" /></noscript>
    
    <link rel="preload" href="{{ asset('assets/css/module-css/gallery.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/module-css/gallery.css') }}" /></noscript>

    <!-- Minimal critical CSS inline for above-fold content (prevents FOUC) -->
    <style>
        /* Critical above-fold styles */
        body{margin:0;font-family:"Nunito Sans",sans-serif;visibility:hidden;background:#1F1F1F;color:#fff}
        body.loaded{visibility:visible}
        .main-slider-one__single{min-height:100vh;display:flex;align-items:center}
        .container{width:100%;max-width:1200px;margin:0 auto;padding:0 15px}
    </style>

    <!-- Critical JavaScript - Load early with defer -->
    <script src="{{ asset('assets/js/jquery-latest.js') }}" defer></script>

    @stack('styles')
</head>

<body class="custom-cursor dark-theme">
<script>document.body.classList.add('loaded');</script>

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <!--Start Preloader-->
    <div class="loader js-preloader">
        <div></div>
        <div></div>
        <div></div>
    </div>
    <!--End Preloader-->

    <!-- Chat Icon -->
    <div class="chat-icon"><button type="button" class="chat-toggler" aria-label="Open chat form"><i class="fa fa-comment"></i></button></div>
    
    <!--Chat Popup-->
    <div id="chat-popup" class="chat-popup">
        <div class="popup-inner">
            <div class="close-chat"><i class="fa fa-times"></i></div>
            <div class="chat-form">
                <p>Please fill out the form below and we will get back to you as soon as possible.</p>
                <form action="{{ route('contact.store') }}" method="POST" class="contact-form-validated">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Your Text"></textarea>
                    </div>
                    <div class="form-group message-btn">
                        <button type="submit" class="thm-btn">
                            Submit Now
                            <span class="icon-arrow-right"></span>
                        </button>
                    </div>
                    <div class="result"></div>
                </form>
            </div>
        </div>
    </div>

    <!-- Start sidebar widget content -->
    <div class="xs-sidebar-group info-group info-sidebar">
        <div class="xs-overlay xs-bg-black"></div>
        <div class="xs-sidebar-widget">
            <div class="sidebar-widget-container">
                <div class="widget-heading">
                    <a href="#" class="close-side-widget">X</a>
                </div>
                <div class="sidebar-textwidget">
                    <div class="sidebar-info-contents">
                        <div class="content-inner">
                            <div class="logo">
                                <a href="{{ route('home') }}" aria-label="Go to homepage"><img src="{{ asset('assets/images/resources/logo-2.png') }}" alt="" /></a>
                            </div>
                            <div class="content-box">
                                <h4>About Us</h4>
                                <div class="inner-text">
                                    <p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has
                                        roots in a piece of classical Latin literature from 45 BC, making it over
                                        2000 years old.
                                    </p>
                                </div>
                            </div>

                            <div class="form-inner">
                                <h4>Get a free quote</h4>
                                <form action="{{ route('contact.store') }}" method="POST" class="contact-form-validated">
                                    @csrf
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="Name" required="">
                                    </div>
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Email" required="">
                                    </div>
                                    <div class="form-group">
                                        <textarea name="message" placeholder="Message..." required></textarea>
                                    </div>
                                    <div class="form-group message-btn">
                                        <button class="thm-btn" type="submit" data-loading-text="Please wait...">
                                            Submit Now <span class="icon-arrow-right"></span>
                                        </button>
                                    </div>
                                    <div class="result"></div>
                                </form>
                            </div>

                            <div class="sidebar-contact-info">
                                <h4>Contact Info</h4>
                                <ul class="list-unstyled">
                                    <li>
                                        <span class="icon-location"></span> 88 broklyn street, New York
                                    </li>
                                    <li>
                                        <span class="icon-call"></span>
                                        <a href="tel:123456789">+1 555-9990-153</a>
                                    </li>
                                    <li>
                                        <span class="icon-envelope"></span>
                                        <a href="mailto:info@example.com">info@example.com</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="thm-social-link1">
                                <ul class="social-box list-unstyled">
                                    <li>
                                        <a href="#"><i class="icon-facebook" aria-hidden="true"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="icon-xpa" aria-hidden="true"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="icon-link-in" aria-hidden="true"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="icon-instagram" aria-hidden="true"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End sidebar widget content -->

    <div class="page-wrapper">
        @include('layouts.header')
        
        <main>
            @yield('content')
        </main>
        
        @include('layouts.footer')
    </div>

    <!-- Mobile Navigation -->
    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="{{ route('home') }}" aria-label="Go to homepage"><img src="{{ asset('assets/images/resources/logo-2.png') }}" alt="" /></a>
            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <!-- /.mobile-nav__container -->

            <ul class="mobile-nav__contact list-unstyled">
                <li>
                    <i class="fa fa-envelope"></i>
                    <a href="mailto:info@example.com">info@example.com</a>
                </li>
                <li>
                    <i class="fa fa-phone-alt"></i>
                    <a href="tel:123456789">+1 555-9990-153</a>
                </li>
            </ul>
            <!-- /.mobile-nav__contact -->
            <div class="mobile-nav__top">
                <div class="mobile-nav__social">
                    <a href="#" class="fab fa-twitter" aria-label="Follow us on Twitter"></a>
                    <a href="#" class="fab fa-facebook-square" aria-label="Follow us on Facebook"></a>
                    <a href="#" class="fab fa-pinterest-p" aria-label="Follow us on Pinterest"></a>
                    <a href="#" class="fab fa-instagram" aria-label="Follow us on Instagram"></a>
                </div>
                <!-- /.mobile-nav__social -->
            </div>
            <!-- /.mobile-nav__top -->
        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->

    <!-- Search Popup -->
    <div class="search-popup">
        <div class="color-layer"></div>
        <button class="close-search" aria-label="Close search"><span class="far fa-times fa-fw"></span></button>
        <form method="post" action="{{ route('search') }}">
            @csrf
            <div class="form-group">
                <input type="search" name="search-field" value="" placeholder="Search Here" required="">
                <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
            </div>
        </form>
    </div>
    <!-- End Search Popup -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text"> Go Back Top</span>
    </a>

    <!-- Core JavaScript - Load with defer (jQuery already loaded in head) -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" defer></script>

    <!-- Plugin JavaScript - Load with defer (non-critical) -->
    <script src="{{ asset('assets/js/jarallax.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery.ajaxchimp.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery.appear.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/swiper.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/wNumb.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/wow.js') }}" defer></script>
    <script src="{{ asset('assets/js/isotope.js') }}" defer></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery-ui.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/marquee.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/countdown.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery.circleType.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery.fittext.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery.lettering.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/jquery-sidebar-content.js') }}" defer></script>
    <script src="{{ asset('assets/js/aos.js') }}" defer></script>
    <script src="{{ asset('assets/js/odometer.min.js') }}" defer></script>

    <!-- GSAP Animation Library - Load with defer -->
    <script src="{{ asset('assets/js/gsap/gsap.js') }}" defer></script>
    <script src="{{ asset('assets/js/gsap/ScrollTrigger.js') }}" defer></script>
    <script src="{{ asset('assets/js/gsap/SplitText.js') }}" defer></script>

    <!-- Template JS - Load with defer (depends on plugins) -->
    <script src="{{ asset('assets/js/script.js') }}" defer></script>

    <!-- Accessibility: Add aria-labels to owl carousel dots -->
    <script>
        (function() {
            function addAriaLabelsToOwlDots() {
                // Find all owl-dot buttons and add aria-labels
                document.querySelectorAll('.owl-dot').forEach(function(dot, index) {
                    var isActive = dot.classList.contains('active');
                    var slideNumber = index + 1;
                    var carousel = dot.closest('.owl-carousel');
                    
                    // Get carousel context if available
                    var carouselName = carousel ? (carousel.getAttribute('data-carousel-name') || 'carousel') : 'carousel';
                    
                    dot.setAttribute('aria-label', 'Go to slide ' + slideNumber + ' of ' + carouselName);
                    
                    if (isActive) {
                        dot.setAttribute('aria-current', 'true');
                    } else {
                        dot.removeAttribute('aria-current');
                    }
                });
            }

            // Function to initialize accessibility labels
            function initOwlCarouselAccessibility() {
                // Run immediately
                addAriaLabelsToOwlDots();
                
                // Run after a delay to catch late-initialized carousels
                setTimeout(addAriaLabelsToOwlDots, 500);
                setTimeout(addAriaLabelsToOwlDots, 1000);
                setTimeout(addAriaLabelsToOwlDots, 2000);
            }

            // Run after DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    initOwlCarouselAccessibility();
                    
                    // Observe for dynamically added carousels
                    var observer = new MutationObserver(function(mutations) {
                        addAriaLabelsToOwlDots();
                    });
                    
                    observer.observe(document.body, {
                        childList: true,
                        subtree: true
                    });
                });
            } else {
                initOwlCarouselAccessibility();
            }
            
            // Also run when owl carousel events fire
            document.addEventListener('DOMContentLoaded', function() {
                // Listen for owl carousel initialized/changed events
                document.querySelectorAll('.owl-carousel').forEach(function(carousel) {
                    if (typeof jQuery !== 'undefined' && jQuery(carousel).data('owl.carousel')) {
                        jQuery(carousel).on('initialized.owl.carousel changed.owl.carousel', function() {
                            addAriaLabelsToOwlDots();
                        });
                    }
                });
            });
        })();
    </script>

    <!-- Accessibility: Add aria-labels to icon-only links -->
    <script>
        (function() {
            function addAriaLabelsToIconLinks() {
                // Map of icon classes to aria-label text
                var iconLabelMap = {
                    'icon-facebook-app-symbol': 'Visit Facebook',
                    'icon-twitter': 'Visit Twitter',
                    'icon-instagram': 'Visit Instagram',
                    'icon-youtube': 'Visit YouTube',
                    'icon-linkedin-big-logo': 'Visit LinkedIn',
                    'icon-behance': 'Visit Behance',
                    'icon-pinterest-p': 'Visit Pinterest',
                    'icon-star': 'Rate star',
                    'icon-plus': 'View more',
                    'icon-shopping-cart': 'View shopping cart',
                    'icon-diagonal-arrow1': 'Continue',
                    'icon-play-button-arrowhead': 'Play video',
                    'icon-arrow-right': 'Next',
                    'icon-arrow-left': 'Previous',
                    'fa-bars': 'Toggle menu',
                    'fa-search': 'Search',
                    'fa-comment': 'Open chat',
                    'fa-times': 'Close',
                    'fa-star': 'Star',
                    'fa-sun': 'Switch to light theme',
                    'fa-moon': 'Switch to dark theme',
                    'tabler-star': 'Star',
                    'tabler-mail': 'Send email',
                    'tabler-link': 'Connect',
                    'tabler-trash': 'Delete',
                    'tabler-chevron-left': 'Previous',
                    'tabler-chevron-right': 'Next',
                    'tabler-chevrons-left': 'First',
                    'tabler-chevrons-right': 'Last'
                };

                // Find all links that only contain icons/images and don't have aria-label
                document.querySelectorAll('a').forEach(function(link) {
                    // Skip if already has aria-label or visible text
                    if (link.getAttribute('aria-label') || link.textContent.trim()) {
                        return;
                    }

                    // Check if link contains only icons/images (no visible text)
                    var hasOnlyIcons = link.querySelector('i, span[class*="icon"], .fa, [class*="tabler-"]') && 
                                      !link.textContent.trim().replace(/\s+/g, '').length;
                    
                    // Check if link contains only images (brand carousel links)
                    var hasOnlyImages = link.querySelectorAll('img').length > 0 && 
                                       !link.textContent.trim().replace(/\s+/g, '').length &&
                                       !hasOnlyIcons;

                    if (hasOnlyIcons || hasOnlyImages) {
                        // Try to find icon class
                        var iconElement = link.querySelector('i, span[class*="icon"]');
                        var iconClass = '';
                        
                        if (iconElement) {
                            // Get first class that matches our map
                            Array.from(iconElement.classList).forEach(function(cls) {
                                if (iconLabelMap[cls] && !iconClass) {
                                    iconClass = cls;
                                }
                            });
                        }

                        // Also check link's own classes for FontAwesome classes
                        if (!iconClass) {
                            Array.from(link.classList).forEach(function(cls) {
                                if (iconLabelMap[cls] && !iconClass) {
                                    iconClass = cls;
                                }
                            });
                        }

                        // Set aria-label based on icon class or use generic label
                        if (hasOnlyImages) {
                            // For brand carousel links with images
                            link.setAttribute('aria-label', 'View brand partner');
                        } else if (iconClass && iconLabelMap[iconClass]) {
                            link.setAttribute('aria-label', iconLabelMap[iconClass]);
                        } else {
                            var href = link.getAttribute('href') || '';
                            var title = link.getAttribute('title') || '';
                            
                            // Try to infer from href
                            if (href.includes('facebook') || href.includes('fb.com')) {
                                link.setAttribute('aria-label', 'Visit Facebook');
                            } else if (href.includes('twitter') || href.includes('x.com')) {
                                link.setAttribute('aria-label', 'Visit Twitter');
                            } else if (href.includes('instagram')) {
                                link.setAttribute('aria-label', 'Visit Instagram');
                            } else if (href.includes('youtube')) {
                                link.setAttribute('aria-label', 'Visit YouTube');
                            } else if (href.includes('linkedin')) {
                                link.setAttribute('aria-label', 'Visit LinkedIn');
                            } else if (href.includes('pinterest')) {
                                link.setAttribute('aria-label', 'Visit Pinterest');
                            } else if (title) {
                                link.setAttribute('aria-label', title);
                            } else if (href === '#' || href === 'javascript:void(0);' || !href) {
                                // For decorative or empty links, use a generic label
                                link.setAttribute('aria-label', 'Link');
                            } else {
                                // Last resort: use href as context
                                var hrefText = href.replace(/^https?:\/\//, '').replace(/^www\./, '').split('/')[0];
                                if (hrefText && hrefText !== '#') {
                                    link.setAttribute('aria-label', 'Visit ' + hrefText);
                                } else {
                                    link.setAttribute('aria-label', 'Link');
                                }
                            }
                        }
                    }
                });
            }

            // Run after DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(addAriaLabelsToIconLinks, 500);
                    setTimeout(addAriaLabelsToIconLinks, 1500);
                });
            } else {
                setTimeout(addAriaLabelsToIconLinks, 500);
            }

            // Also run when new content is added
            var observer = new MutationObserver(function(mutations) {
                addAriaLabelsToIconLinks();
            });

            if (document.body) {
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
            }
        })();
    </script>

    @stack('scripts')
</body>

</html>
