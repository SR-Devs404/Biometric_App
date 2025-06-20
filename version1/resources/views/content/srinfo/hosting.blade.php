@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Expense')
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
            <p class="text-heading mb-1">Total</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$total}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-sale mdi-36px"></div>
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
            <p class="text-heading mb-1">Active</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$active}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <div class="mdi mdi-hand-coin mdi-36px scaleX-n1"></div>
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
              <h4 class="mb-1 me-2">{{$inactive}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-check-decagram mdi-36px"></div>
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
            <p class="text-heading mb-1">Expiring</p>
            <div class="d-flex align-items-center"> 
              <h4 class="mb-1 me-2">{{$expiring}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-alert-decagram mdi-36px"></div>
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
        <form method="GET" action="{{ route('expense-list') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
            <input type="hidden" id="filter_menu_id" name="id" value="{{ $menuID }}">
                <!-- Client Filter -->
                <div class="col-md-4 user_role">
                <select id="clientID" name="clientID" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Client</option>
                    @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ request('clientID') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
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
          <a href="{{ route('export-expense', [
                    'header' => request('header'),
                    'employee' => request('employee'),
                    'status_id' => request('status_id'),
                    'filter_date_range' => request('filter_date_range'),
                    'search' => request('search')
                ]) }}" class="btn btn-secondary">
                    <i class="mdi mdi-file-excel-outline"></i> Export
            </a>
         </div>


        <div class="d-flex align-items-center">
            
            <div class="ms-2">
                <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
            </div>
            <!-- Search Field -->
            <div class="ms-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
            </div>

            <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             New Hosting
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Client</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Note</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Description</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">In Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Expiring Date</th>                
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>

               
            </tr>
        </thead>
        <tbody>
            @foreach($hostingList as $index => $hosting)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $hosting->id }}" 
            data-client="{{$hosting->clientInfo->name}}" 
            data-clientId="{{ $hosting->client_id }}"
            data-note="{{$hosting->note}}"
             data-description="{{$hosting->description}}" 
             data-inDate="{{ $hosting->in_date }}"
             data-expDate="{{ $hosting->exp_date }}"
             data-created="{{ $hosting->created_at }}" 
             data-updated="{{ $hosting->updated_at }}" 
             data-updatedby="{{ $hosting->updatedByInfo->name ?? "" }}"
             data-createdBy="{{$hosting->createdByInfo->name}}" >
            <td>
            <div class="circle-btn">
                <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                @if (auth()->user()->id == 1)
                  <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $hosting->id }}" data-type="expense"></i>
                @endif
            </div>
                </td> 
                <td style="min-width: 150px; max-width: 100%;">
              <span 
                  class="badge status-badge" 
                  style="background-color: {{ $hosting->statusInfo->color }};" 
                  onclick="openStatusModal('{{ $hosting->id }}','{{$hosting->status}}')">
                  {{ $hosting->statusInfo->name }}
              </span>
          </td>

                <td style="text-align: center;">
                    {{ ($hostingList->currentPage() - 1) * $hostingList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $hosting->clientInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $hosting->note }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $hosting->description }}</td>
                <td style="min-width: 150px; max-width: 100%;"> {{ Carbon::parse($hosting->in_date)->format('d/m/Y') }}</td>
                <td style="min-width: 150px; max-width: 100%;"> {{ Carbon::parse($hosting->exp_date)->format('d/m/Y') }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $hosting->createdByInfo->name  ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($hosting->created_at)->format('d/m/Y')}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $hosting->updatedByInfo->name ?? '' }}</td>                           
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($hosting->updated_at)->format('d/m/Y')}}</td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-Xg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="productModalLabel">Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="product-form">
          @csrf
          <!-- Product Name -->
          <input type="hidden" class="form-control" id="id" name="id" value="" required />
          
          <div class="row mb-4">
        
            <div class="form-floating form-floating-outline ">             
            <input type="text" class="form-control" id="name_edit" name="name" placeholder="Entry Name" aria-label="Entry Name" value="" readonly />
            <label for="name_edit" class="form-label">Name</label>
            </div>
          
          </div>
          <div class="row mb-4">
          
            <div class="form-floating form-floating-outline">
              <input class="form-control" type="text" id="amount_edit" name="amount" />
              <label for="amount_edit">Amount</label>
            </div>
          </div>
          <div class="row mb-4">
          
          <div class="form-floating form-floating-outline">
          <textarea id="description_edit" name="description" class="form-control" rows="3" placeholder="Description"></textarea>
                   

            <label for="description_edit">Description</label>
          </div>
        </div>
           <!-- Created By and Created At -->
           <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
         
                <input type="text" class="form-control" id="createdBy_edit" name="createdBy" placeholder="Created By" aria-label="Created By" readonly />
                <label for="createdBy_edit"><i class="mdi mdi-account-circle"></i> Created By</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
               
                <input type="text" class="form-control" id="createdAt_edit" name="createdAt" placeholder="Created At" aria-label="Created At" readonly />
                <label for="createdAt_edit"><i class="mdi mdi-clock"></i> Created At</label>
              </div>
            </div>
          </div>

          <!-- Updated By and Updated At -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                
                <input type="text" class="form-control" id="updatedBy_edit" name="updatedBy" placeholder="Updated By" aria-label="Updated By" readonly />
                <label for="updatedBy_edit"><i class="mdi mdi-account-edit"></i> Updated By</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
             
                <input type="text" class="form-control" id="updatedAt_edit" name="updatedAt" placeholder="Updated At" aria-label="Updated At" readonly />
                <label for="updatedAt_edit"><i class="mdi mdi-clock"></i> Updated At</label>
              </div>
            </div>
          </div>

       

        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="product-form">Update</button>
      </div>
    </div>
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
          <input type="hidden" class="form-label" name="expense_id" id="expense-id" value="0"> 
          <div class="mb-4">
              <label for="expense-status" class="form-label">Status</label>
              <select id="expense-status" name="status" class="form-select text-capitalize w-100">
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
    $currentPage = $hostingList->currentPage();
    $lastPage = $hostingList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $hostingList->firstItem() }}</strong> to <strong>{{ $hostingList->lastItem() }}</strong> of <strong>{{ $hostingList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $hostingList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $hostingList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $hostingList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $hostingList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $hostingList->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>


<!-- Tenant Registration Modal -->
<div class="modal fade" id="tenantRegistrationModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Hosting</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form id="tenant-form">
  @csrf

  <!-- Mobile Number with Floating Label and MDI Icon -->
  <div class="form-floating form-floating-outline mb-4">
    <input type="text" list="mobileSuggestions" class="form-control" id="mobile" name="mobile" 
      placeholder="Mobile No" aria-label="Mobile No" required 
      pattern=".{10,10}" maxlength="10" minlength="10" title="Enter exactly 10 digits"
      oninput="this.value = this.value.slice(0, 10);" />
    <datalist id="mobileSuggestions">
      @foreach($clientList as $client)
        <option value="{{ $client->mobile_no }}">{{ $client->name }}</option>
      @endforeach
    </datalist>
    <label for="mobile"><i class="mdi mdi-phone"></i> Mobile</label>
  </div>

  <!-- Client Name with Floating Label and MDI Icon -->
  <div class="form-floating form-floating-outline mb-4">
    <input type="text" class="form-control" id="client" name="client" placeholder="Client Name" required />
    <label for="client"><i class="mdi mdi-account"></i> Client</label>
    <input type="hidden" id="client_id" name="client_id" value="0">
  </div>

  <!-- In Date with Icon -->
  <div class="form-floating form-floating-outline mb-4">
    <input class="form-control" type="date" id="in_date" name="in_date" required />
    <label for="in_date"><i class="mdi mdi-calendar"></i>In Date</label>
  </div>

  <!-- Expiry Date with Icon -->
  <div class="form-floating form-floating-outline mb-4">
    <input class="form-control" type="date" id="expiry_date" name="expiry_date" />
    <label for="expiry_date"><i class="mdi mdi-calendar-remove-outline"></i>Expiry Date</label>
  </div>

  <!-- Note Field -->
  <div class="form-floating mb-4">
    <textarea id="note" name="note" class="form-control" rows="5" placeholder="Note" style="height: 90px;"></textarea>
    <label for="note">Note</label>
  </div>

  <!-- Description Field -->
  <div class="form-floating mb-4">
    <textarea id="description" name="description" class="form-control" rows="5" placeholder="Description" style="height: 90px;"></textarea>
    <label for="description">Description</label>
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
</div>


<div class="modal fade" id="hostingModal" tabindex="-1" aria-labelledby="hostingModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="hostingModalLabel">New Hosting</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form id="hosting-form">
  @csrf

  <!-- Mobile Number with Floating Label and MDI Icon -->
  <div class="form-floating form-floating-outline mb-4">
    <input type="text" list="mobileSuggestions" class="form-control" id="hosting_mobile" name="mobile" 
      placeholder="Mobile No" aria-label="Mobile No" required 
      pattern=".{10,10}" maxlength="10" minlength="10" title="Enter exactly 10 digits"
      oninput="this.value = this.value.slice(0, 10);" />
    <datalist id="mobileSuggestions">
      @foreach($clientList as $client)
        <option value="{{ $client->mobile_no }}">{{ $client->name }}</option>
      @endforeach
    </datalist>
    <label for="hosting_mobile"><i class="mdi mdi-phone"></i> Mobile</label>
  </div>

  <!-- Client Name with Floating Label and MDI Icon -->
  <div class="form-floating form-floating-outline mb-4">
    <input type="text" class="form-control" id="hosting_client" name="client" placeholder="Client Name" required />
    <label for="hosting_client"><i class="mdi mdi-account"></i> Client</label>
    <input type="hidden" id="hosting_client_id" name="client_id" value="0">
  </div>

  <!-- In Date with Icon -->
  <div class="form-floating form-floating-outline mb-4">
    <input class="form-control" type="date" id="hosting_in_date" name="in_date" required />
    <label for="hosting_in_date"><i class="mdi mdi-calendar"></i>In Date</label>
  </div>

  <!-- Expiry Date with Icon -->
  <div class="form-floating form-floating-outline mb-4">
    <input class="form-control" type="date" id="hosting_expiry_date" name="expiry_date" />
    <label for="hosting_expiry_date"><i class="mdi mdi-calendar-remove-outline"></i>Expiry Date</label>
  </div>

  <!-- Note Field -->
  <div class="form-floating mb-4">
    <textarea id="hosting_note" name="note" class="form-control" rows="5" placeholder="Note" style="height: 90px;"></textarea>
    <label for="hosting_note">Note</label>
  </div>

  <!-- Description Field -->
  <div class="form-floating mb-4">
    <textarea id="hosting_description" name="description" class="form-control" rows="5" placeholder="Description" style="height: 90px;"></textarea>
    <label for="hosting_description">Description</label>
  </div>
</form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="hosting-form">Submit</button>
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
<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('header').value = "0";
        document.getElementById('employee').value = "0";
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
  var menuID = "{{ $menuID }}";
  window.routes = {
      dataDelete: "{{ route('data-delete') }}",
      clientList: "{{ route('expense-list') }}?id=" + menuID  // Corrected the concatenation
  };
  csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let expenseName = row.getAttribute('data-name');
            let amount = row.getAttribute('data-amount');
            let description = row.getAttribute('data-description');
            let createdAt = row.getAttribute('data-created');
            let createdBy = row.getAttribute('data-createdby');
            let updatedAt = row.getAttribute('data-updated');
            let updatedBy = row.getAttribute('data-updatedby');
            let id = row.getAttribute('data-id');
           
            // Populate modal fields  Test
            document.getElementById('amount_edit').value= amount;
            document.getElementById('id').value = id;
            document.getElementById('name_edit').value = expenseName;
            document.getElementById('description_edit').value = description;    
            document.getElementById('createdBy_edit').value = createdBy;                   
            document.getElementById('createdAt_edit').value = createdAt;
            document.getElementById('updatedBy_edit').value= updatedBy;
            document.getElementById('updatedAt_edit').value = updatedAt;


            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('productModal'), {});
            modal.show();
        });
    });


});

