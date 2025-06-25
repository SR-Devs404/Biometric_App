@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Purchase')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>/* Custom width for modal */
.modal-lg-custom {
  max-width: 1150px; /* Adjust this value as needed */
}
.modal-lg-custom2 {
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
<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Bill Generated</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$waitingAmount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-timer-sand mdi-36px"></div>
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
        <form method="GET" action="{{ route('sales-open') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
                <!-- Client Filter -->
                <input type="hidden" id="filter_menu_id" name="id" value="{{ $menuID }}">
                <div class="col-md-4 user_role">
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
                <div class="col-md-4 user_plan">
                <select id="open_invoice" name="open_invoice" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Invoice</option>
                    @foreach($invoiceNo as $invoice)
                            <option value="{{ $invoice->invoice_no }}" {{ request('open_invoice') == $invoice->invoice_no ? 'selected' : '' }}>
                                {{ $invoice->invoice_no }}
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
    <a href="{{ route('export-purchase', [
                'order_dealer' => request('order_dealer'),
                'purchase_invoice' => request('purchase_invoice'),
                'status_id' => request('status_id'),
                'filter_date_range' => request('filter_date_range'),
                'search' => request('search'),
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
             New Sales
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Invoice Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Invoice No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Client</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Total Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Paid Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Paid Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
    @foreach($invoiceList as $index => $invoice)
    <!-- Main row -->
    <tr class="clickable-row"
        data-id="{{ $invoice->id }}"
        data-invoiceNo="{{$invoice->invoice_no}}"
        data-invoiceDate="{{$invoice->invoice_date}}""
        data-status="{{$invoice->statusInfo->name ?? ''}}"
        data-statusId="{{$invoice->statusInfo->id}}"
        data-note="{{$invoice->note}}"
        data-totalAmount="{{$invoice->total_amount}}"
        data-client="{{$invoice->clientInfo->name ?? ""}}"
        data-invoiceItemInfo="{{ json_encode($invoice->billItemInfo) }}"
    >
        <td>
            <div class="circle-btn">
                <!-- Icon to view details -->
                <i class="hover-link mdi mdi-eye view-details " style="cursor:pointer;" title="View"></i>

                <i class="hover-link mdi mdi-pencil note-details " style="cursor:pointer;" title="Note"></i>

                <a href="javascript:void(0);" onclick="openSend('{{ $invoice->id }}','{{$invoice->clientInfo->mobile_no}}')" title="Edit" class="hover-link">
                <i class="mdi mdi-send"></i>
            </a>
            <a href="javascript:void(0);" 
              class="hover-link open-pdf-modal" 
              data-id="{{ $invoice->id }}" >
                <i class="mdi mdi-download"></i>
            </a>

                <!-- Delete icon -->
                <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $invoice->id }}" data-type="invoice_order"></i>
            </div>
        </td>
        <td style="min-width: 150px; max-width: 100%;">
              <span 
                  class="badge status-badge" 
                  style="background-color: {{ $invoice->statusInfo->color }};" 
                  onclick="openStatusModal('{{ $invoice->id }}','{{$invoice->status}}')">
                  {{ $invoice->statusInfo->name }}
              </span>
          </td>

        <td style="text-align: center;">
            {{ ($invoiceList->currentPage() - 1) * $invoiceList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->invoice_date ? Carbon::parse($invoice->invoice_date)->format($settings->dateFormate) : '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">
        <i class="hover-link view-details " style="cursor:pointer;" title="View">
          {{ $invoice->invoice_no }}
        </i>
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->clientInfo->name ?? ''}}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->total_amount }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->paid_amount }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->paid_date ? Carbon::parse($invoice->paid_date)->format($settings->dateFormate) : '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->createdByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->updatedByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $invoice->created_at ? Carbon::parse($invoice->created_at)->format($settings->dateFormate) : '' }}</td>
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
          <input type="hidden" class="form-label" name="purchase_id" id="purchase-id" value="0">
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
          <input type="hidden" name="pdf_type" id="send_pdf_type" value="4">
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
                    <input type="hidden" name="pdf_type" id="pdf_type" value="4">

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
  <div class="modal-dialog modal-lg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Purchase Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf

          <div id="product-details-section">
            <input type="hidden" class="form-control" id="client_id" name="client_id" value="0" />
            <!-- First Row -->
            <div class="row mb-4">
              <div class="col-md-3">
              <datalist id="mobileSuggestions">
                    @foreach($clientList as $client)
                        <option value="{{ $client->mobile_no }}">{{ $client->name }}</option>
                    @endforeach
                </datalist>
                <label for="invoice_no" class="form-label">Mobile No</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                    <input type="text" list="mobileSuggestions" class="form-control" id="mobile" name="mobile" 
                          placeholder="Mobile No" aria-label="Mobile No" required 
                          pattern=".{10,10}" maxlength="10" minlength="10" title="Enter exactly 10 characters"
                          oninput="this.value = this.value.slice(0, 10);" />

                </div>
              </div>
              <div class="col-md-3">
                <label for="invoice_no" class="form-label">Client</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                  <input type="text" class="form-control" id="client" name="client" placeholder="Client Name" aria-label="Client Name" required />
                </div>
              </div>
              <div class="col-md-3">
                <label for="invoice_no" class="form-label">Invoice No</label>
                <input type="text" class="form-control" id="invoice_no" name="invoice_no" placeholder="Invoice No" value="{{ $saleInvoiceNo }}" readonly  />
              </div>
              <div class="col-md-3">
                <label for="invoice_date" class="form-label">Invoice Date</label>
                <input type="date" class="form-control" id="invoice_date" name="invoice_date" value="{{ Carbon::now()->format('Y-m-d') }}" placeholder="Invoice Date" />

              </div>
            </div>

            <div id="product-rows">
            <div class="row mb-4 align-items-end">
              <div class="col-md-3">
              <label for="product" class="form-label">Select Item</label>
                <input type="text" list="productSuggestions" id="product" name="product[]" class="form-control" placeholder="Select Item"  required>
              </div>
              <div class="col-md-3">
              <label for="des" class="form-label">Description</label>
                <input type="text" class="form-control description" id="description" name="description[]" placeholder="Description"/>
              </div>
              <div class="col-md-1">
              <label for="qty" class="form-label">Qty/Hrs</label>
                <input type="number" class="form-control qty" id="qty" name="qty[]" placeholder="Nos" oninput="calculatePurchaseAmount(this)" required />
              </div>
                           <div class="col-md-2">
              <label for="rate" class="form-label">Rate</label>
                <input type="number" class="form-control rate" id="rate" name="rate[]" step="0.01" placeholder="Rate Amount" oninput="calculatePurchaseAmount(this)" required />
              </div>
              <div class="col-md-2">
              <label for="amount" class="form-label">Amount</label>
                <input type="number" class="form-control amount" id="amount" name="amount[]" placeholder="Amount" required />
              </div>
              <div class="col-md-1 d-flex justify-content-between align-items-center"  style="padding-left: 6px;">
                <button type="button" class="btn btn-outline-primary btn-lm me-1" onclick="addProductRow()">+</button>
              </div>
            </div>
          </div>

          <datalist id="productSuggestions">
            @foreach($products as $product)
              <option value="{{ $product }}"></option>
            @endforeach
          </datalist>
            <!-- Fourth Row -->
            <div id="summary">
                <div class="row mb-4">
                  <div class="col-md-3 ms-auto">
                    <label class="form-label">Total Amount</label>
                    <input type="number" class="form-control" name="total_amount" placeholder="Total" readonly />
                  </div>
                </div>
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


