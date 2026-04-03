@php
  use App\Helpers\Helpers;
  
  // Get configuration from Helpers class
  $configData = Helpers::appClasses();
  
  // Display elements
  $contentNavbar = $contentNavbar ?? true;
  $containerNav = $containerNav ?? 'container-xxl';
  $isNavbar = $isNavbar ?? true;
  $isMenu = $isMenu ?? true;
  $isFlex = $isFlex ?? false;
  $isFooter = $isFooter ?? true;
  $customizerHidden = $customizerHidden ?? '';

  // HTML Classes
  $navbarDetached = 'navbar-detached';
  $menuFixed = $configData['menuFixed'] ?? '';
  $navbarFixed = $configData['navbarFixed'] ?? '';
  $footerFixed = $configData['footerFixed'] ?? '';
  $menuCollapsed = $configData['menuCollapsed'] ?? '';
  $contentLayout = $configData['contentLayout'] ?? '';
  $navbarType = $configData['navbarType'] ?? '';
  $menuAnimation = $configData['menuAnimation'] ?? '';
  $navbarClass = $configData['navbarClass'] ?? '';
  $bodyClass = $configData['bodyClass'] ?? '';
  $pageClass = $pageClass ?? '';
  // Content classes
  $container =
      isset($configData['contentLayout']) && $configData['contentLayout'] === 'compact'
          ? 'container-xxl'
          : 'container-fluid';

  // Get skin name from configData
  $skinName = $configData['skinName'] ?? 'default';

  // Get semiDark value from configData
  $semiDarkEnabled = filter_var($configData['semiDark'] ?? false, FILTER_VALIDATE_BOOLEAN);

  // Generate primary color CSS
  $primaryColorCSS = '';
  if (isset($configData['color']) && $configData['color']) {
    $primaryColorCSS = Helpers::generatePrimaryColorCSS($configData['color']);
  }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
  class="{{ $navbarType ?? '' }} {{ $configData['contentLayout'] ?? '' }} {{ $menuFixed ?? '' }} {{ $menuCollapsed ?? '' }} {{ $footerFixed ?? '' }} {{ $customizerHidden ?? '' }}"
  dir="{{ $configData['textDirection'] }}" data-skin="{{ $skinName }}" data-assets-path="{{ asset('/assets') . '/' }}"
  data-base-url="{{ url('/') }}" data-framework="laravel" data-template="{{ $configData['layout'] }}-menu-template"
  data-bs-theme="{{ $configData['theme'] }}" @if ($semiDarkEnabled) data-semidark-menu="true" @endif>

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <script>
    (function() {
      try {
        // Helper to get cookie
        var getCookie = function(name) {
            var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
            return match ? match[1] : null;
        };

        // 1. Check storage first (Storage > Cookies)
        var stored = null;
        var templateName = document.documentElement.getAttribute('data-template');

        // Try Global LocalStorage (Highest Priority)
        try {
            stored = localStorage.getItem('global-theme-mode');
        } catch(e) {}

        // Try Template specific LocalStorage if global missing
        if (!stored) {
            try { 
                if (templateName) {
                    stored = localStorage.getItem('templateCustomizer-' + templateName + '--Theme');
                }
            } catch(e){}
        }

        // Try Cookies
        if (!stored) {
             stored = getCookie('admin-mode') || getCookie('front-mode');
        }

        // Cleanup
        if (stored) stored = stored.replace(/"/g, ''); 

        // 2. Apply Theme
        if (stored === 'dark' || stored === 'light') {
            document.documentElement.setAttribute('data-bs-theme', stored);
        } else if (stored === 'system') {
             var isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
             document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
        } else {
             // Default to light
             document.documentElement.setAttribute('data-bs-theme', 'light');
        }
      } catch (e) {}
    })();
  </script>

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title') - Foundation Digital Platform</title>
  <meta name="description" content="@yield('description', 'Foundation Digital Platform - Donor Portal')" />
  <meta name="keywords" content="@yield('keywords', 'donation, charity, foundation, donor, portal')" />
  <meta name="author" content="Foundation Digital Platform" />

  <!-- Favicon -->
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}" />
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicons/favicon-32x32.png') }}" />
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicons/favicon-16x16.png') }}" />
  <link rel="manifest" href="{{ asset('assets/images/favicons/site.webmanifest') }}" />

  <!-- Include Styles -->
  @include('layouts/sections/styles')

  @if ($primaryColorCSS)
    <!-- Primary Color Style -->
    <style id="primary-color-style">
      {!! $primaryColorCSS !!}
    </style>
  @endif

  <!-- Page CSS -->
  @yield('page-style')

  <!-- Helpers -->
  <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>

  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
  <!--? Config:  Config file containing default vars and style vars -->
  <script src="{{ asset('assets/js/config.js') }}"></script>

  <!-- Custom CSS for Donor Portal -->
  <style>
    .donor-portal-header {
      background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
      color: white;
    }
    .donor-stats-card {
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      color: white;
    }
    .donor-stats-card .card-title {
      color: white;
    }
    .donor-stats-card .card-text {
      color: rgba(255, 255, 255, 0.8);
    }
    .donor-action-btn {
      background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      border: none;
      color: white;
    }
    .donor-action-btn:hover {
      background: linear-gradient(135deg, #43a3f5 0%, #00d4f5 100%);
      color: white;
    }
    
    /* Timeline Styles */
    .timeline {
      position: relative;
      padding-left: 30px;
    }
    
    .timeline::before {
      content: '';
      position: absolute;
      left: 15px;
      top: 0;
      bottom: 0;
      width: 2px;
      background: #e9ecef;
    }
    
    .timeline-item {
      position: relative;
      margin-bottom: 20px;
    }
    
    .timeline-marker {
      position: absolute;
      left: -22px;
      top: 5px;
      width: 30px;
      height: 30px;
      background: white;
      border: 2px solid #e9ecef;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 1;
    }
    
    .timeline-content {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 8px;
      border-left: 3px solid #667eea;
    }
    
    .timeline-content h6 {
      margin-bottom: 5px;
      color: #495057;
    }
    
    .timeline-content small {
      color: #495057;
    }
  </style>
  @if (isset($configData['rtlSupport']) && $configData['rtlSupport'] === 'true')
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}" class="template-customizer-core-css" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
@endif

  <!-- Include Scripts for customizer, helper, analytics, config -->
  @include('layouts/sections/scriptsIncludes')
