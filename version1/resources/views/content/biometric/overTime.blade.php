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
            <select id="ot_type_f" name="ot_type_f" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select OT Type</option>
                    @foreach($otTypes as $otType)
                            <option value="{{ $otType->id }}" {{ request('ot_type_f') == $otType->id ? 'selected' : '' }}>
                                {{ $otType->name }}
                            </option>
                    @endforeach
                </select>
            <label for="leave_type_f"><i class="mdi mdi-clock-outline"></i> OT Types</label>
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Employee</th>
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
                  <!-- <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $otRquest->id }}" data-type="user"></i> -->
              </div>
 
                <td style="text-align: center;">
                    {{ ($otRquestList->currentPage() - 1) * $otRquestList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $otRquest->statusInfo->color }};"
                          onclick="openStatusModal('{{ $otRquest->id }}','{{$otRquest->status}}')">
                          {{ $otRquest->statusInfo->name }}
                      </span>
                  </td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($otRquest->ot_date)->format("d-m-Y") }}</td>  
                <td style="min-width: 150px; max-width: 100%;">{{ $otRquest->userInfo->name }}</td>

                <td style="min-width: 150px; max-width: 100%;">
                    @if ($otRquest->ot_type == 13)
                        {{ Carbon::parse($otRquest->over_time_from)->format("h:i A") }} - {{ Carbon::parse($otRquest->over_time_to)->format("h:i A") }}
                    @else
                        -
                    @endif
                </td>

                <td style="min-width: 150px; max-width: 100%;">{{ $otRquest->otTypeInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">
                  @if ($otRquest->ot_type == 13)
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
           <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <select id="ot_employee" name="ot_employee" class="form-select text-capitalize" required>
                  <option value="">Select Employee</option>
                  @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} - {{ $user->employee_code }}
                </option>
            @endforeach
                </select>
                <label for="ot_type"><i class="mdi mdi-briefcase-clock-outline"></i> OT Type</label>
              </div>
            </div>
          </div>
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
                <select id="ot_type" name="ot_type" class="form-select text-capitalize" required>
                  <option value="">Select OT Type</option>
                  @foreach($otTypes as $otType)
                    <option value="{{ $otType->id }}">{{ $otType->name }}</option>
                  @endforeach
                </select>
                <label for="ot_type"><i class="mdi mdi-briefcase-clock-outline"></i> OT Type</label>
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
        <div id="ot-warning" class="alert alert-warning d-none mt-2" role="alert">
          <!-- Warning will be inserted here -->
        </div>
      </div>

      <div class="modal-footer" id="ot-modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="tenant-form">Submit</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="otModal" tabindex="-1" aria-labelledby="otLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">OT Request Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="ot-form">
          @csrf

          <input type="hidden" class="form-control" id="id" name="id" value="0" required/>

          <!-- Available Leaves -->
          <div class="row mb-4" id="edit-ot-taken-row">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="edit_ota" name="ota" value="{{ $overTime }}" readonly />
                <label for="edit_ota"><i class="mdi mdi-timer-outline"></i> Available OT Hours</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="edit_eda" name="eda" value="{{ $extraDay }}" readonly />
                <label for="edit_eda"><i class="mdi mdi-calendar-multiple-check"></i> Available Extra Days</label>
              </div>
            </div>
          </div>

          <!-- OT Type -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <select id="edit_ot_type" name="ot_type" class="form-select text-capitalize" required>
                  <option value="">Select OT Type</option>
                  @foreach($otTypes as $otType)
                    <option value="{{ $otType->id }}">{{ $otType->name }}</option>
                  @endforeach
                </select>
                <label for="edit_ot_type"><i class="mdi mdi-briefcase-clock-outline"></i> OT Type</label>
              </div>
            </div>
          </div>

          <!-- OT Date -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control" id="edit_ot_date" name="ot_date" placeholder="OT Date" required/>
                <label for="edit_ot_date"><i class="mdi mdi-calendar-range-outline"></i> OT Date</label>
              </div>
            </div>
          </div>

          <!-- OT From & To (converted to time) -->
          <div class="row mb-4" id="edit_ot-time-row">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="time" class="form-control" id="edit_over_time_from" name="over_time_from" required />
                <label for="edit_over_time_from"><i class="mdi mdi-clock-start"></i> OT From</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="time" class="form-control" id="edit_over_time_to" name="over_time_to" required />
                <label for="edit_over_time_to"><i class="mdi mdi-clock-end"></i> OT To</label>
              </div>
            </div>
          </div>
        </form>

        <!-- Warning Area -->
        <div id="edit_ot-warning" class="alert alert-warning d-none mt-2" role="alert">
          <!-- Warning will be inserted here -->
        </div>
      </div>

      <div class="modal-footer" id="edit_ot-modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="ot-form">Update</button>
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
  $(document).ready(function () {
    $('#ot_type').on('change', function () {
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
    $('#edit_ot_type').on('change', function () {
      var selectedType = $(this).val();

      if (selectedType == 12) {
        $('#edit_ot-time-row').hide();
        $('#edit_over_time_from, #edit_over_time_to').prop('required', false);
      } else {
        $('#edit_ot-time-row').show();
        $('#edit_over_time_from, #edit_over_time_to').prop('required', true);
      }
    });
  });
</script>


<script>
$(document).ready(function () {

    $('#over_time_from, #over_time_to, #ot_type, #ot_employee')
        .on('change', function () {

            checkOTValidation();

        });


    function checkOTValidation() {

        const employee = $('#ot_employee').val();

        const otType = $('#ot_type').val();

        const otFrom = $('#over_time_from').val();

        const otTo = $('#over_time_to').val();

        const ota = parseFloat($('#ota').val()) || 0;

        const eda = parseInt($('#eda').val()) || 0;

        const $warning = $('#ot-warning');

        const $footer = $('#ot-modal-footer');


        // Reset
        $warning
            .addClass('d-none')
            .text('');

        $footer.removeClass('d-none');


        /*
        |--------------------------------------------------------------------------
        | Employee Required
        |--------------------------------------------------------------------------
        */

        if (!employee) {

            $warning
                .removeClass('d-none')
                .text('Please select an employee.');

            $footer.addClass('d-none');

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | OT Type Required
        |--------------------------------------------------------------------------
        */

        if (!otType) {

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | EXTRA DAY
        |--------------------------------------------------------------------------
        */

        if (otType == 12) {

            if (eda <= 0) {

                $warning
                    .removeClass('d-none')
                    .text('No available Extra Days.');

                $footer.addClass('d-none');

                return;
            }

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | OT HOURS
        |--------------------------------------------------------------------------
        */

        if (otType == 13) {

            if (ota <= 0) {

                $warning
                    .removeClass('d-none')
                    .text('No available OT Hours.');

                $footer.addClass('d-none');

                return;
            }


            // Need From & To
            if (!otFrom || !otTo) {

                return;
            }


            const from = new Date(
                `1970-01-01T${otFrom}:00`
            );

            const to = new Date(
                `1970-01-01T${otTo}:00`
            );


            // To must be greater than From
            if (to <= from) {

                $warning
                    .removeClass('d-none')
                    .text('OT To must be later than OT From.');

                $footer.addClass('d-none');

                return;
            }


            // Calculate requested hours
            const diffMs = to - from;

            const diffHrs =
                diffMs / (1000 * 60 * 60);


            /*
            |--------------------------------------------------------------------------
            | Check Available OT
            |--------------------------------------------------------------------------
            */

            if (diffHrs > ota) {

                $warning
                    .removeClass('d-none')
                    .text(
                        `Over Time requested (${diffHrs.toFixed(2)} hours) exceeds available OT hours (${ota.toFixed(2)} hours).`
                    );

                $footer.addClass('d-none');

                return;
            }
        }

    }

});
</script>

<script>
  $(document).ready(function () {

    // Validate when OT time or OT type is changed
    $('#edit_over_time_from, #edit_over_time_to, #edit_ot_type').on('change', function () {
      checkOTValidation();
    });

    function checkOTValidation() {
      const otType = $('#ledit_ot_type').val();
      const otFrom = $('#edit_over_time_from').val();
      const otTo = $('#edit_over_time_to').val();
      const ota = parseFloat($('#edit_ota').val()) || 0;
      const eda = parseInt($('#edit_eda').val()) || 0;
      const $warning = $('#edit_ot-warning');
      const $footer = $('#edit_ot-modal-footer');

      $warning.addClass('d-none').text(''); // reset warning
      $footer.removeClass('d-none');

      // If OT Type is 12 and no Extra Days left
      if (otType == 12 && eda <= 0) {
        $warning.removeClass('d-none').text('No available Extra Days.');
        $footer.addClass('d-none');
        return;
      }

      // Skip if OT From or To not selected
      if (!otFrom || !otTo || otType != 13) return;

      const from = new Date(`1970-01-01T${otFrom}:00`);
      const to = new Date(`1970-01-01T${otTo}:00`);

      // If OT To is before OT From
      if (to <= from) {
        $warning.removeClass('d-none').text('OT To must be later than OT From.');
        $footer.addClass('d-none');
        return;
      }

      // Calculate duration in hours
      const diffMs = to - from;
      const diffHrs = diffMs / (1000 * 60 * 60); // in decimal hours

      // Check if exceeds available OT hours
      if (diffHrs > ota) {
        $warning.removeClass('d-none').text(`Over Time requested (${diffHrs.toFixed(2)} hours) exceeds available OT hours (${ota} hours).`);
        $footer.addClass('d-none');
      }
    }
  });
</script>




<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            let ot_type = row.getAttribute('data-ot_type');
            let ot_date = row.getAttribute('data-ot_date');
            let otFrom = row.getAttribute('data-otFrom');
            let otTo = row.getAttribute('data-otTo');
            let ed = row.getAttribute('data-ed');
            let status = parseInt(row.getAttribute('data-status'));
            let id = row.getAttribute('data-id');
            let authID = @json(auth()->user()->emp_id);
            let userID = row.getAttribute('data-user_id');
      
            otFrom = otFrom.slice(0, 5);
            otTo = otTo.slice(0, 5);
            document.getElementById('edit_ot_type').value = ot_type;
            document.getElementById('edit_over_time_from').value = otFrom;
            document.getElementById('edit_over_time_to').value = otTo;
            document.getElementById('edit_ot_date').value = ot_date;
            document.getElementById('id').value = id;

            // Disable or enable Update button based on status
            const $footer = $('#edit_ot-modal-footer');            
            if (status === 14 || status === 16) {
                $footer.addClass('d-none');
            } else {
                $footer.removeClass('d-none');
            }

            if (userID != authID) {
                $('#edit-ot-taken-row').hide();
                $footer.addClass('d-none');
            } else {
                $('#edit-ot-taken-row').show();
                $footer.removeClass('d-none');
            }

            if (ot_type == 12) {
              $('#edit_ot-time-row').hide();
              $('#edit_over_time_from, #edit_over_time_to').prop('required', false);

            }
            else{
              $('#edit_ot-time-row').show();
              $('#edit_over_time_from, #edit_over_time_to').prop('required', true);

            }
             
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('otModal'), {});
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
                    url: "{{ route('request-ot-create') }}",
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
    $('#ot-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#ot-form').on('submit', function (e) {
        e.preventDefault();
      
        $('#otModal').modal('hide');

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
                    url: "{{ route('request-ot-update') }}",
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
                    url: "{{ route('request-ot-status-update') }}",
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

    $('#ot_employee').on('change', function () {

        let employeeId = $(this).val();

        // Reset values
        $('#ota').val('0');
        $('#eda').val('0');

        // No employee selected
        if (!employeeId) {
            return;
        }

        // Show loading
        $('#ota').val('Loading...');
        $('#eda').val('Loading...');

        $.ajax({
            url: "{{ route('employee-ot-balance') }}",
            type: "GET",
            data: {
                employee_id: employeeId
            },

            success: function (response) {

                if (response.success) {

                    $('#ota').val(response.ot_hours);
                    $('#eda').val(response.extra_days);

                } else {

                    $('#ota').val('0');
                    $('#eda').val('0');

                    $('#ot-warning')
                        .removeClass('d-none')
                        .text(response.message || 'Unable to fetch employee OT balance.');
                }
            },

            error: function (xhr) {

                $('#ota').val('0');
                $('#eda').val('0');

                let message = 'Unable to fetch employee OT balance.';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                $('#ot-warning')
                    .removeClass('d-none')
                    .text(message);
            }
        });
    });

});
</script>

@endsection

