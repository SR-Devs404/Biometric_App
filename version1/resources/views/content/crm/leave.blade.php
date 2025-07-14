@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Leaves')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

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
<style>
#leaveCalendar .fc-daygrid-event {
  font-size: 18px;
  color: #000;
  background: transparent !important;
  border: none !important;
  cursor: pointer;
}
.modal-content {
  border-radius: 1rem;
}
.btn-outline-success:hover {
  background-color: #198754;
  color: white;
}
.fc-day-today {
  background-color: #fff !important;
  border: none !important;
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
              <h4 class="mb-1 me-2"></h4>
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
              <h4 class="mb-1 me-2"></h4>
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
              <h4 class="mb-1 me-2"></h4>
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

<div class="card" style="margin-top: -50px;">
    <div class="card-header border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Filters Heading -->
            <h6 class="card-title mb-0">Filters</h6>
                        <button type="button" class="btn btn-danger ms-2" onclick="resetFilters()">Reset Filters</button>

        </div>
        <form method="GET" action="{{ route('config-device') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">

                <div class="col-md-4 user_plan">
                <select id="device_id" name="device_id" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Device</option>
                    @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->device_id }}
                            </option>
                    @endforeach
                </select>
                </div>
                <div class="col-md-4 user_plan">
                <select id="group_id" name="group_id" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Group</option>
                    @foreach($groups as $group)
                            <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                                {{ $group->name  }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Client Filter -->
                <div class="col-md-4 user_status">
                <select id="FilterTransaction" name="shift_id" class="form-select text-capitalize" onchange="this.form.submit()">
                        <option value="0">Select Shift</option>
                        @foreach($shifts as $shift)
                            <option value="{{ $shift->id }}" {{ request('shift_id') == $shift->id ? 'selected' : '' }}>
                                {{ $shift->shift }}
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
<input type="text" id="filterDateRange" name="filter_date_range" 
       value="{{ request('filter_date_range') ?? Carbon::now()->startOfMonth()->format('Y-m-d') . ' to ' . \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}" 
       class="form-control" placeholder="Select Date Range">            </div>
            <!-- Search Field -->
            <div class="ms-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
            </div>

      <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             Add Device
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
                <th style="min-width: 100px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 100px; max-width: 100%; text-align: center;">Device</th>
                <th style="min-width: 100px; max-width: 100%; text-align: center;">Group</th>
                <th style="min-width: 100px; max-width: 100%; text-align: center;">Shift</th>
                <th style="min-width: 100px; max-width: 100%; text-align: center;">Leaves</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaveList as $index => $leave)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $leave->id }}" 
            data-device="{{ $leave->deviceInfo->device_id }}" 
            data-group="{{ $leave->groupInfo->name}}" 
            data-shift="{{ $leave->shiftInfo->shift}}"
          >
            
          <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                <i class="hover-link mdi mdi-calendar view-details" 
                style="cursor:pointer;" 
                title="Calendar" 
                onclick="openCalendarModal({{ $leave->id }})">
                </i>
                  
                  <!-- Delete icon -->
                  <!-- <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $device->id }}" data-type="user"></i> -->
              </div>
 
                <td style="text-align: center;">
                    {{ ($leaveList->currentPage() - 1) * $leaveList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 100px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $leave->statusInfo->color }};" 
                          onclick="openStatusModal('{{ $leave->id }}','{{$leave->status}}')">
                          {{ $leave->statusInfo->name }}
                      </span>
                  </td>
                <td style="min-width: 100px; max-width: 100%;">{{ $leave->deviceInfo->device_id }}</td>  
                <td style="min-width: 100px; max-width: 100%;">
                        {{ $leave->groupInfo->name }}
                </td>
                <td style="min-width: 100px; max-width: 100%;">{{ $leave->shiftInfo->shift }}</td>
                <td style="min-width: 100px; max-width: 100%;"></td>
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
    $currentPage = $leaveList->currentPage();
    $lastPage = $leaveList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $leaveList->firstItem() }}</strong> to <strong>{{ $leaveList->lastItem() }}</strong> of <strong>{{ $leaveList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $leaveList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $leaveList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $leaveList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $leaveList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $leaveList->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

</div>
<!-- Tenant Registration Modal -->
<div class="modal fade" id="calendarModal" tabindex="-1">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header bg-dark text-white rounded-top-4">
        <h5 class="modal-title" style="color: #fff;">Leave Calendar</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="resetCalendarModal()"></button>
      </div>
      <div class="modal-body">
        <div id="leaveCalendar"></div>
        <div id="noteSection" class="mt-3" style="display: none;">
          <input type="hidden" id="leave_id" value="">
          <label for="leaveNote" class="form-label">Leave Note:</label>
          <input type="text" id="leaveNote" class="form-control" placeholder="Enter note for selected date">
        </div>
      </div>
      <div class="modal-footer p-3">
  <div class="d-flex gap-2 w-100">
    <button class="btn btn-danger w-50" onclick="removeLeaves()">REMOVE LEAVE</button>
    <button class="btn btn-success w-50" onclick="submitLeave()">UPDATE LEAVE</button>
  </div>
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
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const tooltips = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltips.map(el => new bootstrap.Tooltip(el));
});
</script>
<script>
let selectedDates = [];           // Dates to add as leave
let deselectedLeaveDates = [];    // Dates to remove from leave
let leaveDatesFromDB = [];        // Already saved leave dates
let calendar = null;

