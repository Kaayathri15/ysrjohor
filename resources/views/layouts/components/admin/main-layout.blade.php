@php
  use App\Helpers\Helpers;
  
  // Get configuration from Helpers class
  $configData = Helpers::appClasses();
  
  // Load menu data for admin panel
  $menuData = [json_decode(file_get_contents(resource_path('menu/adminMenu.json')))];
  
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
  $menuFixed = isset($configData['menuFixed']) ? $configData['menuFixed'] : '';
  if (isset($navbarType)) {
      $configData['navbarType'] = $navbarType;
  }
  $navbarType = isset($configData['navbarType']) ? $configData['navbarType'] : '';
  $footerFixed = isset($configData['footerFixed']) ? $configData['footerFixed'] : '';
  $menuCollapsed = isset($configData['menuCollapsed']) ? $configData['menuCollapsed'] : '';

  // Content classes
  $container =
      isset($configData['contentLayout']) && $configData['contentLayout'] === 'compact'
          ? 'container-xxl'
          : 'container-fluid';

  // Get skin name from configData
  $skinName = $configData['skinName'] ?? 'default';

  // Get semiDark value from configData
  $semiDarkEnabled = filter_var($configData['semiDark'] ?? false, FILTER_VALIDATE_BOOLEAN);

  // Generate primary color CSS if color is set
  $primaryColorCSS = '';
  if (isset($configData['color']) && $configData['color']) {
      $primaryColorCSS = Helpers::generatePrimaryColorCSS($configData['color']);
  }
@endphp

<!DOCTYPE html>
<html lang="{{ session()->get('locale') ?? app()->getLocale() }}"
  class="{{ $navbarType ?? '' }} {{ $configData['contentLayout'] ?? '' }} {{ $menuFixed ?? '' }} {{ $menuCollapsed ?? '' }} {{ $footerFixed ?? '' }} {{ $customizerHidden ?? '' }}"
  dir="{{ $configData['textDirection'] }}" data-skin="{{ $skinName }}" data-assets-path="{{ asset('/assets') . '/' }}"
  data-base-url="{{ url('/') }}" data-framework="laravel" data-template="{{ $configData['layout'] }}-menu-template"
  data-bs-theme="{{ $configData['theme'] }}" @if ($semiDarkEnabled) data-semidark-menu="true" @endif>

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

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

  <title>
    @yield('title', 'Admin Dashboard') | {{ config('app.name', 'Foundation Digital Platform') }}
  </title>
  <meta name="description" content="@yield('description', 'Foundation Digital Platform - Admin Dashboard')" />
  <meta name="keywords" content="foundation, admin, dashboard, management" />
  <meta name="robots" content="noindex, nofollow" />
  <!-- laravel CRUD token -->
  <meta name="csrf-token" content="{{ csrf_token() }}" />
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

  <!-- Include Scripts for customizer, helper, analytics, config -->
  @include('layouts/sections/scriptsIncludes')
</head>

<body>
  <!-- Layout Content -->
  <div class="layout-wrapper layout-content-navbar {{ $isMenu ? '' : 'layout-without-menu' }}">
    <div class="layout-container">

      @if ($isMenu)
        @include('layouts.components.admin.sidebar')
      @endif

      <!-- Layout page -->
      <div class="layout-page">

        <!-- Admin Header -->
        @if ($isNavbar)
          @include('layouts.components.admin.header')
        @endif
        <!-- / Admin Header -->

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

        <!-- Admin Footer -->
        @if ($isFooter)
          @include('layouts.components.admin.footer')
        @endif
        <!-- / Admin Footer -->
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