<!-- Purchase Details -->
<div class="modal fade" id="PurchaseModal" tabindex="-1" aria-labelledby="PurchaseModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="PurchaseModalLabel">New Purchase</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="purchase-form">
          @csrf

          <div id="product-details-section">
            <!-- First Row -->
            <div class="row mb-4">
              <div class="col-md-3">
              <input type="hidden" id="id" name="id" class="form-control id"  value="0">
                <label for="purchase_invoice_no" class="form-label">Invoice No</label>
                <input type="text" class="form-control" id="purchase_invoice_no" name="invoice_no" placeholder="Invoice No" value="" readonly/>
              </div>
              <div class="col-md-3">
                <label for="purchase_invoice_date" class="form-label">Invoice Date</label>
                <input type="date" class="form-control" id="purchase_invoice_date" name="invoice_date" 
                  placeholder="Invoice Date" value=""/>
              </div>
              <div class="col-md-3">
                <label for="purchase_dealer" class="form-label">Dealer</label>
                <input type="text" list="dealerSuggestions" id="purchase_dealer" name="dealer" class="form-control" placeholder="Select Dealer" readonly>
              </div>
              <div class="col-md-3">
                <label for="purchase_ref_no" class="form-label">Ref No</label>
                <input type="text" class="form-control" id="purchase_ref_no" name="ref_no" placeholder="Ref No" />
                
              </div>
            </div>

            <div id="purchase-product-rows">
                <!-- Purchase Item -->
          </div>
          <datalist id="purchase_productSuggestions">
            @foreach($products as $product)
              <option data-id="{{ $product->id }}" value="{{ $product->name }}"></option>
            @endforeach
          </datalist>
            <!-- Fourth Row -->
            <div id="summary">
                <div class="row mb-4">
                  <div class="col-md-2">
                    <label for="purchase_net_amount" class="form-label">Net Amount</label>
                    <input type="number" class="form-control" id="purchase_net_amount" name="net_amount" placeholder="Net Amount" value="" readonly />
                  </div>
                  <div class="col-md-2">
                    <label for="purchase_net_amount" class="form-label">SGST Amount</label>
                    <input type="number" id="purchase_total_sgst" name="total_sgst" class="form-control purchase_total_sgst"  value="0" readonly>
                  </div>
                  <div class="col-md-2">
                    <label for="purchase_net_amount" class="form-label">CGST Amount</label>
                    <input type="number" id="purchase_total_cgst" name="total_cgst" class="form-control purchase_total_cgst"  value="0" readonly>
                  </div>
                  <div class="col-md-2">
                    <label for="purchase_tax_amount" class="form-label">Tax Amount</label>
                    <input type="number" class="form-control" id="purchase_tax_amount" name="tax_amount" placeholder="Tax Amount" value="0" readonly />
                  </div>
                  <div class="col-md-2">
                    <label for="purchase_round_off" class="form-label">Round Off</label>
                    <input type="number" class="form-control" id="purchase_round_off" name="round_off" placeholder="Round Off" value="0" readonly />
                  </div>
                  <div class="col-md-2">
                    <label for="purchase_total_amount" class="form-label">Total Amount</label>
                    <input type="number" class="form-control" id="purchase_total_amount" name="total_amount" placeholder="Total" value="0" readonly />

                  </div>
                </div>
              </div>

          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="purchase-form">Update</button>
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
        document.getElementById('orderDealer').value = "0";
        document.getElementById('purchase_invoice').value = "0";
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
let products = @json($products); // Pass the products data to JavaScript