function openCalendarModal(leaveId) {
    document.getElementById('leave_id').value = leaveId;

    const modal = new bootstrap.Modal(document.getElementById('calendarModal'));
    modal.show();

    document.getElementById('calendarModal').addEventListener('shown.bs.modal', function () {
        if (!calendar) {
            const calendarEl = document.getElementById('leaveCalendar');

            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 400,
                fixedWeekCount: false,
                showNonCurrentDates: false,
                headerToolbar: {
                    left: 'prev,next',
                    center: 'title',
                    right: ''
                },
                events: async function (fetchInfo, successCallback, failureCallback) {
                    try {
                        const leaveId = document.getElementById('leave_id').value;
                        const response = await fetch(`/leave-events/${leaveId}`);
                        const data = await response.json();

                        leaveDatesFromDB = data.map(event => event.start);

                        const today = new Date().toISOString().split("T")[0];
                        const hasToday = leaveDatesFromDB.includes(today);

                        if (!hasToday) {
                            data.push({
                                title: "Today",
                                start: today,
                                color: "#007bff",
                                note: null
                            });
                        }

                        successCallback(data);
                    } catch (err) {
                        console.error(err);
                        failureCallback(err);
                    }
                },
                eventDidMount: function (info) {
                    const note = info.event.extendedProps.note;
                    if (note) {
                        const icon = document.createElement("i");
                        icon.className = "mdi mdi-information-outline text-muted";
                        icon.style.position = "absolute";
                        icon.style.bottom = "2px";
                        icon.style.right = "2px";
                        icon.style.fontSize = "1rem";
                        icon.setAttribute("title", note);
                        new bootstrap.Tooltip(icon);
                        info.el.style.position = "relative";
                        info.el.appendChild(icon);
                    }
                },
                dayCellDidMount: function (info) {
                    const cellDateStr = info.date.toISOString().split("T")[0];
                    const isLeaveDay = leaveDatesFromDB.includes(cellDateStr);

                    info.el.style.position = "relative";

                    if (isLeaveDay) {
                        const removeCheckbox = document.createElement("input");
                        removeCheckbox.type = "checkbox";
                        removeCheckbox.checked = true;
                        removeCheckbox.title = "Uncheck to remove leave";
                        removeCheckbox.style.position = "absolute";
                        removeCheckbox.style.bottom = "4px";
                        removeCheckbox.style.left = "4px";
                        removeCheckbox.onclick = function (e) {
                            e.stopPropagation();
                            if (!this.checked) {
                                if (!deselectedLeaveDates.includes(cellDateStr)) {
                                    deselectedLeaveDates.push(cellDateStr);
                                }
                            } else {
                                deselectedLeaveDates = deselectedLeaveDates.filter(d => d !== cellDateStr);
                            }
                        };
                        info.el.appendChild(removeCheckbox);

                    } else {
                        const addCheckbox = document.createElement("input");
                        addCheckbox.type = "checkbox";
                        addCheckbox.title = "Select to add leave";
                        addCheckbox.style.position = "absolute";
                        addCheckbox.style.top = "4px";
                        addCheckbox.style.left = "4px";
                        addCheckbox.onclick = function (e) {
                            e.stopPropagation();
                            if (this.checked) {
                                if (!selectedDates.includes(cellDateStr)) {
                                    selectedDates.push(cellDateStr);
                                }
                            } else {
                                selectedDates = selectedDates.filter(d => d !== cellDateStr);
                            }
                            document.getElementById('noteSection').style.display = selectedDates.length > 0 ? "block" : "none";
                        };
                        info.el.appendChild(addCheckbox);
                    }
                },
                datesSet: function () {
                    document.getElementById('noteSection').style.display = 'none';
                    selectedDates = [];
                    deselectedLeaveDates = [];
                }
            });

            calendar.render();
        } else {
            calendar.refetchEvents();
        }
    }, { once: true });
}

