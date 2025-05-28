@extends('layouts/blankLayout')

@section('title', 'Login Basic - Pages')

@section('page-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}">
<style>
  /* Centering the alert at the top */
  .alert-fixed {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1050;
    text-align: center;
    font-weight: bold;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0.75rem 1.25rem;
    border-radius: 1.25rem;
    max-width: 50%;
    width: auto;
    min-width: 300px;
    transition: opacity 0.3s ease-in-out; /* Fade in/out transition */
  }

  .alert .icon-left {
    background-color: #f8f9fa;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
  }

  .alert-success .icon-left {
    color: #28a745; /* Green for success */
  }

  .alert-danger .icon-left {
    color: #dc3545; /* Red for error */
  }

  .alert .icon-right i,
  .alert .icon-left i {
    font-size: 14px;
  }

  /* Progress bar container */
  .alert .progress-container {
    position: relative;
    width: 100%;
    height: 3px;
    margin-top: 10px;
    background: #f1f1f1;
    border-radius: 3px;
    overflow: hidden;
  }

  /* Progress bar */
  .alert .progress-bar {
    height: 100%;
    background: currentColor; /* Match the color of the alert text */
    width: 100%; /* Starts with full width */
    transition: width 3s linear; /* Smooth transition for progress bar */
  }
</style>
@endsection

@section('content')
<div class="position-relative">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">
      <div class="card p-2">
        <!-- Logo -->
        <div class="app-brand justify-content-center mt-5">
          <a href="{{ url('/') }}" class="app-brand-link gap-2">
          <span class="app-brand-logo demo">
              <img src="{{ asset('profile_images/' . $settings->icon_path) }}" alt="Logo" height="50">
          </span>

            <span class="app-brand-text demo text-heading fw-semibold">{{ config('variables.templateName') }}</span>
          </a>
        </div>

        <div class="card-body mt-2">
          <h4 class="mb-2">Welcome to Your Next Adventure 🚀</h4>
          <p class="mb-4">"Your Space, Your Possibilities—Sign in to begin."😊</p>

          <!-- AJAX Form Submission -->
          <form id="formAuthentication" class="mb-3">
            @csrf
            <div class="form-floating form-floating-outline mb-3">
              <input type="text" class="form-control" id="email-username" name="email-username" placeholder="Enter your email or username" autofocus>
              <label for="email-username">Email or Mobile No</label>
            </div>
            <div class="mb-3">
              <div class="form-password-toggle">
                <div class="input-group input-group-merge">
                  <div class="form-floating form-floating-outline">
                    <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;">
                    <label for="password">Password</label>
                  </div>
                  <span class="input-group-text cursor-pointer"><i class="mdi mdi-eye-off-outline"></i></span>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
            </div>
          </form>

          <p class="text-center">
            <span>For Got Your Password?</span>
            <a href="{{ url('auth/forgot-password-basic') }}">
              <span>Change Password</span>
            </a>
          </p>
        </div>
      </div>

      <img src="{{ asset('assets/img/illustrations/tree-3.png') }}" alt="auth-tree" class="authentication-image-object-left d-none d-lg-block">
      <img src="{{ asset('assets/img/illustrations/auth-basic-mask-light.png') }}" class="authentication-image d-none d-lg-block" alt="triangle-bg">
      <img src="{{ asset('assets/img/illustrations/tree.png') }}" alt="auth-tree" class="authentication-image-object-right d-none d-lg-block">
    </div>
  </div>
</div>

<!-- Toast/Alert Component -->
@include('content.alert.alert')
@endsection

@section('page-script')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('formAuthentication');
    const alertContainer = document.getElementById('alertContainer');
    const alertMessage = document.getElementById('alertMessage');
    const progressBar = document.querySelector('.progress-bar');
    
    loginForm.addEventListener('submit', function(event) {
      event.preventDefault(); // Prevent default form submission

      const formData = new FormData(loginForm);
      showLoader();
      fetch('{{ route('login') }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          hideLoader();
          showAlert(data.message, 'alert-success', 'mdi mdi-bell-ring-outline');

          // Redirect to dashboard after the alert
          setTimeout(() => {
            showLoader();
             if (auth()->user()->role_id == 4){
                 window.location.href = '{{ route('agreement') }}';
             }
        else{
            window.location.href = '{{ route('dashboard-analytics') }}';
        }
        
          }, 3000); // Delay for the alert
        } else {
          hideLoader();
          showAlert(data.message, 'alert-danger', 'mdi mdi-bell-ring-outline');
          setTimeout(() => {
            location.reload(); // Reload the page
          }, 3000);
        }
      })
      .catch(error => {
        hideLoader();
        showAlert('An error occurred.', 'alert-danger', 'mdi mdi-bell-ring-outline');
      });
    });

    function showLoader() {
        $('#loadingOverlay').fadeIn();
    }

    function hideLoader() {
        $('#loadingOverlay').fadeOut();
    }

    function showAlert(message, alertType, iconClass) {
      alertMessage.textContent = message;
      alertContainer.className = 'alert ' + alertType + ' alert-fixed';
      alertContainer.style.display = 'flex';
      document.querySelector('.icon-left i').className = iconClass;

      progressBar.style.width = '100%'; // Start with full width
      // Immediately reduce the width with a smooth transition
      setTimeout(() => {
        progressBar.style.width = '0%'; // Reduce width to 0% smoothly
      }, 50); // Start the progress reduction shortly after displaying the toast

      // Automatically close the alert after 3 seconds
      setTimeout(() => {
        closeAlert();
      }, 3000);
    }

    function closeAlert() {
      alertContainer.style.opacity = 0; // Fade out effect
      setTimeout(() => {
        alertContainer.style.display = 'none'; // Hide after fade-out
      }, 300); // Delay to match the fade-out animation
    }
  });
</script>
@endsection
