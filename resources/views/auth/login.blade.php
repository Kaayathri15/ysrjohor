@php
  $configData = Helper::appClasses();
@endphp

@extends('layouts/blankLayout')

@section('title', 'Login - Foundation Digital Platform')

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
      <!-- Login -->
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
          <h4 class="mb-1">Welcome to Foundation! 👋</h4>
          <p class="mb-6">Please sign-in to your account and start the adventure</p>

          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          @if (session('error'))
            <div class="alert alert-danger">
              {{ session('error') }}
            </div>
          @endif

          <form id="formAuthentication" class="mb-4" action="{{ route('login') }}" method="POST">
            @csrf
            <input type="hidden" name="recaptcha_token" id="recaptcha_token" value="">
            <input type="hidden" name="recaptcha_action" id="recaptcha_action" value="login">
            <div class="mb-6 form-control-validation">
              <label for="email" class="form-label">Email or Username</label>
              <input
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                id="email"
                name="email"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                autofocus />
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-6 form-password-toggle form-control-validation">
              <label class="form-label" for="password">Password</label>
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
            <div class="my-8">
              <div class="d-flex justify-content-between">
                <div class="form-check mb-0 ms-2">
                  <input class="form-check-input" type="checkbox" id="remember-me" name="remember" {{ old('remember') ? 'checked' : '' }} />
                  <label class="form-check-label" for="remember-me"> Remember Me </label>
                </div>
                <a href="{{ route('password.request') }}">
                  <p class="mb-0">Forgot Password?</p>
                </a>
              </div>
            </div>
            <div class="mb-6">
              <button
                class="btn btn-primary d-grid w-100"
                type="submit"
              >Login</button>
            </div>
          </form>

          
        </div>
      </div>
      <!-- /Login -->
    </div>
  </div>
</div>
<!-- / Content -->
@endsection

@section('page-script')
{{-- Page js files --}}
<script src="{{ asset('assets/vuexy/js/pages-auth.js') }}"></script>
<script>
  function onSubmitRecaptcha(token) {
    try {
      var input = document.getElementById('recaptcha_token');
      if (input) input.value = token;
      var actionInput = document.getElementById('recaptcha_action');
      var btn = document.querySelector('button.g-recaptcha[data-action]');
      if (actionInput && btn) actionInput.value = btn.getAttribute('data-action') || 'login';
      var form = document.getElementById('formAuthentication');
      if (form) form.submit();
    } catch(_){}
  }
</script>
<script>
  window.RECAPTCHA_SITE_KEY = "{{ config('services.recaptcha.site_key') }}";
</script>


<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" async defer></script>

<script>
// Execute reCAPTCHA v3 on submit and attach token before posting
document.addEventListener('DOMContentLoaded', function() {
  try {
    var form = document.getElementById('formAuthentication');
    if (!form) return;

    var showRecaptchaError = function(message) {
      try {
        var container = document.createElement('div');
        container.className = 'alert alert-danger mt-2';
        container.textContent = message || 'Unable to verify reCAPTCHA. Please try again.';
        var afterEl = form.querySelector('button[type="submit"]');
        (afterEl && afterEl.parentNode) ? afterEl.parentNode.appendChild(container) : form.appendChild(container);
      } catch(_){ }
    };

    var executeOrWait = function() {
      var siteKey = '{{ config('services.recaptcha.site_key') }}';
      var start = Date.now();
      var timeoutMs = 8000; // wait up to 8s for grecaptcha to be ready

      var tryExec = function() {
        if (window.grecaptcha && typeof window.grecaptcha.ready === 'function') {
          try { console.log('[recaptcha] library ready, executing…'); } catch(_){ }
          try {
            grecaptcha.ready(function() {
              try {
                grecaptcha.execute(siteKey, { action: 'login' }).then(function(token) {
                  try { console.log('[recaptcha] token received'); } catch(_){ }
                  onSubmitRecaptcha(token);
                }).catch(function(err){ try { console.error('[recaptcha] execute error', err); } catch(_){ } showRecaptchaError('reCAPTCHA failed to run. Please reload and try again.'); });
              } catch(ex) { try { console.error('[recaptcha] execute exception', ex); } catch(_){ } showRecaptchaError(); }
            });
          } catch(ex) { try { console.error('[recaptcha] ready exception', ex); } catch(_){ } showRecaptchaError(); }
          return;
        }
        if (Date.now() - start >= timeoutMs) { try { console.error('[recaptcha] timed out waiting for library'); } catch(_){ } showRecaptchaError('reCAPTCHA is taking too long to load. Please try again.'); return; }
        setTimeout(tryExec, 100);
      };
      tryExec();
    };

    form.addEventListener('submit', function(e) {
      // If token already populated (e.g., retry), allow submit
      var tokenInput = document.getElementById('recaptcha_token');
      if (tokenInput && tokenInput.value) { try { console.log('[recaptcha] token present, submitting'); } catch(_){ } return; }
      e.preventDefault();
      try { console.log('[recaptcha] intercepted submit, obtaining token…'); } catch(_){ }
      executeOrWait();
    });

    // Also bind on the submit button click to survive other listeners
    var submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.addEventListener('click', function(ev) {
        try {
          var tokenInput = document.getElementById('recaptcha_token');
          if (tokenInput && tokenInput.value) { try { console.log('[recaptcha] token already set on click'); } catch(_){ } return; }
          ev.preventDefault();
          try { console.log('[recaptcha] intercepted click, obtaining token…'); } catch(_){ }
          executeOrWait();
        } catch(_) {}
      }, false);
    }

    // If the script hasn't loaded for any reason, inject it now
    if (!document.querySelector('script[src*="google.com/recaptcha/api.js?render="]')) {
      var s = document.createElement('script');
      s.src = 'https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}';
      s.async = true; s.defer = true;
      document.head.appendChild(s);
    }
  } catch(_) {}
});
</script>

<style>
  /* Ensure the toggle button sits above the Vuexy input-group ::before pseudo-element overlay */
  .form-password-toggle .input-group-text {
    position: relative;
    z-index: 2;
  }
  .form-password-toggle .input-group-text i {
    pointer-events: none; /* Let clicks pass to the parent span */
  }
</style>
<script>
// Password toggle functionality
document.addEventListener('DOMContentLoaded', function() {
  var toggleBtn = document.querySelector('.form-password-toggle .input-group-text');
  var pwdInput = document.getElementById('password');

  if (toggleBtn && pwdInput) {
    toggleBtn.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      var icon = this.querySelector('i');
      if (pwdInput.type === 'password') {
        pwdInput.type = 'text';
        if (icon) {
          icon.classList.remove('tabler-eye-off');
          icon.classList.add('tabler-eye');
        }
      } else {
        pwdInput.type = 'password';
        if (icon) {
          icon.classList.remove('tabler-eye');
          icon.classList.add('tabler-eye-off');
        }
      }
    });
  }
});
</script>
@endsection
