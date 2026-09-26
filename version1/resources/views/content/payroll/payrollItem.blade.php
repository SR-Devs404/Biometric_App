@php
use Carbon\Carbon;
use App\Helpers\NumberFormatter;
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
  max-width: 800px; /* Adjust this value as needed */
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
    <button class="btn btn-primary" type="button"  onclick="window.location.href='{{ url('pay-roll') }}'">Go Back</button>
    <button class="btn btn-warning" type="button" onclick="location.reload()">Refresh</button>
</div>
<div class="row g-4 mb-6">

  <!-- Total Employee -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Total Salary</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalSalary) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <i class="mdi mdi-cash-multiple mdi-36px"></i>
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
            <p class="text-heading mb-1">Base Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalBase) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <i class="mdi mdi-cash mdi-36px"></i>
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
            <p class="text-heading mb-1">OverTime Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalOt) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <i class="mdi mdi-clock-outline mdi-36px"></i>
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
            <p class="text-heading mb-1">ExtraDay Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalEd) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-info rounded">
              <i class="mdi mdi-calendar-plus mdi-36px"></i>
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
            <p class="text-heading mb-1">PF Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalPf) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <i class="mdi mdi-bank mdi-36px"></i>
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
            <p class="text-heading mb-1">ESI Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalEsi) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-secondary rounded">
              <i class="mdi mdi-hospital-building mdi-36px"></i>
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
            <p class="text-heading mb-1">TDS Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalTds) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <i class="mdi mdi-percent mdi-36px"></i>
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
                    <p class="text-heading mb-1">PT Amount</p>
                    <div class="d-flex align-items-center">
                        <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalPt) }}</h4>
                    </div>
                </div>
                <div class="avatar">
                    <div class="avatar-initial bg-label-warning rounded">
                        <i class="mdi mdi-file-percent mdi-36px"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

{{-- NEW: Basic / DA / Allowances / Advance summary row --}}
<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Basic Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalBasic) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <i class="mdi mdi-cash-100 mdi-36px"></i>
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
            <p class="text-heading mb-1">DA Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalDa) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <i class="mdi mdi-chart-line mdi-36px"></i>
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
            <p class="text-heading mb-1">Allowances (Conv+Med+HRA)</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalConveyance + $totalMedical + $totalHra) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-info rounded">
              <i class="mdi mdi-home-city-outline mdi-36px"></i>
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
            <p class="text-heading mb-1">Advance Deducted</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{NumberFormatter::formatIndian($totalAdvance) }}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <i class="mdi mdi-cash-minus mdi-36px"></i>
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
        <form method="GET" action="{{ route('payroll-items', $id) }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-2 pb-1 gap-2 gap-md-0 gx-2">
    <!-- Branch -->
    <div class="col-md-4 user_plan">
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
    <div class="col-md-4 user_plan">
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
    <div class="col-md-4 user_plan">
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

            {{-- NEW: Status filter row --}}
            <div class="d-flex justify-content-between align-items-center row pt-2 pb-1 gap-2 gap-md-0 gx-2">
                <div class="col-md-4 user_status">
                    <div class="form-floating form-floating-outline">
                        <select id="status_id" name="status_id" class="form-select text-capitalize" onchange="this.form.submit()">
                            <option value="0">Select Status</option>
                            {{-- NOTE: confirm actual status values/labels with the client — placeholder Active/Inactive assumed from employees.status default of 1 --}}
                            <option value="1" {{ request('status_id') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="2" {{ request('status_id') == '2' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <label for="status_id"><i class="mdi mdi-account-check-outline"></i> Status</label>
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
        <div class="col-md-4">
           <div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="mdi mdi-file-excel-outline"></i> Export
    </button>
    <ul class="dropdown-menu" aria-labelledby="exportDropdown">
        <li>
    {{-- FIXED: route param is prId (matches Route::get('/export-payroll/{prId}')), and filters now passed as query string --}}
    <a class="dropdown-item" href="{{ route('export-payroll-excel', [
          'prId' => $id,
          'device_id' => request('device_id') ?? 0,
          'shift_id' => request('shift_id') ?? 0,
          'group_id' => request('group_id') ?? 0,
          'role_id' => request('role_id') ?? 0,
          'user_id' => request('user_id') ?? 0,
          'department_id' => request('department_id') ?? 0,
          'status_id' => request('status_id') ?? 0,
          'search' => request('search') ?? "",
      ]) }}">
          Salary Report (Excel)
    </a>
    </li>
    <li>
    {{-- NEW: Staff Salary Payment sheet export (Basic/DA/Allowances/ESI/EPF/Double Duty layout) --}}
    <a class="dropdown-item" href="{{ route('export-staff-payment', ['prId' => $id]) }}">
          Staff Salary Payment (Excel)
    </a>
    </li>    </ul>
