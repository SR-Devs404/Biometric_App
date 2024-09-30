@extends('layouts/contentNavbarLayout')

@section('content')

<div class="row">
  <div class="col">
    <h6 class="mt-4"> Form with Tabs </h6>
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
        <span class="tab-slider" style="left: 0px; width: 142.062px; bottom: 0px;"></span></ul>
      </div>

      <div class="tab-content">
        <!-- Personal Info -->
        <div class="tab-pane fade active show" id="form-tabs-personal" role="tabpanel">
          <form>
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
              <div class="col-md-6 select2-primary">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="email">Email</label>
                  <div class="col-sm-9">
                  <input type="text" id="email" name="email" class="form-control" placeholder="example@gmail.com">
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="mobile_no">Mobile No</label>
                  <div class="col-sm-9">
                  <input type="text" id="email" name="email" class="form-control" placeholder="example@gmail.com">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-phone">Phone No</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-phone" class="form-control phone-mask" placeholder="658 799 8941" aria-label="658 799 8941">
                  </div>
                </div>
              </div>
            </div>
            <div class="row mt-6">
              <div class="col-md-6">
                <div class="row justify-content-end">
                  <div class="col-sm-9">
                    <button type="submit" class="btn btn-primary me-4 waves-effect waves-light">Submit</button>
                    <button type="reset" class="btn btn-outline-secondary waves-effect">Cancel</button>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <!-- Account Details -->
        <div class="tab-pane fade" id="form-tabs-account" role="tabpanel">
          <form>
            <div class="row g-4">
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-username">Username</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-username" class="form-control" placeholder="john.doe">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-email">Email</label>
                  <div class="col-sm-9">
                    <div class="input-group input-group-merge">
                      <input type="text" id="formtabs-email" class="form-control" placeholder="john.doe" aria-label="john.doe" aria-describedby="formtabs-email2">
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
                      <input type="password" id="formtabs-password" class="form-control" placeholder="············" aria-describedby="formtabs-password2">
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
                      <input type="password" id="formtabs-confirm-password" class="form-control" placeholder="············" aria-describedby="formtabs-confirm-password2">
                      <span class="input-group-text cursor-pointer" id="formtabs-confirm-password2"><i class="ri-eye-off-line ri-20px"></i></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mt-6">
              <div class="col-md-6">
                <div class="row justify-content-end">
                  <div class="col-sm-9">
                    <button type="submit" class="btn btn-primary me-4 waves-effect waves-light">Submit</button>
                    <button type="reset" class="btn btn-outline-secondary waves-effect">Cancel</button>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <!-- Social Links -->
        <div class="tab-pane fade" id="form-tabs-social" role="tabpanel">
          <form>
            <div class="row g-4">
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-twitter">Twitter</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-twitter" class="form-control" placeholder="https://twitter.com/abc">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-facebook">Facebook</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-facebook" class="form-control" placeholder="https://facebook.com/abc">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-google">Google+</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-google" class="form-control" placeholder="https://plus.google.com/abc">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-linkedin">Linkedin</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-linkedin" class="form-control" placeholder="https://linkedin.com/abc">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-instagram">Instagram</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-instagram" class="form-control" placeholder="https://instagram.com/abc">
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <label class="col-sm-3 col-form-label text-sm-end" for="formtabs-quora">Quora</label>
                  <div class="col-sm-9">
                    <input type="text" id="formtabs-quora" class="form-control" placeholder="https://quora.com/abc">
                  </div>
                </div>
              </div>
            </div>
            <div class="row mt-6">
              <div class="col-md-6">
                <div class="row justify-content-end">
                  <div class="col-sm-9">
                    <button type="submit" class="btn btn-primary me-4 waves-effect waves-light">Submit</button>
                    <button type="reset" class="btn btn-outline-secondary waves-effect">Cancel</button>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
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
  $('#editModal').draggable({
  handle: '.modal-header'
});
</script>
<script>
  document.getElementById('toggle-bank-details').addEventListener('click', function() {
    document.getElementById('client-details-section').style.display = 'none';
    document.getElementById('bank-details-section').style.display = 'block';
  });

  document.getElementById('toggle-client-details').addEventListener('click', function() {
    document.getElementById('bank-details-section').style.display = 'none';
    document.getElementById('client-details-section').style.display = 'block';
  });