</head>

<body class="{{ $bodyClass ?? '' }}">
  <!-- Layout Content -->
  <div class="layout-wrapper layout-content-navbar {{ $isMenu ? '' : 'layout-without-menu' }}">
    <div class="layout-container">

      @if ($isMenu)
        @include('layouts.components.donor.sidebar')
      @endif

      <!-- Layout page -->
      <div class="layout-page">

        <!-- Donor Header -->
        @if ($isNavbar)
          @include('layouts.components.donor.header')
        @endif
        <!-- / Donor Header -->

        <!-- Content wrapper -->
        <div class="content-wrapper">

          <!-- Content -->
          @if ($isFlex)
            <div class="{{ $container }} d-flex align-items-stretch flex-grow-1 p-0">
            @else
              <div class="{{ $container }} flex-grow-1 container-p-y">
          @endif

          @yield('content')

        </div>
        <!-- / Content -->

        <!-- Donor Footer -->
        @if ($isFooter)
          @include('layouts.components.donor.footer')
        @endif
        <!-- / Donor Footer -->
        <div class="content-backdrop fade"></div>
      </div>
      <!--/ Content wrapper -->
    </div>
    <!-- / Layout page -->
  </div>

  @if ($isMenu)
    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
  @endif
  <!-- Drag Target Area To SlideIn Menu On Small Screens -->
  <div class="drag-target"></div>
  </div>
  <!-- / Layout wrapper -->

  <!-- Include Scripts -->
  @include('layouts/sections/scripts')
  
  @stack('scripts')
</body>

</html>

