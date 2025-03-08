@extends('layouts/blankLayout')

@section('title', 'Forgot Password Basic - Pages')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection

@section('content')
<style>
.toggle-password {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
}
</style>
<div class="position-relative">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">

      <!-- Forgot Password -->
      <div class="card p-2">
        <!-- Logo -->
        <div class="app-brand justify-content-center mt-5">
          <a href="{{url('/')}}" class="app-brand-link gap-2">
          <span class="app-brand-logo demo">
              <img src="{{ asset('profile_images/' . $settings->icon_path) }}" alt="Logo" height="50">
          </span>
          <span class="app-brand-text demo text-heading fw-semibold">{{ config('variables.templateName') }}</span>
          </a>
        </div>
        <!-- /Logo -->
        <div class="card-body mt-2">
    <h4 class="mb-2 text-center">Reset Password</h4>
    <p class="mb-4 text-center">Enter a new password to reset your account</p>
    
    <form id="resetPasswordForm" class="mb-3" action="{{ url('/') }}" method="POST" onsubmit="return finalValidation()">
        @csrf
        
        <!-- New Password -->
        <div class="form-floating form-floating-outline mb-3 position-relative">
            <input type="password" class="form-control" id="newPassword" name="new_password" 
                placeholder="Enter new password" required oninput="validatePassword()">
            <label>New Password</label>
            <span class="toggle-password" onclick="togglePassword('newPassword', 'toggleIcon1')">
                <i id="toggleIcon1" class="mdi mdi-eye-off"></i>
            </span>
        </div>
        <small id="passwordError" class="text-danger"></small> <!-- Error Message -->

        <!-- Confirm Password -->
        <div class="form-floating form-floating-outline mb-3 position-relative">
            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" 
                placeholder="Confirm new password" required oninput="checkPasswordMatch()">
            <label>Confirm Password</label>
            <span class="toggle-password" onclick="togglePassword('confirmPassword', 'toggleIcon2')">
                <i id="toggleIcon2" class="mdi mdi-eye-off"></i>
            </span>
        </div>
        <small id="confirmPasswordError" class="text-danger"></small> <!-- Error Message -->

        <!-- Submit Button -->
        <button class="btn btn-primary d-grid w-100" type="submit">Reset Password</button>
    </form>

    <div class="text-center">
        <a href="{{ url('/') }}" class="d-flex align-items-center justify-content-center">
            <i class="mdi mdi-chevron-left scaleX-n1-rtl mdi-24px"></i> Back to login
        </a>
    </div>
</div>

      </div>
      <!-- /Forgot Password -->
      <img src="{{asset('assets/img/illustrations/tree-3.png')}}" alt="auth-tree" class="authentication-image-object-left d-none d-lg-block">
      <img src="{{asset('assets/img/illustrations/auth-basic-mask-light.png')}}" class="authentication-image d-none d-lg-block" alt="triangle-bg">
      <img src="{{asset('assets/img/illustrations/tree.png')}}" alt="auth-tree" class="authentication-image-object-right d-none d-lg-block">
    </div>
  </div>
</div>
@include('content.alert.alert')

<!-- JavaScript to Enforce 10 Digits -->
<script>
function validatePassword() {
    let password = document.getElementById("newPassword").value;
    let passwordError = document.getElementById("passwordError");

    // Password Regex: At least 8 characters, 1 uppercase, 1 special character, 1 number, no spaces or restricted characters
    let passwordPattern = /^(?=.*[A-Z])(?=.*[\W_])(?=.*\d)[^\s"'`.,\/\\-]{8,}$/;

    if (!passwordPattern.test(password)) {
        passwordError.innerHTML = "Password must be at least 8 characters, contain at least one uppercase letter, one number, one special character (@#$%^&*!), and no spaces.";
    } else {
        passwordError.innerHTML = ""; // Clear message if valid
    }
}

function checkPasswordMatch() {
    let password = document.getElementById("newPassword").value;
    let confirmPassword = document.getElementById("confirmPassword").value;
    let confirmPasswordError = document.getElementById("confirmPasswordError");

    if (password !== confirmPassword) {
        confirmPasswordError.innerHTML = "Passwords do not match.";
    } else {
        confirmPasswordError.innerHTML = ""; // Clear message if valid
    }
}

// Toggle Password Visibility
function togglePassword(fieldId, iconId) {
    let passwordField = document.getElementById(fieldId);
    let icon = document.getElementById(iconId);

    if (passwordField.type === "password") {
        passwordField.type = "text";
        icon.classList.replace("mdi-eye-off", "mdi-eye");
    } else {
        passwordField.type = "password";
        icon.classList.replace("mdi-eye", "mdi-eye-off");
    }
}

function finalValidation() {
    validatePassword();
    checkPasswordMatch();

    // Prevent form submission if there are errors
    if (document.getElementById("passwordError").innerHTML || document.getElementById("confirmPasswordError").innerHTML) {
        return false;
    }
    return true;
}
</script>

<script>
$(document).ready(function () {
    $('#formAuthentication').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        showLoader();
        $.ajax({
            url: "{{ route('sendOTP') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                    hideLoader();
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            var redirect = "{{ route('auth-otp', ['userID' => ':userID', 'otp' => ':otp']) }}"
                .replace(':userID', response.user_id)
                .replace(':otp', "no");
            window.open(redirect, '_self');
          }, 3000);
        } else {
            hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          //location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        hideLoader();
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        //location.reload();
        }, 3000);
            }
        });
    });

    function showLoader() {
        $('#loadingOverlay').fadeIn();
    }

    function hideLoader() {
        $('#loadingOverlay').fadeOut();
    }

    function showAlert(message, alertType, iconClass) {
    $('#alertMessage').text(message);
    $('#alertContainer').removeClass('alert-success alert-danger').addClass(alertType);
    $('#alertContainer').show();
    $('#alertContainer .icon-left i').attr('class', iconClass);

    $('.progress-bar').css('width', '100%');
    setTimeout(() => {
      $('.progress-bar').css('width', '0%');
    }, 50);

    setTimeout(() => {
      $('#alertContainer').fadeOut();
    }, 3000);
  }
});

</script>

@endsection
