@extends('layouts/contentNavbarLayout')
@section('title', 'Ticket-Today')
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
<style>
  .otp-box {
  width: 50px;
  height: 55px;
  font-size: 1.5rem;
  border-radius: 10px;
  border: 1px solid #ccc;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.otp-box:focus {
  border-color: #007bff;
  box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
  outline: none;
}

</style>

<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Total Tickets</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalTicket}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-warehouse  mdi-36px"></div>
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
            <p class="text-heading mb-1">Total Completed</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$completed}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <div class="mdi mdi-package-variant mdi-36px scaleX-n1"></div>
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
            <p class="text-heading mb-1">Total Pending</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$pending}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-cart-off mdi-36px"></div>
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
            <p class="text-heading mb-1">Total Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalAmount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-timer-sand mdi-36px"></div>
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

            <!-- Reset Filters Button -->
            <button type="button" class="btn btn-danger ms-2" onclick="resetFilters()">Reset Filters</button>
        </div>
        <form method="GET" action="{{ route('stock-list-sr') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
            <input type="hidden" id="filter_menu_id" name="id" value="{{ $menuID }}">
            <div class="col-md-4 user_plan">
                <select id="ticket_client" name="ticket_client" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Client</option>
                    @foreach($dataList as $data)
                            <option value="{{ $data->contact_no }}" {{ request('ticket_client') == $data->contact_no ? 'selected' : '' }}>
                                {{ $data->client_name }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Client Filter -->
                <div class="col-md-4 user_role">
                <select id="ticket_employee" name="ticket_employee" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Employee</option>
                    @foreach($employeeList as $employee)
                            <option value="{{ $employee->id }}" {{ request('ticket_employee') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                    @endforeach
                </select>
                </div>
                
                <!-- Status Filter -->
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
                <div class="col-md-4"></div>
            </div>
    </div>
</div>

<div class="card" style="margin-top: -10px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <a href="{{ route('export-stock-sr', [
                    'category' => request('category'),
                    'stock_product' => request('stock_product'),
                    'status_id' => request('status_id'),
                    'filter_date_range' => request('filter_date_range'),
                    'search' => request('search')
                ]) }}" class="btn btn-secondary">
                    <i class="mdi mdi-file-excel-outline"></i> Export
            </a>
         </div>


        <div class="d-flex align-items-center">
            <!-- Single Date Field for Date Range -->
            
            <div class="ms-2">
                <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
            </div>
            <!-- Search Field -->
            <div class="ms-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
            </div>

            <!-- <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             Raise Ticket
           </button> -->
        </div>
    </div>
    </form>
    
  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th> 
                <th style="width: 18px; text-align: center;">S.NO</th>               
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Ticket Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Ticket No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Client</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Mobile No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Address</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Complaint</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Start Time</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">End Time</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Total Hours</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
    @foreach($ticketTaskList as $index => $ticketTask)
    <!-- Main row -->
    <tr class="clickable-row
         @if($ticketTask->status == 30 && $ticketTask->created_at->toDateString() == now()->toDateString()) 
            bg-light 
        @endif
        "
        data-id="{{ $ticketTask->id }}"
        data-client_name="{{ $ticketTask->ticketInfo->client_name }}"
        data-client_id="{{ $ticketTask->client_id }}"
        data-contact_no="{{ $ticketTask->ticketInfo->contact_no }}"
        data-ticketDate="{{ $ticketTask->ticketInfo->ticket_date}}"
        data-complaint="{{ $ticketTask->ticketInfo->complaint}}"
        data-totalHours="{{$ticketTask->total_time}}"
        data-assignedTo="{{$ticketTask->assignedToInfo->name ?? ''}}"
        data-address="{{$ticketTask->ticketInfo->address}}"
        data-mop="{{$ticketTask->mop}}"
        data-start="{{ $ticketTask->start ? \Carbon\Carbon::parse($ticketTask->start)->format('h:i A') : '' }}"
        data-end="{{ $ticketTask->end ? \Carbon\Carbon::parse($ticketTask->end)->format('h:i A') : '' }}"
        data-assignedToId="{{$ticketTask->assigned_to}}"

    >
        <td>
            <div class="circle-btn">
                <i class="mdi mdi-eye view-details" style="cursor:pointer; color: {{ $theme->hoverColor}};"></i>
                @if ($ticketTask->status == 32 || $ticketTask->status == 30)
                <i class="mdi mdi-play-circle start-task" style="cursor:pointer; color: green;" title="Start"></i>
                @endif
                <!-- @if ($ticketTask->status == 9)
                <i class="mdi mdi-pause-circle resume-ticket" style="cursor:pointer; color: blue;" title="Resume"></i>
                @endif -->
                <i class="mdi mdi-stop-circle stop-task" style="cursor:pointer; color: orange;" title="Stop"></i>
                <a href="#" id="googleMapLink">
                    <i class="mdi mdi-google-maps" style="cursor:pointer; color:#4285F4;" title="Get Directions"></i>
                </a>

            </div>
        </td>
        <td style="text-align: center;">
            {{ ($ticketTaskList->currentPage() - 1) * $ticketTaskList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
        </td>
        <td style="min-width: 150px; max-width: 100%;">
              <span 
                  class="badge status-badge" 
                  style="background-color: {{ $ticketTask->statusInfo->color }};" 
                  onclick="openStatusModal('{{ $ticketTask->id }}','{{$ticketTask->status}}')">
                  {{ $ticketTask->statusInfo->name }}
              </span>
          </td>

        <td style="min-width: 150px; max-width: 100%;">{{ \Carbon\Carbon::parse($ticketTask->ticketInfo->ticket_date)->format($settings->dateFormate) }}</td>
        <td style="min-width: 150px; max-width: 100%;">

                <i class="hover-link view-details" style="cursor:pointer;" title="View">
                  T-{{ $ticketTask->id }}
                </i>
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketTask->ticketInfo->client_name}}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketTask->ticketInfo->contact_no }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketTask->ticketInfo->address }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketTask->ticketInfo->complaint }}</td>
        <td style="min-width: 150px; max-width: 100%;"> {{ $ticketTask->start ? \Carbon\Carbon::parse($ticketTask->start)->format('h:i A') : '' }}</td>               
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketTask->end ? \Carbon\Carbon::parse($ticketTask->start)->format('h:i A') : '' }}</td>   
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketTask->total_time }}</td>                           
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketTask->createdByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ \Carbon\Carbon::parse($ticketTask->created_at)->format($settings->dateFormate) }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketTask->updatedByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ \Carbon\Carbon::parse($ticketTask->updated_at)->format($settings->dateFormate) }}</td>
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
          <input type="hidden" class="form-label" name="stock_id" id="stock-id" value="0"> 
          <div class="mb-4">
              <label for="role" class="form-label">Status</label>
              <select id="stock-status" name="status" class="form-select text-capitalize w-100">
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