function addProductRow() {
  const newRow = document.createElement('div');
  newRow.classList.add('row', 'mb-4', 'align-items-end');
  newRow.innerHTML = `
      <div class="col-md-3">
              <label for="product" class="form-label">Select Item</label>
                <input type="text" list="productSuggestions" id="product" name="product[]" class="form-control" placeholder="Select Item"  required>
              </div>
              <div class="col-md-3">
              <label for="des" class="form-label">Description</label>
                <input type="text" class="form-control hsn-code" id="des" name="des[]" placeholder="Description"/>
              </div>
              <div class="col-md-1">
              <label for="qty" class="form-label">Qty/Hrs</label>
                <input type="number" class="form-control qty" id="qty" name="qty[]" placeholder="Nos" oninput="calculatePurchaseAmount(this)" required />
              </div>
              <div class="col-md-2">
              <label for="rate" class="form-label">Rate</label>
                <input type="number" class="form-control rate" id="rate" name="rate[]" step="0.01" placeholder="Rate Amount" oninput="calculatePurchaseAmount(this)" required />
              </div>
              <div class="col-md-2">
              <label for="amount" class="form-label">Amount</label>
                <input type="number" class="form-control amount" id="amount" name="amount[]" placeholder="Amount" required />
              </div>
      
      <div class="col-md-1 d-flex justify-content-between align-items-center"  style="padding-left: 6px;">
                <button type="button" class="btn btn-outline-primary btn-sm me-1" onclick="addProductRow()">+</button>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeProductRow(this)">-</button>
      </div>
  `;
  document.getElementById('product-rows').appendChild(newRow);
}

