@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'Order')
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
            <p class="text-heading mb-1">Total Order</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalOrder}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-cart-arrow-up mdi-36px"></div>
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
            <p class="text-heading mb-1">Recived</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$recived}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-cart-arrow-down mdi-36px scaleX-n1"></div>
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
            <p class="text-heading mb-1">Not Recived</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$notRecived}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <div class="mdi mdi-cart-remove mdi-36px"></div>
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
            <p class="text-heading mb-1">Return</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$return}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-cart-off mdi-36px"></div>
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
        <form method="GET" action="{{ route('order-list-sr') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
                <!-- Client Filter -->
                <input type="hidden" id="filter_menu_id" name="id" value="{{ $menuID }}">
                <div class="col-md-4 user_role">
                <select id="orderDealer" name="order_dealer" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Dealer</option>
                    @foreach($dealers as $dealer)
                            <option value="{{ $dealer->id }}" {{ request('order_dealer') == $dealer->id ? 'selected' : '' }}>
                                {{ $dealer->name }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Bill Type Filter -->
                <div class="col-md-4 user_plan">
                <select id="orderProduct" name="order_product" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Product</option>
                    @foreach($productList as $product)
                            <option value="{{ $product->id }}" {{ request('order_product') == $product->id ? 'selected' : '' }}>
                                {{ $product->productInfo->name }}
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
             New Order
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Product</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Serial No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Dealer</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Job ID</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Remarks</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
    @foreach($orderList as $index => $order)
    <!-- Main row -->
    <tr class="clickable-row"
        data-id="{{ $order->id }}"
        data-remark="{{$order->remark}}"
        data-jobID="{{$order->jobinfo->job_id ?? ''}}"
        data-client="{{$order->clientInfo->name ?? ''}}"
        data-mobile="{{$order->clientInfo->mobile_no ?? ''}}"
        data-product="{{$order->productInfo->name}}"
        data-dealer="{{$order->dealerInfo->name}}"
        data-sno="{{$order->s_no}}"
    >
        <td>
            <div class="circle-btn">
                <!-- Icon to view details -->
                <i class="hover-link mdi mdi-eye view-details " style="cursor:pointer;" title="View"></i>

                <i class="hover-link mdi mdi-pencil note-details" style="cursor:pointer;" title="Note"></i>
                <!-- Delete icon -->
                <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $order->id }}" data-type="order"></i>
            </div>
        </td>
        <td style="text-align: center;">
            {{ ($orderList->currentPage() - 1) * $orderList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
        </td>
        <td style="min-width: 150px; max-width: 100%;">
              <span 
                  class="badge status-badge" 
                  style="background-color: {{ $order->statusInfo->color }};" 
                  onclick="openStatusModal('{{ $order->id }}','{{$order->status}}','{{$order->remark}}')">
                  {{ $order->statusInfo->name }}
              </span>
          </td>

          <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($order->created_at)->format($settings->dateFormate) }}</td>
        <td style="min-width: 150px; max-width: 100%;">
            <a href="#" 
              onclick="handleClick(event, '{{ route('account-settings', ['id' => $order->id]) }}')" 
              title="Edit" 
              class="hover-link">
                {{ $order->productInfo->name }}
            </a>
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ $order->s_no }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $order->dealerInfo->name }}</td>   
        <td style="min-width: 150px; max-width: 100%;">{{ $order->jobInfo->job_id ?? ''}}</td>             
        <td style="min-width: 150px; max-width: 100%;">{{ $order->remarks }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $order->createdByInfo->name }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $order->updatedByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $order->updated_at ? Carbon::parse($order->updated_at)->format($settings->dateFormate) : '' }}</td>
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
          <input type="hidden" class="form-label" name="order_id" id="order-id" value="0">
          <div class="mb-4">
            <label for="order-status" class="form-label">Status</label>
            <select id="order-status" name="status" class="form-select text-capitalize w-100">
              <option value="" disabled selected>Select Status</option>
              @foreach($statusList as $status)
                <option value="{{ $status->id }}">{{ $status->name }}</option>
              @endforeach
            </select>
          </div>
          
          <div class="mb-4 d-none" id="sno-group">
            <label for="sno" class="form-label">sno</label>
            <input type="text" id="sno" name="sno" class="form-control" placeholder="Enter Serial No">
          </div>
          <div class="mb-4 d-none" id="return-note-group">
            <label for="return_remark" class="form-label">Remark</label>
            <textarea id="return_remark" name="remark" class="form-control" rows="3" placeholder="Enter Remark"></textarea>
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