</script>
<script>
$(document).ready(function () {
    let $detailModal = $('#detailModal');
    let $editModal = $('#editModal');
    // Event listener for edit icons
    $('.edit-icon').on('click', function (e) {
        e.preventDefault();

        let $editIcon = $(this);
        let field = $editIcon.siblings('.modal-value').attr('id');
        let label = $editIcon.siblings('.modal-label').text();
        let currentValue = $editIcon.siblings('.modal-value').text();

        // Hide all input fields first
        $('#edit-name').hide();
        $('#edit-role').hide();
        $('#edit-email').hide();
        $('#edit-emp_id').hide();
        $('#edit-mobile').hide();

        document.getElementById('id').value = $('#hidden-user-id').val();
        document.getElementById('edit-name').value = $('#hidden-user-name').val();
        document.getElementById('edit-email').value = $('#hidden-user-email').val();
        document.getElementById('edit-emp_id').value = $('#hidden-user-user_id').val();

        let role = $('#hidden-user-role').val();

        $('#edit-role').val(role);

        if (field === 'modal-user-name') {
            $('#edit-name').show();
        } 
        else if (field === 'modal-user-role') {
            $('#edit-role').show();
        }
        else if (field === 'modal-user-mobile') {
            $('#edit-mobile').show();
        }
        else if (field === 'modal-user-email') {
            $('#edit-email').show();
        }
        else if (field === 'modal-user-user_id') {
            $('#edit-emp_id').show();
        }
       
        $('#editModalTitle').text(`Edit ${label}`);
        $editModal.modal('show');

        // Center the secondary modal within the viewport
        let $detailModalDialog = $detailModal.find('.modal-dialog');
        let detailModalOffset = $detailModalDialog.offset();
        let detailModalWidth = $detailModalDialog.outerWidth();
        let detailModalHeight = $detailModalDialog.outerHeight();
        let editModalWidth = $editModal.outerWidth();
        let editModalHeight = $editModal.outerHeight();

        let top = detailModalOffset.top + (detailModalHeight - editModalHeight);
        let left = detailModalOffset.left + (detailModalWidth - editModalWidth) / 10;

        $editModal.css({
            top: "10%",
            left: left,
            position: 'absolute',
            transform: 'none',
            overflow: 'hidden',
        });

    });

    // Ensure the main modal remains open when the secondary modal is closed
    $editModal.on('hidden.bs.modal', function () {
        // $detailModal.modal('show');
    });
});

$('#editModal').on('show.bs.modal', function() {
    $('body').addClass('modal-open');
});

$('#detailModal').on('hidden.bs.modal', function() {
    $('#editModal').modal('hide'); // Hide edit modal if it's open
});

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let name = row.getAttribute('data-name');
            let email = row.getAttribute('data-email');
            let userID = row.getAttribute('data-userID');
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let id = row.getAttribute('data-id');
            let role = row.getAttribute('data-role');

            let roleID = row.getAttribute('data-roleID');
            let menu = row.getAttribute('data-menu');
            let menuNames = row.getAttribute('data-menuNames');
            let createdBy = row.getAttribute('data-createdby');
            let updatedBy = row.getAttribute('data-updatedby');
            let subMenu = row.getAttribute('data-subMenu');
            let subMenuNames = row.getAttribute('data-subMenuNames');
            let option = row.getAttribute('data-options');
            let optionNames = row.getAttribute('data-optionNames');
            let mobile = row.getAttribute('data-mobileNo');
            // Populate modal fields
            document.getElementById('modal-user-name').innerText = name;
            document.getElementById('modal-user-email').innerText = email;
            document.getElementById('modal-user-user_id').innerText = userID;
            document.getElementById('modal-user-role').innerText = role;
            document.getElementById('modal-user-mobile').innerText = mobile;

            document.getElementById('modal-createdby').innerText = createdBy;
            document.getElementById('modal-updatedby').innerText = updatedBy;
            document.getElementById('modal-created-at').innerText = createdAt;
            document.getElementById('modal-updated-at').innerText = updatedAt;

            document.getElementById('hidden-user-name').value = name;
            document.getElementById('hidden-user-id').value = id;
            document.getElementById('hidden-user-user_id').value = userID;
            document.getElementById('hidden-user-email').value = email;
            document.getElementById('hidden-user-role').value = roleID;

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('detailModal'), {});
            modal.show();
        });
    });


});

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
  
<script>
$(document).ready(function () {
    $('#tenant-form-name').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('user-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-user-name').innerText = response.data.name;
                  document.getElementById('modal-user-user_id').innerText = response.data.emp_id;
                  document.getElementById('modal-user-email').innerText = response.data.email;
                  document.getElementById('modal-user-mobile').innerText = response.data.mobile_no;
                  document.getElementById('modal-user-role').innerText = response.data.role;
                  document.getElementById('modal-updatedby').innerText = response.data.created_by;
                  document.getElementById('modal-createdby').innerText = response.data.updated_by;
                  document.getElementById('modal-created-at').innerText = response.data.created_at;
                  document.getElementById('modal-updated-at').innerText = response.data.updated_at;

                  document.getElementById('hidden-user-name').value = response.data.name;
                  document.getElementById('hidden-user-id').value = response.data.id;
                  document.getElementById('hidden-user-user_id').value = response.data.emp_id;
                  document.getElementById('hidden-user-role').value = response.data.role_id;


            
          setTimeout(() => {
            var modal = new bootstrap.Modal(document.getElementById('detailModal'), {});
            modal.show();
          }, 3000);
        } else {
          $('#editModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#editModal').modal('hide');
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

