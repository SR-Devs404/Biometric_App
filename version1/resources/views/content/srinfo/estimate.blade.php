@extends('layouts/contentNavbarLayout')
@section('title', 'Estimate')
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
            <p class="text-heading mb-1">Total Estimation</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalEstimation}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-calculator mdi-36px"></div>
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
            <p class="text-heading mb-1">Generated</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$generated}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <div class="mdi mdi-file-document-outline mdi-36px scaleX-n1"></div>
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
              <h4 class="mb-1 me-2">{{$approved}}</h4>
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

            <!-- Reset Filters Button -->
            <button type="button" class="btn btn-danger ms-2" onclick="resetFilters()">Reset Filters</button>
        </div>
        <form method="GET" action="{{ route('estimate-list-sr') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
                <!-- Client Filter -->
                <input type="hidden" id="filter_menu_id" name="id" value="{{ $menuID }}">
                <div class="col-md-4 user_role">
                <select id="estimate_client" name="estimate_client" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Dealer</option>
                    @foreach($clientList as $client)
                            <option value="{{ $client->id }}" {{ request('estimate_client') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Bill Type Filter -->
                <div class="col-md-4 user_plan">
                <select id="estimate_no" name="estimate_no" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Estimation</option>
                    @foreach($estimationNo as $estimateNo)
                            <option value="{{ $estimateNo->estimation_no }}" {{ request('estimate_no') == $estimateNo->estimation_no ? 'selected' : '' }}>
                                {{ $estimateNo->estimation_no }}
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
    <div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="mdi mdi-file-excel-outline"></i> Export
    </button>
    <ul class="dropdown-menu" aria-labelledby="exportDropdown">
        <li>
            <a class="dropdown-item" href="{{ route('export-order-sr', [
                    'order_dealer' => request('order_dealer'),
                    'order_product' => request('order_product'),
                    'status_id' => request('status_id'),
                    'filter_date_range' => request('filter_date_range'),
                    'search' => request('search'),
                    'type' => 1 // Dealer Export
                ]) }}">
                Dealer Export
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ route('export-order-sr', [
                    'order_dealer' => request('order_dealer'),
                    'order_product' => request('order_product'),
                    'status_id' => request('status_id'),
                    'filter_date_range' => request('filter_date_range'),
                    'search' => request('search'),
                    'type' => 0 // Self Export
                ]) }}">
                Self Export
            </a>
        </li>
    </ul>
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
             New Estimation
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Estimation No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Client</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Total Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Net Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Total Tax Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Sgst</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Cgst</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Note</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
    @foreach($estimationList as $index => $estimation)
    <!-- Main row -->
    <tr class="clickable-row"
        data-id="{{ $estimation->id }}"
        data-estimateId="{{ $estimation->estimation_no }}"
        data-status="{{$estimation->statusInfo->name ?? ''}}"
        data-statusId="{{$estimation->statusInfo->id}}"
        data-note="{{$estimation->note}}"
        data-totalTax="{{$estimation->toatal_tax}}"
        data-netAmount="{{$estimation->net_amt}}"
        data-totalAmount="{{$estimation->total_amt}}"
        data-sgst="{{$estimation->sgst_amt}}"
        data-cgst="{{$estimation->cgst_amt}}"
        data-client="{{$estimation->clientInfo->name ?? ''}}"
        data-mobile="{{$estimation->clientInfo->mobile_no ?? ''}}"
        data-estimateItemInfo="{{ json_encode($estimation->estimateItemInfo) }}"
        data-note="{{$estimation->note}}"
    >
        <td>
            <div class="circle-btn">
            <a href="{{ route('estimate-edit-sr', ['id' => $estimation->id, 'menuID' => $menuID]) }}" title="View" class="hover-link" target="_blank">
                <i class="mdi mdi-eye" style="cursor:pointer;"></i>
            </a>

               <i class="hover-link mdi mdi-pencil note-details" style="cursor:pointer;" title="Note"></i>
                <!-- Delete icon -->
                <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $estimation->id }}" data-type="estimate_sr"></i>

                <a href="javascript:void(0);" onclick="openSend('{{ $estimation->id }}','{{$estimation->clientInfo->mobile_no}}')" title="Edit" class="hover-link">
                <i class="mdi mdi-send"></i>
               </a>
               <a href="javascript:void(0);" 
              class="hover-link open-pdf-modal" 
              data-id="{{ $estimation->id }}" >
                <i class="mdi mdi-download"></i>
              </a>
            </div>
        </td>
        <td style="min-width: 150px; max-width: 100%;">
              <span 
                  class="badge status-badge" 
                  style="background-color: {{ $estimation->statusInfo->color }};" 
                  onclick="openStatusModal('{{ $estimation->id }}','{{$estimation->status}}')">
                  {{ $estimation->statusInfo->name }}
              </span>
          </td>

        <td style="text-align: center;">
            {{ ($estimationList->currentPage() - 1) * $estimationList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
        </td>
        
        <td style="min-width: 150px; max-width: 100%;">
            <a href="{{ route('estimate-view-sr', ['id' => $estimation->id,'menuID' => $menuID]) }}" title="View" class="hover-link">
                {{ $estimation->estimation_no }}
            </a>
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->clientInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->total_amt }}</td>               
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->net_amt }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->toatal_tax }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->sgst_amt }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->cgst_amt }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->note }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->createdByInfo->name }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->updatedByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->created_at }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $estimation->updated_at }}</td>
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
          <input type="hidden" class="form-label" name="estimate_id" id="purchase-id" value="0"> 
          <div class="mb-4">
              <label for="purchase-status" class="form-label">Status</label>
              <select id="purchase-status" name="status" class="form-select text-capitalize w-100">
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