function addProductRow1() {
  const newRow = document.createElement('div');
  newRow.classList.add('row', 'mb-4', 'align-items-end');
  newRow.innerHTML = `
      <div class="col-md-3">
              <label for="purchase_product" class="form-label">Product</label>
                <input type="text" list="purchase_productSuggestions" id="purchase_product" name="product[]" class="form-control" placeholder="Product"  oninput="updateProductDetails1(this)">
                <input type="hidden" name="purchaseItem_id[]" class="purchaseItem-id" value="0">
                <input type="hidden" name="product_id[]" class="purchase-product-id">
      </div>
      <div class="col-md-2">
              <label for="purchase_hsn_code" class="form-label">HSN Code</label>
                <input type="text" class="form-control purchase-hsn-code" id="purchase_hsn_code" name="hsn_code[]" placeholder="HSN Code"/>
      </div>
      <div class="col-md-1">
        <label for="purchase-qty" class="form-label">Quantity</label>
          <input type="number" class="form-control purchase-qty" name="qty[]" placeholder="Nos" oninput="calculatePurchaseAmount1(this)"/>
      </div>
      <div class="col-md-1">
              <label for="purchase_tax" class="form-label">Tax %</label>
                <input type="number" class="form-control purchase-tax" id="purchase_tax" name="tax[]" placeholder="%" readonly/>
                <input type="hidden" class="form-control purchase-sgst_tax" id="pruchase_sgst_tax" name="sgst_tax[]" />
                <input type="hidden" class="form-control purchase-cgst_tax" id="purchase_cgst_tax" name="cgst_tax[]"  />
      </div>
      <div class="col-md-2">
              <label for="purchase_rate" class="form-label">Rate</label>
                <input type="number" class="form-control purchase-rate" id="purchase_rate" name="rate[]" step="0.01" placeholder="Rate Amount"  oninput="calculatePurchaseAmount1(this)"/>
      </div>
      <div class="col-md-2">
              <label for="purchaseitem_amount" class="form-label">Purchase Amount</label>
                <input type="number" class="form-control purchaseitem-amount" id="purchaseitem_amount" name="purchase_amount[]" placeholder="Purchase Amount" readonly required />
                <input type="hidden" name="sgst_amount[]" class="form-control purchase-sgst">
                <input type="hidden" name="cgst_amount[]" class="form-control purchase-cgst">
                <input type="hidden" name="gst_amount[]" class="form-control purchase-gst">
                <input type="hidden" name="product_rate[]" class="form-control purchase-product_rate">
                <input type="hidden" name="total_rate[]" class="form-control purchase-total_rate">
              </div>
      
      <div class="col-md-1 d-flex justify-content-between align-items-center"  style="padding-left: 6px;">
                <button type="button" class="btn btn-outline-primary btn-sm me-1" onclick="addProductRow1()">+</button>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeProductRow(this)">-</button>
      </div>
  `;
  document.getElementById('purchase-product-rows').appendChild(newRow);
}

function removeProductRow(button) {
  button.closest('.row').remove();
  calculateSummary();
  calculateSummary1();
}