</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const mobileInput = document.getElementById('mobile');
    const clientInput = document.getElementById('client');
    const clientIdInput = document.getElementById('client_id');

    const clientList = {
        @foreach($clientList as $client)
            "{{ $client->mobile_no }}": { name: "{{ $client->name }}", id: "{{ $client->id }}" },
        @endforeach
    };

    
    mobileInput.addEventListener('input', function () {
        const selectedMobile = mobileInput.value;

        // Check if the mobile number exists in the client list
        if (clientList[selectedMobile]) {
            const clientDetails = clientList[selectedMobile];
            clientInput.value = clientDetails.name;
            clientIdInput.value = clientList[selectedMobile].id;

        } else {

            clientInput.value = '';
            clientIdInput.value = 0;
            
        }
    });
  });
  
</script>

<script>
$(document).ready(function () {
    $('#product-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        $('#productModal').modal('hide');
        showLoader();
        $.ajax({
            url: "{{ route('expense-update') }}",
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
          $('#productModal').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#productModal').modal('hide');
        hideLoader();
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        // location.reload();
        }, 3000);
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
    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();
        
        $('#tenantRegistrationModal').modal('hide');
        
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Submit',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            
        }).then((result) => {
            if (result.isConfirmed) {
                showLoader();

                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('hosting-create') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        hideLoader();
                        if (response.success) {
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                        } else {
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                        }
                        setTimeout(() => location.reload(), 3000);
                    },
                    error: function (xhr) {
                        hideLoader();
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
        setTimeout(() => $('.progress-bar').css('width', '0%'), 50);
        setTimeout(() => $('#alertContainer').fadeOut(), 3000);
    }
});

</script>

<script>
  function openStatusModal(expenseID,status) {
    document.getElementById('expense-id').value = expenseID;
    $('#expense-status').val(status);
    var authUserId = {{ auth()->id() }};
    if (authUserId == 1){
      var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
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
                    url: "{{ route('expense-status-update') }}",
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

