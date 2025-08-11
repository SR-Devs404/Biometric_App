@php
use Carbon\Carbon;
@endphp
@php
$isMenu = false;
$navbarHideToggle = false;
$isNavbar = false;
@endphp

@extends('layouts/contentNavbarLayout')
@section('title', 'Attendance')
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
<div class="layout-demo-info mb-4">
    <button class="btn btn-primary" type="button" onclick="history.back()">Go Back</button>
    <button class="btn btn-warning" type="button" onclick="location.reload()">Refresh</button>
</div>
<div class="row g-4 mb-6">

  <!-- Total Employee -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Total Employee</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalEmp}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <i class="mdi mdi-account-group-outline mdi-36px"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Present -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Present</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$present}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <i class="mdi mdi-account-check-outline mdi-36px"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Absent -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Absent</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$absent}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <i class="mdi mdi-account-remove-outline mdi-36px"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Medical Leave -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Medical Leave</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$mlCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-info rounded">
              <i class="mdi mdi-hospital-box-outline mdi-36px"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="row g-4 mb-6">
  <!-- Casual Leave -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Casual Leave</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$lwp}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <i class="mdi mdi-beach mdi-36px"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Special Circumstances -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Special Circumstances</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$speacil}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-secondary rounded">
              <i class="mdi mdi-alert-circle-outline mdi-36px"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Working Days -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Working Days</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$workDay}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <i class="mdi mdi-calendar-check-outline mdi-36px"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Leave Days -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Leave Days</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$leaveDay}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <i class="mdi mdi-calendar-remove-outline mdi-36px"></i>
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
        <form method="GET" action="{{ route('attendance') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-2 pb-1 gap-2 gap-md-0 gx-2">

    <!-- Branch -->
    <div class="col-md-3 user_plan">
        <div class="form-floating form-floating-outline">
            <select id="device_id" name="device_id" class="form-select text-capitalize" onchange="this.form.submit()">
                <option value="0">Select Branch</option>
                @foreach($devices as $device)
                    <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                        {{ $device->branch }}
                    </option>
                @endforeach
            </select>
            <label for="device_id"><i class="mdi mdi-office-building"></i> Branch</label>
        </div>
    </div>

    <!-- Shift -->
    <div class="col-md-3 user_plan">
        <div class="form-floating form-floating-outline">
            <select id="shift_id" name="shift_id" class="form-select text-capitalize" onchange="this.form.submit()">
                <option value="0">Select Shift</option>
                @foreach($shifts as $shift)
                    <option value="{{ $shift->id }}" {{ request('shift_id') == $shift->id ? 'selected' : '' }}>
                        {{ $shift->shift }}
                    </option>
                @endforeach
            </select>
            <label for="shift_id"><i class="mdi mdi-clock-outline"></i> Shift</label>
        </div>
    </div>

    <!-- Group -->
    <div class="col-md-3 user_plan">
        <div class="form-floating form-floating-outline">
            <select id="group_id" name="group_id" class="form-select text-capitalize" onchange="this.form.submit()">
                <option value="0">Select Group</option>
                @foreach($groups as $group)
                    <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                        {{ $group->name }}
                    </option>
                @endforeach
            </select>
            <label for="group_id"><i class="mdi mdi-account-group-outline"></i> Group</label>
        </div>
    </div>

    <!-- Status -->
    <div class="col-md-3 user_status">
        <div class="form-floating form-floating-outline">
            <select id="FilterTransaction" name="status_id" class="form-select text-capitalize" onchange="this.form.submit()">
                <option value="0">Select Status</option>
                @foreach($statusList as $status)
                    <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>
                        {{ $status->name }}
                    </option>
                @endforeach
            </select>
            <label for="FilterTransaction"><i class="mdi mdi-checkbox-marked-circle-outline"></i> Status</label>
        </div>
    </div>

