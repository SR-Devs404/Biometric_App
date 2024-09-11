@extends('layouts/blankLayout')

@section('title', 'Register Basic - Pages')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}">
@endsection

@section('content')
<div class="position-relative">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">

      <!-- Alert Messages -->
      @if(session('alert-success'))
        <div class="alert alert-success alert-dismissible fade show alert-fixed" role="alert">
          <div style="display: flex; align-items: center;">
            <span class="icon-left"><i class="mdi mdi-bell-outline"></i></span>
            <div class="alert-message">
              {{ session('alert-success') }}
            </div>
            <span class="icon-right"><i class="mdi mdi-alert-circle-outline"></i></span>
          </div>
          <!-- Progress Bar -->
          <div class="progress-container">
            <div class="progress-bar"></div>
          </div>
        </div>
      @endif

      @if(session('alert-danger'))
        <div class="alert alert-danger alert-dismissible fade show alert-fixed" role="alert">
          <div style="display: flex; align-items: center;">
            <span class="icon-left"><i class="mdi mdi-bell-outline"></i></span>
            <div class="alert-message">
              {{ session('alert-danger') }}
            </div>
            <span class="icon-right"><i class="mdi mdi-alert-circle-outline"></i></span>
          </div>
          <!-- Progress Bar -->
          <div class="progress-container">
            <div class="progress-bar"></div>
          </div>
        </div>
      @endif

      <!-- Register Card -->
      <div class="card p-2">
        <!-- Logo -->
        <div class="app-brand justify-content-center mt-5">
          <a href="{{ url('/') }}" class="app-brand-link gap-2">
            <span class="app-brand-logo demo">@include('_partials.macros', ["height" => 20])</span>
            <span class="app-brand-text demo text-heading fw-semibold">{{ config('variables.templateName') }}</span>
          </a>
        </div>
        <!-- /Logo -->

        <div class="card-body mt-2">
          <h4 class="mb-2">Adventure starts here 🚀</h4>
          <p class="mb-4">Make your app management easy and fun!</p>

          <form id="formAuthentication" class="mb-3" action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-floating form-floating-outline mb-3">
              <input type="text" class="form-control" id="username" name="name" placeholder="Enter your username" autofocus>
              <label for="username">Username</label>
            </div>
            <div class="form-floating form-floating-outline mb-3">
              <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email">
              <label for="email">Email</label>
            </div>
            <div class="mb-3 form-password-toggle">
              <div class="input-group input-group-merge">
                <div class="form-floating form-floating-outline">
                  <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                  <label for="password">Password</label>
                </div>
                <span class="input-group-text cursor-pointer"><i class="mdi mdi-eye-off-outline"></i></span>
              </div>
            </div>

            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms">
                <label class="form-check-label" for="terms-conditions">
                  I agree to
                  <a href="javascript:void(0);">privacy policy & terms</a>
                </label>
              </div>
            </div>
            <button class="btn btn-primary d-grid w-100" type="submit">
              Sign up
            </button>
          </form>

          <p class="text-center">
            <span>Already have an account?</span>
            <a href="{{ url('auth/login-basic') }}">
              <span>Sign in instead</span>
            </a>
          </p>
        </div>
      </div>
      <!-- Register Card -->

      <img src="{{ asset('assets/img/illustrations/tree-3.png') }}" alt="auth-tree" class="authentication-image-object-left d-none d-lg-block">
      <img src="{{ asset('assets/img/illustrations/auth-basic-mask-light.png') }}" class="authentication-image d-none d-lg-block" alt="triangle-bg">
      <img src="{{ asset('assets/img/illustrations/tree.png') }}" alt="auth-tree" class="authentication-image-object-right d-none d-lg-block">
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
  // Function to handle the progress bar
  function setProgressBar(duration) {
    const progressBar = document.querySelector('.progress-bar');
    if (progressBar) {
      // Set the initial width to 100%
      progressBar.style.width = '100%';
      // Calculate the width decrease rate based on the duration
      let progressInterval = setInterval(() => {
        let currentWidth = parseFloat(progressBar.style.width);
        if (currentWidth <= 0) {
          clearInterval(progressInterval);
        } else {
          progressBar.style.width = `${currentWidth - (100 / (duration / 100))}%`;
        }
      }, 100);
    }
  }

  // Initialize the progress bar with a 5-second duration
  setProgressBar(2000); // 5000 milliseconds = 5 seconds

  // Auto-dismiss the alert after 5 seconds
  setTimeout(function() {
    let alert = document.querySelector('.alert');
    if (alert) {
      alert.classList.remove('show');
      alert.classList.add('hide');
    }
  }, 3000);
</script>
@endsection