function calculatePurchaseAmount(input) {
  const row = input.closest('.row');
  const quantity = parseFloat(row.querySelector('.qty').value) || 0;
  const rate = parseFloat(row.querySelector('.rate').value) || 0;

  // Calculate purchase amount: quantity * (rate + (rate * tax / 100))

  let totalRate =quantity * rate;

//  let purchaseAmount = totalRate + gst;
 purchaseAmount = Math.round(totalRate);

  row.querySelector('.amount').value = purchaseAmount;
  calculateSummary()
  
}
window.updateProductId = function (input) {
    const selectedOption = Array.from(document.getElementById('productSuggestions').options).find(option => option.value === input.value);
    input.closest('.col-md-3').querySelector('.product-id').value = selectedOption ? selectedOption.getAttribute('data-id') : '';
  };

  function calculatePurchaseAmount1(input) {
  const row = input.closest('.row');
  const quantity = parseFloat(row.querySelector('.purchase-qty').value) || 0;
  const rate = parseFloat(row.querySelector('.purchase-rate').value) || 0;
  const tax = parseFloat(row.querySelector('.purchase-tax').value) || 0;
  const sgst_tax = parseFloat(row.querySelector('.purchase-sgst_tax').value) || 0;
  const cgst_tax = parseFloat(row.querySelector('.purchase-cgst_tax').value) || 0;


  let purchaseAmount = quantity * (rate + (rate * tax / 100));
  let totalRate =quantity * rate;

  let product_rate  = rate + (rate * tax /100);
  
  
  let sgstAmount = (totalRate * sgst_tax) / 100;
  let cgstAmount = (totalRate * cgst_tax) / 100;
  // Round purchase amount to the nearest integer if above .50

 // let gstAmount = sgstAmount + cgstAmount;
  
  product_rate = product_rate;

 let sGst = sgstAmount;
 let cGst = cgstAmount;
 let gst = sGst + cGst;

//  let purchaseAmount = totalRate + gst;
 purchaseAmount = Math.round(purchaseAmount);

  row.querySelector('.purchaseitem-amount').value = purchaseAmount;
  row.querySelector('.purchase-sgst').value = sGst;
  row.querySelector('.purchase-cgst').value = cGst;
  row.querySelector('.purchase-gst').value = gst;
  row.querySelector('.purchase-product_rate').value = product_rate;
  row.querySelector('.purchase-total_rate').value = totalRate;
  calculateSummary1()
}

</script>
<script>
  function calculateSummary() {
    let totalAmount = 0;

    
    // Loop through each product row to calculate sums
    document.querySelectorAll('#product-rows .row').forEach(row => {
      const purchaseAmount = parseFloat(row.querySelector('.amount')?.value || 0);

      // Add up total purchase amounts
      totalAmount += purchaseAmount;

    });


  
    let total = Math.round(totalAmount);
    
    document.querySelector('input[name="total_amount"]').value = total.toFixed(2);
  }

  // Attach `calculateSummary` to relevant input events
  document.addEventListener('input', (event) => {
    if (
      event.target.matches('.rate') || 
      event.target.matches('.qty') || 
      event.target.matches('.amount')
    ) {
      calculateSummary();
    }
  });
</script>

<script>
  function calculateSummary1() {
  let netAmount = 0;
  let taxAmount = 0;
  let totalAmount = 0;
  let totalsgst = 0;
  let totalcgst = 0;
  // Loop through each product row to calculate sums


  document.querySelectorAll('#purchase-product-rows .row').forEach(row => {
    const purchaseAmount = parseFloat(row.querySelector('.purchaseitem-amount')?.value || 0);
    const tax = parseFloat(row.querySelector('.purchase-tax')?.value || 0);
    const rate = parseFloat(row.querySelector('.purchase-rate')?.value || 0);
    const quantity = parseFloat(row.querySelector('.purchase-qty')?.value || 0);
    const sgst = parseFloat(row.querySelector('.purchase-sgst')?.value || 0);
    const cgst = parseFloat(row.querySelector('.purchase-cgst')?.value || 0);
    const gst = parseFloat(row.querySelector('.purchase-gst')?.value || 0);

    // Add up rate * quantity for Net Amount
    netAmount += rate * quantity;

    // Add up tax * quantity for Tax Amount
    taxAmount += gst;

    // Add up total purchase amounts
    totalAmount += purchaseAmount;
    
    totalAmount = Math.round(totalAmount);

    totalsgst += sgst;
    totalcgst += cgst;
  });

  // Update summary fields
  totalAmount = totalAmount

    let roundOff = 0;
    let finalTotal = netAmount + taxAmount;
    let roundedTotal = Math.round(totalAmount);
    roundOff = (roundedTotal - finalTotal).toFixed(2);

  document.querySelector('input[id="purchase_round_off"]').value = roundOff;  
  document.querySelector('input[id="purchase_net_amount"]').value = netAmount.toFixed(2);
  document.querySelector('input[id="purchase_tax_amount"]').value = taxAmount.toFixed(2);
  document.querySelector('input[id="purchase_total_amount"]').value = totalAmount.toFixed(2);
  document.querySelector('input[id="purchase_total_sgst"]').value = totalsgst.toFixed(2);
  document.querySelector('input[id="purchase_total_cgst"]').value = totalcgst.toFixed(2);
}

