<!DOCTYPE html>
@php
  use Illuminate\Support\Str;
  use App\Helpers\Helpers;
  
  // Get configuration from Helpers class
  $configData = Helpers::appClasses();
@endphp

<html lang="{{ session()->get('locale') ?? app()->getLocale() }}"
  class="{{ $configData['navbarType'] ?? '' }} {{ $configData['contentLayout'] ?? '' }} {{ $configData['menuFixed'] ?? '' }} {{ $configData['footerFixed'] ?? '' }}"
  dir="{{ $configData['textDirection'] }}" data-skin="{{ $configData['skinName'] }}" data-assets-path="{{ asset('/assets/vuexy') . '/' }}"
  data-base-url="{{ url('/') }}" data-framework="laravel" data-template="vertical-menu-template"
  data-bs-theme="{{ $configData['theme'] }}">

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

        // Try Global LocalStorage (Highest Priority)
        try {
            stored = localStorage.getItem('global-theme-mode');
        } catch(e) {}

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

  <title>@yield('title') | Foundation Digital Platform - Admin Dashboard</title>
  <meta name="description" content="Foundation Digital Platform Admin Dashboard" />
  <meta name="keywords" content="foundation, charity, donations, admin" />
  <meta name="robots" content="noindex, nofollow" />
  <!-- laravel CRUD token -->
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <!-- Favicon -->
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}" />
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicons/favicon-32x32.png') }}" />
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicons/favicon-16x16.png') }}" />
  <link rel="manifest" href="{{ asset('assets/images/favicons/site.webmanifest') }}" />

  <!-- Include Styles -->
  @include('layouts.vuexy.sections.styles')
</head>

<body>
  <!-- Layout Content -->
  @yield('layoutContent')
  <!--/ Layout Content -->

  <!-- Include Scripts -->
  @include('layouts.vuexy.sections.scripts')
</body>

</html>