</div>

             <div class="d-flex justify-content-between align-items-center row pt-2 pb-1 gap-2 gap-md-0 gx-2">

                <!-- Role -->
<div class="col-md-4 user_plan">
    <div class="form-floating form-floating-outline">
        <select id="role_id" name="role_id" class="form-select text-capitalize" onchange="this.form.submit()">
            <option value="0">Select Role</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                    {{ $role->role }}
                </option>
            @endforeach
        </select>
        <label for="role_id"><i class="mdi mdi-account-tie-outline"></i> Role</label>
    </div>
</div>

<!-- Department -->
<div class="col-md-4 user_status">
    <div class="form-floating form-floating-outline">
        <select id="department_id" name="department_id" class="form-select text-capitalize" onchange="this.form.submit()">
            <option value="0">Select Department</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        <label for="department_id"><i class="mdi mdi-office-building-outline"></i> Department</label>
    </div>
</div>

<!-- Employee -->
<div class="col-md-4 user_status">
    <div class="form-floating form-floating-outline">
        <select id="user_id" name="user_id" class="form-select text-capitalize" onchange="this.form.submit()">
            <option value="0">Select Employee</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} - {{ $user->employee_code }}
                </option>
            @endforeach
        </select>
        <label for="user_id"><i class="mdi mdi-account-outline"></i> Employee</label>
    </div>
</div>

            </div>
    </div>
</div>

<!-- Add margin to create space between the filters and the export/search/add section -->
<div class="card" style="margin-top: -10px;">
  <div class="card-header border-bottom">
    <!-- Export button -->

    <!-- Search bar and Add New User -->
        <div class="d-flex justify-content-between align-items-center row pt-2 pb-2 gap-2 gap-md-0 gx-2">

        <!-- Employee Select -->
        <div class="col-md-3">
           <a href="{{ route('user-list', [
                    'user_role' => request('user_role'),
                    'status_id' => request('status_id'),
                    'filter_date_range' => request('filter_date_range'),
                    'search' => request('search')
                ]) }}" class="btn btn-secondary">
                    <i class="mdi mdi-file-excel-outline"></i> Export
            </a>
        </div>

        <!-- Group Select -->
<div class="col-md-3">
    <div class="form-floating form-floating-outline">
        <select class="form-select text-capitalize" id="page" name="page" onchange="this.form.submit()">
            <option value="10" {{ !request()->has('page') || request('page') == '10' ? 'selected' : '' }}>10</option>
            <option value="25" {{ request('page') == '25' ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('page') == '50' ? 'selected' : '' }}>50</option>
            <option value="75" {{ request('page') == '75' ? 'selected' : '' }}>75</option>
            <option value="100" {{ request('page') == '100' ? 'selected' : '' }}>100</option>
        </select>
        <label for="page"><i class="mdi mdi-format-list-numbered"></i> Page Count</label>
    </div>
</div>

        <!-- Date Range -->
        <!-- Date Range -->
<div class="col-md-3">
    <div class="form-floating form-floating-outline">
        <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
        <label for="filterDateRange"><i class="mdi mdi-calendar-range-outline"></i> Date Range</label>
    </div>
</div>

<!-- Search -->
<div class="col-md-3">
    <div class="form-floating form-floating-outline">
        <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
        <label for="searchInput"><i class="mdi mdi-magnify"></i> Search</label>
    </div>