<!-- Pagination -->
<!-- Pagination -->
@php
    $currentPage = $orderList->currentPage();
    $lastPage = $orderList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $orderList->firstItem() }}</strong> to <strong>{{ $orderList->lastItem() }}</strong> of <strong>{{ $orderList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $orderList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $orderList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $orderList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $orderList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $orderList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          
          <div id="order-details-section">
          <h6>Order Details</h6>
          <input type="hidden" class="form-control" id="client_id" name="client_id" value="0" />
            <div class="row mb-4">
              <div class="col-md-4">
              <datalist id="mobileSuggestions">
                    @foreach($clientList as $client)
                        <option value="{{ $client->mobile_no }}">{{ $client->name }}</option>
                    @endforeach
                </datalist>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                  <input type="text" list="mobileSuggestions" class="form-control" id="mobile" name="mobile" 
                          placeholder="Mobile No" aria-label="Mobile No" required 
                          pattern=".{10,10}" maxlength="10" minlength="10" title="Enter exactly 10 characters"
                          oninput="this.value = this.value.slice(0, 10);" />
                  
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                  <input type="text" class="form-control" id="client" name="client" placeholder="Client Name" aria-label="Client Name" required />
                </div>
              </div>
              <div class="col-md-4">
              <datalist id="jobSuggestions">     
                    
                    </datalist>
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-tools"></i></span>
                    <input type="text" list="jobSuggestions" class="form-control" id="job" name="job" placeholder="Job ID" aria-label="Job ID" />
                  </div>
                  <input type="hidden" class="form-control" id="job_id" name="job_id" value="0" />
              </div>
            </div>
          <div class="row mb-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Select Product</label>
                <input type="text" list="productSuggestions" name="product[]" class="form-control" placeholder="Select Product" oninput="updateProductId(this)">
                <datalist id="productSuggestions">
                    @foreach ($products as $product)
                        <option data-id="{{ $product->id }}" value="{{ $product->name }}"></option>
                    @endforeach
                </datalist>
                <input type="hidden" name="product_id[]" class="product-id">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Select Dealer</label>
                <input type="text" list="dealerSuggestions" name="dealer[]" class="form-control" placeholder="Select Dealer" oninput="updateDealerId(this)">
                <datalist id="dealerSuggestions">
                    @foreach ($dealers as $dealer)
                        <option data-id="{{ $dealer->id }}" value="{{ $dealer->name }}"></option>
                    @endforeach
                </datalist>
                <input type="hidden" name="dealer_id[]" class="dealer-id">
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Quantity</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-cube-outline"></i></span> <!-- Replaced icon for Quantity -->
                    <input type="number" class="form-control order-qty" name="qty[]" placeholder="Qty"/>
                </div>
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Sale Amount</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                    <input type="number" class="form-control order-sale-amount" name="sale_amount[]" placeholder="Sale" oninput="calculateTotalAmount()" />
                </div>
            </div>
      
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-primary" onclick="addProductRow()">+</button>
            </div>
          </div>

          <div id="product-rows"></div>

          <div class="row mb-4">
            <div class="col-md-4">
                <label for="total_amount_sale" class="form-label">Total Sale Amount</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                    <input type="text" class="form-control" id="total_amount_sale" name="total_amount_sale" placeholder="Total Amount" readonly />
                </div>
            </div>
            
            <div class="col-md-4">
                <label for="advance_amount" class="form-label">Advance Amount</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                    <input type="text" class="form-control" id="advance_amount" name="advance_amount" placeholder="Advance Amount" />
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

<!-- Order Details -->

<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="orderModalLabel">Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="order-form">
          @csrf
          
          <div id="order-details-section">
          <h6>Order Details</h6>
          <input type="hidden" class="form-control" id="id" name="id" value="" />
            <div class="row mb-4">
              <div class="col-md-4">

                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                  <input type="text" class="form-control" id="order_mobile" name="mobile" value="" readonly />
                  
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                  <input type="text" class="form-control" id="order_client" name="client" value="" readonly />
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-tools"></i></span>
                  <input type="text" class="form-control" id="order_job_id" name="job_id" value="" readonly />
                </div>
              </div>
            </div>
          <div class="row mb-2 align-items-end">
            <div class="col-md-4">
                <label for="order_product" class="form-label">Product</label>
                <input type="text" id="order_product" name="product" class="form-control" value="">
            </div>
            
            <div class="col-md-4">
                <label for="order_dealer" class="form-label">Dealer</label>
                <input type="text" id="order_dealer" name="dealer" class="form-control" value="" >
            </div>
            <div class="col-md-4">
                <label for="order_sale_amount" class="form-label">Sale Amount</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                    <input type="number" class="form-control order-sale-amount" id="order_sale_amount" name="sale_amount" value=""/>
                </div>
            </div>
            
          </div>

          <div class="row mb-4">
            <div class="col-md-6">
                <label for="edit_sno" class="form-label">Serial No</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-pound-box"></i></span>
                    <input type="text" class="form-control" id="edit_sno" name="sno" placeholder="#ABC123" value=""/>
                </div>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="order-form">Update</button>
      </div>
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
        document.getElementById('orderProduct').value = "0";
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
    const purchaseStatus = document.getElementById('order-status');
    const snoGroup = document.getElementById('sno-group');
    const returnNoteGroup = document.getElementById('return-note-group');

    purchaseStatus.addEventListener('change', function () {
      if (this.value === '16') { // Show Paid Amount input if status value is 3
        snoGroup.classList.remove('d-none');
        returnNoteGroup.classList.add('d-none');
      } 
      
      else if (this.value === '11') { // Show Paid Amount input if status value is 3
        returnNoteGroup.classList.remove('d-none');
        snoGroup.classList.add('d-none');
      }
      else { // Hide Paid Amount input for other status values
        snoGroup.classList.add('d-none');
        returnNoteGroup.classList.add('d-none');
      }
    });
  });
