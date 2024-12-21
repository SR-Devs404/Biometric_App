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
            <p class="text-heading mb-1">Purchase Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$purchaseAmount}}</h4>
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
<div class="card">
    <div class="card-header border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Filters Heading -->
            <h6 class="card-title mb-0">Filters</h6>

            <!-- Reset Filters Button -->
            <button type="button" class="btn btn-danger ms-2" onclick="resetFilters()">Reset Filters</button>
        </div>
        <form method="GET" action="{{ route('stock-list-sr') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
                <!-- Client Filter -->
                <div class="col-md-4 user_role">
                <select id="stock_product" name="stock_product" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Product</option>
                    @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ request('stock_product') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Bill Type Filter -->
                <div class="col-md-4 user_plan">
                <select id="orderID" name="orderID" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Order ID</option>
                    @foreach($orders as $order)
                            <option value="{{ $order->id }}" {{ request('orderID') == $order->id ? 'selected' : '' }}>
                                {{ $order->order_id }}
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

<div class="card">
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
             New Stock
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Product</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">SNO</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">HSN Code</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Sold To</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Sold Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Order No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
    @foreach($stockList as $index => $stock)
    <!-- Main row -->
    <tr class="clickable-row"
        data-id="{{ $stock->id }}"
        data-estimateItemInfo="{{ json_encode($stock->product_info) }}"
    >
        <td>
            <div class="circle-btn">
            <a href="{{ route('estimate-view-sr', ['id' => $stock->id]) }}" title="View" class="hover-link">
                <i class="mdi mdi-eye" style="cursor:pointer;"></i>
            </a>
            <a href="#"  onclick="openStockUpdateModal('{{ $stock->id }}','{{$stock->sno}}')" title="Edit" class="hover-link">
                <i class="mdi mdi-pencil" style="cursor:pointer;"></i>
            </a>
                <!-- Delete icon -->
                <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $stock->id }}" data-type="job"></i>
            </div>
        </td>
        <td style="min-width: 150px; max-width: 100%;">
              <span 
                  class="badge status-badge" 
                  style="background-color: {{ $stock->statusInfo->color }};" 
                  onclick="openStatusModal('{{ $stock->id }}','{{$stock->status}}')">
                  {{ $stock->statusInfo->name }}
              </span>
          </td>

        <td style="text-align: center;">
            {{ ($stockList->currentPage() - 1) * $stockList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
        </td>
        
        <td style="min-width: 150px; max-width: 100%;">
            <a href="#" onclick="handleClick(event, '{{ route('estimate-view-sr', ['id' => $stock->id]) }}')" title="View" class="hover-link">
                {{ $stock->productInfo->name }}
            </a>
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->sno ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->productInfo->hsncode }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->soldInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->sold_at }}</td>               
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->orderInfo->order_no }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->created_at }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->updated_at }}</td>
    </tr>
    @endforeach
</tbody>

    </table>
</div>

</div>
<div class="modal fade" id="stockUpdateModal" tabindex="-1" aria-labelledby="stockUpdateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="stockUpdateModalLabel">Serial No Updation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="stoct-update-form">
          @csrf
          <input type="hidden" class="form-label" name="id" id="stock-update-id" value="0"> 
          <div class="mb-4">
              <label for="sno" class="form-label">Serial No</label>
              <input type="text" class="form-control" id="stock-update-sno" name="sno" placeholder="#123" required />

            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="stoct-update-form">Update</button>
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
          <input type="hidden" class="form-label" name="purchase_id" id="purchase-id" value="0"> 
          <div class="mb-4">
              <label for="role" class="form-label">Status</label>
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