<div class="modal fade" id="startModal" tabindex="-1" aria-labelledby="startModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="startModalLabel">Enter OTP</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body text-center">
        <form id="start-form">
          @csrf
          <input type="hidden" name="task_id" id="start-id" value="0">
          <input type="hidden" name="client_id" id="start-client" value="0">
          <input type="hidden" name="type" id="type" value="0">

          <div class="otp-input-wrapper d-flex justify-content-center gap-2 mt-3">
            <input type="text" maxlength="1" class="form-control text-center otp-box" name="otp[]" required>
            <input type="text" maxlength="1" class="form-control text-center otp-box" name="otp[]" required>
            <input type="text" maxlength="1" class="form-control text-center otp-box" name="otp[]" required>
            <input type="text" maxlength="1" class="form-control text-center otp-box" name="otp[]" required>
            <input type="text" maxlength="1" class="form-control text-center otp-box" name="otp[]" required>
          </div>
        </form>
      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="start-form">Submit</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="pauseModal" tabindex="-1" aria-labelledby="pauseModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pauseModalLabel">Pause Task</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="pause-form">
          @csrf
          <input type="hidden" class="form-label" name="task_id" id="pause-id" value="0"> 
          <div class="mb-4">
          <label for="reason" class="form-label">Reason</label>
            <textarea id="reason" name="reason" class="form-control" rows="3" placeholder="Enter Reason" required></textarea>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="cancel-form">Pause</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="stopModal" tabindex="-1" aria-labelledby="stopModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="stopModalLabel">Stop</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="stop-form">
          @csrf
          <input type="hidden" class="form-label" name="task_id" id="stop-id" value="0"> 
          <div class="mb-4" id="service-amount-group">
            <label for="service-amount" class="form-label">Service Amount</label>
            <input type="number" id="service-amount" name="service_amount" class="form-control" placeholder="Enter Service Amount">

            <label for="order-amount" class="form-label mt-3">Product Amount</label>
            <input type="number" id="order-amount" name="product_amount" class="form-control" placeholder="Enter Product Amount">
          </div>
          <div class="mb-4">
          <label for="task-note" class="form-label">Note</label>
            <textarea id="task-note" name="note" class="form-control" rows="3" placeholder="Enter Reason"></textarea>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="stop-form">Submit</button>
      </div>
    </div>
  </div>
