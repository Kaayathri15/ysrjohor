@php
  use App\Helpers\Helpers;
  
  // Set page configuration for admin minimal layout
  $pageConfigs = [
    'layout' => 'vertical',
    'navbarType' => 'sticky',
    'menuFixed' => 'layout-menu-fixed',
    'footerFixed' => '',
    'contentLayout' => 'compact',
    'skinName' => 'default',
    'theme' => 'light',
    'textDirection' => 'ltr',
    'semiDark' => false
  ];
  
  $configData = Helper::appClasses($pageConfigs);
  
  // Load menu data for admin panel
  $menuData = [json_decode(file_get_contents(resource_path('menu/adminMenu.json')))];
  
  // Display elements
  $isNavbar = $isNavbar ?? true;
  $isMenu = $isMenu ?? true;
  $isFooter = $isFooter ?? false;

  // Generate primary color CSS if color is set
  $primaryColorCSS = '';
  if (isset($configData['color']) && $configData['color']) {
      $primaryColorCSS = Helpers::generatePrimaryColorCSS($configData['color']);
  }
@endphp

<!DOCTYPE html>
<html lang="{{ session()->get('locale') ?? app()->getLocale() }}"
  class="{{ $configData['contentLayout'] ?? '' }}"
  dir="{{ $configData['textDirection'] }}" data-skin="{{ $configData['skinName'] }}" data-assets-path="{{ asset('/assets') . '/' }}"
  data-base-url="{{ url('/') }}" data-framework="laravel" data-template="{{ $configData['layout'] }}-menu-template"
  data-bs-theme="{{ $configData['theme'] }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>
    @yield('title', 'Admin') | {{ config('app.name', 'Foundation Digital Platform') }}
  </title>
  <meta name="description" content="@yield('description', 'Foundation Digital Platform - Admin')" />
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
  <!-- Minimal Layout Content -->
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
          <div class="container-xxl flex-grow-1 container-p-y">
            @yield('content')
          </div>
        </div>
        <!-- / Content -->

        @if ($isFooter)
          @include('layouts.components.admin.footer')
        @endif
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