</div>
        </div>

        <!-- Group Select -->
<div class="col-md-4">
    <div class="form-floating form-floating-outline">
        <select class="form-select text-capitalize" id="pageNo" name="pageNo" onchange="this.form.submit()">
            <option value="10" {{ !request()->has('pageNo') || request('pageNo') == '10' ? 'selected' : '' }}>10</option>
            <option value="25" {{ request('pageNo') == '25' ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('pageNo') == '50' ? 'selected' : '' }}>50</option>
            <option value="75" {{ request('pageNo') == '75' ? 'selected' : '' }}>75</option>
            <option value="100" {{ request('pageNo') == '100' ? 'selected' : '' }}>100</option>
        </select>
        <label for="pageNo"><i class="mdi mdi-format-list-numbered"></i> Page Count</label>
    </div>
</div>

        <!-- Date Range -->
        <!-- Date Range -->

<!-- Search -->
<div class="col-md-4">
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">PR From - To</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Employee Code</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Working Days</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Salary</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Gross Salary</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Deduction</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Base Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">OverTime Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">ExtraDay Amount</th>
                {{-- NEW: Basic/DA/Allowance columns --}}
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Basic Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">DA Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Conveyance</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Medical</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">HRA</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">PF Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">ESI Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">TDS Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">PT Amount</th>
                {{-- NEW: Advance column --}}
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Advance</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payrollList as $index => $payroll)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $payroll->id }}" 
            data-userID="{{ $payroll->user_id}}"
            data-prID="{{ $payroll->pr_id }}"
            data-prNo="{{ $payroll->payrollInfo->pr_no }}"
            data-name="{{ $payroll->userInfo->name ?? '' }}" 
            data-empCode="{{ $payroll->userInfo->employee_code ?? '' }}"
            data-base_amount="{{ $payroll->base_amount }}"
            data-basic_amount="{{ $payroll->basic_amount }}"
            data-da_amount="{{ $payroll->da_amount }}"
            data-conveyance_amount="{{ $payroll->conveyance_amount }}"
            data-medical_amount="{{ $payroll->medical_amount }}"
            data-hra_amount="{{ $payroll->hra_amount }}"
            data-pf_amount = "{{ $payroll->pf_amount }}"
            data-esi_amount="{{ $payroll->esi_amount }}"
            data-pt_amount="{{ $payroll->pt_amount }}"
            data-tds_amount="{{ $payroll->tds_amount }}"
            data-advance_amount="{{ $payroll->advance_amount }}"
            data-ot_amount="{{ $payroll->ot_amount}}"
            data-ed_amount="{{ $payroll->ed_amount}}"
            data-net_amount="{{ $payroll->net_amount}}"
            data-deduction_amount="{{ $payroll->deduction_amount}}"
            data-total_amount="{{ $payroll->total_amount}}"
            data-total_days="{{ $payroll->total_days}}"
            data-p_total_days="{{ $payroll->p_total_days}}"
            data-note="{{ $payroll->note }}"

    
          >
            
          <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="hover-link mdi mdi-eye view-details " style="cursor:pointer;" title="View"></i>
                  <i class="hover-link mdi mdi-pencil note-details " style="cursor:pointer;" title="Note"></i>
              </div>
 
                <td style="text-align: center;">
                    {{ ($payrollList->currentPage() - 1) * $payrollList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                
                  <td style="min-width: 150px; max-width: 100%;">
                      {{ Carbon::parse($payroll->payrollInfo->pr_from)->format("d-M-y") }} / {{ Carbon::parse($payroll->payrollInfo->pr_to)->format("d-M-y") }}
                  </td>
                <td style="min-width: 150px; max-width: 100%;">
                    <a href="#"   
                      class="hover-link">
                        {{ $payroll->userInfo->name }}
                    </a>
                </td>
                
                <td style="min-width: 150px; max-width: 100%;">{{ $payroll->userInfo->employee_code }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $payroll->p_total_days }} / {{ $payroll->total_days }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->net_amount) }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->total_amount) }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->deduction_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->base_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->ot_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->ed_amount)}}</td>
                {{-- NEW: Basic/DA/Allowance cells --}}
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->basic_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->da_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->conveyance_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->medical_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->hra_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->pf_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->esi_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->tds_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->pt_amount)}}</td>
                {{-- NEW: Advance cell --}}
                <td style="min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payroll->advance_amount)}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $payroll->createdByInfo->name ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $payroll->created_at ? Carbon::parse($payroll->created_at)->format($settings->dateFormate) : '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $payroll->updatedByInfo->name ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $payroll->updated_at ? Carbon::parse($payroll->updated_at)->format($settings->dateFormate) : '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>


