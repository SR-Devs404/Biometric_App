@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Leave Request')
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
              <h4 class="mb-1 me-2">{{$declinedCount}}</h4>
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
            <select id="leave_type_f" name="leave_type_f" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Leave Type</option>
                    @foreach($leaveTypes as $leaveType)
                            <option value="{{ $leaveType->id }}" {{ request('leave_type_f') == $leaveType->id ? 'selected' : '' }}>
                                {{ $leaveType->name }}
                            </option>
                    @endforeach
                </select>
            <label for="leave_type_f"><i class="mdi mdi-clock-outline"></i> Leave Types</label>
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
<div class="col-md-3 user_plan">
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
<div class="col-md-3 user_status">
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

<!-- Employee -->
<div class="col-md-3 user_status">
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
             Leave Request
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Employee</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Reason</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Leave From - To</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Leave Type</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Total Days</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Note</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaveRequestList as $index => $leaveRquest)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $leaveRquest->id }}" 
            data-leaveType="{{ $leaveRquest->leave_type }}" 
            data-reason="{{ $leaveRquest->reason}}" 
            data-leaveFrom="{{ $leaveRquest->leave_from}}"
            data-leaveTo="{{ $leaveRquest->leave_to }}"
            data-totalDays="{{ $leaveRquest->total_days }}"
            data-note="{{ $leaveRquest->note }}"
            data-user_id="{{ $leaveRquest->user_id }}"
            data-userName="{{ $leaveRquest->userInfo->name ?? '' }}"
            data-status="{{ $leaveRquest->status }}"
          >
            
          <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="hover-link mdi mdi-eye view-details " style="cursor:pointer;" title="View"></i>

                  
                  <!-- Delete icon -->
                  <!-- <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $leaveRquest->id }}" data-type="user"></i> -->
              </div>
 
                <td style="text-align: center;">
                    {{ ($leaveRequestList->currentPage() - 1) * $leaveRequestList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $leaveRquest->statusInfo->color }};" 
                          onclick="openStatusModal('{{ $leaveRquest->id }}','{{$leaveRquest->status}}')">
                          {{ $leaveRquest->statusInfo->name }}
                      </span>
                  </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $leaveRquest->userInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $leaveRquest->reason }}</td>  
                <td style="min-width: 150px; max-width: 100%;">
                        {{ Carbon::parse($leaveRquest->leave_from)->format("d/m/Y") }} - {{ Carbon::parse($leaveRquest->leave_to)->format("d/m/Y") }}
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $leaveRquest->leaveTypeInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $leaveRquest->total_days }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $leaveRquest->note }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $leaveRquest->createdByInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($leaveRquest->created_at)->format($settings->dateFormate) }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $leaveRquest->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $leaveRquest->updated_at ? Carbon::parse($leaveRquest->updated_at)->format($settings->dateFormate) : '' }}</td>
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
          <input type="hidden" class="form-label" name="id" id="status-id" value="0"> 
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
    $currentPage = $leaveRequestList->currentPage();
    $lastPage = $leaveRequestList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $leaveRequestList->firstItem() }}</strong> to <strong>{{ $leaveRequestList->lastItem() }}</strong> of <strong>{{ $leaveRequestList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $leaveRequestList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $leaveRequestList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $leaveRequestList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $leaveRequestList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $leaveRequestList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Leave Request</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <div class="row">

    {{-- Employee --}}
    <div class="col-md-6 mb-3">

        <label for="ot_employee" class="form-label">
            Select Employee
            <span class="text-danger">*</span>
        </label>

        <select id="ot_employee"
                name="ot_employee"
                class="form-select text-capitalize"
                required>

            <option value="">
                Select Employee
            </option>

            @foreach($users as $user)

                <option value="{{ $user->id }}"
                    {{ request('user_id') == $user->id ? 'selected' : '' }}>

                    {{ $user->name }} -
                    {{ $user->employee_code }}

                </option>

            @endforeach

        </select>

        <small id="employeeLeaveLoading"
               class="text-primary"
               style="display:none;">

            Loading leave balance...

        </small>

        <small id="employeeLeaveError"
               class="text-danger"
               style="display:none;">

        </small>

    </div>


    {{-- Medical Leave --}}
    <div class="col-md-3 mb-3">

        <label for="ml" class="form-label">
            Available ML
        </label>

        <input type="text"
               class="form-control"
               id="ml"
               name="ml"
               value="0"
               readonly>

    </div>


    {{-- Casual Leave --}}
    <div class="col-md-3 mb-3">

        <label for="cl" class="form-label">
            Available CL
        </label>

        <input type="text"
               class="form-control"
               id="cl"
               name="cl"
               value="0"
               readonly>

    </div>

</div>
          <!-- Leave From & To -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control" id="leave_from" name="leave_from" required />
                <label for="leave_from"><i class="mdi mdi-calendar-start-outline"></i> Leave From</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control" id="leave_to" name="leave_to" required />
                <label for="leave_to"><i class="mdi mdi-calendar-end-outline"></i> Leave To</label>
              </div>
            </div>
          </div>

          <!-- Reason -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="reason" name="reason" placeholder="Reason" />
                <label for="reason"><i class="mdi mdi-comment-question-outline"></i> Reason</label>
              </div>
            </div>
          </div>

          <!-- Leave Type -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <select id="leave_type" name="leave_type" class="form-select text-capitalize">
                  <option value="">Select Leave Type</option>
                  @foreach($leaveTypes as $leaveType)
                    <option value="{{ $leaveType->id }}">{{ $leaveType->name }}</option>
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
                <textarea class="form-control" id="note" name="note" style="height: 100px;" placeholder="Note" required></textarea>
                <label for="note"><i class="mdi mdi-pen"></i> Note</label>
              </div>
            </div>
          </div>

        </form>
            <div id="leave-warning" class="alert alert-warning d-none mt-2" role="alert">
            <!-- Warning will be inserted here -->
          </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <div id="leaveWarning"
     class="alert alert-danger"
     style="display:none;">
</div>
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
          <div class="row mb-4" id="leaveRow">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="edit_ml" name="ml" value="{{ $medicalLeave }}" readonly />
                <label for="ml"><i class="mdi mdi-hospital-box-outline"></i> Available Medical Leave</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="edit_cl" name="cl" value="{{ $casualLeave }}" readonly />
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
                  @foreach($leaveTypes as $leaveType)
                    <option value="{{ $leaveType->id }}">{{ $leaveType->name }}</option>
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
        document.getElementById('device_id').value = "0";
        document.getElementById('shift_id').value = "0";
        document.getElementById('group_id').value = "0";
        document.getElementById('role_id').value = "0";
        document.getElementById('department_id').value = "0";
        document.getElementById('user_id').value = "0";
        document.getElementById('leave_type_f').value = "0";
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

function calculateDays(fromDate, toDate)
{
    if (!fromDate || !toDate) {
        return 0;
    }


    const from = new Date(fromDate);
    const to = new Date(toDate);


    if (
        isNaN(from.getTime()) ||
        isNaN(to.getTime())
    ) {
        return 0;
    }


    if (to < from) {
        return 0;
    }


    return Math.floor(
        (
            to - from
        ) /
        (
            1000 * 60 * 60 * 24
        )
    ) + 1;
}


function showWarning(message)
{
    $('#leaveWarning')
        .html(message)
        .show();
}


function hideWarning()
{
    $('#leaveWarning')
        .html('')
        .hide();
}


function validateLeaveDays()
{

    const employee =
        $('#ot_employee').val();


    const leaveType =
        $('#leave_type').val();


    const leaveFrom =
        $('#leave_from').val();


    const leaveTo =
        $('#leave_to').val();


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE
    |--------------------------------------------------------------------------
    */

    if (!employee) {

        hideWarning();

        return false;
    }


    /*
    |--------------------------------------------------------------------------
    | LEAVE DETAILS
    |--------------------------------------------------------------------------
    */

    if (
        !leaveFrom ||
        !leaveTo ||
        !leaveType
    ) {

        hideWarning();

        return true;
    }


    /*
    |--------------------------------------------------------------------------
    | DAYS
    |--------------------------------------------------------------------------
    */

    const totalDays =
        calculateDays(
            leaveFrom,
            leaveTo
        );


    if (totalDays <= 0) {

        showWarning(
            'Please select a valid leave date range.'
        );

        return false;
    }


    /*
    |--------------------------------------------------------------------------
    | MEDICAL LEAVE
    |--------------------------------------------------------------------------
    |
    | 6 = Medical Leave
    |
    */

    if (leaveType == 6) {

        const ml =
            parseFloat(
                $('#ml').val()
            ) || 0;


        if (totalDays > ml) {

            showWarning(
                'You have selected ' +
                totalDays +
                ' day(s), but this employee has only ' +
                ml +
                ' Medical Leave day(s) available.'
            );

            return false;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | CASUAL LEAVE
    |--------------------------------------------------------------------------
    |
    | 7 = Casual Leave
    |
    */

    if (leaveType == 7) {

        const cl =
            parseFloat(
                $('#cl').val()
            ) || 0;


        if (totalDays > cl) {

            showWarning(
                'You have selected ' +
                totalDays +
                ' day(s), but this employee has only ' +
                cl +
                ' Casual Leave day(s) available.'
            );

            return false;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | VALID
    |--------------------------------------------------------------------------
    */

    hideWarning();

    return true;
}


/*
|--------------------------------------------------------------------------
| VALIDATE WHEN VALUES CHANGE
|--------------------------------------------------------------------------
*/

$(document).on(
    'change',
    '#ot_employee, #leave_type, #leave_from, #leave_to',
    function () {

        validateLeaveDays();

    }
);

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
            let userID = row.getAttribute('data-user_id');
            let authID = @json(auth()->user()->emp_id);

            document.getElementById('edit_leave_from').value = leaveFrom;
            document.getElementById('edit_leave_to').value = leaveTo;
            document.getElementById('edit_reason').value = reason;
            document.getElementById('edit_note').value = note;
            document.getElementById('edit_leave_type').value = leaveType;
            document.getElementById('id').value = id;

            const leaveRow = document.getElementById("leaveRow");
            // Disable or enable Update button based on status
            const updateBtn = document.querySelector('#leaveRequestModal .modal-footer button[type="submit"]');
            if (status === 9 || status === 11) {
                updateBtn.disabled = true;
            } else {
                updateBtn.disabled = false;
            }

            if (userID != authID) {
              leaveRow.style.display = "none"; // hide the entire row
              updateBtn.disabled = true;
            } else {
              leaveRow.style.display = "flex"; // or "" to reset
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
                    url: "{{ route('request-leave-status-update') }}",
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

$(document).ready(function () {

    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE CHANGE
    |--------------------------------------------------------------------------
    */

    $('#ot_employee').on('change', function () {

        let employeeId = $(this).val();


        /*
        |--------------------------------------------------------------------------
        | RESET
        |--------------------------------------------------------------------------
        */

        $('#ml').val(0);
        $('#cl').val(0);

        $('#employeeLeaveError')
            .hide()
            .text('');


        /*
        |--------------------------------------------------------------------------
        | NO EMPLOYEE
        |--------------------------------------------------------------------------
        */

        if (!employeeId) {

            $('#employeeLeaveLoading').hide();

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | LOADING
        |--------------------------------------------------------------------------
        */

        $('#employeeLeaveLoading').show();


        /*
        |--------------------------------------------------------------------------
        | AJAX
        |--------------------------------------------------------------------------
        */

        $.ajax({

            url: "{{ route('get-employee-leave-balance', ':employeeId') }}"
                    .replace(':employeeId', employeeId),

            type: "GET",

            dataType: "json",


            /*
            |--------------------------------------------------------------------------
            | SUCCESS
            |--------------------------------------------------------------------------
            */

            success: function (response) {

                $('#employeeLeaveLoading').hide();


                if (response.success) {

                    /*
                    |--------------------------------------------------------------
                    | SET ML
                    |--------------------------------------------------------------
                    */

                    $('#ml').val(
                        response.medicalLeave
                    );


                    /*
                    |--------------------------------------------------------------
                    | SET CL
                    |--------------------------------------------------------------
                    */

                    $('#cl').val(
                        response.casualLeave
                    );


                    /*
                    |--------------------------------------------------------------
                    | REVALIDATE CURRENT LEAVE SELECTION
                    |--------------------------------------------------------------
                    */

                    if (
                        typeof validateLeaveDays ===
                        'function'
                    ) {

                        validateLeaveDays();
                    }

                } else {

                    $('#ml').val(0);
                    $('#cl').val(0);

                    $('#employeeLeaveError')
                        .text(
                            response.message ||
                            'Unable to fetch leave balance.'
                        )
                        .show();
                }

            },


            /*
            |--------------------------------------------------------------------------
            | ERROR
            |--------------------------------------------------------------------------
            */

            error: function (xhr) {

                $('#employeeLeaveLoading').hide();

                $('#ml').val(0);
                $('#cl').val(0);


                let message =
                    'Unable to fetch employee leave balance.';


                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {

                    message =
                        xhr.responseJSON.message;
                }


                $('#employeeLeaveError')
                    .text(message)
                    .show();

            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | IF EMPLOYEE ALREADY SELECTED
    |--------------------------------------------------------------------------
    */

    let selectedEmployee =
        $('#ot_employee').val();


    if (selectedEmployee) {

        $('#ot_employee').trigger('change');
    }

});

</script>

@endsection

