@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Over Time')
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
            <p class="text-heading mb-1">Total Request</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-calendar-multiselect mdi-36px"></div>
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
            <p class="text-heading mb-1">Approved</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$approvedCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-check-circle-outline mdi-36px"></div>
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
            <p class="text-heading mb-1">Waiting Approval</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$waitngApprovalCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <div class="mdi mdi-clock-outline mdi-36px"></div>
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
            <p class="text-heading mb-1">Declined</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$declined}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-close-circle-outline mdi-36px"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Divider -->
<hr class="my-4">

<div class="card" style="margin-top: -50px;">
    <div class="card-header border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Filters Heading -->
            <h6 class="card-title mb-0">Filters</h6>
                        <button type="button" class="btn btn-danger ms-2" onclick="resetFilters()">Reset Filters</button>

        </div>
        <form method="GET" action="{{ route('request-leave') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">

                
                <div class="col-md-6 user_plan">
                <select id="ot_type_f" name="ot_type_f" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select OT Type</option>
                    @foreach($otTypes as $otType)
                            <option value="{{ $otType->id }}" {{ request('ot_type_f') == $otType->id ? 'selected' : '' }}>
                                {{ $otType->name }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Client Filter -->
                <div class="col-md-6 user_status">
                <select id="FilterTransaction" name="status_id" class="form-select text-capitalize" onchange="this.form.submit()">
                        <option value="0">Select Status</option>
                        @foreach($statusList as $status)
                            <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
            </div>
    </div>
</div>

<!-- Add margin to create space between the filters and the export/search/add section -->
<div class="card" style="margin-top: -10px;">
  <div class="card-header d-flex justify-content-between align-items-center">
    <!-- Export button -->
    <div>
          <a href="{{ route('config-device', [
                    'user_role' => request('user_role'),
                    'status_id' => request('status_id'),
                    'filter_date_range' => request('filter_date_range'),
                    'search' => request('search')
                ]) }}" class="btn btn-secondary">
                    <i class="mdi mdi-file-excel-outline"></i> Export
            </a>
         </div>


    <!-- Search bar and Add New User -->
    <div class="d-flex align-items-center">
            <!-- Single Date Field for Date Range -->
            <div class="ms-2">
                <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
            </div>
            <!-- Search Field -->
            <div class="ms-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
            </div>

      <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             OT Request
      </button>
    </div>
    </form>
  </div>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">OT Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">OT From - To</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">OT Type</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Total Hours</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($otRquestList as $index => $otRquest)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $otRquest->id }}" 
            data-ot_type="{{ $otRquest->ot_type }}" 
            data-ot_date="{{ $otRquest->ot_date}}" 
            data-otFrom="{{ $otRquest->over_time_from}}"
            data-otTo="{{ $otRquest->over_time_to }}"
            data-totalHours="{{ $otRquest->total_hours }}"
            data-ed="{{ $otRquest->ed }}"
            data-user_id="{{ $otRquest->user_id }}"
            data-userName="{{ $otRquest->userInfo->name ?? '' }}"
            data-status="{{ $otRquest->status }}"
          >
            
          <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="hover-link mdi mdi-eye view-details " style="cursor:pointer;" title="View"></i>

                  
                  <!-- Delete icon -->
                  <!-- <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $leaveRquest->id }}" data-type="user"></i> -->
              </div>
 
                <td style="text-align: center;">
                    {{ ($otRquestList->currentPage() - 1) * $otRquestList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $otRquest->statusInfo->color }};">
                          {{ $otRquest->statusInfo->name }}
                      </span>
                  </td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($otRquest->ot_date)->format("d-m-Y") }}</td>  
                <td style="min-width: 150px; max-width: 100%;">
                    @if ($otRequest->ot_type == 13)
                        {{ Carbon::parse($otRequest->over_time_from)->format("h:i A") }} - {{ Carbon::parse($otRequest->over_time_to)->format("h:i A") }}
                    @else
                        -
                    @endif
                </td>

                <td style="min-width: 150px; max-width: 100%;">{{ $otRquest->otTypeInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">
                  @if ($otRequest->ot_type == 13)
                        {{ $otRquest->total_hours }}
                  @else
                        -
                  @endif

                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $otRquest->createdByInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($otRquest->created_at)->format($settings->dateFormate) }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $otRquest->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $otRquest->updated_at ? Carbon::parse($otRquest->updated_at)->format($settings->dateFormate) : '' }}</td>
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
          <input type="hidden" class="form-label" name="device_id" id="status-id" value="0"> 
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
    $currentPage = $otRquestList->currentPage();
    $lastPage = $otRquestList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $otRquestList->firstItem() }}</strong> to <strong>{{ $otRquestList->lastItem() }}</strong> of <strong>{{ $otRquestList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $otRquestList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $otRquestList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $otRquestList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $otRquestList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $otRquestList->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

</div>
<!-- Tenant Registration Modal -->
<div class="modal fade" id="tenantRegistrationModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">OT Request</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf

          <!-- Available Leaves -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="ota" name="ota" value="{{ $overTime }}" readonly />
                <label for="ota"><i class="mdi mdi-timer-outline"></i> Available OT Hours</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="eda" name="eda" value="{{ $extraDay }}" readonly />
                <label for="eda"><i class="mdi mdi-calendar-multiple-check"></i> Available Extra Days</label>
              </div>
            </div>
          </div>

          <!-- OT Type -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <select id="leave_type" name="leave_type" class="form-select text-capitalize" required>
                  <option value="">Select Leave Type</option>
                  @foreach($otTypes as $otType)
                    <option value="{{ $otType->id }}">{{ $otType->name }}</option>
                  @endforeach
                </select>
                <label for="leave_type"><i class="mdi mdi-briefcase-clock-outline"></i> OT Type</label>
              </div>
            </div>
          </div>

          <!-- OT Date -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control" id="ot_date" name="ot_date" placeholder="OT Date" required/>
                <label for="ot_date"><i class="mdi mdi-calendar-range-outline"></i> OT Date</label>
              </div>
            </div>
          </div>

          <!-- OT From & To (converted to time) -->
          <div class="row mb-4" id="ot-time-row">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="time" class="form-control" id="over_time_from" name="over_time_from" required />
                <label for="over_time_from"><i class="mdi mdi-clock-start"></i> OT From</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="time" class="form-control" id="over_time_to" name="over_time_to" required />
                <label for="over_time_to"><i class="mdi mdi-clock-end"></i> OT To</label>
              </div>
            </div>
          </div>
        </form>

        <!-- Warning Area -->
        <div id="leave-warning" class="alert alert-warning d-none mt-2" role="alert">
          <!-- Warning will be inserted here -->
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="tenant-form">Submit</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="leaveRequestModal" tabindex="-1" aria-labelledby="leaveRequestModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="leaveRequestModalLabel">Leave Request</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="request-form">
          @csrf
              <input type="hidden" class="form-control" id="id" name="id" value="0" required />
          <!-- Available Leaves -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="edit_ml" name="ml" value="{{ $overTime }}" readonly />
                <label for="ml"><i class="mdi mdi-hospital-box-outline"></i> Available Medical Leave</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="edit_cl" name="cl" value="{{ $extraDay }}" readonly />
                <label for="cl"><i class="mdi mdi-beach"></i> Available Casual Leave</label>
              </div>
            </div>
          </div>

          <!-- Leave From & To -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control" id="edit_leave_from" name="leave_from" required />
                <label for="leave_from"><i class="mdi mdi-calendar-start-outline"></i> Leave From</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control" id="edit_leave_to" name="leave_to" required />
                <label for="leave_to"><i class="mdi mdi-calendar-end-outline"></i> Leave To</label>
              </div>
            </div>
          </div>

          <!-- Reason -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="edit_reason" name="reason" placeholder="Reason" />
                <label for="reason"><i class="mdi mdi-comment-question-outline"></i> Reason</label>
              </div>
            </div>
          </div>

          <!-- Leave Type -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <select id="edit_leave_type" name="leave_type" class="form-select text-capitalize">
                  <option value="">Select Leave Type</option>
                  @foreach($otTypes as $otType)
                    <option value="{{ $otType->id }}">{{ $otType->name }}</option>
                  @endforeach
                </select>
                <label for="leave_type"><i class="mdi mdi-timer-sand"></i> Leave Type</label>
              </div>
            </div>
          </div>

          <!-- Location / Note -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control" id="edit_note" name="note" style="height: 100px;" placeholder="Note" required></textarea>
                <label for="note"><i class="mdi mdi-pen"></i> Note</label>
              </div>
            </div>
          </div>

        </form>
            <div id="edit_leave-warning" class="alert alert-warning d-none mt-2" role="alert">
            <!-- Warning will be inserted here -->
          </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="request-form">Update</button>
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
  $(document).ready(function () {
    $('#leave_type').on('change', function () {
      var selectedType = $(this).val();

      if (selectedType == 12) {
        $('#ot-time-row').hide();
        $('#over_time_from, #over_time_to').prop('required', false);
      } else {
        $('#ot-time-row').show();
        $('#over_time_from, #over_time_to').prop('required', true);
      }
    });
  });
</script>

<script>
  $(document).ready(function () {
    function calculateDays(from, to) {
      const start = new Date(from);
      const end = new Date(to);
      const diffTime = end - start;
      const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1;
      return diffDays > 0 ? diffDays : 0;
    }

    function showWarning(msg) {
      $('#edit_leave-warning').removeClass('d-none').html(msg);
    }

    function hideWarning() {
      $('#edit_leave-warning').addClass('d-none').html('');
    }

    function validateLeaveDays() {
      const leaveType = $('#edit_leave_type').val();
      const leaveFrom = $('#edit_leave_from').val();
      const leaveTo = $('#edit_leave_to').val();

      if (!leaveFrom || !leaveTo || !leaveType) {
        hideWarning();
        return;
      }

      const totalDays = calculateDays(leaveFrom, leaveTo);

      if (leaveType == 6) {
        const ml = parseInt($('#edit_ml').val());
        if (totalDays > ml) {
          showWarning(`You have selected ${totalDays} day(s), which exceeds your available Medical Leave (${ml} day(s)). Please select a shorter date range or contact your supervisor to increase your Medical Leave.`);
        } else {
          hideWarning();
        }
      } else if (leaveType == 7) {
        const cl = parseInt($('#edit_cl').val());
        if (totalDays > cl) {
          showWarning(`You have selected ${totalDays} day(s), which exceeds your available Casual Leave (${cl} day(s)). Please select a shorter date range or contact your supervisor to increase your Casual Leave.`);
        } else {
          hideWarning();
        }
      } else {
        hideWarning();
      }
    }

    // Run validation when leave type or dates change
    $('#edit_leave_type, #edit_leave_from, #edit_leave_to').on('change', validateLeaveDays);
  });
</script>

<script>
  $(document).ready(function () {
    function calculateDays(from, to) {
      const start = new Date(from);
      const end = new Date(to);
      const diffTime = end - start;
      const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1;
      return diffDays > 0 ? diffDays : 0;
    }

    function showWarning(msg) {
      $('#leave-warning').removeClass('d-none').html(msg);
    }

    function hideWarning() {
      $('#leave-warning').addClass('d-none').html('');
    }

    function validateLeaveDays() {
      const leaveType = $('#leave_type').val();
      const leaveFrom = $('#leave_from').val();
      const leaveTo = $('#leave_to').val();

      if (!leaveFrom || !leaveTo || !leaveType) {
        hideWarning();
        return;
      }

      const totalDays = calculateDays(leaveFrom, leaveTo);

      if (leaveType == 6) {
        const ml = parseInt($('#ml').val());
        if (totalDays > ml) {
          showWarning(`You have selected ${totalDays} day(s), which exceeds your available Medical Leave (${ml} day(s)). Please select a shorter date range or contact your supervisor to increase your Medical Leave.`);
        } else {
          hideWarning();
        }
      } else if (leaveType == 7) {
        const cl = parseInt($('#cl').val());
        if (totalDays > cl) {
          showWarning(`You have selected ${totalDays} day(s), which exceeds your available Casual Leave (${cl} day(s)). Please select a shorter date range or contact your supervisor to increase your Casual Leave.`);
        } else {
          hideWarning();
        }
      } else {
        hideWarning();
      }
    }

    // Run validation when leave type or dates change
    $('#leave_type, #leave_from, #leave_to').on('change', validateLeaveDays);
  });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            let leaveType = row.getAttribute('data-leaveType');
            let reason = row.getAttribute('data-reason');
            let leaveFrom = row.getAttribute('data-leaveFrom');
            let leaveTo = row.getAttribute('data-leaveTo');
            let note = row.getAttribute('data-note');
            let status = parseInt(row.getAttribute('data-status'));
            let id = row.getAttribute('data-id');

            document.getElementById('edit_leave_from').value = leaveFrom;
            document.getElementById('edit_leave_to').value = leaveTo;
            document.getElementById('edit_reason').value = reason;
            document.getElementById('edit_note').value = note;
            document.getElementById('edit_leave_type').value = leaveType;
            document.getElementById('id').value = id;

            // Disable or enable Update button based on status
            const updateBtn = document.querySelector('#leaveRequestModal .modal-footer button[type="submit"]');
            if (status === 9 || status === 11) {
                updateBtn.disabled = true;
            } else {
                updateBtn.disabled = false;
            }

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('leaveRequestModal'), {});
            modal.show();
        });
    });
});

