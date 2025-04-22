@extends('layouts/contentNavbarLayout')
@section('title', 'Stock')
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

            <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             Raise Ticket
           </button>
        </div>
    </div>
    </form>
    
  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Ticket Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Ticket No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Client</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Mobile No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Address</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Complaint</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Assigned To</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Total Hours</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Total Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
    @foreach($ticketManagerList as $index => $ticketManager)
    <!-- Main row -->
    <tr class="clickable-row
        @if($ticketManager->status == 20)
            bg-light 
        @endif
        "
        data-id="{{ $ticketManager->id }}"
        data-client_name="{{ $ticketManager->client_name }}"
        data-client_id="{{ $ticketManager->client_id }}"
        data-contact_no="{{ $ticketManager->contact_no }}"
        data-ticketDate="{{ $ticketManager->ticket_date}}"
        data-complaint="{{ $ticketManager->complaint}}"
        data-totalAmount="{{$ticketManager->total_amount}}"
        data-serviceAmount="{{$ticketManager->service_amount}}"
        data-productAmount="{{$ticketManager->product_amount}}"
        data-totalHours="{{$ticketManager->total_hours}}"
        data-assignedTo="{{$ticketManager->assignedToInfo->name ?? ''}}"
        data-address="{{$ticketManager->address}}"
        data-mop="{{$ticketManager->mop}}"
        data-assignedToId="{{$ticketManager->assigned_to}}"
        data-reason="{{ $ticketManager->reason }}"

    >
        <td>
            <div class="circle-btn">
                <i class="mdi mdi-eye view-details" style="cursor:pointer; color: {{ $theme->hoverColor}};"></i>
                @if ($ticketManager->assigned_to == 0 && $ticketManager->status != 31 && $ticketManager->status != 6 && auth()->user()->role_id == 1)
                    {{-- Show "Assign" icon when not assigned --}}
                    <i class="mdi mdi-account-plus assign-ticket" style="cursor:pointer; color: {{ $theme->hoverColor}};" title="Assign"></i>
                @elseif($ticketManager->status != 31 && $ticketManager->status != 6 && auth()->user()->role_id == 1)
                    {{-- Show "Reassign" icon when already assigned --}}
                    <i class="mdi mdi-account-switch reassign-ticket" style="cursor:pointer; color: {{ $theme->hoverColor}};" title="Reassign"></i>
                @endif
                @if ($ticketManager->status == 6 )
                <i class="mdi mdi-file-document reason" style="cursor:pointer; color: {{ $theme->hoverColor}};" title="Reason"></i>
                @else
                <i class="mdi mdi-close-circle cancel-ticket" style="cursor:pointer; color: {{ $theme->hoverColor}};" title="Cancel"></i>
                @endif

                <a href="#" id="googleMapLink">
                    <i class="mdi mdi-google-maps" style="cursor:pointer; color:#4285F4;" title="Get Directions"></i>
                </a>

            </div>
        </td>
        <td style="min-width: 150px; max-width: 100%;">
              <span 
                  class="badge status-badge" 
                  style="background-color: {{ $ticketManager->statusInfo->color }};" 
                  onclick="openStatusModal('{{ $ticketManager->id }}','{{$ticketManager->status}}','{{$ticketManager->service_amount}}','{{$ticketManager->product_amount}}')">
                  {{ $ticketManager->statusInfo->name }}
              </span>
          </td>


        <td style="text-align: center;">
            {{ ($ticketManagerList->currentPage() - 1) * $ticketManagerList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ \Carbon\Carbon::parse($ticketManager->ticket_date)->format($settings->dateFormate) }}</td>
        <td style="min-width: 150px; max-width: 100%;">

                <i class="hover-link view-details" style="cursor:pointer;" title="View">
                  T-{{ $ticketManager->id }}
                </i>
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->client_name}}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->contact_no }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->address }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->complaint }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->assignedToInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->total_hours }}</td>               
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->total_amount}}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->createdByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->created_at }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->updatedByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $ticketManager->updated_at }}</td>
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
          <input type="hidden" class="form-label" name="ticket_id" id="status-id" value="0"> 
          <div class="mb-4">
              <label for="ticket-status" class="form-label">Status</label>
              <select id="ticket-status" name="status" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Status</option>
                @foreach($statusList as $status)
                  <option value="{{ $status->id }}">{{ $status->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-4 d-none" id="paid-amount-group">

            <label for="service-amount" class="form-label">Service Amount</label>
            <input type="number" id="service-amount" name="service_amount" class="form-control" placeholder="Enter Service Amount">

            <label for="bill-amount" class="form-label mt-3">Product Amount</label>
            <input type="number" id="product-amount" name="product_amount" class="form-control" placeholder="Enter Bill Amount">


            <label for="paid-amount" class="form-label mt-3">Paid Amount</label>
            <input type="number" id="paid-amount" name="paid_amount" class="form-control" placeholder="Enter Paid Amount">

            <!-- Mode of Payment -->
            <label for="mode-of-payment" class="form-label mt-3">Mode of Payment</label>
            <select id="mode-of-payment" name="mode_of_payment" class="form-select">
              <option value="" selected disabled>Select Payment Mode</option>
              <option value="G-Pay">G-Pay</option>
              <option value="Cash">Cash</option>
              <option value="Both">Both</option>
            </select>
          </div>
          <div class="mb-4 d-none" id="cash-amount-group">
            <label for="recived-amount" class="form-label">Cash Amount</label>
            <input type="number" id="recived-amount" name="recived_amount" class="form-control" placeholder="Enter Recived Amount">

            <label for="given-amount" class="form-label">Change Amount</label>
            <input type="number" id="given-amount" name="given_amount" class="form-control" placeholder="Enter given Amount">
          </div>
          <div class="mb-4 d-none" id="both-amount-group">
            <label for="gpay-amount" class="form-label">G-Pay Amount</label>
            <input type="number" id="gpay-amount" name="gpay_amount" class="form-control" placeholder="Enter G-Pay Amount">

            <label for="cash-amount" class="form-label">Cash Amount</label>
            <input type="number" id="cash-amount" name="cash_amount" class="form-control" placeholder="Enter Cash Amount">

            <label for="both-given-amount" class="form-label">Change Amount</label>
            <input type="number" id="both-given-amount" name="both_given_amount" class="form-control" placeholder="Enter given Amount">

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

<div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="statusModalLabel">Assign Employee</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="assign-form">
          @csrf
          <input type="hidden" class="form-label" name="ticket_id" id="assign-id" value="0"> 
          <input type="hidden" class="form-label" name="status" id="assign-status" value="0"> 

          <div class="mb-4">
              <label for="role" class="form-label">Employee</label>
              <select id="assign" name="assign" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Employee</option>
                @foreach($employeeList as $employee)
                  <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                @endforeach
              </select>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="assign-form">Assign</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelModalLabel">Cancel Ticket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="cancel-form">
          @csrf
          <input type="hidden" class="form-label" name="ticket_id" id="cancel-id" value="0"> 
          <div class="mb-4">
          <label for="reason" class="form-label">Reason</label>
            <textarea id="reason" name="reason" class="form-control" rows="3" placeholder="Enter Reason" required></textarea>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="cancel-form">Cancel</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="reasonModal" tabindex="-1" aria-labelledby="reasonModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reasonModalLabel">Cancel Reason</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="reason-form">
          @csrf
          <input type="hidden" class="form-label" name="ticket_id" id="reason-id" value="0"> 
          <div class="mb-4">
          <label for="ticket-reason" class="form-label">Reason</label>
            <textarea id="ticket-reason" name="reason" class="form-control" rows="3" placeholder="Enter Reason" required readonly></textarea>
            </div>
        </form>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="cancel-form">Cancel</button>
      </div> -->
    </div>
  </div>
</div>



<!-- Pagination -->
<!-- Pagination -->
@php
    $currentPage = $ticketManagerList->currentPage();
    $lastPage = $ticketManagerList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $ticketManagerList->firstItem() }}</strong> to <strong>{{ $ticketManagerList->lastItem() }}</strong> of <strong>{{ $ticketManagerList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $ticketManagerList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $ticketManagerList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $ticketManagerList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $ticketManagerList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $ticketManagerList->nextPageUrl() }}" aria-label="Next">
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
                <input type="text" list="mobileSuggestions" class="form-control" id="mobile" name="mobile" 
                          placeholder="Mobile No" aria-label="Mobile No" required 
                          pattern=".{10,10}" maxlength="10" minlength="10" title="Enter exactly 10 characters"
                          oninput="this.value = this.value.slice(0, 10);" />           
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
                <label for="ticket-total_amount"><i class="mdi mdi-currency-inr"></i> Total Amount</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="mop" name="mop" readonly />
                <label for="mop"><i class="mdi mdi-credit-card-check"></i> Mode of Payment</label>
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
            document.getElementById('ticket-total_amount').value = totalAmount;
            document.getElementById('ticket-total_hours').value = totalHours;
            document.getElementById('mop').value = mop;
            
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
  function openStatusModal(ticketID,status,serviceAmount,productAmount) {
    document.getElementById('status-id').value = ticketID;
    document.getElementById('service-amount').value = serviceAmount;
    document.getElementById('product-amount').value = productAmount;
    document.getElementById('paid-amount-group').classList.add('d-none');
    $('#stock-status').val(status);
    var authUserId = {{ auth()->id() }};
    
      var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
      if(status != 33 && status != 30 && status != 20 && status != 9 && status != 5){
        modal.show();
      }
      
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
    document.querySelectorAll('.assign-ticket').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
        
            document.getElementById('assign-id').value = id;
            document.getElementById('assign-status').value = 30;
            
            
            var modal = new bootstrap.Modal(document.getElementById('assignModal'), {});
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
  $('#assign-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });
      
    $('#assign-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#assignModal').modal('hide');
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
                    url: "{{ route('ticket-assign') }}",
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
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ticketStatus = document.getElementById('ticket-status');
    const paidAmountGroup = document.getElementById('paid-amount-group');

    ticketStatus.addEventListener('change', function () {
      if (this.value === '3') { // Show Paid Amount input if status value is 3
        paidAmountGroup.classList.remove('d-none');
      }
      else { // Hide Paid Amount input for other status values
        paidAmountGroup.classList.add('d-none');
      }
    });
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const mop = document.getElementById('mode-of-payment');
    const cashAmountGroup = document.getElementById('cash-amount-group');
    const bothAmountGroup = document.getElementById('both-amount-group');

    mop.addEventListener('change', function () {
      if (this.value === 'Cash') { // Show Paid Amount input if status value is 3
        cashAmountGroup.classList.remove('d-none');
        bothAmountGroup.classList.add('d-none');
      }
     else if (this.value === 'Both') { // Show Paid Amount input if status value is 3
        bothAmountGroup.classList.remove('d-none');
        cashAmountGroup.classList.add('d-none');
      } 
      else { // Hide Paid Amount input for other status values
        cashAmountGroup.classList.add('d-none');
        bothAmountGroup.classList.add('d-none');
      }
    });
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const mop = document.getElementById('mode-of-payment-p');
    const cashAmountGroup = document.getElementById('cash-amount-group');
    const bothAmountGroup = document.getElementById('both-amount-group');

    mop.addEventListener('change', function () {
      if (this.value === 'Cash') { // Show Paid Amount input if status value is 3
        cashAmountGroup.classList.remove('d-none');
        bothAmountGroup.classList.add('d-none');
      }
     else if (this.value === 'Both') { // Show Paid Amount input if status value is 3
        bothAmountGroup.classList.remove('d-none');
        cashAmountGroup.classList.add('d-none');
      } 
      else { // Hide Paid Amount input for other status values
        cashAmountGroup.classList.add('d-none');
        bothAmountGroup.classList.add('d-none');
      }
    });
  });
</script>
@endsection