<div class="modal fade" id="noteModal" tabindex="-1" aria-labelledby="noteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="noteModalLabel">Note</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="note-form">
          @csrf
          <input type="hidden" class="form-label" name="id" id="note_id" value="0">
          <div class="mb-4">
            <label for="note" class="form-label">Note</label>
            <textarea id="note" name="note" class="form-control" rows="3" placeholder="Enter Note"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="note-form">Update</button>
      </div>
    </div>
  </div>
</div>



<!-- Pagination -->
@php
    $currentPage = $payrollList->currentPage();
    $lastPage = $payrollList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $payrollList->firstItem() }}</strong> to <strong>{{ $payrollList->lastItem() }}</strong> of <strong>{{ $payrollList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $payrollList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $payrollList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $payrollList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $payrollList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $payrollList->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

</div>
<!-- Tenant Registration Modal -->


<div class="modal fade" id="prModal" tabindex="-1" aria-labelledby="prModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="prModalLabel">PayRoll Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
  <form id="pr-form">
    @csrf

    <input type="hidden" id="id" name="id" class="form-control id" value="0">

    <!-- First Row -->
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="form-floating form-floating-outline mb-4">
          <input type="text" class="form-control" id="name" name="name" placeholder="Name" value="" readonly/>
          <label for="name"><i class="mdi mdi-account-outline"></i> Name</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-floating form-floating-outline mb-4">
          <input type="text" class="form-control" id="emp_code" name="emp_code" placeholder="Employee Code" value="" readonly/>
          <label for="emp_code"><i class="mdi mdi-card-account-details-outline"></i> Employee Code</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-floating form-floating-outline mb-4">
          <input type="text" class="form-control" id="working_days" name="working_days" placeholder="Working Days" value="" readonly/>
          <label for="working_days"><i class="mdi mdi-calendar-check-outline"></i> Working Days</label>
        </div>
      </div>
    </div>

    <!-- Second Row -->
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="base_amount" name="base_amount" class="form-control" placeholder="Base Amount" value="0" required />
          <label for="base_amount"><i class="mdi mdi-cash"></i> Base Amount</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" class="form-control" id="ot_amount" name="ot_amount" placeholder="OverTime Amount" value="0" required />
          <label for="ot_amount"><i class="mdi mdi-clock-outline"></i> OverTime Amount</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" class="form-control" id="ed_amount" name="ed_amount" placeholder="ExtraDay Amount" value="0" required />
          <label for="ed_amount"><i class="mdi mdi-calendar-plus-outline"></i> ExtraDay Amount</label>
        </div>
      </div>
    </div>

    {{-- NEW: Basic / DA / Allowance row --}}
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="basic_amount" name="basic_amount" class="form-control" placeholder="Basic Amount" value="0" required />
          <label for="basic_amount"><i class="mdi mdi-cash-100"></i> Basic Amount</label>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="da_amount" name="da_amount" class="form-control" placeholder="DA Amount" value="0" required />
          <label for="da_amount"><i class="mdi mdi-chart-line"></i> DA Amount</label>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="conveyance_amount" name="conveyance_amount" class="form-control" placeholder="Conveyance" value="0" required />
          <label for="conveyance_amount"><i class="mdi mdi-bus"></i> Conveyance</label>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="medical_amount" name="medical_amount" class="form-control" placeholder="Medical" value="0" required />
          <label for="medical_amount"><i class="mdi mdi-medical-bag"></i> Medical</label>
        </div>
      </div>
    </div>

    <!-- Third Row -->
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="hra_amount" name="hra_amount" class="form-control" placeholder="HRA" value="0" required />
          <label for="hra_amount"><i class="mdi mdi-home-city-outline"></i> HRA</label>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" class="form-control" id="pf_amount" name="pf_amount" placeholder="PF Amount" value="0" required />
          <label for="pf_amount"><i class="mdi mdi-bank-outline"></i> PF Amount</label>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="esi_amount" name="esi_amount" class="form-control" placeholder="ESI Amount" value="0" required />
          <label for="esi_amount"><i class="mdi mdi-hospital-building"></i> ESI Amount</label>
        </div>
      </div>

      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="tds_amount" name="tds_amount" class="form-control" placeholder="TDS Amount" value="0" required />
          <label for="tds_amount"><i class="mdi mdi-percent-outline"></i> TDS Amount</label>
        </div>
      </div>
    </div>

    {{-- NEW: PT / Advance row --}}
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" class="form-control" id="pt_amount" name="pt_amount" placeholder="PT Amount" value="0" required />
          <label for="pt_amount"><i class="mdi mdi-file-percent-outline"></i> PT Amount</label>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="advance_amount" name="advance_amount" class="form-control" placeholder="Advance" value="0" required />
          <label for="advance_amount"><i class="mdi mdi-cash-minus"></i> Advance</label>
        </div>
      </div>
    </div>

    <!-- Fourth Row -->
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" id="gross_salary" name="gross_salary" class="form-control" placeholder="Gross Salary" value="0" required readonly />
          <label for="gross_salary"><i class="mdi mdi-cash-multiple"></i> Gross Salary</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" class="form-control" id="deduction_amount" name="deduction_amount" placeholder="Deduction" value="0" required readonly />
          <label for="deduction_amount"><i class="mdi mdi-minus-circle-outline"></i> Deduction</label>
        </div>
      </div>

      <div class="col-md-4">
        <div class="form-floating form-floating-outline mb-4">
          <input type="number" class="form-control" id="salary" name="salary" placeholder="Salary" value="0" required readonly />
          <label for="salary"><i class="mdi mdi-cash-check"></i> Salary</label>
        </div>
      </div>
    </div>

  </form>
</div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="pr-form">Update</button>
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
        document.getElementById('status_id').value = "0"; // NEW
        document.getElementById('pageNo').value = "10";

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
  function calculateSalary() {
    // Parse amounts (default to 0 if empty)
    let base = parseFloat(document.getElementById('base_amount').value) || 0;
    let ot   = parseFloat(document.getElementById('ot_amount').value) || 0;
    let ed   = parseFloat(document.getElementById('ed_amount').value) || 0;

    let pf      = parseFloat(document.getElementById('pf_amount').value) || 0;
    let esi     = parseFloat(document.getElementById('esi_amount').value) || 0;
    let tds     = parseFloat(document.getElementById('tds_amount').value) || 0;
    let pt      = parseFloat(document.getElementById('pt_amount').value) || 0;
    let advance = parseFloat(document.getElementById('advance_amount').value) || 0; // NEW

    // Calculate totals
    let gross = base + ot + ed;
    let deduction = pf + esi + tds + pt + advance; // CHANGED: advance now included
    let salary = gross - deduction;

    // Update fields
    document.getElementById('gross_salary').value = gross.toFixed(2);
    document.getElementById('deduction_amount').value = deduction.toFixed(2);
    document.getElementById('salary').value = salary.toFixed(2);
  }

  // Attach events (so when user types, calculation happens instantly)
  document.querySelectorAll('#base_amount, #ot_amount, #ed_amount, #pf_amount, #esi_amount, #tds_amount, #pt_amount, #advance_amount')
    .forEach(input => {
      input.addEventListener('input', calculateSalary);
    });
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
            let id = row.getAttribute('data-id');
            let userID = row.getAttribute('data-userID');
            let prID = row.getAttribute('data-prID');
            let prNo = row.getAttribute('data-prNo');
            let name = row.getAttribute('data-name');
            let empCode = row.getAttribute('data-empCode');
            let base_amount = row.getAttribute('data-base_amount');
            let basic_amount = row.getAttribute('data-basic_amount');
            let da_amount = row.getAttribute('data-da_amount');
            let conveyance_amount = row.getAttribute('data-conveyance_amount');
            let medical_amount = row.getAttribute('data-medical_amount');
            let hra_amount = row.getAttribute('data-hra_amount');
            let pf_amount = row.getAttribute('data-pf_amount');
            let esi_amount = row.getAttribute('data-esi_amount');
            let pt_amount = row.getAttribute('data-pt_amount');
            let tds_amount = row.getAttribute('data-tds_amount');
            let advance_amount = row.getAttribute('data-advance_amount');
            let ot_amount = row.getAttribute('data-ot_amount');
            let ed_amount = row.getAttribute('data-ed_amount');
            let net_amount = row.getAttribute('data-net_amount');
            let deduction_amount = row.getAttribute('data-deduction_amount');
            let total_amount = row.getAttribute('data-total_amount');
            let total_days = row.getAttribute('data-total_days');
            let p_total_days = row.getAttribute('data-p_total_days');
          
            document.getElementById('id').value = id;
            document.getElementById('name').value = name;
            document.getElementById('emp_code').value = empCode;
            document.getElementById('working_days').value = p_total_days + '/' + total_days;
            document.getElementById('base_amount').value = base_amount;
            document.getElementById('ot_amount').value = ot_amount;
            document.getElementById('ed_amount').value = ed_amount;

            document.getElementById('basic_amount').value = basic_amount;
            document.getElementById('da_amount').value = da_amount;
            document.getElementById('conveyance_amount').value = conveyance_amount;
            document.getElementById('medical_amount').value = medical_amount;
            document.getElementById('hra_amount').value = hra_amount;

            document.getElementById('pf_amount').value = pf_amount;
            document.getElementById('esi_amount').value = esi_amount;
            document.getElementById('tds_amount').value = tds_amount;
            document.getElementById('pt_amount').value = pt_amount;
            document.getElementById('advance_amount').value = advance_amount;

            document.getElementById('gross_salary').value = total_amount;
            document.getElementById('deduction_amount').value = deduction_amount;
            document.getElementById('salary').value = net_amount;
            
            

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('prModal'), {});
            modal.show();
        });
    });


});

</script>
  
<script>
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#pr-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#pr-form').on('submit', function (e) {
        e.preventDefault();
        $('#prModal').modal('hide');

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
                    url: "{{ route('pay-roll-item-update') }}",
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
    document.querySelectorAll('.note-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
            let note = row.getAttribute('data-note');
            
            document.getElementById('note_id').value = id;
            document.getElementById('note').value = note;
            


            
            var modal = new bootstrap.Modal(document.getElementById('noteModal'), {});
            modal.show();
        });
    });
});

</script>
<script>
$(document).ready(function () {
    $('#note-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#noteModal').modal('hide');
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
                    url: "{{ route('pay-roll-item-note-update') }}",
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
                                location.reload();
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                      hideLoader();
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                        setTimeout(() => {
                            location.reload();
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

@endsection