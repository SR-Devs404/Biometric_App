@extends('layouts/contentNavbarLayout')

@section('title', 'My Profile')

@section('content')
@include('content.alert.alert')

<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Account Settings /</span> My Profile
</h4>

<div class="row justify-content-center">
  <div class="col-lg-10 col-md-12">

    <!-- Nav Pills -->
    <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
      <li class="nav-item">
        <a class="nav-link active" href="javascript:void(0);">
          <i class="mdi mdi-account-outline mdi-20px me-1"></i>Account
        </a>
      </li>
      @if (auth()->user()->privilege == 1)
        <li class="nav-item">
        <a class="nav-link" href="{{ route('profile-settings') }}">
          <i class="mdi mdi-bell-outline mdi-20px me-1"></i>Settings
        </a>
      </li>
      @endif
      
    </ul>

    <!-- Profile Card -->
    <div class="card shadow-sm border-0 rounded-4">
      <div class="card-header bg-primary text-white rounded-top-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0">
          <i class="mdi mdi-account-circle-outline me-2"></i>Profile Details
        </h4>
      </div>

      <div class="card-body p-4">
        <!-- Profile Picture -->
        <div class="d-flex flex-column flex-md-row align-items-center text-center text-md-start gap-4 mb-4 border-bottom pb-4">
          <div class="profile-image-wrapper position-relative">
            <img
              id="profile-image-preview"
              src="{{ asset('profile_images/' . Auth::user()->profile_image) }}"
              alt="Profile Image"
              class="rounded-circle border shadow-sm"
              style="width: 130px; height: 130px; object-fit: cover;"
            />
          </div>

          <div>
            <h5 class="mb-1">{{ Auth::user()->name }}</h5>
            <p class="text-muted mb-3">
              <i class="mdi mdi-email-outline me-1"></i>{{ Auth::user()->email }}
            </p>

            <form id="profile-form" enctype="multipart/form-data" class="d-inline">
              @csrf
              <input type="hidden" name="id" id="user_id" value="{{ Auth::user()->id }}">
              <label for="upload" class="btn btn-outline-primary btn-sm px-3 me-2">
                <i class="mdi mdi-tray-arrow-up me-1"></i>Upload New Photo
                <input type="file" id="upload" name="profile_image" class="account-file-input" hidden accept="image/png, image/jpeg" />
              </label>
            </form>
            <div class="text-muted small mt-2">Allowed JPG or PNG. Max size: 800KB</div>
          </div>
        </div>

        <!-- Profile Form -->
        <form id="main-form" class="mt-3">
          @csrf
          <input type="hidden" name="id" value="{{ Auth::user()->id }}">

          <div class="row g-4">
            <!-- Name -->
            <div class="col-md-6">
              <div class="form-floating form-floating-outline position-relative">
                <input
                  type="text"
                  class="form-control ps-5"
                  id="name"
                  name="name"
                  value="{{ Auth::user()->name }}"
                  placeholder="Full Name"
                />
                <i class="mdi mdi-account-outline position-absolute top-50 start-0 translate-middle-y text-muted ms-3"></i>
                <label for="name">Full Name</label>
              </div>
            </div>

            <!-- Email -->
            <div class="col-md-6">
              <div class="form-floating form-floating-outline position-relative">
                <input
                  type="email"
                  class="form-control ps-5"
                  id="email"
                  name="email"
                  value="{{ Auth::user()->email }}"
                  placeholder="john.doe@example.com"
                />
                <i class="mdi mdi-email-outline position-absolute top-50 start-0 translate-middle-y text-muted ms-3"></i>
                <label for="email">E-mail</label>
              </div>
            </div>

            <!-- Phone -->
            <div class="col-md-6">
              <div class="form-floating form-floating-outline position-relative">
                <input
                  type="text"
                  class="form-control ps-5"
                  id="phoneNumber"
                  name="mobile"
                  value="{{ Auth::user()->mobile_no }}"
                  placeholder="Enter mobile number"
                />
                <i class="mdi mdi-phone-outline position-absolute top-50 start-0 translate-middle-y text-muted ms-3"></i>
                <label for="phoneNumber">Phone Number</label>
              </div>
            </div>

            <!-- Address -->
            <div class="col-md-12">
              <div class="form-floating form-floating-outline position-relative">
                <textarea
                  class="form-control ps-5"
                  id="address"
                  name="address"
                  placeholder="Address"
                  style="height: 100px;"
                >{{ Auth::user()->address }}</textarea>
                <i class="mdi mdi-map-marker-outline position-absolute top-0 start-0 translate-middle-y text-muted ms-3 mt-4"></i>
                <label for="address">Address</label>
              </div>
            </div>
          </div>

          <!-- Submit -->
          <div class="mt-4 text-end">
            <button type="submit" class="btn btn-primary px-4">
              <i class="mdi mdi-content-save-outline me-1"></i>Save Changes
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script src="{{asset('assets/js/pages-account-settings-account.js')}}"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>

<script>
$(document).ready(function () {

  // Save main form
  $('#main-form').on('submit', function (e) {
    e.preventDefault();
    confirmAndSubmit('#main-form', "{{ route('account-update') }}");
  });

  // Handle image upload + preview
  $('#upload').on('change', function () {
    if (this.files.length > 0) {
      const file = this.files[0];

      if (file && file.type.match('image.*')) {
        const reader = new FileReader();
        reader.onload = function (e) {
          $('#profile-image-preview').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);

        let formData = new FormData($('#profile-form')[0]);
        $.ajax({
          url: "{{ route('profile-update') }}",
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function (response) {
            if (response.success) {
              showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
              setTimeout(() => location.reload(), 2000);
            } else {
              showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
            }
          },
          error: function (xhr) {
            const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
            showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
          }
        });
      } else {
        showAlert('Please select a valid image file (JPEG or PNG).', 'alert-danger', 'mdi mdi-alert-outline');
      }
    }
  });

});
</script>
@endsection
