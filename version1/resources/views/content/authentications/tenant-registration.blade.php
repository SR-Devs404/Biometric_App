@extends('layouts/contentNavbarLayout')

@section('title', 'Tenant Registration - Forms')

@section('content')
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

<meta name="csrf-token" content="{{ csrf_token() }}">

<h4 class="py-3 mb-4"><span class="text-muted fw-light">Tenant/</span> Registration</h4>

<div class="modal fade" id="tenantRegistrationModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Tenant Registration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
            <input type="text" class="form-control" id="tenant_name" name="tenant_name" placeholder="Full Name" aria-label="Full Name" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-office-building-outline"></i></span>
            <input type="text" id="company" name="company" class="form-control" placeholder="Company" aria-label="Company" required />
          </div>
          <div class="mb-4">
            <div class="input-group input-group-merge">
              <span class="input-group-text"><i class="mdi mdi-email-outline"></i></span>
              <input type="email" id="email" name="email" class="form-control" placeholder="Email" aria-label="Email" required />
              <span id="basic-icon-default-email2" class="input-group-text">@example.com</span>
            </div>
            <div class="form-text"> You can use letters, numbers & periods </div>
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-phone"></i></span>
            <input type="text" id="phone" name="phone" class="form-control phone-mask" placeholder="Phone No" aria-label="Phone No" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-link"></i></span>
            <input type="text" id="tenant_url" name="tenant_url" class="form-control" placeholder="Tenant Url" aria-label="Tenant Url" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-database"></i></span>
            <input type="text" id="database_name" name="database_name" class="form-control" placeholder="Database Name" aria-label="Database Name" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-server"></i></span>
            <input type="text" id="database_host" name="database_host" class="form-control" placeholder="Database Host" aria-label="Database Host" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account"></i></span>
            <input type="text" id="database_username" name="database_username" class="form-control" placeholder="Database Username" aria-label="Database Username" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-lock"></i></span>
            <input type="password" id="database_password" name="database_password" class="form-control" placeholder="Database Password" aria-label="Database Password" required />
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="tenant-form">Submit</button>
      </div>
    </div>
  </div>
</div>

<div id="alertContainer" class="alert alert-fixed" style="display:none;">
  <div class="d-flex align-items-center">
    <div class="icon-left">
      <i class="mdi mdi-bell-ring-outline"></i>
    </div>
    <span id="alertMessage">Something went wrong</span>
  </div>
  <div class="progress-container">
    <div class="progress-bar"></div>
  </div>
</div>

@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function () {
    // Handle form submission
    $('#tenant-form').on('submit', function (e) {
      e.preventDefault();

      const formData = $(this).serialize(); // Serialize form data

      $.ajax({
        url: '{{ route('tenant-create') }}', // URL of your endpoint
        type: 'POST',
        data: formData,
        success: function (response) {
          if (response.success) {
            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
            setTimeout(() => {
              $('#tenantRegistrationModal').modal('hide');
              // Optionally, you can redirect or perform additional actions
            }, 3000);
          } else {
            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
            setTimeout(() => {
              location.reload();
            }, 3000);
          }
        },
        error: function (xhr, status, error) {
          $('#tenantRegistrationModal').modal('hide');
          const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
          showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        }
      });
    });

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