// Attach `calculateSummary` to relevant events
document.addEventListener('input', (event) => {
  if (
    event.target.matches('.purchase-rate') || 
    event.target.matches('.purchase-qty') || 
    event.target.matches('.purchase-tax') || 
    event.target.matches('.purchaseitem-amount')
  ) {
    calculateSummary1();
  }
});

</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
            let purchaseNo = row.getAttribute('data-purchaseId');
            let invoiceNo = row.getAttribute('data-invoiceNo');
            let refNo = row.getAttribute('data-refNo');
            let invoiceDate = row.getAttribute('data-invoiceDate');
            let paidAmount = row.getAttribute('data-paidAmount');
            let purchaseAmount = row.getAttribute('data-purchaseAmount');
            let saleAmout = row.getAttribute('data-saleAmout');
            let totalAmount = row.getAttribute('data-totalAmount');
            let totalTax = row.getAttribute('data-totalTax');
            let sgst = row.getAttribute('data-sgst');
            let cgst = row.getAttribute('data-cgst');
            let roundOff = row.getAttribute('data-roundOff');
            let netAmount = row.getAttribute('data-netAmount');
            let dealer = row.getAttribute('data-dealer');
            let purchaseItemInfos = row.getAttribute('data-purchaseItemInfo');

            document.getElementById('id').value = id;
            document.getElementById('purchase_invoice_no').value = invoiceNo;
            document.getElementById('purchase_ref_no').value = refNo;
            document.getElementById('purchase_invoice_date').value = invoiceDate;
            document.getElementById('purchase_dealer').value = dealer;
            document.getElementById('purchase_net_amount').value = netAmount;
            document.getElementById('purchase_tax_amount').value = totalTax;
            document.getElementById('purchase_total_amount').value = totalAmount;
            document.getElementById('purchase_total_sgst').value = sgst;
            document.getElementById('purchase_total_cgst').value = cgst;
            document.getElementById('purchase_round_off').value = roundOff;
          
let purchaseItems = JSON.parse(purchaseItemInfos);
let purchaseItemDetailsContainer = document.getElementById('purchase-product-rows');