</script>

<script>
  let isLeaveValid = true;

function calculateDays(from, to) {
  const start = new Date(from);
  const end = new Date(to);
  const diffTime = end - start;
  const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1;
  return diffDays > 0 ? diffDays : 0;
}

function validateLeaveDays() {
  const leaveType = $('#leave_type').val();
  const leaveFrom = $('#leave_from').val();
  const leaveTo = $('#leave_to').val();

  if (!leaveFrom || !leaveTo || !leaveType) {
    isLeaveValid = true;
    return;
  }

  const totalDays = calculateDays(leaveFrom, leaveTo);

  if (leaveType == 6) {
    const ml = parseInt($('#ml').val()) || 0;
    if (totalDays > ml) {
      isLeaveValid = false;
      showAlert1(`Selected ${totalDays} day(s), exceeds Medical Leave (${ml}). Please adjust or contact HR.`, 'alert-danger', 'mdi mdi-alert-circle-outline');
      function showAlert1(message, alertType, iconClass) {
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
    } else {
      isLeaveValid = true;
    }
  } else if (leaveType == 7) {
    const cl = parseInt($('#cl').val()) || 0;
    if (totalDays > cl) {
      isLeaveValid = false;
      showAlert2(`Selected ${totalDays} day(s), exceeds Casual Leave (${cl}). Please adjust or contact HR.`, 'alert-danger', 'mdi mdi-alert-circle-outline');
      function showAlert2(message, alertType, iconClass) {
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
    } else {
      isLeaveValid = true;
    }
  } else {
    isLeaveValid = true;
  }
  
}

$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#tenant-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();
         validateLeaveDays(); // Run validation
  if (!isLeaveValid) {
    return; // Stop if invalid
  }
        $('#tenantRegistrationModal').modal('hide');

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
                    url: "{{ route('request-leave-create-employee') }}",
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
  
  let isLeaveValid1 = true;

function calculateDays(from, to) {
  const start = new Date(from);
  const end = new Date(to);
  const diffTime = end - start;
  const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1;
  return diffDays > 0 ? diffDays : 0;
}

function validateLeaveDays() {
  const leaveType = $('#edit_leave_type').val();
  const leaveFrom = $('#edit_leave_from').val();
  const leaveTo = $('#edit_leave_to').val();

  if (!leaveFrom || !leaveTo || !leaveType) {
    isLeaveValid = true;
    return;
  }

  const totalDays = calculateDays(leaveFrom, leaveTo);

  if (leaveType == 6) {
    const ml = parseInt($('#edit_ml').val()) || 0;
    if (totalDays > ml) {
      isLeaveValid = false;
      showAlert1(`Selected ${totalDays} day(s), exceeds Medical Leave (${ml}). Please adjust or contact HR.`, 'alert-danger', 'mdi mdi-alert-circle-outline');
      function showAlert1(message, alertType, iconClass) {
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
    } else {
      isLeaveValid1 = true;
    }
  } else if (leaveType == 7) {
    const cl = parseInt($('#edit_cl').val()) || 0;
    if (totalDays > cl) {
      isLeaveValid1 = false;
      showAlert2(`Selected ${totalDays} day(s), exceeds Casual Leave (${cl}). Please adjust or contact HR.`, 'alert-danger', 'mdi mdi-alert-circle-outline');
      function showAlert2(message, alertType, iconClass) {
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
    } else {
      isLeaveValid1 = true;
    }
  } else {
    isLeaveValid1 = true;
  }
  
}

$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#request-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#request-form').on('submit', function (e) {
        e.preventDefault();
         validateLeaveDays(); // Run validation
  if (!isLeaveValid1) {
    return; // Stop if invalid
  }
        $('#leaveRequestModal').modal('hide');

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
                    url: "{{ route('request-leave-update-employee') }}",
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
  function openStatusModal(roleID, status) {


    // Clear previous values
    document.getElementById('status-id').value = roleID;

    $('#device-status').val(status).trigger('change');

    // Show the modal
    var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
    modal.show();
}
</script>
<script>
$(document).ready(function () {
    $('#status-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#statusModal').modal('hide');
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

                $.ajax({
                    url: "{{ route('device-status-update') }}",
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
                                // location.reload();
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                        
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

