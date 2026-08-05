@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Email Configuration')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>/* Custom width for modal */
.modal-lg-custom {
  max-width: 1150px; /* Adjust this value as needed */
}
.status-badge {
    cursor: pointer;
}
</style>
<style>
/* Ensure SweetAlert modal appears on top */
.swal2-popup {
    z-index: 9999999 !important; /* High z-index to make it appear on top */
}
</style>

<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Total Device</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi  mdi-devices  mdi-36px"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Active Device</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$activeCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-wifi mdi-36px scaleX-n1"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">In Active Device</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$inactiveCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-wifi-off mdi-36px"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>


<!-- Divider -->
<hr class="my-4">

<!-- Add margin to create space between the filters and the export/search/add section -->
<div class="card" style="margin-top: -10px;">
  <div class="card-header d-flex justify-content-between align-items-center">
    <!-- Export button -->
    <div>
      <!-- <button class="btn btn-secondary dropdown-toggle">
        <i class="mdi mdi-download"></i> Export
      </button> -->
    </div>

    <!-- Search bar and Add New User -->
    <div class="d-flex align-items-center">
      <form method="GET" action="{{ route('emailconfiguration') }}" id="filterForm">
      <div class="me-3">
          <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
      </div>
      </form>
      
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#emailConfigurationModal">
        Create Email Configuration
      </button>
    
    </div>
  </div>



  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
       <thead>
    <tr>
        <th style="width: 4px"></th>
        <th style="width: 60px; text-align:center;">S.No</th>
        <th style="min-width:120px; text-align:center;">Status</th>
        <th style="min-width:180px; text-align:center;">Report Type</th>
        <th style="min-width:120px; text-align:center;">Frequency</th>
        <th style="min-width:120px; text-align:center;">Send Time</th>
        <th style="min-width:250px; text-align:center;">Email To</th>
        <th style="min-width:250px; text-align:center;">Email CC</th>
        <th style="min-width:150px; text-align:center;">Branch</th>
        <th style="min-width:150px; text-align:center;">Created By</th>
        <th style="min-width:180px; text-align:center;">Created At</th>
        <th style="min-width:150px; text-align:center;">Updated By</th>
        <th style="min-width:180px; text-align:center;">Updated At</th>
    </tr>
</thead>
      <tbody>
@foreach($emailConfigurations as $index => $email)
<tr class="clickable-row"
    data-id="{{ $email->id }}"
    data-reporttype="{{ $email->report_type }}"
    data-frequency="{{ $email->frequency }}"
    data-sendtime="{{ $email->send_time }}"
    data-emailto="{{ $email->email_to }}"
    data-emailcc="{{ $email->email_cc }}"
    data-branches="{{ $email->branch }}"
    data-status="{{ $email->status }}">

    <td>
        <div class="circle-btn">
            <i class="hover-link mdi mdi-eye view-details"
               style="cursor:pointer;"
               title="View"></i>
        </div>
    </td>

    <td style="text-align:center;">
        {{ ($emailConfigurations->currentPage() - 1) * $emailConfigurations->perPage() + $index + 1 }}
    </td>

    <td style="min-width:150px;">
        <span class="badge status-badge"
              style="background-color: {{ $email->statusInfo->color }};"
              onclick="openStatusModal('{{ $email->id }}','{{ $email->status }}')">
            {{ $email->statusInfo->name }}
        </span>
    </td>

    <td style="min-width:150px;">
        @if($email->report_type == 1)
            Attendance
        @elseif($email->report_type == 2)
            Payroll
        @endif
    </td>

    <td style="min-width:120px;">
        @if($email->frequency == 1)
            Daily
        @elseif($email->frequency == 2)
            Weekly
        @elseif($email->frequency == 3)
            Monthly
        @endif
    </td>

    <td style="min-width:120px;">
        {{ \Carbon\Carbon::parse($email->send_time)->format('h:i A') }}
    </td>

    <td style="min-width:250px;">
        {{ $email->email_to }}
    </td>

    <td style="min-width:250px;">
        {{ $email->email_cc }}
    </td>

    <td style="min-width:180px;">
        {{ $email->branch }}
    </td>

  

    <td style="min-width:150px;">
        {{ $email->createdByInfo->name ?? '' }}
    </td>

    <td style="min-width:170px;">
        {{ \Carbon\Carbon::parse($email->created_at)->format($settings->dateFormate) }}
    </td>

    <td style="min-width:150px;">
        {{ $email->updatedByInfo->name ?? '' }}
    </td>

    <td style="min-width:170px;">
        {{ $email->updated_at ? \Carbon\Carbon::parse($email->updated_at)->format($settings->dateFormate) : '' }}
    </td>

