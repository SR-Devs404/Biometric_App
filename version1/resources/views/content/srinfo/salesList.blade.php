@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Sales')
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
@if (auth()->user()->role_id == 1)
<div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Today Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$todayAmount}}</h4>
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
            <p class="text-heading mb-1">Sale Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$saleAmount}}</h4>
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
            <p class="text-heading mb-1">Paid Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$paidAmount}}</h4>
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
            <p class="text-heading mb-1">Due Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$dueAmount}}</h4>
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
@endif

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
        <form method="GET" action="{{ route('sales-list-sr') }}" id="filterForm">
            <input type="hidden" id="filter_menu_id" name="id" value="{{ $menuID }}">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
                <!-- Client Filter -->
                <div class="col-md-3 user_role">
                <select id="invoice_client" name="invoice_client" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Client</option>
                    @foreach($clientList as $client)
                            <option value="{{ $client->id }}" {{ request('invoice_client') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Bill Type Filter -->
                <div class="col-md-3 user_plan">
                <select id="invoice_no" name="invoice_no" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Invoice</option>
                    @foreach($invoiceNo as $invNo)
                            <option value="{{ $invNo->invoice_no }}" {{ request('invoice_no') == $invNo->invoice_no ? 'selected' : '' }}>
                                {{ $invNo->invoice_no }}
                            </option>
                    @endforeach
                </select>
                </div>
                <div class="col-md-3 user_plan">
                <select id="date_type" name="date_type" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="1" {{ request('date_type') == "1" ? 'selected' : '' }}>
                        Invoice Date
                    </option>
                    <option value="2" {{ request('date_type') == "2" ? 'selected' : '' }}>
                        Paid Date
                    </option>
                  </select>
                </div>
                <!-- Status Filter -->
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
        <a class="dropdown-item" href="{{ route('export-sales', [
              'invoice_client' => request('invoice_client') ?? 0,
              'invoice_no' => request('invoice_no') ?? 0,
              'status_id' => request('status_id') ?? 0,
              'filter_date_range' => request('filter_date_range') ?? "",
              'search' => request('search') ?? "",
              'type' => 1, // Dealer Export
              'gst_type' => request('gst_type') ?? 0
          ]) }}">
              Audit Export
        </a>
        </li>
        @if (auth()->user()->id == 1)
        <li>
        <a class="dropdown-item" href="{{ route('export-sales', [
              'invoice_client' => request('invoice_client') ?? 0,
              'invoice_no' => request('invoice_no') ?? 0,
              'status_id' => request('status_id') ?? 0,
              'filter_date_range' => request('filter_date_range') ?? "",
              'search' => request('search') ?? "",
              'type' => 0,
              'gst_type' => request('gst_type') ?? 0
          ]) }}">
              Self Export
        </a>
        </li>
        @endif
        
    </ul>
