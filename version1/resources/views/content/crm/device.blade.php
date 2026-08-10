@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Device')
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
              <h4 class="mb-1 me-2">{{$inActiveCount}}</h4>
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
                <select id="device_location" name="device_location" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="">Select Location</option>
                    @foreach($locations as $location)
                            <option value="{{ $location->location }}" {{ request('device_location') == $location->location ? 'selected' : '' }}>
                                {{ $location->location }}
                            </option>
                    @endforeach
                </select>
                </div>
                <div class="col-md-4 user_plan">
                <select id="device_branch" name="device_branch" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="">Select Branch</option>
                    @foreach($branches as $branch)
                            <option value="{{ $branch->branch }}" {{ request('device_branch') == $branch->branch ? 'selected' : '' }}>
                                {{ $branch->branch }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Client Filter -->
                <div class="col-md-4 user_status">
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                 <th style="min-width: 150px; max-width: 100%; text-align: center;">Device Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Device ID</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Device IP OR Network IP</th>
                 <th style="min-width: 150px; max-width: 100%; text-align: center;">Port</th>
                  <th style="min-width: 150px; max-width: 100%; text-align: center;">Device User Name</th>                 
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Branch</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Location</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deviceList as $index => $device)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $device->id }}" 
             data-name="{{ $device->device_name }}" 
             data-deviceId="{{ $device->device_id }}" 
            data-deviceIP="{{ $device->device_ip }}" 
            data-Port="{{ $device->port }}" 
            data-username="{{ $device->username }}" 
            data-password="{{ $device->password }}" 
            data-location="{{ $device->location}}" 
            data-branch="{{ $device->branch}}"
            data-break="{{ $device->break }}"
          >
            
          <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="hover-link mdi mdi-eye view-details " style="cursor:pointer;" title="View"></i>

                  
                  <!-- Delete icon -->
                <i class="mdi mdi-lan-connect text-success test-connection"    style="cursor:pointer;font-size:20px;"   title="Test Connection"   data-id="{{ $device->id }}">
</i>
<i class="mdi mdi-account-sync text-info employee-sync"
   style="cursor:pointer;font-size:20px;"
   title="Employee Sync"
   data-id="{{ $device->id }}">