</div>



<!-- Pagination -->
<!-- Pagination -->
@php
    $currentPage = $ticketTaskList->currentPage();
    $lastPage = $ticketTaskList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $ticketTaskList->firstItem() }}</strong> to <strong>{{ $ticketTaskList->lastItem() }}</strong> of <strong>{{ $ticketTaskList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $ticketTaskList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $ticketTaskList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $ticketTaskList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $ticketTaskList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $ticketTaskList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Ticket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf

          <div id="product-details-section">
            <input type="hidden" class="form-control" id="client_id" name="client_id" value="{{ $clientID }}" />
            <!-- First Row -->
            <div class="row mb-4">
                <datalist id="mobileSuggestions">
                  @foreach($dataList as $data)
                    <option value="{{ $data->contact_no }}">{{ $data->client_name }}</option>
                  @endforeach
                </datalist>
                <label for="mobile" class="form-label">Whatsapp No</label>
                <input type="text" list="mobileSuggestions" class="form-control" id="mobile" name="mobile" placeholder="Mobile No" required />
            </div>
            
            <div class="row mb-4">
                <label for="client" class="form-label">Name</label>
                <input type="text" class="form-control" id="client" name="client" placeholder="Client Name" required />
            </div>

            <div class="row mb-4">
                <label for="service_date" class="form-label">Service Date</label>
                <input type="date" class="form-control" id="service_date" name="service_date" required />
            </div>

            <div class="row mb-4">
                <label for="complaint" class="form-label">Complaint</label>
                <textarea id="complaint" name="complaint" class="form-control" rows="3" placeholder="Enter Complaint" required></textarea>
            </div>
            <div class="row mb-4">
                <label for="address" class="form-label">Address</label>
                <textarea id="address" name="address" class="form-control" rows="3" placeholder="Enter Address" required></textarea>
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

<div class="modal fade" id="ticketModal" tabindex="-1" aria-labelledby="ticketModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ticketModalLabel">Ticket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="ticket-form">
          @csrf
          <input type="hidden" class="form-control" id="id" name="id" value="" />
          
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="ticket-mobile" name="mobile" value="" readonly />
                <label for="ticket-mobile"><i class="mdi mdi-phone"></i> Mobile</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="ticket-client" name="client" value="" readonly />
                <label for="ticket-client"><i class="mdi mdi-account"></i> Client</label>
              </div>
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="date" class="form-control" id="ticket-service_date" name="service_date" />
                <label for="ticket-service_date"><i class="mdi mdi-calendar-clock"></i> Service Date</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="ticket-assigned_to" name="assigned_to" readonly />
                <label for="ticket-assigned_to"><i class="mdi mdi-account-settings-outline"></i> Assigned To</label>
              </div>
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-md-4">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="ticket-total_hours" name="total_hours" readonly />
                <label for="ticket-total_hours"><i class="mdi mdi-clock"></i> Total Hours</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="ticket-total_amount" name="total_amount" readonly />
                <label for="ticket-total_amount"><i class="mdi mdi-currency-inr"></i> Start Time</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="mop" name="mop" readonly />
                <label for="mop"><i class="mdi mdi-credit-card-check"></i> End Time</label>
              </div>
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <textarea id="ticket-complaint" name="complaint" class="form-control" rows="3" style="height: 90px;" readonly></textarea>
                <label for="ticket-complaint">Complaint</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <textarea id="ticket-address" name="address" class="form-control" rows="3" style="height: 90px;"></textarea>
                <label for="ticket-address">Address</label>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@include('content.alert.alert')

@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.otp-box');

    inputs.forEach((input, index) => {
      input.addEventListener('input', () => {
        if (input.value.length === 1 && index < inputs.length - 1) {
          inputs[index + 1].focus();
        }
      });

      input.addEventListener('keydown', (e) => {
        if (e.key === "Backspace" && !input.value && index > 0) {
          inputs[index - 1].focus();
        }
      });
    });
  });
