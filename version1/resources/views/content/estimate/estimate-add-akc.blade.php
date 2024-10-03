@php
$isNavbar = false;
@endphp

@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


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
$('#editModal2').draggable({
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.add-bank-icon').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            let id = row.getAttribute('data-id');
           

            document.getElementById('hidden-id').value = id;
            
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('bankModal'), {});
            modal.show();
        });
    });


});

</script>

<script>
$(document).ready(function () {
    $('#bank-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('bank-add') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#bankModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('client-list') }}";
          }, 3000);
        } else {
          $('#bankModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#bankModal').modal('hide');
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
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.bank-icon').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let name = row.getAttribute('data-bank-name');
            let ac_no = row.getAttribute('data-ac-no');
            let ifsc = row.getAttribute('data-ifsc-code');
            let branch = row.getAttribute('data-branch');
            let address = row.getAttribute('data-address');
            let id = row.getAttribute('data-bank-id');
            let createdBy = row.getAttribute('data-bank-created_by');
            let updatedBy = row.getAttribute('data-bank-updated_by');
            let createdAt = row.getAttribute('data-bank-created_at');
            let updatedAt = row.getAttribute('data-bank-updated_at');


            // Populate modal fields
            document.getElementById('modal-bank-name').innerText = name;
            document.getElementById('modal-ac-no').innerText = ac_no;
            document.getElementById('modal-ifsc-code').innerText = ifsc;
            document.getElementById('modal-branch').innerText = branch;
            document.getElementById('modal-address').innerText = address;

            document.getElementById('modal-bank-createdby').innerText = createdBy;
            document.getElementById('modal-bank-updatedby').innerText = updatedBy;
            document.getElementById('modal-bank-created-at').innerText = createdAt;
            document.getElementById('modal-bank-updated-at').innerText = updatedAt;

            document.getElementById('hidden-bank-name').value = name;
            document.getElementById('hidden-bank-id').value = id;
            document.getElementById('hidden-ac-no').value = ac_no;
            document.getElementById('hidden-ifsc-code').value = ifsc;
            document.getElementById('hidden-branch').value = branch;
            document.getElementById('hidden-address').value = address;


            var modal = new bootstrap.Modal(document.getElementById('detailModal2'), {});
            modal.show();


        });
    });


});

</script>

<script>
$(document).ready(function () {
    let $detailModal = $('#detailModal2');
    let $editModal = $('#editModal2');
    // Event listener for edit icons
    $('.edit-icon').on('click', function (e) {
        e.preventDefault();

        let $editIcon = $(this);
        let field = $editIcon.siblings('.modal-value').attr('id');
        let label = $editIcon.siblings('.modal-label').text();
        let currentValue = $editIcon.siblings('.modal-value').text();

        // Hide all input fields first
        $('#bank-name').hide();
        $('#ac-no').hide();
        $('#ifsc-code').hide();
        $('#branch').hide();
        $('#address').hide();

        document.getElementById('bank-id').value = $('#hidden-bank-id').val();
        document.getElementById('bank-name').value = $('#hidden-bank-name').val();
        document.getElementById('ac-no').value = $('#hidden-ac-no').val();
        document.getElementById('ifsc-code').value = $('#hidden-ifsc-code').val();
        document.getElementById('branch').value = $('#hidden-branch').val();
        document.getElementById('address').value = $('#hidden-address').val();

        if (field === 'modal-bank-name') {
            $('#bank-name').show();
        } 
        else if (field === 'modal-ac-no') {
            $('#ac-no').show();
        }
        else if (field === 'modal-ifsc-code') {
            $('#ifsc-code').show();
        }
        else if (field === 'modal-branch') {
            $('#branch').show();
        }
        else if (field === 'modal-address') {
            $('#address').show();
        }
       
        $('#editModal2Title').text(`Edit ${label}`);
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

$('#editModal2').on('show.bs.modal', function() {
    $('body').addClass('modal-open');
});

$('#detailModal2').on('hidden.bs.modal', function() {
    $('#editModal2').modal('hide'); // Hide edit modal if it's open
});

</script>

<script>
$(document).ready(function () {
    $('#bank-form-name').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('bank-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal2').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-bank-name').innerText = response.data.name;
                  document.getElementById('modal-ac-no').innerText = response.data.ac_no;
                  document.getElementById('modal-ifsc-code').innerText = response.data.ifsc;
                  document.getElementById('modal-branch').innerText = response.data.branch;
                  document.getElementById('modal-address').innerText = response.data.address;
                  document.getElementById('modal-bank-updatedby').innerText = response.data.updated_by;
                  document.getElementById('modal-bank-createdby').innerText = response.data.created_by;
                  document.getElementById('modal-bank-created-at').innerText = response.data.created_at;
                  document.getElementById('modal-bank-updated-at').innerText = response.data.updated_at;

                  document.getElementById('hidden-bank-name').value = response.data.name;
                  document.getElementById('hidden-bank-id').value = response.data.id;
                  document.getElementById('hidden-ac-no').value = response.data.ac_no;
                  document.getElementById('hidden-ifsc-code').value = response.data.ifsc;
                  document.getElementById('hidden-branch').value = response.data.branch;
                  document.getElementById('hidden-address').value = response.data.address;

            
          setTimeout(() => {
            var modal = new bootstrap.Modal(document.getElementById('detailModal2'), {});
            modal.show();
          }, 3000);
        } else {
          $('#editModal2').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#editModal2').modal('hide');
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
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('client-list') }}"
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>

<script>
    let clickTimer = null;

    function handleClick(event, url) {
        event.preventDefault(); // Prevent the default link action

        if (clickTimer) {
            clearTimeout(clickTimer); // Clear the single click timer
            clickTimer = null; // Reset the timer
            window.location = url; // Navigate to the URL on double click
        } else {
            // Set a timer for the single click action
            clickTimer = setTimeout(function() {
                clickTimer = null; // Reset the timer
                // Optionally, you can handle single click behavior here if needed
            }, 300); // Time duration to distinguish between single and double click
        }
    }
</script>
@endsection


