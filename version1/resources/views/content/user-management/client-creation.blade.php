@extends('layouts/contentNavbarLayout')

@section('content')

<div class="row">
  <div class="col">
    <h6 class="mt-4">Form with Tabs</h6>
    <div class="card mb-6">
      <div class="card-header">
        <ul class="nav nav-tabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link waves-effect active" data-bs-toggle="tab" data-bs-target="#form-tabs-personal" role="tab" aria-selected="true">
              <span class="ri-user-line ri-20px d-sm-none"></span><span class="d-none d-sm-block">Personal Info</span></button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link waves-effect" data-bs-toggle="tab" data-bs-target="#form-tabs-account" role="tab" aria-selected="false" tabindex="-1"><span class="ri-account-pin-circle-line ri-20px d-sm-none"></span><span class="d-none d-sm-block">Account Details</span></button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link waves-effect" data-bs-toggle="tab" data-bs-target="#form-tabs-social" role="tab" aria-selected="false" tabindex="-1"><span class="ri-facebook-fill ri-20px d-sm-none"></span><span class="d-none d-sm-block">Social Links</span></button>
          </li>
          <span class="tab-slider" style="left: 0px; width: 142.062px; bottom: 0px;"></span>
        </ul>
      </div>

      <!-- Wrapping all content inside one form -->
      <form id="main-form">
        <div class="tab-content">
          <!-- Personal Info -->
          <div class="tab-pane fade active show" id="form-tabs-personal" role="tabpanel">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="first_name">First Name</label>
                  <div class="col-sm-9">
                    <input type="text" id="first_name" name="first_name" class="form-control" placeholder="John">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="last_name">Last Name</label>
                  <div class="col-sm-9">
                    <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Doe">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="client_id">Client ID</label>
                  <div class="col-sm-9">
                    <input type="text" id="client_id" name="client_id" class="form-control" placeholder="C-01">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="email">Email</label>
                  <div class="col-sm-9">
                    <input type="email" id="email" name="email" class="form-control" placeholder="example@gmail.com">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="mobile_no">Mobile No</label>
                  <div class="col-sm-9">
                    <input type="text" id="mobile_no" name="mobile_no" class="form-control" placeholder="9012345678">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="role">Role</label>
                  <div class="col-sm-9">
                    <select id="role" name="role" class="form-select text-capitalize w-100">
                      <option value="" disabled selected>Select Role</option>
                      @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->role }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
            </div>
            <!-- Reset button for Personal Info -->
            <!-- <div class="mt-3">
              <button type="button" class="btn btn-secondary" onclick="resetTab('form-tabs-personal')">Reset Personal Info</button>
            </div> -->
          </div>

          <!-- Account Details -->
          <div class="tab-pane fade" id="form-tabs-account" role="tabpanel">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-username">Username</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-username" name="username" class="form-control" placeholder="john.doe">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-email">Email</label>
                  <div class="col-sm-9">
                    <div class="input-group input-group-merge">
                      <input type="text" id="formtabs-email" name="account_email" class="form-control" placeholder="john.doe" aria-label="john.doe" aria-describedby="formtabs-email2">
                      <span class="input-group-text" id="formtabs-email2">@example.com</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row form-password-toggle">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-password">Password</label>
                  <div class="col-sm-9">
                    <div class="input-group input-group-merge">
                      <input type="password" id="formtabs-password" name="password" class="form-control" placeholder="············" aria-describedby="formtabs-password2">
                      <span class="input-group-text cursor-pointer" id="formtabs-password2"><i class="ri-eye-off-line ri-20px"></i></span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row form-password-toggle">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-confirm-password">Confirm</label>
                  <div class="col-sm-9">
                    <div class="input-group input-group-merge">
                      <input type="password" id="formtabs-confirm-password" name="confirm_password" class="form-control" placeholder="············" aria-describedby="formtabs-confirm-password2">
                      <span class="input-group-text cursor-pointer" id="formtabs-confirm-password2"><i class="ri-eye-off-line ri-20px"></i></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Reset button for Account Details -->
            <!-- <div class="mt-3">
              <button type="button" class="btn btn-secondary" onclick="resetTab('form-tabs-account')">Reset Account Details</button>
            </div> -->
          </div>

          <!-- Social Links -->
          <div class="tab-pane fade" id="form-tabs-social" role="tabpanel">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-twitter">Twitter</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-twitter" name="twitter" class="form-control" placeholder="https://twitter.com/abc">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-facebook">Facebook</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-facebook" name="facebook" class="form-control" placeholder="https://facebook.com/abc">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-linkedin">LinkedIn</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-linkedin" name="linkedin" class="form-control" placeholder="https://linkedin.com/abc">
                  </div>
                </div>
              </div>
            </div>
            <!-- Reset button for Social Links -->
            <!-- <div class="mt-3">
              <button type="button" class="btn btn-secondary" onclick="resetTab('form-tabs-social')">Reset Social Links</button>
            </div> -->
          </div>
        </div>
        
        <!-- Submit button -->
        <div class="card-body">
          <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Alert container -->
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
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script>
function resetTab(tabId) {
  const tabContent = document.querySelector(`#${tabId}`);
  const inputs = tabContent.querySelectorAll('input, select');
  inputs.forEach(input => input.value = '');
}
</script>

<script>
$(document).ready(function () {
    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('client-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('client-list') }}";
          }, 3000);
        } else {
          $('#tenantRegistrationModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#tenantRegistrationModal').modal('hide');
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        // location.reload();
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