</tr>
@endforeach
</tbody>
    </table>
</div>


</div>

<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="statusModalLabel">Staus Updations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="status-form">
          @csrf
          <input type="hidden" class="form-label" name="email_id" id="status-id" value="0"> 
          <div class="mb-4">
              <label for="device-status" class="form-label">Status</label>
              <select id="device-status" name="status" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Status</option>
                @foreach($statusList as $status)
                  <option value="{{ $status->id }}">{{ $status->name }}</option>
                @endforeach
              </select>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="status-form">Update</button>
      </div>
    </div>
  </div>
</div>


<!-- Pagination -->
@php
    $currentPage = $emailConfigurations->currentPage();
    $lastPage = $emailConfigurations->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $emailConfigurations->firstItem() }}</strong> to <strong>{{ $emailConfigurations->lastItem() }}</strong> of <strong>{{ $emailConfigurations->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $emailConfigurations->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $emailConfigurations->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $emailConfigurations->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $emailConfigurations->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $emailConfigurations->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

</div>
<!-- Tenant Registration Modal -->
<div class="modal fade" id="emailConfigurationModal" tabindex="-1" aria-labelledby="emailConfigurationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="emailConfigurationModalLabel">
                    Email Configuration Creation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="emailConfigurationForm">
                    @csrf

                    <!-- Report Type -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="input-group input-group-merge">
                                <span class="input-group-text">
                                    <i class="mdi mdi-file-document-outline"></i>
                                </span>

                                <select class="form-select" id="report_type" name="report_type" required>
                                    <option value="">Select Report Type</option>
                                    <option value="1">Attendance Report</option>
                                    <option value="2">Payroll Report</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Frequency -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="input-group input-group-merge">
                                <span class="input-group-text">
                                    <i class="mdi mdi-calendar-clock"></i>
                                </span>

                                <select class="form-select" id="frequency" name="frequency" required>
                                    <option value="">Select Frequency</option>
                                    <option value="1">Daily</option>
                                    <option value="2">Weekly</option>
                                    <option value="3">Monthly</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Send Time -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="input-group input-group-merge">
                                <span class="input-group-text">
                                    <i class="mdi mdi-clock-outline"></i>
                                </span>

                                <input type="time"
                                       class="form-control"
                                       id="send_time"
                                       name="send_time"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- Email To -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="input-group input-group-merge">
                                <span class="input-group-text">
                                    <i class="mdi mdi-email-outline"></i>
                                </span>

                                <textarea class="form-control"
                                          id="email_to"
                                          name="email_to"
                                          rows="2"
                                          placeholder="Email To (comma separated)"
                                          required></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Email CC -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="input-group input-group-merge">
                                <span class="input-group-text">
                                    <i class="mdi mdi-email-multiple-outline"></i>
                                </span>

                                <textarea class="form-control"
                                          id="email_cc"
                                          name="email_cc"
                                          rows="2"
                                          placeholder="Email CC (optional)"></textarea>
                            </div>
                        </div>
                    </div>

                   <div class="input-group input-group-merge">
    <span class="input-group-text">
        <i class="mdi mdi-office-building"></i>
    </span>
    <input type="text"
           class="form-control"
           id="branch"
           name="branch"
           placeholder="All or Salem, Chennai, Coimbatore">
</div>

<small class="text-danger d-block mt-1">
    <strong>Note:</strong> To send reports for <strong>all branches</strong>, enter <strong>All</strong>. 
    To send reports for specific branches, enter the branch names separated by commas.
    <br>
    <strong>Example:</strong> Salem, Chennai, Coimbatore
</small>

                </form>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>

                <button type="submit"
                        class="btn btn-primary"
                        form="emailConfigurationForm">
                    Submit
                </button>
            </div>

        </div>
    </div>
</div>

<<div class="modal fade" id="emailConfigurationEditModal" tabindex="-1" aria-labelledby="emailConfigurationEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="emailConfigurationEditModalLabel">
                    <i class="mdi mdi-email-edit-outline"></i> Edit Email Configuration
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <form id="emailConfigurationEditForm">
                    @csrf

                    <input type="hidden" id="email_config_id" name="id">

                    <div class="row">

                        <!-- Report Type -->
                        <div class="col-md-6 mb-4">
                            <div class="form-floating form-floating-outline">
                                <select class="form-select" id="edit_report_type" name="report_type" required>
                                    <option value="1">Attendance Report</option>
                                    <option value="2">Payroll Report</option>
                                </select>
                                <label>
                                    <i class="mdi mdi-file-document-outline"></i>
                                    Report Type
                                </label>
                            </div>
                        </div>

                        <!-- Frequency -->
                        <div class="col-md-6 mb-4">
                            <div class="form-floating form-floating-outline">
                                <select class="form-select" id="edit_frequency" name="frequency" required>
                                    <option value="1">Daily</option>
                                    <option value="2">Weekly</option>
                                    <option value="3">Monthly</option>
                                </select>
                                <label>
                                    <i class="mdi mdi-calendar-clock"></i>
                                    Frequency
                                </label>
                            </div>
                        </div>

                        <!-- Send Time -->
                        <div class="col-md-6 mb-4">
                            <div class="form-floating form-floating-outline">
                                <input type="time"
                                       class="form-control"
                                       id="edit_send_time"
                                       name="send_time"
                                       required>
                                <label>
                                    <i class="mdi mdi-clock-outline"></i>
                                    Send Time
                                </label>
                            </div>
                        </div>

                        <!-- Attachment -->
                        <div class="col-md-6 mb-4">
                            <div class="form-floating form-floating-outline">
                                <input type="text"
                                       class="form-control"
                                       id="edit_branch"
                                       name="branch"
                                       placeholder="All or Salem, Chennai"
                                       required>

                                <label>
                                    <i class="mdi mdi-office-building"></i>
                                    Branch
                                </label>
                            
                            </div>
                             <small class="text-danger">
                                Note: Enter <strong>All</strong> to send reports for all branches,
                                or specify branch names separated by commas
                                (Example: Salem, Chennai, Coimbatore).
                            </small>
                        </div>

                        <!-- Branch -->
                      

                        <!-- Email To -->
                        <div class="col-md-12 mb-4">
                            <div class="form-floating form-floating-outline">
                                <textarea class="form-control"
                                          id="edit_email_to"
                                          name="email_to"
                                          style="height:90px"
                                          placeholder="Recipient Email"></textarea>

                                <label>
                                    <i class="mdi mdi-email-outline"></i>
                                    Email To
                                </label>
                            </div>

                            <small class="text-muted">
                                Separate multiple email addresses using commas (,)
                            </small>
                        </div>

                        <!-- Email CC -->
                        <div class="col-md-12 mb-4">
                            <div class="form-floating form-floating-outline">
                                <textarea class="form-control"
                                          id="edit_email_cc"
                                          name="email_cc"
                                          style="height:90px"
                                          placeholder="CC Email"></textarea>

                                <label>
                                    <i class="mdi mdi-email-multiple-outline"></i>
                                    Email CC
                                </label>
                            </div>

                            <small class="text-muted">
                                Separate multiple email addresses using commas (,)
                            </small>
                        </div>

                        <!-- Status -->
                       

                    </div>

                </form>

            </div>

            <div class="modal-footer">
                <button class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>

                <button type="submit"
                        form="emailConfigurationEditForm"
                        class="btn btn-primary">
                    <i class="mdi mdi-content-save"></i>
                    Update
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Alert container -->
@include('content.alert.alert')

@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('device_location').value = "";
        document.getElementById('device_branch').value = "";
        document.getElementById('FilterTransaction').value = "0";

        // Reset input fields (Date Range and Search)
        document.getElementById('filterDateRange').value = "";
        document.getElementById('searchInput').value = "";

        // Submit the form after resetting
        document.getElementById('filterForm').submit();
    }
</script>
<script>
    flatpickr("#filterDateRange", {
    mode: "range", // Enable date range selection
    dateFormat: "Y-m-d", // Format the selected dates
    onClose: function(selectedDates, dateStr, instance) {
        // Submit the form when the date range selection is complete
        document.getElementById('filterForm').submit();
    }
});

</script>
<script>
    let debounceTimer;

    // Debounce function to delay search submission
    function debounceSearch() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            document.getElementById('filterForm').submit(); 
        }, 1000); 
    }

    // Attach the debounce function to the search input
    document.getElementById('searchInput').addEventListener('input', debounceSearch);
