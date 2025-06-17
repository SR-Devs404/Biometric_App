@php
use Carbon\Carbon;
use App\Helpers\NumberFormatter;
@endphp
@extends('layouts/contentNavbarLayout')

@section('title', 'Agreement')
@section('content')
@include('content.alert.alert')
<style>
  /* Transparent full-screen overlay */
  .agreement-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7); /* semi-transparent background */
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .agreement-box {
  background: #fff;
  border-radius: 12px;
  padding: 30px;
  width: 90%;
  max-width: 600px;
  max-height: 100vh; /* LIMIT height */
  overflow-y: auto; /* SCROLL when content overflows */
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
  animation: slideUp 0.5s ease;
}

.agreement-box::-webkit-scrollbar {
  width: 8px;
}
.agreement-box::-webkit-scrollbar-thumb {
  background-color: rgba(0, 0, 0, 0.2);
  border-radius: 4px;
}


  @keyframes slideUp {
    from {
      transform: translateY(100px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }

  .agreement-title {
    font-size: 28px;
    font-weight: bold;
    color: #2c2c2c;
    text-align: center;
    margin-bottom: 20px;
  }

  .agreement-note {
    margin-bottom: 20px;
    color: #555;
    font-size: 16px;
  }

  .agreement-note b {
    color: #000;
  }

  .terms {
    margin-top: 20px;
    font-size: 16px;
    color: #000000;
  }

  .terms ul {
    margin-top: 10px;
    padding-left: 20px;
  }

  .terms li {
    margin-bottom: 10px;
  }

  .btn-group {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
  }

  .btn-agree, .btn-disagree {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    color: white;
    transition: 0.3s;
  }

  .btn-agree {
    background-color: #28a745;
  }

  .btn-agree:hover {
    background-color: #218838;
  }

  .btn-disagree {
    background-color: #dc3545;
  }

  .btn-disagree:hover {
    background-color: #c82333;
  }
   .swal2-container {
    z-index: 10000 !important;
  }
</style>

<div class="agreement-overlay">
  <div class="agreement-box">
    <div class="agreement-title">Job Approval Agreement {{ $jobId }}</div>

    <div class="agreement-note">
      <p><b>Note: </b>{{ $content }}</p>
      <p><b>Service Amount:</b> {{ NumberFormatter::formatIndian($serviceAmount) }}</p>
      <p><b>Product Amount:</b> {{ NumberFormatter::formatIndian($productAmount) }}</p>
      <p><b>Total Amount:</b> {{ NumberFormatter::formatIndian($totalAmount) }}</p>
    </div>

    <div class="terms">
      <h4>Terms & Conditions</h4>
      <ul>
        <li>Once you agree, the decision is final and cannot be revoked.</li>
        <li>No bargaining or price negotiations will be entertained after agreement.</li>
        <li>Any backlash or negative behavior post-agreement will not be tolerated.</li>
        <li>The service/product will commence immediately after approval.</li>
        <li>Disagreement will lead to immediate return of the request.</li>
      </ul>
    </div>

    <div class="btn-group">
      <form id="agree-form">
        @csrf
        <button type="submit" class="btn-agree" form="agree-form">Agree</button>
      </form>
      <form id="disagree-form">
        @csrf
        <button type="submit" class="btn-disagree" form="disagree-form">Disagree</button>
      </form>
    </div>
  </div>
</div>
@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
$(document).ready(function () {
    $('#disagree-form').on('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Submit',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                showLoader();

                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('disagree') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        hideLoader();

                        if (response.success) {
                          $('.agreement-overlay').hide();
                            Swal.fire({
                                title: 'Action Completed',
                                html: '<strong>You have disagreed with the Agreement.</strong><br><br>' +
                                      'Please kindly collect your Laptop or Desktop.<br><br>' +
                                      '<small>Thank you.</small><br><br>' +
                                      '<span id="timer" style="font-weight:bold;"></span>',
                                icon: 'success',
                                timer: 10000, // auto-close after 10 sec
                                showConfirmButton: true,
                                confirmButtonText: 'OK',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => {
                                    let timeLeft = 10;
                                    const timerEl = Swal.getHtmlContainer().querySelector('#timer');
                                    const interval = setInterval(() => {
                                        timerEl.textContent = `This dialog will close in ${timeLeft--} seconds...`;
                                        if (timeLeft < 0) clearInterval(interval);
                                    }, 1000);
                                }
                            }).then(() => {
                                window.location.href = "{{ route('disagree-page') }}";
                            });

                            // Force logout after 30 seconds
                            setTimeout(() => {
                                window.location.href = "{{ route('disagree-page') }}";
                            }, 30000);
                        } else {
                          $('.agreement-overlay').hide();

                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            location.reload();
                        }
                    },
                    error: function (xhr) {
                        hideLoader();
                        $('.agreement-overlay').hide();
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                        location.reload();
                    }
                });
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
        setTimeout(() => $('.progress-bar').css('width', '0%'), 50);
        setTimeout(() => $('#alertContainer').fadeOut(), 3000);
    }
});
</script>
<script>
$(document).ready(function () {
    $('#agree-form').on('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: 'Please enter your full name to confirm.',
            icon: 'warning',
            input: 'text',
            inputPlaceholder: 'Enter your full name',
            inputValidator: (value) => {
                if (!value) {
                    return 'Full name is required!';
                }
            },
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                showLoader();
                const fullName = result.value; // this is the name input from SweetAlert
                const formData = $('#agree-form').serialize() + '&full_name=' + encodeURIComponent(fullName);

                $.ajax({
                    url: "{{ route('agree') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        hideLoader();
                        $('.agreement-overlay').hide();

                        if (response.success) {
                              const clientID = "{{ $client->id }}";
                              const jobID = "{{ $job->id }}";
                              const downloadUrl = "{{ url('agreement-pdf') }}/" + clientID + "/" + jobID + "/" + 1; 
                              window.location.href = downloadUrl;                             
                              $('.agreement-overlay').hide();
                              Swal.fire({
                                  title: 'Agreement Submitted',
                                  html: `
                                      <strong>Thank you for agreeing to the terms.</strong><br><br>
                                      Your agreement has been successfully recorded.<br>
                                      The PDF copy of your agreement will be downloaded shortly.<br><br>
                                      <span style="color: green; font-weight: bold;">We will proceed with your request and notify you once the work is completed.</span><br><br>
                                      <span id="timer" style="font-weight:bold;"></span>
                                  `,
                                  icon: 'success',
                                  timer: 10000,
                                  showConfirmButton: true,
                                  confirmButtonText: 'OK',
                                  allowOutsideClick: false,
                                  allowEscapeKey: false,
                                  didOpen: () => {
                                      let timeLeft = 10;
                                      const timerEl = Swal.getHtmlContainer().querySelector('#timer');
                                      const interval = setInterval(() => {
                                          timerEl.textContent = `This dialog will close in ${timeLeft--} seconds...`;
                                          if (timeLeft < 0) clearInterval(interval);
                                      }, 1000);
                                  }
                              }).then(() => {
                                  window.location.href = "{{ route('agree-page') }}";
                              });

                              // Auto-logout in case user doesn’t click OK
                              setTimeout(() => {
                                  window.location.href = "{{ route('agree-page') }}";
                              }, 30000);
                          } else {
                          $('.agreement-overlay').hide();

                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            location.reload();
                        }
                    },
                    error: function (xhr, status, error) {
                        hideLoader();
                        $('.agreement-overlay').hide();
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                        setTimeout(() => {
                            // location.reload();
                        }, 3000);
                    }
                });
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