function submitLeave() {
    if (selectedDates.length === 0) {
        showAlert('Select at least one date.', 'alert-danger', 'mdi mdi-alert-circle-outline');
        return;
    }

    const note = document.getElementById('leaveNote').value.trim();
    if (!note) {
        showAlert('Enter a note.', 'alert-danger', 'mdi mdi-alert-circle-outline');
        return;
    }

    const leaveId = document.getElementById('leave_id').value;

    const entries = selectedDates.map(dateStr => {
        const [year, month, day] = dateStr.split('-');
        return {
            day: parseInt(day),
            month: parseInt(month),
            year: parseInt(year),
            note: note
        };
    });

    fetch("/leave-bulk-update", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ leave_id: leaveId, entries: entries })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'alert-success', 'mdi mdi-check-circle-outline');
            setTimeout(() => location.reload(), 3000);
        } else {
            showAlert(data.message || 'Something went wrong', 'alert-danger', 'mdi mdi-alert-circle-outline');
        }
    })
    .catch(err => {
        console.error(err);
        showAlert('Failed to update leave.', 'alert-danger', 'mdi mdi-alert-circle-outline');
    });
}

function removeLeaves() {
    if (deselectedLeaveDates.length === 0) {
        showAlert('No leave date was unselected.', 'alert-warning', 'mdi mdi-alert-circle-outline');
        return;
    }

    const leaveId = document.getElementById('leave_id').value;

    fetch("/leave-delete", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ leave_id: leaveId, dates: deselectedLeaveDates })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'alert-success', 'mdi mdi-check-circle-outline');
            setTimeout(() => location.reload(), 3000);
        } else {
            showAlert(data.message || 'Something went wrong', 'alert-danger', 'mdi mdi-alert-circle-outline');
        }
    })
    .catch(err => {
        console.error(err);
        showAlert('Failed to remove leave.', 'alert-danger', 'mdi mdi-alert-circle-outline');
    });
}
</script>

<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('device_id').value = "0";
        document.getElementById('group_id').value = "0";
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
    defaultDate: [
        "{{ Carbon::now()->startOfMonth()->format('Y-m-d') }}",
        "{{ Carbon::now()->endOfMonth()->format('Y-m-d') }}"
    ],
    onClose: function(selectedDates, dateStr, instance) {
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

            // Get data from row attributes
            let deviceIP = row.getAttribute('data-deviceIP');
            let location = row.getAttribute('data-location');
            let branch = row.getAttribute('data-branch');
        
          
            let id = row.getAttribute('data-id');

            
            document.getElementById('edit_device_ip').value = deviceIP;
            document.getElementById('edit_location').value = location;
            document.getElementById('edit_branch').value = branch;
            document.getElementById('id').value = id;

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('deviceModal'), {});
            modal.show();
        });
    });


});

</script>

<script>
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#tenant-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();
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
                    url: "{{ route('device-create') }}",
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