</script>
<script>
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('user-list') }}"
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.view-details').forEach(item => {

        item.addEventListener('click', function () {

            let row = this.closest('tr');

            // Get data from table row
          let id          = row.getAttribute('data-id');
let reportType  = row.getAttribute('data-reporttype');
let frequency   = row.getAttribute('data-frequency');
let sendTime    = row.getAttribute('data-sendtime');
let emailTo     = row.getAttribute('data-emailto');
let emailCc     = row.getAttribute('data-emailcc');
let branches    = row.getAttribute('data-branches');
let status      = row.getAttribute('data-status');
            // Set values into modal
            document.getElementById('email_config_id').value = id;
            document.getElementById('edit_report_type').value = reportType;
            document.getElementById('edit_frequency').value = frequency;
            document.getElementById('edit_send_time').value = sendTime;           
            document.getElementById('edit_branch').value = branches;
            document.getElementById('edit_email_to').value = emailTo;
            document.getElementById('edit_email_cc').value = emailCc;
          

            // Show Modal
            let modal = new bootstrap.Modal(document.getElementById('emailConfigurationEditModal'));
            modal.show();

        });

    });

});
</script>
<script>
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#emailConfigurationForm').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#emailConfigurationForm').on('submit', function (e) {
        e.preventDefault();
        $('#emailConfigurationModal').modal('hide');

        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = $(this).serialize();
                showLoader();
                $.ajax({
                    url: "{{ route('email-create') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                          hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        } else {
                          hideLoader();
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            setTimeout(() => {
                                // location.reload();
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                      hideLoader();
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
  
<script>
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#device-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#device-form').on('submit', function (e) {
        e.preventDefault();
        $('#deviceModal').modal('hide');

        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = $(this).serialize();
                showLoader();
                $.ajax({
                    url: "{{ route('device-update') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                          hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        } else {
                          hideLoader();
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            setTimeout(() => {
                                // location.reload();
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                      hideLoader();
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
<script>
$(document).ready(function () {
    $('#status-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#statusModal').modal('hide');
        confirmAndSubmit('#status-form', "{{ route('email-status-update') }}"); 
    });
});
</script>  
<script>
  function openStatusModal(roleID, status) {


    // Clear previous values
    document.getElementById('status-id').value = roleID;

    $('#device-status').val(status).trigger('change');

    // Show the modal
    var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
    modal.show();
}
</script>

@endsection