</i>
              </div>
 
                <td style="text-align: center;">
                    {{ ($deviceList->currentPage() - 1) * $deviceList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $device->statusInfo->color }};" 
                          onclick="openStatusModal('{{ $device->id }}','{{$device->status}}')">
                          {{ $device->statusInfo->name }}
                      </span>
                  </td>
                   <td style="min-width: 150px; max-width: 100%;">{{ $device->device_name }}</td>  
                <td style="min-width: 150px; max-width: 100%;">{{ $device->device_id }}</td>  
                <td style="min-width: 150px; max-width: 100%;">
                        {{ $device->device_ip }}
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $device->port }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $device->username }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $device->branch }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $device->location }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $device->createdByInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($device->created_at)->format($settings->dateFormate) }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $device->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $device->updated_at ? Carbon::parse($device->updated_at)->format($settings->dateFormate) : '' }}</td>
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
    $currentPage = $deviceList->currentPage();
    $lastPage = $deviceList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $deviceList->firstItem() }}</strong> to <strong>{{ $deviceList->lastItem() }}</strong> of <strong>{{ $deviceList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $deviceList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $deviceList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $deviceList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $deviceList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $deviceList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Device Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Form fields here -->
             <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-devices"></i></span>
                      <input type="text" class="form-control" id="device_name" name="device_name" placeholder="Device Name" aria-label="Device Name" required />
                    </div>
                  </div>
                  
                </div>
                  <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi-barcode"></i></span>
                      <input type="text" class="form-control" id="device_id" name="device_id" placeholder="Device Serial Number" aria-label="Device Serial Number" required />
                    </div>
                  </div>
                  
                </div>
                
          <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-lan-connect"></i></span>
                      <input type="text" class="form-control" id="device_ip" name="device_ip" placeholder="Device IP" aria-label="Device IP" required />
                    </div>
                  </div>
                  
                </div>
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-lan-connect"></i></span>
                      <input type="text" class="form-control" id="port" name="port" placeholder="Port" aria-label="Port" required />
                    </div>
                  </div>
                  
                </div>
                 <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-lan-connect"></i></span>
                      <input type="text" class="form-control" id="username" name="username" placeholder="User Name" aria-label="User Name" required />
                    </div>
                  </div>
                  
                </div>
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-lan-connect"></i></span>
                      <input type="text" class="form-control" id="password" name="password" placeholder="Password" aria-label="Password" required />
                    </div>
                  </div>
                  
                </div>

                <div class="row mb-4">  
                 <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-office-building"></i></span>
                      <input type="text" class="form-control" id="branch" name="branch" placeholder="Branch" aria-label="Branch" />
                    </div>
                  </div>
                </div>

                <div class="row mb-4">  
                 <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-map-marker"></i></span>
                      <input type="text" class="form-control" id="location" name="location" placeholder="Location" aria-label="Location" />
                    </div>
                  </div>
                </div>  
                <div class="row mb-4">
                  <div class="col-md-12">
                    <label for="break_type" class="form-label">Break Type</label>
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-timer-sand"></i></span>
                      <select class="form-select" id="break_type" name="break_type" required>
                        <option value="0" selected>Break Outside</option>
                        <option value="1">Break Inside</option>
                      </select>
                    </div>
                    <small class="text-danger d-block mt-1">
                      Note: Select <strong>Break Outside</strong> if employees punch out when taking a break. 
                      Choose <strong>Break Inside</strong> if employees stay inside and do not punch out during breaks.
                    </small>
                  </div>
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


<div class="modal fade" id="deviceModal" tabindex="-1" aria-labelledby="deviceModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deviceModalLabel">Device Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="device-form">
                @csrf
                <input type="hidden" class="form-label" name="id" id="id" value="0"> 
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_device_name" name="device_name" class="form-control" placeholder="Device Name" required />
                        <label for="edit_device_name"><i class="mdi mdi-devices"></i> Device Name</label>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_device_id" name="device_id" class="form-control" placeholder="Device Serial Number" required />
                        <label for="edit_device_id"><i class="mdi mdi-barcode"></i> Device Serial Number</label>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_device_ip" name="device_ip" class="form-control" placeholder="Device IP" required />
                        <label for="edit_device_ip"><i class="mdi mdi-lan-connect"></i> Device IP</label>
                    </div>
                </div>

                
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_port" name="port" class="form-control" placeholder="Port" required />
                        <label for="edit_port"><i class="mdi mdi-lan-connect"></i> Port</label>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_username" name="username" class="form-control" placeholder="User Name" required />
                        <label for="edit_username"><i class="mdi mdi-lan-connect"></i> Device User Name</label>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_password" name="password" class="form-control" placeholder="Password" required />
                        <label for="edit_password"><i class="mdi mdi-lan-connect"></i> Password</label>
                    </div>
                </div>

                <!-- Url Input -->
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_branch" name="branch" class="form-control" placeholder="Branch" required />
                        <label for="edit_branch"><i class="mdi mdi-office-building"></i> Branch</label>
                    </div>
                </div>

                <!-- Slug Input -->
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_location" name="location" class="form-control" placeholder="Location" required />
                        <label for="edit_location"><i class="mdi mdi-map-marker"></i> Location</label>
                    </div>
                </div>

                <div class="mb-4">
                  <div class="form-floating form-floating-outline">
                    <select class="form-select" id="edit_break_type" name="break_type" required>
                      <option value="0">Break Outside</option>
                      <option value="1" selected>Break Inside</option>
                    </select>
                    <label for="edit_break_type"><i class="mdi mdi-timer-sand"></i> Break Type</label>
                  </div>
                  <small class="text-danger d-block mt-1">
                    Note: Select <strong>Break Outside</strong> if employees punch out when taking a break. 
                    Choose <strong>Break Inside</strong> if employees stay inside and do not punch out during breaks.
                  </small>
                </div>

            </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="device-form">Update</button>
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

            // Get data from row attributes
             let deviceName = row.getAttribute('data-name');
              let deviceId = row.getAttribute('data-deviceId');
            let deviceIP = row.getAttribute('data-deviceIP');
            let port = row.getAttribute('data-Port');
             let username = row.getAttribute('data-username');
              let password = row.getAttribute('data-password');
            let location = row.getAttribute('data-location');
            let branch = row.getAttribute('data-branch');
            let break_type = row.getAttribute('data-break');
        
          
            let id = row.getAttribute('data-id');
              document.getElementById('edit_device_name').value = deviceName;
             document.getElementById('edit_device_id').value = deviceId;
            document.getElementById('edit_device_ip').value = deviceIP;
             document.getElementById('edit_port').value = port;
              document.getElementById('edit_username').value = username;
               document.getElementById('edit_password').value = password;
            document.getElementById('edit_location').value = location;
            document.getElementById('edit_branch').value = branch;
            document.getElementById('edit_break_type').value = break_type;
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
<script>
$(document).on('click', '.test-connection', function () {

    let id = $(this).data('id');

    $.ajax({
       url: "{{ url('device/test') }}/" + id,
        type: 'GET',
        beforeSend: function () {
            Swal.fire({
                title: 'Testing Connection...',
                text: 'Please wait...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        },
        success: function (response) {
            Swal.fire({
                icon: response.success ? 'success' : 'error',
                title: response.success ? 'Connected' : 'Connection Failed',
                text: response.message || ''
            });
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Connection Failed',
                text: 'Unable to connect to the device.'
            });
        }
    });

});
</script> 
<script>
$(document).on('click', '.employee-sync', function () {

    let id = $(this).data('id');

    $.ajax({
        url: "{{ url('device/employee-sync') }}/" + id,
        type: "GET",

        beforeSend: function () {
            Swal.fire({
                title: "Employee Synchronization",
                text: "Fetching employees from device...",
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
        },

        success: function (response) {
            Swal.fire({
                icon: response.success ? "success" : "error",
                title: response.success ? "Synchronization Completed" : "Synchronization Failed",
                text: response.message
            });
        },

        error: function () {
            Swal.fire({
                icon: "error",
                title: "Synchronization Failed",
                text: "Unable to synchronize employees."
            });
        }
    });

});
</script>
@endsection

