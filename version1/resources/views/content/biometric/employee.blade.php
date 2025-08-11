@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Employee')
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
            <p class="text-heading mb-1">Total User</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-account-group-outline  mdi-36px"></div>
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
            <p class="text-heading mb-1">Active User</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$activeCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-account-tie-outline mdi-36px scaleX-n1"></div>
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
            <p class="text-heading mb-1">In Active</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$inActiveCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-account-tie-outline mdi-36px"></div>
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
            <p class="text-heading mb-1">Login</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$loginCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-account-tie-outline mdi-36px"></div>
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
        <form method="GET" action="{{ route('employee') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-2 pb-1 gap-2 gap-md-0 gx-2">

                <div class="col-md-3 user_plan">
                <select id="device_id" name="device_id" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Device</option>
                    @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->device_id }}
                            </option>
                    @endforeach
                </select>
                </div>
                <div class="col-md-3 user_plan">
                <select id="shift_id" name="shift_id" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Shift</option>
                    @foreach($shifts as $shift)
                            <option value="{{ $shift->id }}" {{ request('shift_id') == $shift->id ? 'selected' : '' }}>
                                {{ $shift->shift }}
                            </option>
                    @endforeach
                </select>
                </div>
                <div class="col-md-3 user_plan">
                <select id="group_id" name="group_id" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Group</option>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
                </div>
                <!-- Client Filter -->
                <div class="col-md-3 user_status">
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
            <select id="role_id" name="role_id" class="form-select text-capitalize" onchange="this.form.submit()">
                <option value="">Select Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                        {{ $role->role }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Date Range -->
        <div class="col-md-3">
            <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
        </div>

        <!-- Search -->
        <div class="col-md-3">
            <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
        </div>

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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">User ID</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Employee Code</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Email</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Mobile No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Base Salary</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Role</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Department</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Device ID</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Shift</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Group</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($userList as $index => $user)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $user->id }}" 
            data-userID="{{ $user->user_id}}"
            data-name="{{ $user->name }}" 
            data-mobileNo = "{{ $user->mobile_no }}" 
            data-email="{{ $user->email}}"
            data-address="{{ $user->address}}" 
            data-department="{{ $user->department }}"
            data-empCode="{{ $user->employee_code }}"
            data-pan="{{ $user->pan_no }}"
            data-created="{{ $user->created_at }}" 
            data-updated="{{ $user->updated_at }}" 
            data-roleID = "{{ $user->role_id }}"
            data-deviceID="{{ $user->device_id }}"
            data-shiftID="{{ $user->shift_id }}"
            data-groupID="{{ $user->group_id }}"
            data-role="{{ $user->roleInfo->role ?? '' }}"
            data-device="{{ $user->deviceInfo->device_id ?? '' }}"
            data-shift="{{ $user->shiftInfo->shift ?? '' }}"
            data-group="{{ $user->groupInfo->name ?? '' }}"

            data-baseSalary="{{ $user->base_salary }}"
            data-pf="{{ $user->pf }}"
            data-esi="{{ $user->esi }}"
            data-pt="{{ $user->pt }}"
            data-tds="{{ $user->tds }}"
            data-lwp="{{ $user->lwp }}"
            data-ml="{{ $user->ml }}"

            data-ot="{{ $user->ot }}"
            data-ot_rate="{{ $user->ot_rate }}"
            data-ed="{{ $user->ed }}"
            data-ed_rate="{{ $user->ed_rate }}"

            @foreach ( $user->bankInfo as $bank )
            data-bank-name = "{{ $bank->name }}"
            data-ac-no = "{{ $bank->ac_no }}"
            data-ifsc-code = "{{ $bank->ifsc }}"
            data-branch = "{{ $bank->branch }}"
            data-address-bank = "{{ $bank->address }}"
            data-bank-id = "{{ $bank->id }}"
            @endforeach
          >
            
          <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="hover-link mdi mdi-account view-details " style="cursor:pointer;" title="Employee"></i>
                  <i class="hover-link mdi mdi-cash salary-details " style="cursor:pointer;" title="Payment"></i>  
                  <i class="hover-link mdi mdi-bank bank-details " style="cursor:pointer;" title="Bank"></i> 
                  <i class="hover-link mdi mdi-clock-plus-outline ot-details " style="cursor:pointer;" title="Over Time"></i>
                  
                   @if($user->login == 0)
                      <i class="hover-link mdi mdi-login give-login" 
                        style="cursor:pointer;" 
                        title="Give Login" 
                        data-id="{{ $user->id }}" 
                        data-login="1"></i>
                  @else
                      <i class="hover-link mdi mdi-logout remove-login" 
                        style="cursor:pointer;" 
                        title="Remove Login" 
                        data-id="{{ $user->id }}" 
                        data-login="0"></i>
                  @endif
              </div>
 
                <td style="text-align: center;">
                    {{ ($userList->currentPage() - 1) * $userList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $user->statusInfo->color }};" 
                          onclick="openStatusModal('{{ $user->id }}','{{$user->status}}')">
                          {{ $user->statusInfo->name }}
                      </span>
                  </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->user_id }}</td>  
                <td style="min-width: 150px; max-width: 100%;">
                    <a href="#"   
                      class="hover-link">
                        {{ $user->name }}
                    </a>
                </td>
                
                <td style="min-width: 150px; max-width: 100%;">{{ $user->employee_code }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->email }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->mobile_no }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->base_salary }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->roleInfo->role ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->departmentInfo->name ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->deviceInfo->device_id ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->shiftInfo->shift ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->groupInfo->name ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($user->created_at)->format($settings->dateFormate) }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->updated_at ? Carbon::parse($user->updated_at)->format($settings->dateFormate) : '' }}</td>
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
    $currentPage = $userList->currentPage();
    $lastPage = $userList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $userList->firstItem() }}</strong> to <strong>{{ $userList->lastItem() }}</strong> of <strong>{{ $userList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $userList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $userList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $userList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $userList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $userList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="salaryModalLabel">Salary Details</h5>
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
        <h5 class="modal-title" id="bankModalLabel">Bank Details</h5>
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

<div class="modal fade" id="otModal" tabindex="-1" aria-labelledby="otModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="otModalLabel">Over Time</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
  <form id="ot-form">
    @csrf
    <input type="hidden" class="form-control" id="ot_id" name="id" value="0" />

    <!-- OT Row -->
    <div class="row mb-2">
      <div class="col-md-6 mb-2">
        <div class="form-floating form-floating-outline">
          <input type="number" step="0.01" class="form-control" id="ot" name="ot" placeholder="2.30" required />
          <label for="ot"><i class="mdi mdi-timetable"></i> Over Time / Month Allowed</label>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-floating form-floating-outline">
          <input type="number" step="0.01" class="form-control" id="ot_rate" name="ot_rate" placeholder="100" required />
          <label for="ot_rate"><i class="mdi mdi-cash-clock"></i> Rate Per Hour (OT)</label>
        </div>
      </div>
    </div>

    <!-- Extra Day Row -->
    <div class="row mb-2">
      <div class="col-md-6 mb-2">
        <div class="form-floating form-floating-outline">
          <input type="number" step="1" class="form-control" id="ed" name="ed" placeholder="10" required />
          <label for="ed"><i class="mdi mdi-calendar-plus-outline"></i> Extra Day / Month Allowed</label>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-floating form-floating-outline">
          <input type="number" step="0.01" class="form-control" id="ed_rate" name="ed_rate" placeholder="200" required />
          <label for="ed_rate"><i class="mdi mdi-currency-inr"></i> Rate Per Hour (Extra Day)</label>
        </div>
      </div>
    </div>
  </form>
</div>
      <div class="modal-footer">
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
            document.getElementById('userModalLabel').innerText = `Employee-Details: ${userID}`;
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
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ot-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let id = row.getAttribute('data-id');
            let ot = row.getAttribute('data-ot');
            let ot_rate = row.getAttribute('data-ot_rate');
            let ed = row.getAttribute('data-ed');
            let ed_rate = row.getAttribute('data-ed_rate');

            document.getElementById('ot_id').value = id;
            document.getElementById('ot').value = ot;
            document.getElementById('ot_rate').value = ot_rate;
            document.getElementById('ed').value = ed;
            document.getElementById('ed_rate').value = ed_rate;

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
                    url: "{{ route('employee-ot-update') }}",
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
                showLoader();
                $.ajax({
                    url: "{{ route('employee-status-update') }}",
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
    // Click event for both Login/Logout icons
    $(document).on('click', '.give-login, .remove-login', function () {
        const userId = $(this).data('id');
        const loginValue = $(this).data('login');
        const actionText = loginValue == 1 ? 'Give Login Access' : 'Remove Login access';

        Swal.fire({
            title: `Are you sure`,
            text: `You want to ${actionText}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, proceed!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                showLoader();
                $.ajax({
                    url: "{{ route('employee-login-update') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: userId,
                        login: loginValue
                    },
                    
                    success: function (response) {
                        if (response.success) {
                          hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 2000);
                        } else {
                          hideLoader();
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                        }
                    },
                    error: function (xhr) {
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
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

@endsection