<div class="modal fade" id="sendEst" tabindex="-1" aria-labelledby="sendEstModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sendEstModalLabel">Send Estimation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="send-form">
          @csrf
          <input type="hidden" class="form-label" name="est_id" id="estID" value="0">
          <input type="hidden" name="pdf_type" id="send_pdf_type" value="2">
          <div class="mb-4">
            <label for="mobile-no" class="form-label">Mobile No</label>
            <input type="number" id="mobile-no" name="mobile" class="form-control" placeholder="Enter Mobile No">

          </div>
          <div class="d-flex align-items-center gap-4 mt-2">
                      <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="include_seal" id="send_include_seal" value="1" checked>
                          <label class="form-check-label" for="send_include_seal">
                              Include Seal
                          </label>
                      </div>

                      <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="include_status" id="send_include_status" value="1">
                          <label class="form-check-label" for="send_include_status">
                              Include Status
                          </label>
                      </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="send-form">Send</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="GET" id="pdfDownloadForm" target="_blank">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Download PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="invoice_id">
                    <input type="hidden" name="pdf_type" id="pdf_type" value="2">

                    <div class="d-flex align-items-center gap-4 mt-2">
                      <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="include_seal" id="include_seal" value="1" checked>
                          <label class="form-check-label" for="include_seal">
                              Include Seal
                          </label>
                      </div>

                      <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="include_status" id="include_status" value="1">
                          <label class="form-check-label" for="include_status">
                              Include Status
                          </label>
                      </div>

                      <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="download_pdf" id="download_pdf" value="1">
                          <label class="form-check-label" for="download_pdf">
                              Download
                          </label>
                      </div>
                  </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Generate PDF</button>
                </div>
            </div>
        </form>
    </div>
</div>