</div>

    </div>

    </form>
  </div>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: auto; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Employee Code</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Punch In</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Punch Out</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Work Hours</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Break Hours</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Shift</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Branch</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Department</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Group</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Role</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendanceList as $index => $attendance)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $attendance->id }}" 
            data-userID="{{ $attendance->user_id}}"
            data-name="{{ $attendance->userInfo->name ?? '' }}" 
            data-department="{{ $attendance->department_id }}"
            data-empCode="{{ $attendance->userInfo->employee_code }}"
            data-roleID = "{{ $attendance->role_id }}"
            data-deviceID="{{ $attendance->device_id }}"
            data-shiftID="{{ $attendance->shift_id }}"
            data-groupID="{{ $attendance->group_id }}"
            data-role="{{ $attendance->roleInfo->role ?? '' }}"
            data-device="{{ $attendance->deviceInfo->device_id ?? '' }}"
            data-shift="{{ $attendance->shiftInfo->shift ?? '' }}"
            data-group="{{ $attendance->groupInfo->name ?? '' }}"

    
          >
            
          <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="hover-link mdi mdi-account view-details " style="cursor:pointer;" title="Employee"></i>
                  <i class="hover-link mdi mdi-cash salary-details " style="cursor:pointer;" title="Payment"></i>  
                  <i class="hover-link mdi mdi-bank bank-details " style="cursor:pointer;" title="Bank"></i>  
              </div>
 
                <td style="text-align: center;">
                    {{ ($attendanceList->currentPage() - 1) * $attendanceList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $attendance->statusInfo->color ?? '' }};" 
                          onclick="openStatusModal('{{ $attendance->id }}','{{$attendance->status}}')">
                          {{ $attendance->statusInfo->name ?? '' }}
                      </span>
                  </td>
                  <td style="min-width: 150px; max-width: 100%;">
                      {{ Carbon::parse($attendance->att_date)->format('d-m-Y') }}
                  </td>
                <td style="min-width: 150px; max-width: 100%;">
                    <a href="#"   
                      class="hover-link">
                        {{ $attendance->userInfo->name }}
                    </a>
                </td>
                
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->userInfo->employee_code }}</td>
                <td style="min-width: 150px; max-width: 100%;">
                    {{ $attendance->in_time ? Carbon::parse($attendance->in_time)->format('h:i A') : '' }}
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                    {{ $attendance->out_time ? Carbon::parse($attendance->out_time)->format('h:i A') : '' }}
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->work_time }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->break_time }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->shiftInfo->shift ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->deviceInfo->branch ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->departmentInfo->name ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->groupInfo->name ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->roleInfo->role ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->updatedByInfo->name ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $attendance->updated_at ? Carbon::parse($attendance->updated_at)->format($settings->dateFormate) : '' }}</td>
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
          <input type="hidden" class="form-label" name="user_id" id="status-id" value="0"> 
          <div class="mb-4">
              <label for="user-status" class="form-label">Status</label>
              <select id="user-status" name="status" class="form-select text-capitalize w-100">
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
    $currentPage = $attendanceList->currentPage();
    $lastPage = $attendanceList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $attendanceList->firstItem() }}</strong> to <strong>{{ $attendanceList->lastItem() }}</strong> of <strong>{{ $attendanceList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $attendanceList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $attendanceList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $attendanceList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $attendanceList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $attendanceList->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

</div>
<!-- Tenant Registration Modal -->


<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="userModalLabel"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
  <form id="user-form">
    @csrf
    <input type="hidden" class="form-control" id="id" name="id" value="0" />

    <!-- Name -->
    <div class="row mb-4">
      <div class="col-md-12">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="name" name="name" placeholder="Name" required />
          <label for="name"><i class="mdi mdi-account"></i> Name</label>
        </div>
      </div>
    </div>

    <!-- Employee Code & Mobile -->
    <div class="row mb-2">
      <div class="col-md-6 mb-2">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="emp_code" name="emp_code" placeholder="E01"/>
          <label for="emp_code"><i class="mdi mdi-card-account-details"></i> Employee Code</label>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="mobile_no" name="mobile" placeholder="123456" required 
                 pattern="\d{10}" maxlength="10" minlength="10" 
                 title="Enter exactly 10 digits"
                 oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
          <label for="mobile_no"><i class="mdi mdi-phone"></i> Mobile Number</label>
        </div>
      </div>
    </div>

    <!-- Email -->
    <div class="row mb-4">
      <div class="col-md-12">
        <div class="form-floating form-floating-outline">
          <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" />
          <label for="email"><i class="mdi mdi-email"></i> Email</label>
        </div>
      </div>
    </div>

    <!-- PAN & Department -->
    <div class="row mb-4">
      <div class="col-md-12">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="pan" name="pan" placeholder="ABC123" />
          <label for="pan"><i class="mdi mdi-identifier"></i> PAN</label>
        </div>
      </div>
    </div>

    <!-- Role -->
    <div class="row mb-2">
      <div class="col-md-6 mb-2">
        <div class="form-floating form-floating-outline">
          <select id="role" name="role" class="form-select text-capitalize" required>
            <option value="" disabled selected>Select Role</option>
            @foreach($roles as $role)
              <option value="{{ $role->id }}">{{ $role->role }}</option>
            @endforeach
          </select>
          <label for="role"><i class="mdi mdi-account-badge"></i> Role</label>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-floating form-floating-outline">
          <select id="department" name="department" class="form-select text-capitalize" required>
            <option value="" disabled selected>Select Department</option>
            @foreach($departments as $department)
              <option value="{{ $department->id }}">{{ $department->name }}</option>
            @endforeach
          </select>
          <label for="department"><i class="mdi mdi-office-building"></i> Department</label>
        </div>
      </div>
    </div>

    <!-- Group & Shift -->
    <div class="row mb-2">
      <div class="col-md-6 mb-2">
        <div class="form-floating form-floating-outline">
          <select id="group" name="group" class="form-select text-capitalize" required>
            <option value="" disabled selected>Select Group</option>
            @foreach($groups as $group)
              <option value="{{ $group->id }}">{{ $group->name }}</option>
            @endforeach
          </select>
          <label for="group"><i class="mdi mdi-account-group"></i> Group</label>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-floating form-floating-outline">
          <select id="shift" name="shift" class="form-select text-capitalize" required>
            <option value="" disabled selected>Select Shift</option>
            @foreach($shifts as $shift)
              <option value="{{ $shift->id }}">{{ $shift->shift }}</option>
            @endforeach
          </select>
          <label for="shift"><i class="mdi mdi-clock-outline"></i> Shift</label>
        </div>
      </div>
    </div>

    <!-- Address -->
    <div class="row mb-4">
      <div class="col-md-12">
        <div class="form-floating form-floating-outline">
          <textarea id="address" name="address" class="form-control" style="height: 100px" placeholder="Address"></textarea>
          <label for="address"><i class="mdi mdi-map-marker"></i> Address</label>
        </div>
      </div>
    </div>

  </form>
</div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="user-form">Update</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="salaryModal" tabindex="-1" aria-labelledby="salaryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="salaryModalLabel"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
  <form id="salary-form">
    @csrf
    <input type="hidden" class="form-control" id="salary_id" name="id" value="0" />

        <!-- Base Salary -->
    <div class="row mb-4">
      <div class="col-md-12">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="base_salary" name="base_salary" required pattern="^\d+$" inputmode="numeric" oninput="validateInteger(this)" />
          <label for="base_salary"><i class="mdi mdi-currency-inr"></i> Base Salary</label>
        </div>
      </div>
    </div>

    <!-- PF and ESI -->
    <div class="row mb-2">
      <div class="col-md-6 mb-2">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="pf" name="pf" required pattern="^\d+(\.\d{1,2})?$" inputmode="decimal" oninput="validateDecimal(this)" />
          <label for="pf"><i class="mdi mdi-bank-outline"></i> Provident Fund (PF%)</label>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="esi" name="esi" required pattern="^\d+(\.\d{1,2})?$" inputmode="decimal" oninput="validateDecimal(this)" />
          <label for="esi"><i class="mdi mdi-hospital-box-outline"></i> Employees State Insurance (ESI%)</label>
        </div>
      </div>
    </div>

    <!-- PT and TDS -->
    <div class="row mb-2">
      <div class="col-md-6 mb-2">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="pt" name="pt" pattern="^\d+(\.\d{1,2})?$" inputmode="decimal" oninput="validateDecimal(this)" />
          <label for="pt"><i class="mdi mdi-file-certificate-outline"></i> Professional Tax (PT%)</label>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="tds" name="tds" pattern="^\d+(\.\d{1,2})?$" inputmode="decimal" oninput="validateDecimal(this)" />
          <label for="tds"><i class="mdi mdi-finance"></i> Tax Deducted at Source (TDS%)</label>
        </div>
      </div>
    </div>

    <!-- Leave Section -->
    <div class="row mb-2">
      <div class="col-md-6 mb-2">
        <div class="form-floating form-floating-outline">
          <input type="text" class="form-control" id="ml" name="ml" pattern="^\d+$" inputmode="numeric" oninput="validateInteger(this)" />
          <label for="ml"><i class="mdi mdi-calendar-heart"></i> Medical Leave (Per Year)</label>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-floating form-floating-outline">
          <input type="text" step="1" class="form-control" id="lwp" name="lwp" pattern="^\d+$" inputmode="numeric" oninput="validateInteger(this)" />
          <label for="lwp"><i class="mdi mdi-calendar-check-outline"></i> Leave with Pay (Per Year)</label>
        </div>
      </div>
    </div>

  </form>
</div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="salary-form">Update</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="bankModal" tabindex="-1" aria-labelledby="bankModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bankModalLabel"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="bank-form">
          @csrf
          <input type="hidden" class="form-control" id="bank_user_id" name="id" value="0" />
          <input type="hidden" class="form-control" id="bank_id" name="bank_id" value="0" />        

          <!-- Bank Name & Branch -->
          <div class="row mb-2">
            <div class="col-md-6 mb-2">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="bank_name" name="name" placeholder="Bank Name" required />
                <label for="bank_name"><i class="mdi mdi-bank-outline"></i> Bank Name</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="branch" name="branch" placeholder="Branch"/>
                <label for="branch"><i class="mdi mdi-office-building-marker-outline"></i> Branch</label>
              </div>
            </div>
          </div>

          <!-- Account Number & IFC -->
          <div class="row mb-2">
            <div class="col-md-6 mb-2">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="ac_no" name="ac_no" placeholder="12345" required />
                <label for="ac_no"><i class="mdi mdi-credit-card-outline"></i> Account No</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="ifsc" name="ifsc" placeholder="ABC123"/>
                <label for="ifsc"><i class="mdi mdi-barcode"></i> IFSC Code</label>
              </div>
            </div>
          </div>

          <!-- Address -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <textarea id="bank_address" name="address" class="form-control" style="height: 100px" placeholder="Address"></textarea>
                <label for="bank_address"><i class="mdi mdi-map-marker-outline"></i> Address</label>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="bank-form">Update</button>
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
        document.getElementById('device_id').value = "0";
        document.getElementById('shift_id').value = "0";
        document.getElementById('group_id').value = "0";
        document.getElementById('role_id').value = "0";
        document.getElementById('department_id').value = "0";
        document.getElementById('user_id').value = "0";
        document.getElementById('page').value = "10";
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
  function validateDecimal(el) {
    const regex = /^\d+(\.\d{0,2})?$/;
    if (!regex.test(el.value)) {
      el.value = el.value.slice(0, -1);
    }
  }

  function validateInteger(el) {
    const regex = /^\d+$/;
    if (!regex.test(el.value)) {
      el.value = el.value.replace(/\D/g, '');
    }
  }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let id = row.getAttribute('data-id');
            let userID = row.getAttribute('data-userID');
            let name = row.getAttribute('data-name');
            let mobileNo = row.getAttribute('data-mobileNo');
            let email = row.getAttribute('data-email');
            let address = row.getAttribute('data-address');
            let department = row.getAttribute('data-department');
            let empCode = row.getAttribute('data-empCode');
            let pan = row.getAttribute('data-pan');
            let roleID = row.getAttribute('data-roleID');
            let deviceID = row.getAttribute('data-deviceID');
            let shiftID = row.getAttribute('data-shiftID');
            let groupID = row.getAttribute('data-groupID');
            let role = row.getAttribute('data-role');
            let device = row.getAttribute('data-device');
            let shift = row.getAttribute('data-shift');

          
            // Populate modal fields
            document.getElementById('userModalLabel').innerText = `Employee: ${userID}`;
            document.getElementById('id').value = id;
            document.getElementById('name').value = name;
            document.getElementById('mobile_no').value = mobileNo;
            document.getElementById('address').value = address;
            document.getElementById('email').value = email;
            document.getElementById('emp_code').value = empCode;
            document.getElementById('pan').value = pan;
            if (department != 0) {
            document.getElementById('department').value = department;
            }
            if (roleID != 0) {
              document.getElementById('role').value = roleID;
            }
            if (shiftID != 0) {
              document.getElementById('shift').value = shiftID;
            }
            if (groupID != 0) {
              document.getElementById('group').value = groupID;
            }
            
            

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('userModal'), {});
            modal.show();
        });
    });


});

