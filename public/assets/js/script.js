(function ($) {
  "use strict";



  /*--------------------------------------------------------------
    RegisterPlugin, ScrollTrigger, SplitText
  --------------------------------------------------------------*/
  gsap.registerPlugin(ScrollTrigger, SplitText);
  gsap.config({
    nullTargetWarn: false,
    trialWarn: false
  });



  // Preloader
  $(window).on('load', function (event) {
    $('.js-preloader').delay(300).fadeOut(200);
  });


  // AOS Animation
  if ($("[data-aos]").length) {
    AOS.init({
      duration: '1200',
      disable: 'false',
      easing: 'ease',
      mirror: true
    });
  }



  /*--------------------------------------------------------------
    FullHeight
  --------------------------------------------------------------*/
  function fullHeight() {
    $('.full-height').css("height", $(window).height());
  }

  //Main Slider 
  if ($(".main-slider__carousel").length) {
    $(".main-slider__carousel").owlCarousel({
      loop: true,
      animateOut: "fadeOut",
      animateIn: "fadeIn",
      margin: 0,
      nav: false,
      dots: true,
      smartSpeed: 500,
      autoplay: true,
      autoplayTimeout: 7000,
      navText: [
        '<span class="icon-arrow-right"></span>',
        '<span class="icon-arrow-right"></span>',
      ],
      responsive: {
        0: {
          items: 1,
        },
        600: {
          items: 1,
        },
        800: {
          items: 1,
        },
        992: {
          items: 1,
        },
      },
    });
  }

  // Main Slider Two
  if ($(".main-slider-one--two__slider").length > 0) {
    var bannerSlider = new Swiper('.main-slider-one--two__slider', {
      spaceBetween: 0,
      slidesPerView: 1,
      mousewheel: false,
      height: 500,
      grabCursor: true,
      loop: true,
      speed: 1400,
      autoplay: {
        delay: 10000,
      },
      pagination: {
        el: '#main-slider-one--two__pagination',
        type: 'bullets',
        clickable: true
      },
      navigation: {
        prevEl: '.banner-slider-button-prev',
        nextEl: '.banner-slider-button-next',
      },
    });
  }

  // Main Slider Three
  if ($(".main-slider-one--three__slider").length > 0) {
    var bannerSlider = new Swiper('.main-slider-one--three__slider', {
      spaceBetween: 0,
      slidesPerView: 1,
      mousewheel: false,
      height: 500,
      grabCursor: true,
      loop: true,
      speed: 1400,
      autoplay: {
        delay: 10000,
      },
      pagination: {
        el: '.swiper-pagination',
        type: 'progressbar',
      },
      navigation: {
        prevEl: '.banner-slider-button-prev',
        nextEl: '.banner-slider-button-next',
      },
    });
    bannerSlider.on('slideChange', function () {
      var csli = bannerSlider.realIndex + 1,
        curnum = $('#current');
      TweenMax.to(curnum, 0.2, {
        force3D: true,
        y: -10,
        opacity: 0,
        ease: Power2.easeOut,
        onComplete: function () {
          TweenMax.to(curnum, 0.1, {
            force3D: true,
            y: 10
          });
          curnum.html('0' + csli);
        }
      });
      TweenMax.to(curnum, 0.2, {
        force3D: true,
        y: 0,
        delay: 0.3,
        opacity: 1,
        ease: Power2.easeOut
      });
    });

    var totalSlides = bannerSlider.slides.length - 2;
    $('#total').html('0' + totalSlides);
  }

  // Testimonials Three Slider
  if ($(".testimonials-three__slider").length > 0) {
    var bannerSlider = new Swiper('.testimonials-three__slider', {
      spaceBetween: 0,
      slidesPerView: 1,
      mousewheel: false,
      height: 500,
      grabCursor: true,
      loop: true,
      speed: 1400,
      autoplay: {
        delay: 10000,
      },
      pagination: {
        el: '#testimonials-three__pagination',
        type: 'bullets',
        clickable: true
      },
      navigation: {
        prevEl: '.testimonials-slider-button-prev',
        nextEl: '.testimonials-slider-button-next',
      },
    });
    bannerSlider.on('slideChange', function () {
      var csli = bannerSlider.realIndex + 1,
        curnum = $('#current2');
      TweenMax.to(curnum, 0.2, {
        force3D: true,
        y: -10,
        opacity: 0,
        ease: Power2.easeOut,
        onComplete: function () {
          TweenMax.to(curnum, 0.1, {
            force3D: true,
            y: 10
          });
          curnum.html('0' + csli);
        }
      });
      TweenMax.to(curnum, 0.2, {
        force3D: true,
        y: 0,
        delay: 0.3,
        opacity: 1,
        ease: Power2.easeOut
      });
    });

    var totalSlides = bannerSlider.slides.length - 2;
    $('#total2').html('0' + totalSlides);
  }


  //Brand One Carousel
  if ($(".brand-one__carousel").length) {
    $(".brand-one__carousel").owlCarousel({
      loop: true,
      margin: 30,
      nav: false,
      dots: false,
      smartSpeed: 500,
      autoplay: true,
      autoplayTimeout: 7000,
      navText: [
        '<span class="icon-left-arrow"></span>',
        '<span class="icon-next"></span>',
      ],
      responsive: {
        0: {
          items: 2,
        },
        768: {
          items: 4,
        },
        992: {
          items: 4,
        },
        1200: {
          items: 4,
        },
        1320: {
          items: 6,
        },
      },
    });
  }


  // ===Tab One===
  if ($(".tab-box").length) {
    $(".tab-box .tabs-button-box .tab-btn-item").on("click", function (e) {
      e.preventDefault();
      var target = $($(this).attr("data-tab"));

      if ($(target).hasClass("tab-active")) {
        return false;
      } else {
        $(".tab-box .tabs-button-box .tab-btn-item").removeClass("active-btn");
        $(this).addClass("active-btn");
        $(".tab-box .tabs-content-box .tab").removeClass("tab-active");
        $(target).addClass("tab-active");
      }
    });
  }

  // ===Approch One Tab===
  if ($(".tab-box-two").length) {
    $(".tab-box-two .tabs-button-box .tab-btn-item").on("click", function (e) {
      e.preventDefault();
      var target = $($(this).attr("data-tab"));

      if ($(target).hasClass("tab-active")) {
        return false;
      } else {
        $(".tab-box-two .tabs-button-box .tab-btn-item").removeClass("active-btn");
        $(this).addClass("active-btn");
        $(".tab-box-two .tabs-content-box .tab").removeClass("tab-active");
        $(target).addClass("tab-active");
      }
    });
  }

  // ===Why Choose Two Tab===
  if ($(".why-choose-two__tab").length) {
    $(".why-choose-two__tab .tabs-button-box .tab-btn-item").on("click", function (e) {
      e.preventDefault();
      var target = $($(this).attr("data-tab"));

      if ($(target).hasClass("tab-active")) {
        return false;
      } else {
        $(".why-choose-two__tab .tabs-button-box .tab-btn-item").removeClass("active-btn");
        $(this).addClass("active-btn");
        $(".why-choose-two__tab .tabs-content-box .tab").removeClass("tab-active");
        $(target).addClass("tab-active");
      }
    });
  }

  //Cause One Carousel
  if ($(".cause-one__carousel").length) {
    $(".cause-one__carousel").owlCarousel({
      loop: true,
      margin: 30,
      nav: false,
      dots: true,
      smartSpeed: 500,
      autoplay: true,
      autoplayTimeout: 7000,
      navText: [
        '<span class="icon-left-arrow"></span>',
        '<span class="icon-next"></span>',
      ],
      responsive: {
        0: {
          items: 1,
        },
        768: {
          items: 2,
        },
        992: {
          items: 2,
        },
        1200: {
          items: 3,
        },
        1320: {
          items: 3,
        },
      },
    });
  }

  //Cause Two Carousel
  if ($(".cause-two__carousel").length) {
    $(".cause-two__carousel").owlCarousel({
      loop: true,
      margin: 30,
      nav: true,
      dots: false,
      smartSpeed: 500,
      autoplay: true,
      autoplayTimeout: 7000,
      navText: [
        '<span class="icon-left-arrow"></span>',
        '<span class="icon-right-arrow"></span>',
      ],
      responsive: {
        0: {
          items: 1,
        },
        768: {
          items: 2,
        },
        992: {
          items: 2,
        },
        1200: {
          items: 3,
        },
        1320: {
          items: 3,
        },
      },
    });
  }

  //Testimonial One Carousel
  if ($(".testimonial-one__carousel").length) {
    $(".testimonial-one__carousel").owlCarousel({
      loop: true,
      margin: 30,
      nav: false,
      dots: false,
      smartSpeed: 500,
      autoplay: true,
      autoplayTimeout: 7000,
      navText: [
        '<span class="icon-left-arrow"></span>',
        '<span class="icon-next"></span>',
      ],
      responsive: {
        0: {
          items: 1,
        },
        768: {
          items: 1,
        },
        992: {
          items: 1,
        },
        1200: {
          items: 1,
        },
        1320: {
          items: 1,
        },
      },
    });
  }

  // ===Testimonials Two Carousel===
  if ($("#testimonials-two__thumb").length) {
    let testimonialsThumb = new Swiper("#testimonials-two__thumb", {
      slidesPerView: 3,
      spaceBetween: 20,
      speed: 1400,
      watchSlidesVisibility: true,
      watchSlidesProgress: true,
      loop: true,
      autoplay: {
        delay: 5000
      }
    });

    let testimonialsCarousel = new Swiper("#testimonials-two__carousel", {
      observer: true,
      observeParents: true,
      speed: 1400,
      mousewheel: true,
      slidesPerView: 1,
      autoplay: {
        delay: 5000
      },
      thumbs: {
        swiper: testimonialsThumb
      },
      pagination: {
        el: '#testimonials-one__carousel-pagination',
        type: 'bullets',
        clickable: true
      },
    });
  }

  //Services Two Carousel
  if ($(".services-two__carousel").length) {
    $(".services-two__carousel").owlCarousel({
      loop: true,
      margin: 30,
      nav: false,
      dots: true,
      smartSpeed: 500,
      autoplay: true,
      autoplayTimeout: 7000,
      navText: [
        '<span class="icon-left-arrow"></span>',
        '<span class="icon-next"></span>',
      ],
      responsive: {
        0: {
          items: 1,
        },
        768: {
          items: 2,
        },
        992: {
          items: 2,
        },
        1200: {
          items: 3,
        },
        1320: {
          items: 3,
        },
      },
    });
  }

  //Blog One Single Img Carousel
  if ($(".blog-one__single-img-carosul").length) {
    $(".blog-one__single-img-carosul").owlCarousel({
      loop: true,
      margin: 30,
      nav: true,
      dots: false,
      smartSpeed: 500,
      autoplay: true,
      autoplayTimeout: 7000,
      navText: [
        '<span class="icon-left-arrow"></span>',
        '<span class="icon-right-arrow"></span>',
      ],
      responsive: {
        0: {
          items: 1,
        },
        768: {
          items: 1,
        },
        992: {
          items: 1,
        },
        1200: {
          items: 1,
        },
        1320: {
          items: 1,
        },
      },
    });
  }

  // Add payment amount area start here ***
  $(document).on("click", ".amount-btn", function () {

    $(".amount-btn").removeClass("active");

    $(this).addClass("active");

    let buttonValue = $(this).text();

    $(".addAmount-value").val(buttonValue);
  });


  if ($(".marquee_mode").length) {
    $('.marquee_mode').marquee({
      speed: 40,
      gap: 0,
      delayBeforeStart: 0,
      direction: 'left',
      duplicated: true,
      pauseOnHover: true,
      startVisible: true,
    });
  }


  // custom coursor - Optimized version (handled by main-thread-optimizations.js)
  // This code is now handled by the optimized version in main-thread-optimizations.js
  // which uses requestAnimationFrame and passive event listeners for better performance
  if ($(".custom-cursor").length && typeof window.optimizedScroll === 'undefined') {
    // Fallback if optimizations script didn't load
    var cursor = document.querySelector('.custom-cursor__cursor');
    var cursorinner = document.querySelector('.custom-cursor__cursor-two');
    var a = document.querySelectorAll('a');

    var rafId = null;
    var mouseX = 0, mouseY = 0;
    
    function updateCursor() {
      cursor.style.transform = `translate3d(calc(${mouseX}px - 50%), calc(${mouseY}px - 50%), 0)`;
      cursorinner.style.left = mouseX + 'px';
      cursorinner.style.top = mouseY + 'px';
      rafId = null;
    }

    document.addEventListener('mousemove', function (e) {
      mouseX = e.clientX;
      mouseY = e.clientY;
      if (!rafId) {
        rafId = requestAnimationFrame(updateCursor);
      }
    }, { passive: true });

    document.addEventListener('mousedown', function () {
      cursor.classList.add('click');
      cursorinner.classList.add('custom-cursor__innerhover')
    }, { passive: true });

    document.addEventListener('mouseup', function () {
      cursor.classList.remove('click')
      cursorinner.classList.remove('custom-cursor__innerhover')
    }, { passive: true });

    // Use event delegation instead of individual listeners
    document.addEventListener('mouseover', function(e) {
      if (e.target.tagName === 'A' || e.target.closest('a')) {
        cursor.classList.add('custom-cursor__hover');
      }
    }, { passive: true });
    
    document.addEventListener('mouseout', function(e) {
      if (e.target.tagName === 'A' || e.target.closest('a')) {
        cursor.classList.remove('custom-cursor__hover');
      }
    }, { passive: true });
  }


  //Progress Count Bar
  if ($(".count-bar").length) {
    $(".count-bar").appear(
      function () {
        var el = $(this);
        var percent = el.data("percent");
        $(el).css("width", percent).addClass("counted");
      }, {
        accY: -50
      }
    );
  }


  //Fact Counter + Text Count
  if ($(".count-box").length) {
    $(".count-box").appear(
      function () {
        var $t = $(this),
          n = $t.find(".count-text").attr("data-stop"),
          r = parseInt($t.find(".count-text").attr("data-speed"), 10);

        if (!$t.hasClass("counted")) {
          $t.addClass("counted");
          $({
            countNum: $t.find(".count-text").text()
          }).animate({
            countNum: n
          }, {
            duration: r,
            easing: "linear",
            step: function () {
              $t.find(".count-text").text(Math.floor(this.countNum));
            },
            complete: function () {
              $t.find(".count-text").text(this.countNum);
            }
          });
        }
      }, {
        accY: 0
      }
    );
  }


  //Fact Counter + Text Count
  if ($(".count-box-2").length) {
    $(".count-box-2").appear(
      function () {
        var $t = $(this),
          n = $t.find(".count-text").attr("data-stop"),
          r = parseInt($t.find(".count-text").attr("data-speed"), 10);

        if (!$t.hasClass("counted")) {
          $t.addClass("counted");
          $({
            countNum: $t.find(".count-text").text()
          }).animate({
            countNum: n
          }, {
            duration: r,
            easing: "linear",
            step: function () {
              $t.find(".count-text").text(Math.floor(this.countNum));
            },
            complete: function () {
              $t.find(".count-text").text(this.countNum);
            }
          });
        }
      }, {
        accY: 0
      }
    );
  }


  // Accrodion
  if ($(".accrodion-grp").length) {
    var accrodionGrp = $(".accrodion-grp");
    accrodionGrp.each(function () {
      var accrodionName = $(this).data("grp-name");
      var Self = $(this);
      var accordion = Self.find(".accrodion");
      Self.addClass(accrodionName);
      Self.find(".accrodion .accrodion-content").hide();
      Self.find(".accrodion.active").find(".accrodion-content").show();
      accordion.each(function () {
        $(this)
          .find(".accrodion-title")
          .on("click", function () {
            if ($(this).parent().hasClass("active") === false) {
              $(".accrodion-grp." + accrodionName)
                .find(".accrodion")
                .removeClass("active");
              $(".accrodion-grp." + accrodionName)
                .find(".accrodion")
                .find(".accrodion-content")
                .slideUp();
              $(this).parent().addClass("active");
              $(this).parent().find(".accrodion-content").slideDown();
            }
          });
      });
    });
  }

  $(".contact-form-validated").each(function () {
    $(this).validate({
      rules: {
        email: {
          required: true,
          email: true
        }
      },
      submitHandler: function (form) {
        $.post(
          $(form).attr("action"),
          $(form).serialize(),
          function (response) {
            $(form).find(".result").html(response);
            $(form).find('input[type="text"], input[type="email"], textarea').val("");
          }
        );
        return false;
      }
    });
  });


  if ($(".video-popup").length) {
    $(".video-popup").magnificPopup({
      type: "iframe",
      mainClass: "mfp-fade",
      removalDelay: 160,
      preloader: true,

      fixedContentPos: false
    });
  }

  if ($(".img-popup").length) {
    var groups = {};
    $(".img-popup").each(function () {
      var id = parseInt($(this).attr("data-group"), 10);

      if (!groups[id]) {
        groups[id] = [];
      }

      groups[id].push(this);
    });

    $.each(groups, function () {
      $(this).magnificPopup({
        type: "image",
        closeOnContentClick: true,
        closeBtnInside: false,
        gallery: {
          enabled: true
        }
      });
    });
  }


  //Chat Popup
  if ($('#chat-popup').length) {

    //Show Popup
    $('.chat-toggler').on('click', function () {
      $('#chat-popup').addClass('popup-visible');
    });
    $(document).keydown(function (e) {
      if (e.keyCode === 27) {
        $('#chat-popup').removeClass('popup-visible');
      }
    });
    //Hide Popup
    $('.close-chat,.chat-popup .overlay-layer').on('click', function () {
      $('#chat-popup').removeClass('popup-visible');
    });
  }

  function dynamicCurrentMenuClass(selector) {
    let FileName = window.location.href.split("/").reverse()[0];

    selector.find("li").each(function () {
      let anchor = $(this).find("a");
      if ($(anchor).attr("href") == FileName) {
        $(this).addClass("current");
      }
    });
    // if any li has .current elmnt add class
    selector.children("li").each(function () {
      if ($(this).find(".current").length) {
        $(this).addClass("current");
      }
    });
    // if no file name return
    if ("" == FileName) {
      selector.find("li").eq(0).addClass("current");
    }
  }

  if ($(".main-menu__list").length) {
    // dynamic current class
    let mainNavUL = $(".main-menu__list");
    dynamicCurrentMenuClass(mainNavUL);
  }


  if ($(".main-menu__list").length && $(".mobile-nav__container").length) {
    let navContent = document.querySelector(".main-menu__list").outerHTML;
    let mobileNavContainer = document.querySelector(".mobile-nav__container");
    mobileNavContainer.innerHTML = navContent;
  }
  if ($(".sticky-header__content").length) {
    let navContent = document.querySelector(".main-menu").innerHTML;
    let mobileNavContainer = document.querySelector(".sticky-header__content");
    mobileNavContainer.innerHTML = navContent;
  }

  if ($(".mobile-nav__container .main-menu__list").length) {
    let dropdownAnchor = $(
      ".mobile-nav__container .main-menu__list .dropdown > a"
    );
    dropdownAnchor.each(function () {
      let self = $(this);
      let toggleBtn = document.createElement("BUTTON");
      toggleBtn.setAttribute("aria-label", "dropdown toggler");
      toggleBtn.innerHTML = "<i class='fa fa-angle-down'></i>";
      self.append(function () {
        return toggleBtn;
      });
      self.find("button").on("click", function (e) {
        e.preventDefault();
        let self = $(this);
        self.toggleClass("expanded");
        self.parent().toggleClass("expanded");
        self.parent().parent().children("ul").slideToggle();
      });
    });
  }

  if ($(".mobile-nav__toggler").length) {
    $(".mobile-nav__toggler").on("click", function (e) {
      e.preventDefault();
      $(".mobile-nav__wrapper").toggleClass("expanded");
      $("body").toggleClass("locked");
    });
  }

  //Header Search
  if ($('.searcher-toggler-box').length) {
    $('.searcher-toggler-box').on('click', function () {
      $('body').addClass('search-active');
    });
    $('.close-search').on('click', function () {
      $('body').removeClass('search-active');
    });

    $('.search-popup .color-layer').on('click', function () {
      $('body').removeClass('search-active');
    });
  }


  if ($(".wow").length) {
    var wow = new WOW({
      boxClass: "wow", // animated element css class (default is wow)
      animateClass: "animated", // animation css class (default is animated)
      mobile: true, // trigger animations on mobile devices (default is true)
      live: true // act on asynchronously loaded content (default is true)
    });
    wow.init();
  }


  if ($(".tabs-box").length) {
    $(".tabs-box .tab-buttons .tab-btn").on("click", function (e) {
      e.preventDefault();
      var target = $($(this).attr("data-tab"));

      if ($(target).is(":visible")) {
        return false;
      } else {
        target
          .parents(".tabs-box")
          .find(".tab-buttons")
          .find(".tab-btn")
          .removeClass("active-btn");
        $(this).addClass("active-btn");
        target
          .parents(".tabs-box")
          .find(".tabs-content")
          .find(".tab")
          .fadeOut(0);
        target
          .parents(".tabs-box")
          .find(".tabs-content")
          .find(".tab")
          .removeClass("active-tab");
        $(target).fadeIn(300);
        $(target).addClass("active-tab");
      }
    });
  }

  if ($(".odometer").length) {
    var odo = $(".odometer");
    odo.each(function () {
      $(this).appear(function () {
        var countNumber = $(this).attr("data-count");
        $(this).html(countNumber);
      });
    });
  }

  // ===Portfolio===
  function projectMasonaryLayout() {
    if ($(".masonary-layout").length) {
      $(".masonary-layout").isotope({
        layoutMode: "masonry"
      });
    }
    if ($(".post-filter").length) {
      $(".post-filter li")
        .children(".filter-text")
        .on("click", function () {
          var Self = $(this);
          var selector = Self.parent().attr("data-filter");
          $(".post-filter li").removeClass("active");
          Self.parent().addClass("active");
          $(".filter-layout").isotope({
            filter: selector,
            animationOptions: {
              duration: 500,
              easing: "linear",
              queue: false
            }
          });
          return false;
        });
    }

    if ($(".post-filter.has-dynamic-filters-counter").length) {
      // var allItem = $('.single-filter-item').length;
      var activeFilterItem = $(".post-filter.has-dynamic-filters-counter").find(
        "li"
      );
      activeFilterItem.each(function () {
        var filterElement = $(this).data("filter");
        var count = $(".filter-layout").find(filterElement).length;
        $(this)
          .children(".filter-text")
          .append('<span class="count">' + count + "</span>");
      });
    }
  }

  function SmoothMenuScroll() {
    var anchor = $(".scrollToLink");
    if (anchor.length) {
      anchor.children("a").bind("click", function (event) {
        event.preventDefault();
        var target = $(this);
        var targetHref = target.attr("href");
        var headerH = "90";
        
        // Batch read offset, then animate
        if (typeof window.batchDOM !== 'undefined') {
          window.batchDOM.read(function() {
            var targetElement = $(targetHref);
            SmoothMenuScroll._scrollTarget = targetElement.offset().top - headerH;
          });
          
          window.batchDOM.write(function() {
            if (typeof SmoothMenuScroll._scrollTarget !== 'undefined') {
              $("html, body")
                .stop()
                .animate({
                    scrollTop: SmoothMenuScroll._scrollTarget + "px"
                  },
                  200,
                  "easeInOutExpo"
                );
              anchor.removeClass("current current-menu-ancestor current_page_item current-menu-parent");
              target.parent().addClass("current");
              delete SmoothMenuScroll._scrollTarget;
            }
          });
        } else {
          // Fallback: use requestAnimationFrame
          requestAnimationFrame(function() {
            var targetElement = $(targetHref);
            var scrollTarget = targetElement.offset().top - headerH;
            
            requestAnimationFrame(function() {
              $("html, body")
                .stop()
                .animate({
                    scrollTop: scrollTarget + "px"
                  },
                  200,
                  "easeInOutExpo"
                );
              anchor.removeClass("current current-menu-ancestor current_page_item current-menu-parent");
              target.parent().addClass("current");
            });
          });
        }
      });
    }
  }
  SmoothMenuScroll();

  function OnePageMenuScroll() {
    // Batch reads to prevent forced reflow
    if (typeof window.batchDOM !== 'undefined') {
      window.batchDOM.read(function() {
        var windscroll = $(window).scrollTop();
        var menuAnchor = $(".one-page-scroll-menu .scrollToLink").children("a");
        var updates = [];
        
        if (windscroll >= 117) {
          menuAnchor.each(function () {
            var sections = $(this).attr("href");
            $(sections).each(function () {
              var offsetTop = $(this).offset().top;
              if (offsetTop <= windscroll + 100) {
                var Sectionid = $(sections).attr("id");
                updates.push({
                  type: 'set',
                  sectionId: Sectionid
                });
              }
            });
          });
        } else {
          updates.push({ type: 'reset' });
        }
        
        // Store updates for write phase
        OnePageMenuScroll._updates = updates;
      });
      
      // Write phase
      window.batchDOM.write(function() {
        if (OnePageMenuScroll._updates && OnePageMenuScroll._updates.length > 0) {
          var update = OnePageMenuScroll._updates[0];
          if (update.type === 'set') {
            $(".one-page-scroll-menu").find("li").removeClass("current current-menu-ancestor current_page_item current-menu-parent");
            $(".one-page-scroll-menu")
              .find("a[href*=\\#" + update.sectionId + "]")
              .parent()
              .addClass("current");
          } else {
            $(".one-page-scroll-menu li.current").removeClass("current");
            $(".one-page-scroll-menu li:first").addClass("current");
          }
          delete OnePageMenuScroll._updates;
        }
      });
    } else {
      // Fallback: use requestAnimationFrame
      requestAnimationFrame(function() {
        var windscroll = $(window).scrollTop();
        if (windscroll >= 117) {
          var menuAnchor = $(".one-page-scroll-menu .scrollToLink").children("a");
          var offsets = [];
          
          // Batch read all offsets
          menuAnchor.each(function () {
            var sections = $(this).attr("href");
            $(sections).each(function () {
              offsets.push({
                element: this,
                offsetTop: $(this).offset().top,
                sectionId: $(sections).attr("id")
              });
            });
          });
          
          // Then write
          requestAnimationFrame(function() {
            offsets.forEach(function(item) {
              if (item.offsetTop <= windscroll + 100) {
                $(".one-page-scroll-menu").find("li").removeClass("current current-menu-ancestor current_page_item current-menu-parent");
                $(".one-page-scroll-menu")
                  .find("a[href*=\\#" + item.sectionId + "]")
                  .parent()
                  .addClass("current");
                return false; // break
              }
            });
          });
        } else {
          $(".one-page-scroll-menu li.current").removeClass("current");
          $(".one-page-scroll-menu li:first").addClass("current");
        }
      });
    }
  }

  /*-- Handle Scrollbar --*/
  function handleScrollbar() {
    // Batch reads and writes to prevent forced reflow
    if (typeof window.batchDOM !== 'undefined') {
      window.batchDOM.execute(
        // Read phase
        function() {
          var bodyHeight = $("body").height();
          var scrollPos = $(window).innerHeight() + $(window).scrollTop();
          var percentage = (scrollPos / bodyHeight) * 100;
          if (percentage > 100) {
            percentage = 100;
          }
          // Store in closure for write phase
          handleScrollbar._percentage = percentage;
        },
        // Write phase
        function() {
          if (typeof handleScrollbar._percentage !== 'undefined') {
            $(".scroll-to-top .scroll-to-top__inner").css("width", handleScrollbar._percentage + "%");
            delete handleScrollbar._percentage;
          }
        }
      );
    } else {
      // Fallback: use requestAnimationFrame to batch
      var cachedBodyHeight = null;
      var lastHeightRead = 0;
      var now = Date.now();
      
      // Cache body height for 100ms
      if (!cachedBodyHeight || (now - lastHeightRead) > 100) {
        cachedBodyHeight = $("body").height();
        lastHeightRead = now;
      }
      
      requestAnimationFrame(function() {
        var scrollPos = $(window).innerHeight() + $(window).scrollTop();
        var percentage = (scrollPos / cachedBodyHeight) * 100;
        if (percentage > 100) {
          percentage = 100;
        }
        $(".scroll-to-top .scroll-to-top__inner").css("width", percentage + "%");
      });
    }
  }

  // Animation gsap - Optimized to batch DOM reads
  function title_animation() {
    var tg_var = jQuery('.sec-title-animation');
    if (!tg_var.length) {
      return;
    }
    const quotes = document.querySelectorAll(".sec-title-animation .title-animation");

    // Batch all reads first, then writes
    if (typeof window.batchDOM !== 'undefined') {
      var animationData = [];
      
      window.batchDOM.read(function() {
        quotes.forEach(function(quote) {
          var getclass = quote.closest('.sec-title-animation').className;
          var animation = getclass.split('animation-');
          if (animation[1] == "style4") return;
          
          animationData.push({
            quote: quote,
            animationStyle: animation[1]
          });
        });
      });
      
      window.batchDOM.write(function() {
        animationData.forEach(function(data) {
          var quote = data.quote;
          
          //Reset if needed
          if (quote.animation) {
            quote.animation.progress(1).kill();
            quote.split.revert();
          }

          quote.split = new SplitText(quote, {
            type: "lines,words,chars",
            linesClass: "split-line"
          });
          gsap.set(quote, {
            perspective: 400
          });

          if (data.animationStyle == "style1") {
            gsap.set(quote.split.chars, {
              opacity: 0,
              y: "90%",
              rotateX: "-40deg"
            });
          }
          if (data.animationStyle == "style2") {
            gsap.set(quote.split.chars, {
              opacity: 0,
              x: "50"
            });
          }
          if (data.animationStyle == "style3") {
            gsap.set(quote.split.chars, {
              opacity: 0,
            });
          }
          quote.animation = gsap.to(quote.split.chars, {
            scrollTrigger: {
              trigger: quote,
              start: "top 90%",
            },
            x: "0",
            y: "0",
            rotateX: "0",
            opacity: 1,
            duration: 1,
            ease: Back.easeOut,
            stagger: .02
          });
        });
      });
    } else {
      // Fallback: process in batches with requestAnimationFrame
      var index = 0;
      function processNext() {
        if (index >= quotes.length) return;
        
        var quote = quotes[index];
        index++;
        
        requestAnimationFrame(function() {
          //Reset if needed
          if (quote.animation) {
            quote.animation.progress(1).kill();
            quote.split.revert();
          }

          var getclass = quote.closest('.sec-title-animation').className;
          var animation = getclass.split('animation-');
          if (animation[1] == "style4") {
            processNext();
            return;
          }

          quote.split = new SplitText(quote, {
            type: "lines,words,chars",
            linesClass: "split-line"
          });
          gsap.set(quote, {
            perspective: 400
          });

          if (animation[1] == "style1") {
            gsap.set(quote.split.chars, {
              opacity: 0,
              y: "90%",
              rotateX: "-40deg"
            });
          }
          if (animation[1] == "style2") {
            gsap.set(quote.split.chars, {
              opacity: 0,
              x: "50"
            });
          }
          if (animation[1] == "style3") {
            gsap.set(quote.split.chars, {
              opacity: 0,
            });
          }
          quote.animation = gsap.to(quote.split.chars, {
            scrollTrigger: {
              trigger: quote,
              start: "top 90%",
            },
            x: "0",
            y: "0",
            rotateX: "0",
            opacity: 1,
            duration: 1,
            ease: Back.easeOut,
            stagger: .02
          });
          
          processNext();
        });
      }
      processNext();
    }
  }
  ScrollTrigger.addEventListener("refresh", title_animation);


  // ===Price Filter===
  function priceFilter() {
    if ($(".price-ranger").length) {
      $(".price-ranger #slider-range").slider({
        range: true,
        min: 0,
        max: 5000,
        values: [0, 3000],
        slide: function (event, ui) {
          $(".price-ranger .ranger-min-max-block .min").val("" + ui.values[0]);
          $(".price-ranger .ranger-min-max-block .max").val("" + ui.values[1]);
        },
      });
      $(".price-ranger .ranger-min-max-block .min").val(
        "" + $(".price-ranger #slider-range").slider("values", 0)
      );
      $(".price-ranger .ranger-min-max-block .max").val(
        "" + $(".price-ranger #slider-range").slider("values", 1)
      );
    }
  }


  $(".add").on("click", function () {
    if ($(this).prev().val() < 999) {
      $(this)
        .prev()
        .val(+$(this).prev().val() + 1);
    }
  });
  $(".sub").on("click", function () {
    if ($(this).next().val() > 1) {
      if ($(this).next().val() > 1)
        $(this)
        .next()
        .val(+$(this).next().val() - 1);
    }
  });


  // ===Checkout Payment===
  if ($(".checkout__payment__title").length) {
    $(".checkout__payment__item").find(".checkout__payment__content").hide();
    $(".checkout__payment__item--active").find(".checkout__payment__content").show();

    $(".checkout__payment__title").on("click", function (e) {
      e.preventDefault();

      $(this)
        .parents(".checkout__payment")
        .find(".checkout__payment__item")
        .removeClass("checkout__payment__item--active");
      $(this).parents(".checkout__payment").find(".checkout__payment__content").slideUp();

      $(this).parent().addClass("checkout__payment__item--active");
      $(this).parent().find(".checkout__payment__content").slideDown();
    });
  }

  // Product All Tab
  if ($(".product__all-tab").length) {
    $(".product__all-tab .tabs-button-box .tab-btn-item").on("click", function (e) {
      e.preventDefault();
      var target = $($(this).attr("data-tab"));

      if ($(target).hasClass("actve-tab")) {
        return false;
      } else {
        $(".product__all-tab .tabs-button-box .tab-btn-item").removeClass("active-btn-item");
        $(this).addClass("active-btn-item");
        $(".product__all-tab .tabs-content-box .tab-content-box-item").removeClass(
          "tab-content-box-item-active"
        );
        $(target).addClass("tab-content-box-item-active");
      }
    });
  }


  if ($("#shop-details-one__thumb").length) {
    let testimonialsThumb = new Swiper("#shop-details-one__thumb", {
      slidesPerView: 3,
      spaceBetween: 0,
      speed: 1400,
      watchSlidesVisibility: true,
      watchSlidesProgress: true,
      loop: true,
      autoplay: {
        delay: 5000
      }
    });

    let testimonialsCarousel = new Swiper("#shop-details-one__carousel", {
      observer: true,
      observeParents: true,
      loop: true,
      speed: 1400,
      mousewheel: false,
      slidesPerView: 1,
      autoplay: {
        delay: 5000
      },
      thumbs: {
        swiper: testimonialsThumb
      },
      pagination: {
        el: '#testimonials-one__carousel-pagination',
        type: 'bullets',
        clickable: true
      },

      "navigation": {
        "nextEl": "#product-details__swiper-button-next",
        "prevEl": "#product-details__swiper-button-prev"
      },
    });
  }

  //Related Products Carousel
  if ($(".related-products__carousel").length) {
    $(".related-products__carousel").owlCarousel({
      loop: true,
      margin: 30,
      nav: false,
      dots: false,
      smartSpeed: 500,
      autoplay: true,
      autoplayTimeout: 2000,
      navText: [
        '<span class="icon-left-arrow"></span>',
        '<span class="icon-right-arrow"></span>',
      ],
      responsive: {
        0: {
          items: 1,
        },
        768: {
          items: 2,
        },
        992: {
          items: 3,
        },
        1200: {
          items: 3,
        },
        1320: {
          items: 4,
        },
      },
    });
  }



  // window load event
  $(window).on("load", function () {


    projectMasonaryLayout();
    fullHeight();
    title_animation();
    priceFilter();



    if ($(".post-filter").length) {
      var postFilterList = $(".post-filter li");
      // for first init
      $(".filter-layout").isotope({
        filter: ".filter-item",
        animationOptions: {
          duration: 500,
          easing: "linear",
          queue: false
        }
      });
      // on click filter links
      postFilterList.on("click", function () {
        var Self = $(this);
        var selector = Self.attr("data-filter");
        postFilterList.removeClass("active");
        Self.addClass("active");

        $(".filter-layout").isotope({
          filter: selector,
          animationOptions: {
            duration: 500,
            easing: "linear",
            queue: false
          }
        });
        return false;
      });
    }

    if ($(".post-filter.has-dynamic-filter-counter").length) {
      // var allItem = $('.single-filter-item').length;

      var activeFilterItem = $(".post-filter.has-dynamic-filter-counter").find(
        "li"
      );

      activeFilterItem.each(function () {
        var filterElement = $(this).data("filter");
        var count = $(".filter-layout").find(filterElement).length;
        $(this).append("<sup>[" + count + "]</sup>");
      });
    }

    // Curved Circle
    if ($(".cta-one__curved-circle").length) {
      $(".cta-one__curved-circle").circleType({
        position: "absolute",
        dir: 1,
        radius: 86,
        forceHeight: true,
        forceWidth: true,
      });
    }

    // Curved Circle
    if ($(".contact-one--two__curved-circle").length) {
      $(".contact-one--two__curved-circle").circleType({
        position: "absolute",
        dir: 1,
        radius: 71,
        forceHeight: true,
        forceWidth: true,
      });
    }



  });




  // window scroll event - Optimized with throttling
  var scrollHandler1 = function() {
    if ($(".stricked-menu").length) {
      var headerScrollPos = 300;
      var stricky = $(".stricked-menu");
      var scrollTop = $(window).scrollTop();
      if (scrollTop > headerScrollPos) {
        stricky.addClass("stricky-fixed");
      } else {
        stricky.removeClass("stricky-fixed");
      }
    }
    OnePageMenuScroll();
  };

  var scrollHandler2 = function() {
    handleScrollbar();
    if ($(".sticky-header--one-page").length) {
      var headerScrollPos = 130;
      var stricky = $(".sticky-header--one-page");
      var scrollTop = $(window).scrollTop();
      if (scrollTop > headerScrollPos) {
        stricky.addClass("active");
      } else {
        stricky.removeClass("active");
      }
    }

    var scrollToTopBtn = ".scroll-to-top";
    if (scrollToTopBtn.length) {
      var scrollTop = $(window).scrollTop();
      if (scrollTop > 500) {
        $(scrollToTopBtn).addClass("show");
      } else {
        $(scrollToTopBtn).removeClass("show");
      }
    }
  };

  // Use optimized scroll handler if available, otherwise throttle manually
  if (typeof window !== 'undefined' && window.optimizedScroll) {
    window.optimizedScroll.add(scrollHandler1, 16);
    window.optimizedScroll.add(scrollHandler2, 16);
  } else {
    // Fallback: throttle manually using requestAnimationFrame
    var rafId1 = null, rafId2 = null;
    var pending1 = false, pending2 = false;
    
    function throttledScroll1() {
      if (!pending1) {
        pending1 = true;
        if (!rafId1) {
          rafId1 = requestAnimationFrame(function() {
            scrollHandler1();
            rafId1 = null;
            pending1 = false;
          });
        }
      }
    }
    
    function throttledScroll2() {
      if (!pending2) {
        pending2 = true;
        if (!rafId2) {
          rafId2 = requestAnimationFrame(function() {
            scrollHandler2();
            rafId2 = null;
            pending2 = false;
          });
        }
      }
    }
    
    $(window).on("scroll", throttledScroll1);
    $(window).on("scroll", throttledScroll2);
  }



  $('select:not(.ignore)').niceSelect();



})(jQuery);