<!-- Pagination -->
@php
    $currentPage = $estimationList->currentPage();
    $lastPage = $estimationList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $estimationList->firstItem() }}</strong> to <strong>{{ $estimationList->lastItem() }}</strong> of <strong>{{ $estimationList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $estimationList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $estimationList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $estimationList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $estimationList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $estimationList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Estimation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf

          <div id="product-details-section">
            <input type="hidden" class="form-control" id="client_id" name="client_id" value="0" />
            <!-- First Row -->
            <div class="row mb-4">
                <datalist id="mobileSuggestions">
                  @foreach($clientList as $client)
                    <option value="{{ $client->mobile_no }}">{{ $client->name }}</option>
                  @endforeach
                </datalist>
                <label for="mobile" class="form-label">Mobile No</label>
                <input type="text" list="mobileSuggestions" class="form-control" id="mobile" name="mobile" 
                          placeholder="Mobile No" aria-label="Mobile No" required 
                          pattern=".{10,10}" maxlength="10" minlength="10" title="Enter exactly 10 characters"
                          oninput="this.value = this.value.slice(0, 10);" />
            </div>
            
            <div class="row mb-4">
                <label for="client" class="form-label">Client Name</label>
                <input type="text" class="form-control" id="client" name="client" placeholder="Client Name" required />
            </div>

            <div class="row mb-4">
            <label for="temp" class="form-label">Select Template</label>
                <select id="temp" name="temp" class="form-select">
                  <option value="0">New Temp</option>
                  @foreach($template as $temp)
                    <option value="{{ $temp->id }}">{{ $temp->name }}</option>
                  @endforeach
                </select>            
            </div>

          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a href="#" id="submit-link" class="btn btn-primary">Submit</a>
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
        document.getElementById('estimate_client').value = "0";
        document.getElementById('estimate_no').value = "0";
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

    // Create a mapping of mobile numbers to client details (name and id)
    const clientList = {
        @foreach($clientList as $client)
            "{{ $client->mobile_no }}": { name: "{{ $client->name }}", id: "{{ $client->id }}" },
        @endforeach
    };

    // Listen for changes in the mobile input
    mobileInput.addEventListener('input', function () {
        const selectedMobile = mobileInput.value;

        // Check if the mobile number exists in the client list
        if (clientList[selectedMobile]) {
            // Set the client name and ID based on the selected mobile number
            clientInput.value = clientList[selectedMobile].name;
            clientIdInput.value = clientList[selectedMobile].id;
        } else {
            // Clear the client name and ID if no match is found
            clientInput.value = '';
            clientIdInput.value = 0;
        }
    });
  });
</script>

<script>
  var menuID = "{{ $menuID }}";
document.getElementById('submit-link').addEventListener('click', function(e) {
    e.preventDefault();

    // Get the selected client ID
    var clientSelect = document.getElementById('client');
    var tempSelect = document.getElementById('temp');
    var mobileSelect = document.getElementById('mobile');
    var clientIdSelect = document.getElementById('client_id');

    var client = clientSelect.value;

    var temp = tempSelect.value;

    var mobile = mobileSelect.value.trim();

    var clientID = clientIdSelect.value;

    // Check if a client is selected
    if (!client) {
      const message = 'Please Enter Client';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        return;
    }

    if (!mobile) {
      const message = 'Please Enter Mobile Number';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        }, 3000);
        return;
    }

    if (mobile.length !== 10 || !/^\d{10}$/.test(mobile)) {
        showAlert('Mobile number must be exactly 10 digits', 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        }, 3000);
        return;
    }

    // Construct the URL with the client ID as a parameter and redirect
    var url = "{{ url('estimate-new-sr') }}/" + clientID + "/" + temp + "/" + mobile + "/" + client + "/" + menuID;
    window.location.href = url;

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
        clientList: "{{ route('estimate-list-sr') }}?id=" + menuID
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
  function openStatusModal(orderId,status) {
    document.getElementById('purchase-id').value = orderId;
    $('#purchase-status').val(status);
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
                    url: "{{ route('estimate-status-update-sr') }}",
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
    // Cache the original HTML of the modal
    var originalModal = $('#PurchaseModal').html();

    // Reset the modal when it is closed
    $('#PurchaseModal').on('hidden.bs.modal', function () {
        $(this).html(originalModal);
    });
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
              showLoader();
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('estimate-note-update-sr') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                          hideLoader()
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        } else {
                          hideLoader()
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                        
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
<script>
  function openSend(estID,mobile) {
    document.getElementById('estID').value = estID;
    document.getElementById('mobile-no').value = mobile;
    var modal = new bootstrap.Modal(document.getElementById('sendEst'), {});
    modal.show();
}

</script>
<script>
$(document).ready(function () {
    $('#send-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#sendEst').modal('hide');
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
                    url: "{{ route('estimate-send-sr') }}",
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
    document.querySelectorAll('.open-pdf-modal').forEach(item => {
        item.addEventListener('click', function () {
            let invoiceId = this.getAttribute('data-id');

            // Set values in modal
            document.getElementById('invoice_id').value = invoiceId;

            // Set form action dynamically
            const form = document.getElementById('pdfDownloadForm');
            form.action = `/pdf`; // or use route() if available

            // Show modal
            var modal = new bootstrap.Modal(document.getElementById('pdfModal'));
            modal.show();
        });
    });
});
</script>

@endsection