</script>

<script>
function addProductRow() {
    const newRow = document.createElement('div');
    newRow.classList.add('row', 'mb-4');
    newRow.innerHTML = `
            <div class="col-md-4">
                <input type="text" list="productSuggestions" name="product[]" class="form-control" placeholder="Select Product" oninput="updateProductId(this)">
                <input type="hidden" name="product_id[]" class="product-id">
            </div>
            
            <div class="col-md-3">
                <input type="text" list="dealerSuggestions" name="dealer[]" class="form-control" placeholder="Select Dealer" oninput="updateDealerId(this)">
                <input type="hidden" name="dealer_id[]" class="dealer-id">
            </div>
            
            <div class="col-md-2">
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-cube-outline"></i></span> <!-- Replaced icon for Quantity -->
                    <input type="number" class="form-control order-qty" name="qty[]" placeholder="Qty"/>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                    <input type="number" class="form-control order-sale-amount" name="sale_amount[]" placeholder="Sale" oninput="calculateTotalAmount()" />
                </div>
            </div>
            
            
            <div class="col-md-1 d-flex align-items-end">
              <button type="button" class="btn btn-outline-danger" onclick="removeProductRow(this)">-</button>
            </div>
          `;
    document.getElementById('product-rows').appendChild(newRow);
  }

  function removeProductRow(button) {
    button.closest('.row').remove();
    calculateTotalAmount(); // Recalculate total when a row is removed
    calculateTotalAmountPurchase()
  }

  function calculateTotalAmount() {
    let total = 0;
    document.querySelectorAll('.order-sale-amount').forEach(input => {
      const value = parseFloat(input.value);
      if (!isNaN(value)) {
        total += value;
      }
    });
    document.getElementById('total_amount_sale').value = total.toFixed(2);
  }
  

  window.updateProductId = function (input) {
    const selectedOption = Array.from(document.getElementById('productSuggestions').options).find(option => option.value === input.value);
    input.closest('.col-md-4').querySelector('.product-id').value = selectedOption ? selectedOption.getAttribute('data-id') : '';
  };

  window.updateDealerId = function (input) {
    const selectedOption = Array.from(document.getElementById('dealerSuggestions').options).find(option => option.value === input.value);
    input.closest('.col-md-3').querySelector('.dealer-id').value = selectedOption ? selectedOption.getAttribute('data-id') : '';
  };
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const mobileInput = document.getElementById('mobile');
    const clientInput = document.getElementById('client');
    const clientIdInput = document.getElementById('client_id');
    const jobInput = document.getElementById('job');
    const jobIdInput = document.getElementById('job_id');
    const jobSuggestions = document.getElementById('jobSuggestions');

    // Client List Mapping (mobile number to client details)
    const clientList = {
        @foreach($clientList as $client)
            "{{ $client->mobile_no }}": { name: "{{ $client->name }}", id: "{{ $client->id }}" },
        @endforeach
    };

    // Job List Mapping (filtered by client_id)
    const jobList = {
        @foreach($jobList as $job)
            "{{ $job->job_id }}": { id: "{{ $job->id }}", user_id: "{{ $job->user_id }}" },
        @endforeach
    };

    // Function to filter and populate the jobSuggestions datalist based on client_id
    function loadJobSuggestions(clientId) {
        // Clear the current job suggestions
        jobSuggestions.innerHTML = '';

        // Filter job list by matching clientId with user_id in jobList
        Object.keys(jobList).forEach(jobId => {
            if (jobList[jobId].user_id === clientId) {
                const option = document.createElement('option');
                option.value = jobId; // Set job_id as the option value
                jobSuggestions.appendChild(option);
            }
        });
    }

    // Listen for changes in the mobile input to fetch the corresponding client_id
    mobileInput.addEventListener('input', function () {
        const selectedMobile = mobileInput.value;

        // Check if the mobile number exists in the client list
        if (clientList[selectedMobile]) {
            // Set client details
            clientInput.value = clientList[selectedMobile].name;
            clientIdInput.value = clientList[selectedMobile].id;

            // Load job suggestions based on the selected client_id
            loadJobSuggestions(clientList[selectedMobile].id);
        } else {
            // Clear the client details if no match is found
            clientInput.value = '';
            clientIdInput.value = 0;

            // Clear job suggestions
            jobSuggestions.innerHTML = '';
        }
    });

    // Listen for changes in the job input to set the job_id
    jobInput.addEventListener('input', function () {
        const selectedJobId = jobInput.value;

        // If the job_id exists in the jobList, set the hidden input job_id
        if (jobList[selectedJobId]) {
            jobIdInput.value = jobList[selectedJobId].id;
        } else {
            jobIdInput.value = 0; // Clear if no match
        }
    });
  });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let id = row.getAttribute('data-id');
            let jobID = row.getAttribute('data-jobID');
            let product = row.getAttribute('data-product'); 
            let dealer = row.getAttribute('data-dealer');
            let saleAmount = row.getAttribute('data-saleAmount');
            let purchaseAmount = row.getAttribute('data-purchaseAmount');
            let sno = row.getAttribute('data-sno');
            let remark = row.getAttribute('data-remark');
            let client = row.getAttribute('data-client');
            let mobile = row.getAttribute('data-mobile');

            document.getElementById('id').value = id;
            document.getElementById('order_client').value = client;
            document.getElementById('order_mobile').value = mobile;
            document.getElementById('order_job_id').value = jobID;
            document.getElementById('order_product').value = product;
            document.getElementById('order_dealer').value = dealer;
            document.getElementById('order_sale_amount').value = saleAmount;
            document.getElementById('edit_sno').value = sno;
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('orderModal'), {});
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
            text: "You won't be able to revert this!",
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
                    url: "{{ route('order-create-sr') }}",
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
    $('#order-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#order-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#orderModal').modal('hide');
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
              showLoader();
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('order-update-sr') }}",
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
        clientList: "{{ route('order-list-sr') }}?id=" + menuID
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
  function openStatusModal(orderId,status,remarks) {
    document.getElementById('order-id').value = orderId;
    document.getElementById('return_remark').value = remarks;
    $('#order-status').val(status);
    var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
    modal.show();
}

</script>
<script>
$(document).ready(function () {

  $('#status-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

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
                    url: "{{ route('order-status-update-sr') }}",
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
            let note = row.getAttribute('data-remark');
            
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
                    url: "{{ route('order-note-update-sr') }}",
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

  $('#status-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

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
                    url: "{{ route('order-status-update-sr') }}",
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