</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.salary-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let id = row.getAttribute('data-id');
            let userID = row.getAttribute('data-userID');
            let baseSalary = row.getAttribute('data-baseSalary');
            let pf = row.getAttribute('data-pf');
            let esi = row.getAttribute('data-esi');
            let pt = row.getAttribute('data-pt');
            let tds = row.getAttribute('data-tds');
            let lwp = row.getAttribute('data-lwp');
            let ml = row.getAttribute('data-ml');
          
            // Populate modal fields
            document.getElementById('salaryModalLabel').innerText = `Employee: ${userID}`;
            document.getElementById('salary_id').value = id;
            document.getElementById('base_salary').value = baseSalary;
            document.getElementById('pf').value = pf;
            document.getElementById('esi').value = esi;
            document.getElementById('pt').value = pt;
            document.getElementById('tds').value = tds;
            document.getElementById('lwp').value = lwp;
            document.getElementById('ml').value = ml;
            
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('salaryModal'), {});
            modal.show();
        });
    });


});

</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.bank-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let id = row.getAttribute('data-id');
            let userID = row.getAttribute('data-userID');
            let bank_name = row.getAttribute('data-bank-name');
            let ac_no = row.getAttribute('data-ac-no');
            let ifsc = row.getAttribute('data-ifsc-code');
            let branch = row.getAttribute('data-branch');
            let bank_address = row.getAttribute('data-address-bank');
            let bank_id = row.getAttribute('data-bank-id') || 0;

            // Populate modal fields
            document.getElementById('bankModalLabel').innerText = `Employee: ${userID}`;
            document.getElementById('bank_user_id').value = id;
            document.getElementById('bank_id').value = bank_id;
            document.getElementById('bank_name').value = bank_name;
            document.getElementById('branch').value = branch;
            document.getElementById('ac_no').value = ac_no;
            document.getElementById('ifsc').value = ifsc;
            document.getElementById('bank_address').value = bank_address;

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('bankModal'), {});
            modal.show();
        });
    });


});

</script>



<script>
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#salary-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#salary-form').on('submit', function (e) {
        e.preventDefault();
        $('#salaryModal').modal('hide');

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
                    url: "{{ route('employee-pay-update') }}",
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
    $('#bank-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#bank-form').on('submit', function (e) {
        e.preventDefault();
        $('#bankModal').modal('hide');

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
                    url: "{{ route('employee-bank-update') }}",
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
    $('#user-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#user-form').on('submit', function (e) {
        e.preventDefault();
        $('#userModal').modal('hide');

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
                    url: "{{ route('employee-details-update') }}",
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

    $('#user-status').val(status).trigger('change');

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
                    url: "{{ route('employee-status-update') }}",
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

