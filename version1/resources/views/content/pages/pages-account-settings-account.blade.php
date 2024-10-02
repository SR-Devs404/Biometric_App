@extends('layouts/contentNavbarLayout')

@section('title', 'Account settings - Account')

@section('page-script')
<script src="{{asset('assets/js/pages-account-settings-account.js')}}"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>

<script>
$(document).ready(function () {
    $('#main-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('account-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        } else {
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          //location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#tenantRegistrationModal').modal('hide');
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        //location.reload();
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
<script>
$(document).ready(function () {
    // Trigger form submission automatically when a file is selected
    $('#upload').on('change', function () {
        if (this.files.length > 0) {
            const file = this.files[0];
            
            // Check if the selected file is an image
            if (file && file.type.match('image.*')) {
                const reader = new FileReader();
                
                // Set up the FileReader to update the image preview
                reader.onload = function (e) {
                    // Update the src of the image preview
                    $('#profile-image-preview').attr('src', e.target.result);
                };
                
                // Read the file as a Data URL
                reader.readAsDataURL(file);
                
                // Prepare FormData for submission
                let formData = new FormData($('#profile-form')[0]); // FormData includes the file and hidden user_id field

                // Perform AJAX request
                $.ajax({
                    url: "{{ route('profile-update') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,  // Important for FormData
                    contentType: false,  // Important for FormData
                    success: function (response) {
                        if (response.success) {
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        } else {
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                        }
                    },
                    error: function (xhr, status, error) {
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                    }
                });
            } else {
                showAlert('Please select a valid image file (JPEG, PNG).', 'alert-danger', 'mdi mdi-alert-outline');
            }
        }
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

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Account Settings /</span> Account
</h4>

<div class="row">
  <div class="col-md-12">
    <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
      <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class="mdi mdi-account-outline mdi-20px me-1"></i>Account</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('bank-details', ['id' => $data->id]) }}"><i class="mdi mdi-bell-outline mdi-20px me-1"></i>Bank Details</a></li>
      <li class="nav-item"><a class="nav-link" href="{{url('pages/account-settings-notifications')}}"><i class="mdi mdi-bell-outline mdi-20px me-1"></i>Notifications</a></li>
      <li class="nav-item"><a class="nav-link" href="{{url('pages/account-settings-connections')}}"><i class="mdi mdi-link mdi-20px me-1"></i>Connections</a></li>
    </ul>
    <div class="card mb-4">
      <h4 class="card-header">Profile Details</h4>
      <!-- Account -->
      <div class="card-body">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
        <div class="profile-image-wrapper">
           <img id="profile-image-preview" src="{{ asset('profile_images/' . $data->profile_image) }}" alt="Profile Image" style="width: 130px; height: 130px;" />
        </div>        
        <div class="button-wrapper">
            <form id="profile-form" enctype="multipart/form-data">
                @csrf
                <!-- Hidden input to pass the user ID -->
                <input type="hidden" name="id" id="user_id" value="{{ $data->id }}">

                <!-- File input field -->
                <label for="upload" class="btn btn-primary me-2 mb-3" tabindex="0">
                    <span class="d-none d-sm-block">Upload new photo</span>
                    <i class="mdi mdi-tray-arrow-up d-block d-sm-none"></i>
                    <input type="file" id="upload" name="profile_image" class="account-file-input" hidden accept="image/png, image/jpeg" />
                </label>
                <div class="text-muted small">Allowed JPG, GIF or PNG. Max size of 800KB</div>
            </form>
        </div>

        </div>
      </div>
      <div class="card-body pt-2 mt-1">
      <form id="main-form">
      @csrf
        <input class="form-control" type="hidden" id="id" name="id" value="{{ $data->id ?? '' }}" autofocus />
          <div class="row mt-2 gy-4">
          <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input class="form-control" type="text" id="firstName" name="firstName" value="{{ $data->first_name ?? '' }}" autofocus />
                <label for="firstName">First Name</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input class="form-control" type="text" name="lastName" id="lastName" value="{{ $data->last_name ?? '' }}" />
                <label for="lastName">Last Name</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input class="form-control" type="text" id="email" name="email" value="{{ $data->email ?? '' }}" placeholder="john.doe@example.com" />
                <label for="email">E-mail</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-group input-group-merge">
                <div class="form-floating form-floating-outline">
                  <input type="text" id="phoneNumber" name="mobile" value="{{ $data->mobile_no ?? '' }}" class="form-control" placeholder="202 555 0111" />
                  <label for="phoneNumber">Phone Number</label>
                </div>
              </div>
            </div>
            @if ($data->type == 1)
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="user_id" name="user_id" value="{{ $data->user_id ?? '' }}" readonly disabled/>
                <label for="user_id">Client ID</label>
              </div>
            </div>
            @else
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="user_id" name="user_id" value="{{ $data->user_id ?? '' }}" readonly disabled/>
                <label for="user_id">User ID</label>
              </div>
            </div>
            @endif
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <select id="role" name="role" class="form-select text-capitalize w-100">
                  <option value="" disabled selected>Select Role</option>
                  @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ $role->id == $data->role_id ? 'selected' : '' }}>{{ $role->role }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating form-floating-outline">
                    <textarea class="form-control" id="address" name="address" placeholder="Address" style="height: 100px;">{{ $data->address ?? '' }}</textarea>
                    <label for="address">Address</label>
                </div>
            </div>
            <div class="mt-4">
              <button type="reset" class="btn btn-outline-secondary">Reset</button>
              <button type="submit" class="btn btn-primary me-2">Save changes</button>
            </div>
        </form>
      </div>
      <!-- /Account -->
    </div>
    <div class="card">
      <h5 class="card-header fw-normal">Delete Account</h5>
      <div class="card-body">
        <div class="mb-3 col-12 mb-0">
          <div class="alert alert-warning">
            <h6 class="alert-heading mb-1">Are you sure you want to delete your account?</h6>
            <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
          </div>
        </div>
        <form id="formAccountDeactivation" onsubmit="return false">
          <div class="form-check mb-3 ms-3">
            <input class="form-check-input" type="checkbox" name="accountActivation" id="accountActivation" />
            <label class="form-check-label" for="accountActivation">I confirm my account deactivation</label>
          </div>
          <button type="submit" class="btn btn-danger">Deactivate Account</button>
        </form>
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