</script>

<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('category').value = "0";
        document.getElementById('stock_product').value = "0";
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
  document.addEventListener('DOMContentLoaded', function () {
    const mobileInput = document.getElementById('mobile');
    const clientInput = document.getElementById('client');
    const clientIdInput = document.getElementById('client_id');
    var clientID = "{{ $clientID }}";
    const clientList = {
        @foreach($dataList as $data)
            "{{ $data->contact_no }}": { name: "{{ $data->client_name }}", id: "{{ $data->client_id }}" },
        @endforeach
    };

    mobileInput.addEventListener('input', function () {
        const selectedMobile = mobileInput.value;

        if (clientList[selectedMobile]) {
            clientInput.value = clientList[selectedMobile].name;
            clientIdInput.value = clientList[selectedMobile].id;
      
        } else {
            clientInput.value = '';
            clientIdInput.value = clientID;
        }
    });
  });
</script>



<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
            let clientName = row.getAttribute('data-client_name');
            let contactNo = row.getAttribute('data-contact_no');
            let address = row.getAttribute('data-address');
            let complaint = row.getAttribute('data-complaint');
            let totalAmount = row.getAttribute('data-totalAmount');
            let totalHours = row.getAttribute('data-totalHours');
            let start = row.getAttribute('data-start');
            let end = row.getAttribute('data-end');
            let ticketDate = row.getAttribute('data-ticketDate');
            let assignedTo = row.getAttribute('data-assignedTo');
            let mop = row.getAttribute('data-mop');
        
            document.getElementById('id').value = id;
            document.getElementById('ticket-mobile').value = clientName;
            document.getElementById('ticket-client').value = contactNo;
            document.getElementById('ticket-assigned_to').value = assignedTo; 
            document.getElementById('ticket-service_date').value = ticketDate;
            document.getElementById('ticket-address').value = address;
            document.getElementById('ticket-complaint').value = complaint;
            document.getElementById('ticket-total_amount').value = start;
            document.getElementById('ticket-total_hours').value = totalHours;
            document.getElementById('mop').value = end;
            
            var modal = new bootstrap.Modal(document.getElementById('ticketModal'), {});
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
                    url: "{{ route('ticket-create') }}",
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
  var menuID = "{{ $menuID }}";
  window.routes = {
      dataDelete: "{{ route('data-delete') }}",
      clientList: "{{ route('stock-list-sr') }}?id=" + menuID  // Corrected the concatenation
  };
  csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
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
  function openStatusModal(stockId,status) {
    document.getElementById('stock-id').value = stockId;
    $('#stock-status').val(status);
    var authUserId = {{ auth()->id() }};
    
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
            text: "You won't be able to revert this!",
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
                    url: "{{ route('stock-status-update-sr') }}",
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
    $('#stop-form').on('submit', function (e) {
        e.preventDefault();
        // Show SweetAlert confirmation
        $('#stopModal').modal('hide');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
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
                    url: "{{ route('task-amount') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                          hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            document.getElementById('start-id').value = response.id;
                            document.getElementById('start-client').value = response.client_id;
                            document.getElementById('type').value = 2;

                            // Show modal
                            let modal = new bootstrap.Modal(document.getElementById('startModal'));
                            modal.show();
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
  $('#ticket-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });
      
    $('#ticket-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#ticketModal').modal('hide');
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = $(this).serialize();
                showLoader()
                $.ajax({
                    url: "{{ route('ticket-update') }}",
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
    // Function to get the current location and generate Google Maps link
    function generateMapLink(address) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var currentLat = position.coords.latitude;
                var currentLong = position.coords.longitude;
                
                // Construct the Google Maps link with origin and destination
                var mapsUrl = "https://www.google.com/maps/dir/?api=1&origin=" + currentLat + "," + currentLong + "&destination=" + encodeURIComponent(address);

                // Open the Google Maps link in a new tab
                window.open(mapsUrl, '_blank');
            }, function(error) {
                alert("Location permission denied or failed.");
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    // Attach the function to dynamically selected Google Maps icon clicks
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.clickable-row').forEach(function(row) {
            var googleMapIcon = row.querySelector('#googleMapLink');

            if (googleMapIcon) {
                googleMapIcon.addEventListener('click', function(e) {
                    e.preventDefault();  // Prevent default link behavior

                    // Get the data-address from the closest row
                    var address = row.getAttribute('data-address');
                    
                    if (address) {
                        generateMapLink(address);
                    } else {
                        alert("No address available.");
                    }
                });
            }
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.start-task').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            let id = row.getAttribute('data-id');
            let clientID = row.getAttribute('data-client_id');
            let type = 1;

            // Call OTP generation endpoint
            fetch(`/otp/${id}/${clientID}/${type}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Set hidden input values
                        document.getElementById('start-id').value = id;
                        document.getElementById('start-client').value = clientID;
                        document.getElementById('type').value = type;

                        // Show modal
                        let modal = new bootstrap.Modal(document.getElementById('startModal'));
                        modal.show();
                    } else {
                        // Show error alert
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: data.message || 'Something went wrong.'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An unexpected error occurred while requesting OTP.'
                    });
                });
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.stop-task').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');
          
            let id = row.getAttribute('data-id');

            document.getElementById('stop-id').value = id;
            
            var modal = new bootstrap.Modal(document.getElementById('stopModal'), {});
            modal.show();
        });
    });
});
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.reassign-ticket').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');
          
            let id = row.getAttribute('data-id');
            let assignedTo = row.getAttribute('data-assignedToId');

            document.getElementById('assign-id').value = id;
            document.getElementById('assign-status').value = 33;
            $('#assign').val(assignedTo);
            
            var modal = new bootstrap.Modal(document.getElementById('assignModal'), {});
            modal.show();
        });
    });
});

</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.cancel-ticket').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
        
            document.getElementById('cancel-id').value = id;
            
            var modal = new bootstrap.Modal(document.getElementById('cancelModal'), {});
            modal.show();
        });
    });
});

</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.reason').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
            let reason = row.getAttribute('data-reason');

            document.getElementById('cancel-id').value = id;

            document.getElementById('ticket-reason').value = reason;
            
            var modal = new bootstrap.Modal(document.getElementById('reasonModal'), {});
            modal.show();
        });
    });
});

</script>


<script>
$(document).ready(function () {
  $('#start-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });
      
    $('#start-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#startModal').modal('hide');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = $(this).serialize();
                showLoader()
                $.ajax({
                    url: "{{ route('otp-verify') }}",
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
  $('#cancel-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });
      
    $('#cancel-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#cancelModal').modal('hide');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = $(this).serialize();
                showLoader()
                $.ajax({
                    url: "{{ route('ticket-cancel') }}",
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

@endsection