</div>


        <div class="d-flex align-items-center">
            <!-- Single Date Field for Date Range -->
             
            <div class="d-flex align-items-center">
                <select id="gst_type" name="gst_type" class="form-select text-capitalize ms-2" onchange="this.form.submit()" style="width: 120px;">
                    <option value="0">Type</option>
                    <option value="1" {{ request('gst_type') == "1" ? 'selected' : '' }}>
                        GST
                    </option>
                    <option value="2" {{ request('gst_type') == "2" ? 'selected' : '' }}>
                        Non GST
                    </option>
                    <option value="3" {{ request('gst_type') == "3" ? 'selected' : '' }}>
                        IGST
                    </option>
                </select>
            </div>            
            
            <div class="ms-2">
                <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
            </div>
            <!-- Search Field -->
            <div class="ms-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
            </div>

            <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             New Invoice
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
                <th style="width: 18px; text-align: center;">S.NO</th>                
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Invoice Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Invoice No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Client</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Total Amount</th>
                @if (auth()->user()->id == 1)
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Purchase Cost</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Profit</th>
                @endif
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Paid Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Paid Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Note</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
    @foreach($invoiceList as $index => $invoice)
    <!-- Main row -->
    <tr class="clickable-row"
        data-id="{{ $invoice->id }}"
        data-estimateId="{{ $invoice->invoice_no }}"
        data-status="{{$invoice->statusInfo->name ?? ''}}"
        data-statusId="{{$invoice->statusInfo->id}}"
        data-note="{{$invoice->note}}"
        data-totalTax="{{$invoice->toatal_tax}}"
        data-netAmount="{{$invoice->net_amt}}"
        data-totalAmount="{{$invoice->total_amt}}"
        data-sgst="{{$invoice->sgst_amt}}"
        data-cgst="{{$invoice->cgst_amt}}"
        data-client="{{$invoice->clientInfo->name ?? ''}}"
        data-mobile="{{$invoice->clientInfo->mobile_no ?? ''}}"
        data-estimateItemInfo="{{ json_encode($invoice->estimateItemInfo) }}"
    >
      <td>
          <div class="circle-btn">
              <a href="javascript:void(0);" onclick="openEditPage('{{ route('sales-edit-sr', ['id' => $invoice->id, 'menuID' => $menuID]) }}')" title="View" class="hover-link">
                  <i class="mdi mdi-eye" style="cursor:pointer;"></i>
              </a>
              <i class="hover-link mdi mdi-pencil note-details " style="cursor:pointer;" title="Note"></i>

            <a href="javascript:void(0);" onclick="openSend('{{ $invoice->id }}','{{$invoice->clientInfo->mobile_no}}')" title="Edit" class="hover-link">
                <i class="mdi mdi-send"></i>
            </a>
            <a href="javascript:void(0);" 
              class="hover-link open-pdf-modal" 
              data-id="{{ $invoice->id }}" >
                <i class="mdi mdi-download"></i>
            </a>

              @if ($loop->first)
                  <!-- Delete icon only in the first row -->
                  <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $invoice->id }}" data-type="sales"></i>
              @endif
          </div>
      </td>
      <td style="text-align: center;">
            {{ ($invoiceList->currentPage() - 1) * $invoiceList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
        </td>
        <td style="min-width: 150px; max-width: 100%;">
              <span 
                  class="badge status-badge" 
                  style="background-color: {{ $invoice->statusInfo->color }};" 
                  onclick="openStatusModal('{{ $invoice->id }}','{{$invoice->status}}','{{$invoice->job_id}}','{{$invoice->jobInfo->service_amount ?? 0}}','{{$invoice->total_amt}}')">
                  {{ $invoice->statusInfo->name }}
              </span>
          </td>
        <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($invoice->created_at)->format($settings->dateFormate) }}</td>
        <td style="min-width: 150px; max-width: 100%;">
            <a href="{{ route('sales-view-sr', ['id' => $invoice->id,'menuID'=> $menuID]) }}" title="View" class="hover-link">
                {{ $invoice->invoice_no }}
            </a>
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->clientInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->total_amt }}</td>
        @if (auth()->user()->id == 1)
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->purchase_cost }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->profit }}</td>
        @endif
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->paid_amt }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->paid_date ? Carbon::parse($invoice->paid_date)->format($settings->dateFormate) : '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->note }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->createdByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->updatedByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->updated_at ? Carbon::parse($invoice->updated_at)->format($settings->dateFormate) : '' }}</td>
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
        <h5 class="modal-title" id="statusModalLabel">Status Updations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="status-form">
          @csrf
          <input type="hidden" class="form-label" name="sale_id" id="sale-id" value="0">
          <input type="hidden" class="form-label" name="job_id" id="job-id" value="0">
          <div class="mb-4">
            <label for="sale-status" class="form-label">Status</label>
            <select id="sale-status" name="status" class="form-select text-capitalize w-100">
              <option value="" disabled selected>Select Status</option>
              @foreach($statusList as $status)
                <option value="{{ $status->id }}">{{ $status->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-4 d-none" id="partial-amount-group">
          <label for="partial-amount" class="form-label">Paid Amount</label>
            <input type="number" id="partial-amount" name="partial_amount" class="form-control" placeholder="Enter Paid Amount">

            <label for="mode-of-payment-p" class="form-label mt-3">Mode of Payment</label>
            <select id="mode-of-payment-p" name="mode_of_payment_p" class="form-select">
              <option value="" selected disabled>Select Payment Mode</option>
              <option value="G-Pay">G-Pay</option>
              <option value="Cash">Cash</option>
              <option value="Both">Both</option>
            </select>
          </div>
          <div class="mb-4 d-none" id="paid-amount-group">

            <label for="service-amount" class="form-label">Service Amount</label>
            <input type="number" id="service-amount" name="service_amount" class="form-control" placeholder="Enter Service Amount">

            <label for="bill-amount" class="form-label mt-3">Bill Amount</label>
            <input type="number" id="bill-amount" name="bill_amount" class="form-control" placeholder="Enter Bill Amount">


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

<div class="modal fade" id="sendBill" tabindex="-1" aria-labelledby="sendBillModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sendBillModalLabel">Send Bill</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="send-form">
          @csrf
          <input type="hidden" class="form-label" name="invoice_id" id="invoiceID" value="0">
          <input type="hidden" name="pdf_type" id="send_pdf_type" value="1">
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


<!-- PDF Download Modal -->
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
                    <input type="hidden" name="pdf_type" id="pdf_type" value="1">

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
<!-- Pagination -->
@php
    $currentPage = $invoiceList->currentPage();
    $lastPage = $invoiceList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $invoiceList->firstItem() }}</strong> to <strong>{{ $invoiceList->lastItem() }}</strong> of <strong>{{ $invoiceList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $invoiceList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $invoiceList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $invoiceList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $invoiceList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $invoiceList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Invoice</h5>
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
            <label for="type" class="form-label">Bill Type</label>
                <select id="type" name="type" class="form-select">
                <option value="1">GST</option>
                <option value="2">Non GST</option>
                <option value="3">IGST</option>
                </select>            
            </div>

            <div class="row mb-4">
            <label for="temp" class="form-label">Select Template</label>
                <select id="temp" name="temp" class="form-select">
                <option value="0">New Temp</option>
                                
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
  document.addEventListener('DOMContentLoaded', function () {
    const purchaseStatus = document.getElementById('sale-status');
    const paidAmountGroup = document.getElementById('paid-amount-group');
    const partialAmountGroup = document.getElementById('partial-amount-group');

    purchaseStatus.addEventListener('change', function () {
      if (this.value === '3') { // Show Paid Amount input if status value is 3
        paidAmountGroup.classList.remove('d-none');
        partialAmountGroup.classList.add('d-none');
      }
      else if (this.value === '14') {
        partialAmountGroup.classList.remove('d-none');
        paidAmountGroup.classList.add('d-none');
      }
      else { // Hide Paid Amount input for other status values
        paidAmountGroup.classList.add('d-none');
        partialAmountGroup.classList.add('d-none');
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
<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('invoice_client').value = "0";
        document.getElementById('invoice_no').value = "0";
        document.getElementById('FilterTransaction').value = "0";
        document.getElementById('gst_type').value = "0";
        document.getElementById('date_type').value = "1";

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
    const tempSelect = document.getElementById('temp');
    const clientIdInput = document.getElementById('client_id');

    const clientList = {
        @foreach($clientList as $client)
            "{{ $client->mobile_no }}": { name: "{{ $client->name }}", id: "{{ $client->id }}" },
        @endforeach
    };

    function populateEstimationOptions(clientId) {
        // Clear existing options except for the default
        const estimationData = @json($estimationNo);

        tempSelect.innerHTML = '<option value="0">New Temp</option>';

        // Filter the estimations for the selected client
        const clientEstimations = estimationData.filter(estimation => estimation.client_id == clientId);

        // Add the filtered estimations as options
        clientEstimations.forEach(estimation => {
            const option = document.createElement('option');
            option.value = estimation.id;
            option.textContent = estimation.estimation_no;
            tempSelect.appendChild(option);
        });
    }

    mobileInput.addEventListener('input', function () {
        const selectedMobile = mobileInput.value;

        // Check if the mobile number exists in the client list
        if (clientList[selectedMobile]) {
            const clientDetails = clientList[selectedMobile];
            clientInput.value = clientDetails.name;
            clientIdInput.value = clientList[selectedMobile].id;

            // Populate the estimation numbers for the selected client
            populateEstimationOptions(clientDetails.id);
        } else {
            // Clear the client name and template options if no match is found
            clientInput.value = '';
            clientIdInput.value = 0;
            //populateEstimationOptions(null);
        }
    });
  });
  
</script>
<script>
  document.getElementById('submit-link').addEventListener('click', function(e) {
    e.preventDefault();

    var clientSelect = document.getElementById('client');
    var tempSelect = document.getElementById('temp');
    var mobileSelect = document.getElementById('mobile');
    var clientIdSelect = document.getElementById('client_id');
    var typeSelect = document.getElementById('type');

    var client = clientSelect.value;
    var temp = tempSelect.value;
    var mobile = mobileSelect.value.trim();
    var clientID = clientIdSelect.value;
    var type = typeSelect.value;
    var menuID = "{{ $menuID }}";

    if (!client) {
        showAlert('Please Enter Client', 'alert-danger', 'mdi mdi-alert-outline');
        return;
    }

    if (!mobile) {
        showAlert('Please Enter Mobile Number', 'alert-danger', 'mdi mdi-alert-outline');
        return;
    }

    if (mobile.length !== 10 || !/^\d{10}$/.test(mobile)) {
        showAlert('Mobile number must be exactly 10 digits', 'alert-danger', 'mdi mdi-alert-outline');
        return;
    }

    // Construct the request URL
    var url = "{{ url('sales-new-sr') }}/" + clientID + "/" + temp + "/" + mobile + "/" + client + "/" + type + "/" + menuID + "/" + 1;

    // Send AJAX request
    showLoader();
    $.ajax({
        url: url,
        type: "GET",
        success: function(response) {
            if (response.success) {
              hideLoader();
              $('#tenantRegistrationModal').modal('hide');
              var redirect = "{{ url('sales-new-sr') }}/" + clientID + "/" + temp + "/" + mobile + "/" + client + "/" + type + "/" + menuID + "/" + 0;
              window.open(redirect, '_blank');
                
            } else {
              hideLoader();
                showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                setTimeout(() => {
                  var menuID = "27"; // Blade variable passed from the server
                  window.location.href = "{{ route('job-list-sr') }}?id=" + menuID;
                }, 3000);
            }
        },
        error: function(xhr) {
          hideLoader();
            var errorMessage = xhr.responseJSON ? xhr.responseJSON.message : "Something went wrong!";
            showAlert(errorMessage, 'alert-danger', 'mdi mdi-alert-outline');
            setTimeout(() => {
              var menuID = "27"; // Blade variable passed from the server
              window.location.href = "{{ route('job-list-sr') }}?id=" + menuID;
                }, 3000);
        }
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
        clientList: "{{ route('sales-list-sr') }}?id=" + menuID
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
  function openStatusModal(orderId,status,jobID,serviceAmount,billAmount) {
    document.getElementById('cash-amount-group').classList.add('d-none');
    document.getElementById('both-amount-group').classList.add('d-none');
    document.getElementById('paid-amount-group').classList.add('d-none');
    document.getElementById('partial-amount-group').classList.add('d-none');

    const total = parseFloat(billAmount) + parseFloat(serviceAmount);

    document.getElementById('sale-id').value = orderId;
    document.getElementById('job-id').value = jobID;
    document.getElementById('service-amount').value = serviceAmount;
    document.getElementById('paid-amount').value = total;
    document.getElementById('bill-amount').value = billAmount;

    $('#sale-status').val(status);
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
                    url: "{{ route('sales-status-update-sr') }}",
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
function openEditPage(url) {
    window.open(url, '_blank');
}
</script>
<script>
  function openSend(invoiceID,mobile) {
    document.getElementById('invoiceID').value = invoiceID;
    document.getElementById('mobile-no').value = mobile;
    var modal = new bootstrap.Modal(document.getElementById('sendBill'), {});
    modal.show();
}

</script>
<script>
$(document).ready(function () {
    $('#send-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#sendBill').modal('hide');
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
                    url: "{{ route('send-bill-sr') }}",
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
    document.addEventListener("DOMContentLoaded", function() {
        const serviceAmount = document.getElementById("service-amount");
        const billAmount = document.getElementById("bill-amount");
        const paidAmount = document.getElementById("paid-amount");

        function updatePaidAmount() {
            const serviceValue = parseFloat(serviceAmount.value) || 0;
            const billValue = parseFloat(billAmount.value) || 0;
            paidAmount.value = serviceValue + billValue;
        }

        serviceAmount.addEventListener("input", updatePaidAmount);
        billAmount.addEventListener("input", updatePaidAmount);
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
                    url: "{{ route('sales-note-update-sr') }}",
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