<!-- Pagination -->
<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $stockList->firstItem() }}</strong> to <strong>{{ $stockList->lastItem() }}</strong> of <strong>{{ $stockList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $stockList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $stockList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links -->
            @foreach ($stockList->getUrlRange(1, $stockList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $stockList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <!-- Next Page Link -->
            <li class="page-item {{ $stockList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $stockList->nextPageUrl() }}" aria-label="Next">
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
                <input type="text" list="mobileSuggestions" class="form-control" id="mobile" name="mobile" placeholder="Mobile No" required />
            </div>
            
            <div class="row mb-4">
                <label for="client" class="form-label">Client Name</label>
                <input type="text" class="form-control" id="client" name="client" placeholder="Client Name" required />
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
    function resetFilters() {
        // Reset select fields
        document.getElementById('invoice_client').value = "0";
        document.getElementById('invoice_no').value = "0";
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
        }, 600); 
    }

    // Attach the debounce function to the search input
    document.getElementById('searchInput').addEventListener('input', debounceSearch);
</script>
<script>
let products = @json($products); // Pass the products data to JavaScript

function addProductRow() {
  const newRow = document.createElement('div');
  newRow.classList.add('row', 'mb-4', 'align-items-end');
  newRow.innerHTML = `
      <div class="col-md-3">
          <input type="text" list="productSuggestions" name="product[]" class="form-control" placeholder="Select Product" oninput="updateProductDetails(this)" required>
          <input type="hidden" name="product_id[]" class="product-id">
      </div>
      <div class="col-md-2">
          <input type="text" class="form-control hsn-code" name="hsn_code[]" placeholder="HSN Code" readonly required />
      </div>
      <div class="col-md-1">
          <input type="number" class="form-control qty" name="qty[]" placeholder="Nos" oninput="calculatePurchaseAmount(this)" required />
      </div>
      <div class="col-md-1">
          <input type="number" class="form-control tax" name="tax[]" placeholder="%" oninput="calculatePurchaseAmount(this)" required />
      </div>
      <div class="col-md-2">
          <input type="number" class="form-control rate" name="rate[]" placeholder="Rate Amount" oninput="calculatePurchaseAmount(this)" required />
      </div>
      <div class="col-md-2">
          <input type="number" class="form-control purchase-amount" name="purchase_amount[]" placeholder="Purchase Amount" readonly required />
          <input type="hidden" name="sgst_amount[]" class="sgst"  value="0">
          <input type="hidden" name="cgst_amount[]" class="cgst"  value="0">
          <input type="hidden" name="total_rate[]" class="total_rate"  value="0">
      </div>
      
      <div class="col-md-1">
          <button type="button" class="btn btn-outline-danger" onclick="removeProductRow(this)">-</button>
      </div>
  `;
  document.getElementById('product-rows').appendChild(newRow);
}

function removeProductRow(button) {
  button.closest('.row').remove();
}

function updateProductDetails(input) {
  const selectedProduct = products.find(product => product.name === input.value);

  const row = input.closest('.row');
  if (selectedProduct) {
    row.querySelector('.product-id').value = selectedProduct.id;
    row.querySelector('.hsn-code').value = selectedProduct.hsncode;
    row.querySelector('.tax').value = selectedProduct.gstid;
    row.querySelector('.rate').value = selectedProduct.rate;
    row.querySelector('.qty').value = 1;

    // Recalculate purchase amount if quantity is already entered
    calculatePurchaseAmount(row.querySelector('.qty'));
    calculatePurchaseAmount1(row.querySelector('.purchase-qty'));
    calculateSummary()
    calculateSummary1()
  } else {
    // Clear fields if no valid product is selected
    row.querySelector('.product-id').value = '';
    row.querySelector('.hsn-code').value = '';
    row.querySelector('.tax').value = '';
    row.querySelector('.rate').value = '';
    row.querySelector('.purchase-amount').value = '';
    row.querySelector('.qty').value = 1;
  }
}

function calculatePurchaseAmount(input) {
  const row = input.closest('.row');
  const quantity = parseFloat(row.querySelector('.qty').value) || 0;
  const rate = parseFloat(row.querySelector('.rate').value) || 0;
  const tax = parseFloat(row.querySelector('.tax').value) || 0;

  // Calculate purchase amount: quantity * (rate + (rate * tax / 100))
  let purchaseAmount = quantity * (rate + (rate * tax / 100));
  let totalRate =quantity * rate;
  // Round purchase amount to the nearest integer if above .50
  purchaseAmount = Math.round(purchaseAmount);

 let perTaxAmount = purchaseAmount - totalRate;
 let gstValue = perTaxAmount / 2;

 let perGst = Math.round(gstValue);

  row.querySelector('.purchase-amount').value = purchaseAmount;
  row.querySelector('.sgst').value = perGst;
  row.querySelector('.cgst').value = perGst;
  row.querySelector('.total_rate').value = totalRate;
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

  // Calculate purchase amount: quantity * (rate + (rate * tax / 100))
  let purchaseAmount = quantity * (rate + (rate * tax / 100));
  let totalRate =quantity * rate;
  // Round purchase amount to the nearest integer if above .50
  purchaseAmount = Math.round(purchaseAmount);

 let perTaxAmount = purchaseAmount - totalRate;
 let gstValue = perTaxAmount / 2;

 let perGst = Math.round(gstValue);

  row.querySelector('.purchaseitem-amount').value = purchaseAmount;
  row.querySelector('.purchase-sgst').value = perGst;
  row.querySelector('.purchase-cgst').value = perGst;
  row.querySelector('.purchase-total_rate').value = totalRate;
}

</script>
<script>
  function calculateSummary() {
  let netAmount = 0;
  let taxAmount = 0;
  let totalAmount = 0;
  let totalsgst = 0;
  let totalcgst = 0;
  // Loop through each product row to calculate sums
  document.querySelectorAll('#product-rows .row').forEach(row => {
    const purchaseAmount = parseFloat(row.querySelector('.purchase-amount')?.value || 0);
    const tax = parseFloat(row.querySelector('.tax')?.value || 0);
    const rate = parseFloat(row.querySelector('.rate')?.value || 0);
    const quantity = parseFloat(row.querySelector('.qty')?.value || 0);
    const sgst = parseFloat(row.querySelector('.sgst')?.value || 0);
    const cgst = parseFloat(row.querySelector('.cgst')?.value || 0);

    // Add up rate * quantity for Net Amount
    netAmount += rate * quantity;

    // Add up tax * quantity for Tax Amount
    taxAmount += (rate * quantity * tax) / 100;

    // Add up total purchase amounts
    totalAmount += purchaseAmount;
    
    totalAmount = Math.round(totalAmount);

    totalsgst += sgst;
    totalcgst += cgst;
  });

  // Update summary fields
  document.querySelector('input[name="net_amount"]').value = netAmount.toFixed(2);
  document.querySelector('input[name="tax_amount"]').value = taxAmount.toFixed(2);
  document.querySelector('input[name="total_amount"]').value = totalAmount.toFixed(2);
  document.querySelector('input[name="total_sgst"]').value = totalsgst.toFixed(2);
  document.querySelector('input[name="total_cgst"]').value = totalcgst.toFixed(2);
}

// Attach `calculateSummary` to relevant events
document.addEventListener('input', (event) => {
  if (
    event.target.matches('.rate') || 
    event.target.matches('.qty') || 
    event.target.matches('.tax') || 
    event.target.matches('.purchase-amount')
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

    // Add up rate * quantity for Net Amount
    netAmount += rate * quantity;

    // Add up tax * quantity for Tax Amount
    taxAmount += (rate * quantity * tax) / 100;

    // Add up total purchase amounts
    totalAmount += purchaseAmount;
    
    totalAmount = Math.round(totalAmount);

    totalsgst += sgst;
    totalcgst += cgst;
  });

  // Update summary fields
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
    const mobileInput = document.getElementById('mobile');
    const clientInput = document.getElementById('client');
    const tempSelect = document.getElementById('temp');
    const clientIdInput = document.getElementById('client_id');

    const clientList = {
        @foreach($clientList as $client)
            "{{ $client->mobile_no }}": { name: "{{ $client->name }}", id: "{{ $client->id }}" },
        @endforeach
    };


    // // Function to populate the template select options based on the client ID
    // function populateEstimationOptions(clientId) {
    //     // Clear existing options except for the default
    //     tempSelect.innerHTML = '<option value="0">New Temp</option>';

    //     // Filter the estimations for the selected client
    //     const clientEstimations = estimationData.filter(estimation => estimation.client_id == clientId);

    //     // Add the filtered estimations as options
    //     clientEstimations.forEach(estimation => {
    //         const option = document.createElement('option');
    //         option.value = estimation.id;
    //         option.textContent = estimation.estimation_no;
    //         tempSelect.appendChild(option);
    //     });
    // }

    // Listen for changes in the mobile input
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
            populateEstimationOptions(null);
        }
    });
  });
