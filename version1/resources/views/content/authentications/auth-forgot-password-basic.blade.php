@extends('layouts/blankLayout')

@section('title', 'Forgot Password Basic - Pages')

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection

@section('content')
<style>
  .otp-input {
    width: 40px;
    height: 40px;
    text-align: center;
    font-size: 18px;
    margin-right: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }

  .otp-input:focus {
    outline: none;
    border-color: #007bff;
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
    <h4 class="mb-2" style="text-align: center;">Enter OTP 🔐</h4>

    <p class="mb-4">Sent to your mobile number to verify your identity.</p>
    
    <!-- Timer Display -->
    <p id="timer" style="text-align: center; font-weight: bold;">OTP Expires in: <span id="countdown"></span> seconds</p>

    <form id="formAuthentication">
        @csrf
        <div class="mb-3">
            <input type="hidden" id="user_id" name="user_id" value="{{ $userID }}" />
            <div class="d-flex justify-content-between">
                <input type="text" class="otp-input" maxlength="1" id="otp1" name="otp1" value="{{ $otp1 }}" />
                <input type="text" class="otp-input" maxlength="1" id="otp2" name="otp2" value="{{ $otp2 }}" />
                <input type="text" class="otp-input" maxlength="1" id="otp3" name="otp3" value="{{ $otp3 }}"/>
                <input type="text" class="otp-input" maxlength="1" id="otp4" name="otp4" value="{{ $otp4 }}"/>
                <input type="text" class="otp-input" maxlength="1" id="otp5" name="otp5" value="{{ $otp5 }}"/>
            </div>
        </div>

        <button class="btn btn-primary d-grid w-100" form="formAuthentication">Submit OTP</button>
    </form>

    <div class="text-center">
        <form id="resend">
            @csrf
            <input type="hidden" id="userID" name="user_id" value="{{ $userID }}" />
            <a href="#" class="d-flex align-items-center justify-content-center" id="resendLink">
                <i class="mdi mdi-refresh mdi-24px"></i> Resend OTP
            </a>
        </form>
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

<script>
  const otpInputs = document.querySelectorAll('.otp-input');
  
  otpInputs.forEach((input, index) => {
    input.addEventListener('input', (e) => {
      if (e.target.value.length === 1 && index < otpInputs.length - 1) {
        otpInputs[index + 1].focus();
      }
    });
  });
</script>
<script>
$(document).ready(function () {
    $('#resendLink').on('click', function (e) {
        e.preventDefault();  // Prevent the default anchor link behavior

        const formData = $('#resend').serialize();  // Get the form data
        showLoader();
        
        $.ajax({
            url: "{{ route('resendOTP') }}",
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
                      var redirect = "{{ route('auth-otp', ['userID' => ':userID', 'otp' => ':otp']) }}"
                          .replace(':userID', response.user_id)
                          .replace(':otp', "no");
                      window.open(redirect, '_self');
                    }, 3000);
                   
                }
            },
            error: function (xhr, status, error) {
                hideLoader();
                
                const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                setTimeout(() => {
                  var redirect = "{{ route('auth-otp', ['userID' => ':userID', 'otp' => ':otp']) }}"
                          .replace(':userID', response.user_id)
                          .replace(':otp', "no");
                      window.open(redirect, '_self');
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

    // Function to clear OTP fields
    function clearOTPFields() {
        $('#otp1').val('');
        $('#otp2').val('');
        $('#otp3').val('');
        $('#otp4').val('');
        $('#otp5').val('');
    }
});
</script>
<script>
    // Get OTP expiration time from the backend (passed as a JavaScript variable)
    const otpExpiresAt = new Date("{{ $otpExpiresAt }}"); // UTC time from backend
    const currentTime = new Date("{{ $currentTime }}"); // Current server time in UTC

    // Function to update the OTP timer
    function updateTimer() {
        const now = new Date(); // This is the local time
        const timeRemaining = otpExpiresAt - now; // Compare UTC expiration time with local time

        if (timeRemaining <= 0) {
            clearInterval(timerInterval);

            // Show OTP expired message immediately
            showAlert("OTP has expired. Please take action!", 'alert-danger', 'mdi mdi-alert-outline');

            // Show confirmation after 1 minute of expiration
            setTimeout(() => {
                const message = "OTP has expired. Do you want to close the tab?";
                Swal.fire({
                    icon: 'error',
                    title: 'OTP Expired',
                    text: message,
                    showCancelButton: false,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33',
                }).then((result) => {
                    if (result.isConfirmed) {
                      var youtubeLink = "{{ $settings->youtube_link }}";
                       window.open(youtubeLink,'_self');
                    }
                });
            }, 60000); // Show confirmation 1 minute after OTP expiration

            // Automatically close the tab after 2 minutes of expiration
            setTimeout(() => {
              var youtubeLink = "{{ $settings->youtube_link }}";
              window.open(youtubeLink,'_self');
            }, 120000); // 2 minutes after expiration
        } else {
            // Calculate minutes and seconds remaining
            const minutes = Math.floor(timeRemaining / 60000);
            const seconds = Math.floor((timeRemaining % 60000) / 1000);

            // Display formatted time
            document.getElementById('countdown').textContent = `${minutes}:${seconds < 10 ? '0' + seconds : seconds}`;
        }
    }

    // Update the timer every second
    const timerInterval = setInterval(updateTimer, 1000);

    
    // Function to show alert using your custom showAlert function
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
</script>
<script>
$(document).ready(function () {
    $('#formAuthentication').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        showLoader();
        $.ajax({
            url: "{{ route('verify-otp') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                    hideLoader();
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            var redirect = "{{ route('new-password', ['userID' => ':userID']) }}"
                .replace(':userID', response.user_id);
            window.open(redirect, '_self');
          }, 3000);
        } else {
            hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
            var redirect = "{{ route('auth-otp', ['userID' => ':userID', 'otp' => ':otp']) }}"
                .replace(':userID', response.user_id)
                .replace(':otp', "no");
            window.open(redirect, '_self');
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        hideLoader();
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
            var redirect = "{{ route('auth-otp', ['userID' => ':userID', 'otp' => ':otp']) }}"
                .replace(':userID', response.user_id)
                .replace(':otp', "no");
            window.open(redirect, '_self');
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