purchaseItems.forEach(purchaseItem => {
    // Create a container for each order
    let purchaseItemRow = document.createElement('div');
    purchaseItemRow.classList.add('row', 'mb-4', 'align-items-end');

    // Product field
    let productField = `
        <div class="col-md-3">
              <label for="purchase_product" class="form-label">Product</label>
                <input type="text" list="purchase_productSuggestions" id="purchase_product" name="product[]" class="form-control" placeholder="Product" value="${purchaseItem.product_info ? purchaseItem.product_info.name : ''}" oninput="updateProductDetails1(this)">
                <input type="hidden" name="purchaseItem_id[]" class="purchaseItem-id" value="${purchaseItem.id ? purchaseItem.id : 0}">
                <input type="hidden" name="product_id[]" class="purchase-product-id" value="${purchaseItem.product_id ? purchaseItem.product_id : 0}">
        </div>
    `;

    // Dealer field
    let hsnField = `
        <div class="col-md-2">
              <label for="purchase_hsn_code" class="form-label">HSN Code</label>
                <input type="text" class="form-control purchase-hsn-code" id="purchase_hsn_code" name="hsn_code[]" placeholder="HSN Code" value="${purchaseItem.hsncode ? purchaseItem.hsncode : ''}"/>
        </div>
    `;

    // Amount field
    let qtyField = `
        <div class="col-md-1">
        <label for="purchase-qty" class="form-label">Quantity</label>
          <input type="number" class="form-control purchase-qty" name="qty[]" placeholder="Nos" value="${purchaseItem.qty ? purchaseItem.qty : 0}" oninput="calculatePurchaseAmount1(this)"/>
      </div>
    `;

    let taxField = `
          <div class="col-md-1">
              <label for="purchase_tax" class="form-label">Tax %</label>
                <input type="number" class="form-control purchase-tax" id="purchase_tax" name="tax[]" placeholder="%" value="${purchaseItem.tax ? purchaseItem.tax : 0}" readonly/>
                <input type="hidden" class="form-control purchase-sgst_tax" id="pruchase_sgst_tax" name="sgst_tax[]" value="${purchaseItem.tax ? purchaseItem.sgst_tax : 0}" />
                <input type="hidden" class="form-control purchase-cgst_tax" id="purchase_cgst_tax" name="cgst_tax[]" value="${purchaseItem.tax ? purchaseItem.cgst_tax : 0}" />
          </div>
    `;

    let rateField = `
            <div class="col-md-2">
              <label for="purchase_rate" class="form-label">Rate</label>
                <input type="number" class="form-control purchase-rate" id="purchase_rate" name="rate[]" step="0.01" placeholder="Rate Amount" value="${purchaseItem.rate ? purchaseItem.rate : 0}" oninput="calculatePurchaseAmount1(this)"/>
            </div>
    `;

    let purchaseAmountField = `
            <div class="col-md-2">
              <label for="purchaseitem_amount" class="form-label">Purchase Amount</label>
                <input type="number" class="form-control purchaseitem-amount" id="purchaseitem_amount" name="purchase_amount[]" placeholder="Purchase Amount" value="${purchaseItem.total_amt ? purchaseItem.total_amt : 0}" readonly required />
                <input type="hidden" name="sgst_amount[]" class="form-control purchase-sgst"  value="${purchaseItem.sgst ? purchaseItem.sgst : 0}">
                <input type="hidden" name="cgst_amount[]" class="form-control purchase-cgst"  value="${purchaseItem.cgst ? purchaseItem.cgst : 0}">
                <input type="hidden" name="gst_amount[]" class="form-control purchase-gst"  value="${purchaseItem.tax_amt ? purchaseItem.tax_amt : 0}">
                <input type="hidden" name="product_rate[]" class="form-control purchase-product_rate"  value="0">
                <input type="hidden" name="total_rate[]" class="form-control purchase-total_rate"  value="${purchaseItem.total_rate ? purchaseItem.total_rate : 0}">
              </div>
    `;

    let buttonField = `
              <div class="col-md-1 d-flex justify-content-between align-items-center"  style="padding-left: 6px;">
                <button type="button" class="btn btn-outline-primary btn-sm me-1" onclick="addProductRow1()">+</button>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeProductRow(this)">-</button>
              </div>
    `;

    // Append fields to the orderRow div
    purchaseItemRow.innerHTML = productField + hsnField + qtyField + taxField + rateField + purchaseAmountField + buttonField;
    
    // Append the orderRow to the orderDetailsContainer
    purchaseItemDetailsContainer.appendChild(purchaseItemRow);
});
            
            var modal = new bootstrap.Modal(document.getElementById('PurchaseModal'), {});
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
    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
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
                    url: "{{ route('purchase-order-create') }}",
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
    $('#purchase-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#purchase-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#PurchaseModal').modal('hide');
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
                    url: "{{ route('purchase-order-update') }}",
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
        clientList: "{{ route('purchase-order') }}?id=" + menuID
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
                showLoader();
                $.ajax({
                    url: "{{ route('purchase-order-status-update') }}",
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
                    url: "{{ route('purchase-order-note-update') }}",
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
                    url: "{{ route('send-purchase_return') }}",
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