</script>
<script> 
  $('#editModal').draggable({
  handle: '.modal-header'
});
$('#editModal2').draggable({
  handle: '.modal-header'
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
            let invoiceDate = row.getAttribute('data-invoiceDate');
            let paidAmount = row.getAttribute('data-paidAmount');
            let purchaseAmount = row.getAttribute('data-purchaseAmount');
            let saleAmout = row.getAttribute('data-saleAmout');
            let totalAmount = row.getAttribute('data-totalAmount');
            let totalTax = row.getAttribute('data-totalTax');
            let sgst = row.getAttribute('data-sgst');
            let cgst = row.getAttribute('data-cgst');
            let netAmount = row.getAttribute('data-netAmount');
            let client = row.getAttribute('data-client');
            let dealer = row.getAttribute('data-dealer');
            let mobile = row.getAttribute('data-mobile');
            let purchaseType = row.getAttribute('data-purchaseType');
            let purchaseItemInfos = row.getAttribute('data-purchaseItemInfo');

            document.getElementById('id').value = id;
            document.getElementById('purchase_invoice_no').value = invoiceNo;
            document.getElementById('purchase_invoice_date').value = invoiceDate;
            document.getElementById('purchase_type_edit').value = purchaseType;
            document.getElementById('purchase_mobile').value = mobile;
            document.getElementById('purchase_client').value = client;
            document.getElementById('purchase_dealer').value = dealer;
            document.getElementById('purchase_net_amount').value = netAmount;
            document.getElementById('purchase_tax_amount').value = totalTax;
            document.getElementById('purchase_total_amount').value = totalAmount;
            document.getElementById('purchase_total_sgst').value = sgst;
            document.getElementById('purchase_total_cgst').value = cgst;
          
let purchaseItems = JSON.parse(purchaseItemInfos);
let purchaseItemDetailsContainer = document.getElementById('purchase-product-rows');

purchaseItems.forEach(purchaseItem => {
    // Create a container for each order
    let purchaseItemRow = document.createElement('div');
    purchaseItemRow.classList.add('row', 'mb-4');

    // Product field
    let productField = `
        <div class="col-md-3">
              <label for="purchase_product" class="form-label">Product</label>
                <input type="text"  id="purchase_product" name="product[]" class="form-control" placeholder="Product" value="${purchaseItem.product_info ? purchaseItem.product_info.name : ''}" oninput="updateProductDetails(this)">
                <input type="hidden" name="purchaseItem_id[]" class="purchaseItem-id" value="${purchaseItem.id ? purchaseItem.id : 0}">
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
                <input type="number" class="form-control purchase-tax" id="purchase_tax" name="tax[]" placeholder="%" value="${purchaseItem.tax ? purchaseItem.tax : 0}" oninput="calculatePurchaseAmount1(this)"/>
          </div>
    `;

    let rateField = `
            <div class="col-md-2">
              <label for="purchase_rate" class="form-label">Rate</label>
                <input type="number" class="form-control purchase-rate" id="purchase_rate" name="rate[]" placeholder="Rate Amount" value="${purchaseItem.rate ? purchaseItem.rate : 0}" oninput="calculatePurchaseAmount1(this)"/>
            </div>
    `;

    let purchaseAmountField = `
            <div class="col-md-2">
              <label for="purchaseitem_amount" class="form-label">Purchase Amount</label>
                <input type="number" class="form-control purchaseitem-amount" id="purchaseitem_amount" name="purchase_amount[]" placeholder="Purchase Amount" value="${purchaseItem.total_amt ? purchaseItem.total_amt : 0}" readonly required />
                <input type="hidden" name="sgst_amount[]" class="form-control purchase-sgst"  value="${purchaseItem.sgst ? purchaseItem.sgst : 0}">
                <input type="hidden" name="cgst_amount[]" class="form-control purchase-cgst"  value="${purchaseItem.cgst ? purchaseItem.cgst : 0}">
                <input type="hidden" name="total_rate[]" class="form-control purchase-total_rate"  value="${purchaseItem.total_rate ? purchaseItem.total_rate : 0}">
              </div>
    `;

    // Append fields to the orderRow div
    purchaseItemRow.innerHTML = productField + hsnField + qtyField + taxField + rateField + purchaseAmountField;
    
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
document.getElementById('submit-link').addEventListener('click', function(e) {
    e.preventDefault();

    // Get the selected client ID
    var clientSelect = document.getElementById('client');
    var tempSelect = document.getElementById('temp');
    var mobileSelect = document.getElementById('mobile');
    var clientIdSelect = document.getElementById('client_id');

    var client = clientSelect.value;

    var temp = tempSelect.value;

    var mobile = mobileSelect.value;

    var clientID = clientIdSelect.value;

    // Check if a client is selected
    if (!client) {
      const message = 'Please Enter Client';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        }, 3000);
        return;
    }

    if (!mobile) {
      const message = 'Please Enter Mobile Number';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        }, 3000);
        return;
    }

    // Construct the URL with the client ID as a parameter and redirect
    var url = "{{ url('sales-new-sr') }}/" + clientID + "/" + temp + "/" + mobile + "/" + client;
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

                $.ajax({
                    url: "{{ route('purchase-update-sr') }}",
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
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('client-list') }}"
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
  function openStockUpdateModal(id,sno) {
    document.getElementById('stock-update-id').value = id;
    $('#stock-update-sno').val(sno);
    var modal = new bootstrap.Modal(document.getElementById('stockUpdateModal'), {});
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

                $.ajax({
                    url: "{{ route('order-status-update-sr') }}",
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
  $('#stoct-update-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });
      
    $('#stoct-update-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#stockUpdateModal').modal('hide');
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

                $.ajax({
                    url: "{{ route('order-status-update-sr') }}",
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
@endsection

