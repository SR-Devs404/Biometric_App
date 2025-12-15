@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Shift')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>/* Custom width for modal */
.modal-lg-custom {
  max-width: 1100px; /* Adjust this value as needed */
}
.status-badge {
    cursor: pointer;
}

</style>

<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Total Shift</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{ $totalCount }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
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
            <p class="text-heading mb-1">Active Shift</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{ $activeCount }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-clock-check-outline mdi-36px"></div>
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
            <p class="text-heading mb-1">Inactive Shift</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{ $inActiveCount }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-clock-remove-outline mdi-36px"></div>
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
      <form method="GET" action="{{ route('config-shift') }}" id="filterForm">
      <div class="me-3">
          <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
      </div>
      </form>
      
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
        Create New Shift
      </button>
    
    </div>
  </div>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Shift</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Work-Hr</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Break-Hr</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Work From-To</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($shiftList as $index => $shift)
            <!-- Main row -->
            <tr class="clickable-row" 
            data-id="{{ $shift->id }}"
            data-shift="{{ $shift->shift }}"
            data-workHours="{{ $shift->work_hours }}"
            data-breakHours="{{ $shift->break_hours }}"
            data-workFrom="{{ $shift->work_from }}"
            data-minTime="{{ $shift->min_time }}"
            data-grace_before_start="{{ $shift->grace_before_start }}"
            data-grace_after_start="{{ $shift->grace_after_start }}"
            data-grace_before_end="{{ $shift->grace_before_end }}"
            data-grace_after_end="{{ $shift->grace_after_end }}"
            data-workTo="{{ $shift->work_to }}"
            >
                <td>
                    <div class="circle-btn">
                    <i class="hover-link mdi mdi-eye  view-details" style="cursor:pointer;" title="View"></i>
                    </div>
                </td> 
                <td style="text-align: center;">{{ ($shiftList->currentPage() - 1) * $shiftList->perPage() + $index + 1 }}</td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $shift->statusInfo->color }};" 
                          onclick="openStatusModal('{{ $shift->id }}','{{$shift->status}}')">
                          {{ $shift->statusInfo->name }}
                      </span>
                  </td>

                <td style=" min-width: 150px; max-width: 100%;">{{ $shift->shift }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ Carbon::createFromFormat('H:i:s', $shift->work_hours)->format('H:i') }} hours</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ Carbon::createFromFormat('H:i:s', $shift->break_hours)->format('H:i') }} hours</td></td>
                <td style="min-width: 150px; max-width: 100%;">
                    {{ Carbon::createFromFormat('H:i:s', $shift->work_from)->format('g:i A') }} - 
                    {{ Carbon::createFromFormat('H:i:s', $shift->work_to)->format('g:i A') }}
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $shift->createdByInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($shift->created_at)->format($settings->dateFormate) }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $shift->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $shift->updated_at ? Carbon::parse($shift->updated_at)->format($settings->dateFormate) : '' }}</td>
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
          <input type="hidden" class="form-label" name="shift_id" id="status-id" value="0"> 
          <div class="mb-4">
              <label for="shift-status" class="form-label">Status</label>
              <select id="shift-status" name="status" class="form-select text-capitalize w-100">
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
    $currentPage = $shiftList->currentPage();
    $lastPage = $shiftList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $shiftList->firstItem() }}</strong> to <strong>{{ $shiftList->lastItem() }}</strong> of <strong>{{ $shiftList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $shiftList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $shiftList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $shiftList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $shiftList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $shiftList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Shift Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
  @csrf

  <div class="input-group input-group-merge mb-4">
    <span id="input-group-text" class="input-group-text">
      <i class="mdi mdi-clock-outline"></i>
    </span>
    <input type="text" class="form-control" id="shift" name="shift" placeholder="Shift Name" aria-label="Shift" required />
  </div>

  <div class="row">
  <div class="col-md-6 mb-3">
    <label for="work_hours" class="form-label">Work Hours/Per Day</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-timer-outline"></i></span>
      <input type="text" class="form-control" id="work_hours" name="work_hours" placeholder="HH:MM" required>
    </div>
  </div>

  <div class="col-md-6 mb-3">
    <label for="break_hours" class="form-label">Break Hours/Per Day</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-coffee-outline"></i></span>
      <input type="text" class="form-control" id="break_hours" name="break_hours" placeholder="HH:MM" required>
    </div>
  </div>

  <div class="col-md-6 mb-3">
    <label for="min_hours" class="form-label">Min Hours/Per Day</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-timer-outline"></i></span>
      <input type="text" class="form-control" id="min_hours" name="min_hours" placeholder="HH:MM" required>
    </div>
  </div>
</div>

  <div class="row">
    <div class="col-md-6 mb-4">
      <label for="work_from" class="form-label">Work From</label>
      <div class="input-group input-group-merge">
        <span class="input-group-text"><i class="mdi mdi-clock-start"></i></span>
        <input type="time" class="form-control" id="work_from" name="work_from" required>
      </div>
    </div>

    <div class="col-md-6 mb-4">
      <label for="work_to" class="form-label">Work To</label>
      <div class="input-group input-group-merge">
        <span class="input-group-text"><i class="mdi mdi-clock-end"></i></span>
        <input type="time" class="form-control" id="work_to" name="work_to" required>
      </div>
    </div>
  </div>

  <div class="row">
  <!-- Grace Before Start -->
  <div class="col-md-3 mb-4">
    <label for="grace_before_start" class="form-label">Before Start</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
      <input type="number" min="0" class="form-control" id="grace_before_start" name="grace_before_start" placeholder="Minutes" required>
    </div>
  </div>

  <!-- Grace After Start -->
  <div class="col-md-3 mb-4">
    <label for="grace_after_start" class="form-label">After Start</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
      <input type="number" min="0" class="form-control" id="grace_after_start" name="grace_after_start" placeholder="Minutes" required>
    </div>
  </div>

  <!-- Grace Before End -->
  <div class="col-md-3 mb-4">
    <label for="grace_before_end" class="form-label">Before End</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
      <input type="number" min="0" class="form-control" id="grace_before_end" name="grace_before_end" placeholder="Minutes" required>
    </div>
  </div>

  <!-- Grace After End -->
  <div class="col-md-3 mb-4">
    <label for="grace_after_end" class="form-label">After End</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
      <input type="number" min="0" class="form-control" id="grace_after_end" name="grace_after_end" placeholder="Minutes" required>
    </div>
  </div>
</div>

<small class="text-danger d-block mb-3">
  Note: Set grace time (in minutes) for punches occurring before/after shift start and end times.
</small>


</form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="tenant-form">Submit</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="shiftModal" tabindex="-1" aria-labelledby="shiftModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="shiftModalLabel">Shift Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="shift-form">
  @csrf
          <input type="hidden" class="form-label" id="id" name="id" value="0" />
  <div class="input-group input-group-merge mb-4">
    <span id="input-group-text" class="input-group-text">
      <i class="mdi mdi-clock-outline"></i>
    </span>
    <input type="text" class="form-control" id="edit_shift" name="shift" placeholder="Shift Name" aria-label="Shift" required />
  </div>

  <div class="row">
  <div class="col-md-6 mb-3">
    <label for="work_hours" class="form-label">Work Hours/Per Day</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-timer-outline"></i></span>
      <input type="text" class="form-control" id="edit_work_hours" name="work_hours" placeholder="HH:MM" required>
    </div>
  </div>

  <div class="col-md-6 mb-3">
    <label for="break_hours" class="form-label">Break Hours/Per Day</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-coffee-outline"></i></span>
      <input type="text" class="form-control" id="edit_break_hours" name="break_hours" placeholder="HH:MM" required>
    </div>
  </div>

  <div class="col-md-6 mb-3">
    <label for="edit_min_hours" class="form-label">Min Hours/Per Day</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-timer-outline"></i></span>
      <input type="text" class="form-control" id="edit_min_hours" name="min_hours" placeholder="HH:MM" required>
    </div>
  </div>
</div>

  <div class="row">
    <div class="col-md-6 mb-4">
      <label for="work_from" class="form-label">Work From</label>
      <div class="input-group input-group-merge">
        <span class="input-group-text"><i class="mdi mdi-clock-start"></i></span>
        <input type="time" class="form-control" id="edit_work_from" name="work_from" required>
      </div>
    </div>

    <div class="col-md-6 mb-4">
      <label for="work_to" class="form-label">Work To</label>
      <div class="input-group input-group-merge">
        <span class="input-group-text"><i class="mdi mdi-clock-end"></i></span>
        <input type="time" class="form-control" id="edit_work_to" name="work_to" required>
      </div>
    </div>
  </div>

  <div class="row">
  <!-- Grace Before Start -->
  <div class="col-md-3 mb-4">
    <label for="edit_grace_before_start" class="form-label">Before Start</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
      <input type="number" min="0" class="form-control" id="edit_grace_before_start" name="grace_before_start" placeholder="Minutes" required>
    </div>
  </div>

  <!-- Grace After Start -->
  <div class="col-md-3 mb-4">
    <label for="edit_grace_after_start" class="form-label">After Start</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
      <input type="number" min="0" class="form-control" id="edit_grace_after_start" name="grace_after_start" placeholder="Minutes" required>
    </div>
  </div>

  <!-- Grace Before End -->
  <div class="col-md-3 mb-4">
    <label for="edit_grace_before_end" class="form-label">Before End</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
      <input type="number" min="0" class="form-control" id="edit_grace_before_end" name="grace_before_end" placeholder="Minutes" required>
    </div>
  </div>

  <!-- Grace After End -->
  <div class="col-md-3 mb-4">
    <label for="edit_grace_after_end" class="form-label">After End</label>
    <div class="input-group input-group-merge">
      <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
      <input type="number" min="0" class="form-control" id="edit_grace_after_end" name="grace_after_end" placeholder="Minutes" required>
    </div>
  </div>
</div>

<small class="text-danger d-block mb-3">
  Note: Define grace time (in minutes) for allowed early/late punches relative to shift start and end.
</small>


</form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="shift-form">Update</button>
      </div>
    </div>
  </div>
</div>


<!-- Alert container -->
@include('content.alert.alert')

@endsection
@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  flatpickr("#work_hours", {
      enableTime: true,
      noCalendar: true,
      dateFormat: "H:i",
      time_24hr: true,
      allowInput: true  // makes it editable
  });

  flatpickr("#break_hours", {
      enableTime: true,
      noCalendar: true,
      dateFormat: "H:i",
      time_24hr: true,
      allowInput: true  // makes it editable
  });

  flatpickr("#min_hours", {
      enableTime: true,
      noCalendar: true,
      dateFormat: "H:i",
      time_24hr: true,
      allowInput: true  // makes it editable
  });

  flatpickr("#edit_work_hours", {
      enableTime: true,
      noCalendar: true,
      dateFormat: "H:i",
      time_24hr: true,
      allowInput: true  // makes it editable
  });

  

  flatpickr("#edit_min_hours", {
      enableTime: true,
      noCalendar: true,
      dateFormat: "H:i",
      time_24hr: true,
      allowInput: true  // makes it editable
  });

  flatpickr("#edit_break_hours", {
      enableTime: true,
      noCalendar: true,
      dateFormat: "H:i",
      time_24hr: true,
      allowInput: true  // makes it editable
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
                    url: "{{ route('shift-create') }}",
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
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            let id = row.getAttribute('data-id');
            let shift = row.getAttribute('data-shift');
            let workHours = row.getAttribute('data-workHours');
            let breakHours = row.getAttribute('data-breakHours');
            let workFrom = row.getAttribute('data-workFrom');
            let workTo = row.getAttribute('data-workTo');
            let minTime = row.getAttribute('data-minTime');
            let grace_before_start = row.getAttribute('data-grace_before_start');
            let grace_after_start = row.getAttribute('data-grace_after_start');
            let grace_before_end = row.getAttribute('data-grace_before_end');
            let grace_after_end = row.getAttribute('data-grace_after_end');

            document.getElementById('id').value = id;
            document.getElementById('edit_shift').value = shift;
            document.getElementById('edit_min_hours').value = minTime;
            document.getElementById('edit_work_hours').value = workHours;
            document.getElementById('edit_break_hours').value = breakHours;
            document.getElementById('edit_work_from').value = workFrom;
            document.getElementById('edit_work_to').value = workTo;
            document.getElementById('edit_grace_before_start').value = grace_before_start;
            document.getElementById('edit_grace_after_start').value = grace_after_start;
            document.getElementById('edit_grace_before_end').value = grace_before_end;
            document.getElementById('edit_grace_after_end').value = grace_after_end;
            
            var modal = new bootstrap.Modal(document.getElementById('shiftModal'), {});
            modal.show();
        });
    });
});

</script>


<script>
  function openStatusModal(roleID, status) {


    // Clear previous values
    document.getElementById('status-id').value = roleID;

    $('#shift-status').val(status).trigger('change');

    // Show the modal
    var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
    modal.show();
}
</script>

<script>
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#shift-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#shift-form').on('submit', function (e) {
        e.preventDefault();
        $('#shiftModal').modal('hide');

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
                    url: "{{ route('shift-update') }}",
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
                    url: "{{ route('shift-status-update') }}",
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

