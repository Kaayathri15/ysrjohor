@php
  $configData = Helper::appClasses();
@endphp

@extends('layouts/blankLayout')

@section('title', 'Reset Password - Foundation Digital Platform')

@section('page-style')
{{-- Page Css files --}}
<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap" rel="stylesheet" />

<link rel="stylesheet" href="{{ asset('assets/vuexy/vendor/css/core.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vuexy/css/demo.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vuexy/vendor/css/pages/page-auth.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vuexy/vendor/fonts/iconify-icons.css') }}" />
@endsection

@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-6">
      <!-- Reset Password -->
      <div class="card">
        <div class="card-body">
          <!-- Logo -->
          <div class="app-brand justify-content-center mb-6">
            <a href="{{ url('/') }}" class="app-brand-link">
              <img src="{{ asset('assets/images/resources/logo-1.png') }}" 
                   alt="Foundation Platform" 
                   class="app-brand-logo" 
                   style="height: 32px; width: auto;">
            </a>
          </div>
          <!-- /Logo -->
          <h4 class="mb-1">Reset Password 🔒</h4>
          <p class="mb-6">
            <span class="fw-medium">Your new password must be different from previously used passwords</span>
          </p>

          @if (session('status'))
            <div class="alert alert-success">
              <i class="ti ti-check me-2"></i>
              {{ session('status') }}
            </div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form id="formAuthentication" action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

            <div class="mb-6 form-password-toggle form-control-validation">
              <label class="form-label" for="password">New Password</label>
              <div class="input-group input-group-merge">
                <input
                  type="password"
                  id="password"
                  class="form-control @error('password') is-invalid @enderror"
                  name="password"
                  placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                  aria-describedby="password" />
                <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
              </div>
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-6 form-password-toggle form-control-validation">
              <label class="form-label" for="password_confirmation">Confirm Password</label>
              <div class="input-group input-group-merge">
                <input
                  type="password"
                  id="password_confirmation"
                  class="form-control @error('password_confirmation') is-invalid @enderror"
                  name="password_confirmation"
                  placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                  aria-describedby="password" />
                <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
              </div>
              @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <button class="btn btn-primary d-grid w-100 mb-6">Set new password</button>
            <div class="text-center">
              <a href="{{ route('login') }}" class="d-flex justify-content-center">
                <i class="icon-base ti tabler-chevron-left scaleX-n1-rtl me-1_5"></i>
                Back to login
              </a>
            </div>
          </form>
        </div>
      </div>
      <!-- /Reset Password -->
    </div>
  </div>
</div>
<!-- / Content -->
@endsection

@section('page-script')
{{-- Page js files --}}
<script src="{{ asset('assets/vuexy/js/pages-auth.js') }}"></script>
<script>
// Password toggle functionality for both password fields
document.addEventListener('DOMContentLoaded', function() {
  const passwordToggles = document.querySelectorAll('.form-password-toggle .input-group-text');
  
  passwordToggles.forEach(function(toggle) {
    const passwordInput = toggle.parentElement.querySelector('input[type="password"], input[type="text"]');
    const toggleIcon = toggle.querySelector('i');
    
    if (toggle && passwordInput && toggleIcon) {
      toggle.addEventListener('click', function() {
        if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          toggleIcon.classList.remove('tabler-eye-off');
          toggleIcon.classList.add('tabler-eye');
        } else {
          passwordInput.type = 'password';
          toggleIcon.classList.remove('tabler-eye');
          toggleIcon.classList.add('tabler-eye-off');
        }
      });
    }
  });
});
</script>
@endsection
