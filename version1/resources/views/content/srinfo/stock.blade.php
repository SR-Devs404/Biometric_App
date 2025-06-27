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
            <p class="text-heading mb-1">Total Stock</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalStock}}</h4>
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
            <p class="text-heading mb-1">In Stock</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$inStock}}</h4>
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
            <p class="text-heading mb-1">Sold Out</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$soldOut}}</h4>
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
            <p class="text-heading mb-1">S.No Pending</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$snoPending}}</h4>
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
                <select id="category" name="category" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Category</option>
                    @foreach($categorys as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Client Filter -->
                <div class="col-md-4 user_role">
                <select id="stock_product" name="stock_product" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Product</option>
                    @foreach($productFilter as $product)
                            <option value="{{ $product->id }}" {{ request('stock_product') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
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
            <a href="{{ route('stock-bulk-add-sr', ['menuID' => $menuID]) }}" title="Edit" class="btn btn-primary ms-2 sm">
            Bulk Add
            </a>

            <div class="ms-2">
                <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
            </div>
            <!-- Search Field -->
            <div class="ms-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
            </div>

            <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             Add Stock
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Dealer</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Sold To</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Sold Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Order No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
    @foreach($stockList as $index => $stock)
    <!-- Main row -->
    <tr class="clickable-row
        @if(empty($stock->sno))
            bg-light 
        @endif
        "
        data-id="{{ $stock->id }}"
        data-sno="{{ $stock->sno }}"
        data-hsn="{{ $stock->productInfo->hsncode ?? '' }}"
        data-product="{{ $stock->productInfo->name ?? '' }}"
        data-soldTo="{{ $stock->soldInfo->name ?? ''}}"
        data-soldDate="{{ $stock->sold_at}}"
        data-dealer="{{$stock->dealer_id}}"
        data-purchaseCost="{{$stock->purchase_cost}}"
    >
        <td>
            <div class="circle-btn">
                <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                @if (auth()->user()->id == 1)
                  <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $stock->id }}" data-type="stock"></i>
                @endif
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
                {{ $stock->productInfo->name ?? '' }}
        </td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->sno ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->productInfo->hsncode ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->dealerInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->soldInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->sold_at }}</td>               
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->orderInfo->order_no ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->createdByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->created_at }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->updatedByInfo->name ?? '' }}</td>
        <td style="min-width: 150px; max-width: 100%;">{{ $stock->updated_at }}</td>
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
              <label for="stock-status" class="form-label">Status</label>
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

<!-- Pagination -->
<!-- Pagination -->
@php
    $currentPage = $stockList->currentPage();
    $lastPage = $stockList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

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

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $stockList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Stock</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf

          <div id="product-details-section">
            <input type="hidden" class="form-control" id="product_id" name="product_id" value="0" />
            <!-- First Row -->
            <div class="row mb-4">
                <datalist id="productSuggestions">
                  @foreach($products as $product)
                    <option value="{{ $product->name }}">{{ $product->hsncode }}</option>
                  @endforeach
                </datalist>
                <label for="product" class="form-label">Product Name</label>
                <input type="text" list="productSuggestions" class="form-control" id="product" name="product" placeholder="Product Name" required />
            </div>
            <div class="row mb-4">
            <label for="dealer" class="form-label">Dealer</label>
                <select id="dealer" name="dealer" class="form-select text-capitalize" required>
                  <option value="0">No Dealer</option>
                  @foreach($dealers as $dealer)
                    <option value="{{ $dealer->id }}">{{ $dealer->name }}</option>
                  @endforeach
                </select>            
             </div>
            <div class="row mb-4">
                <label for="sno" class="form-label">Serial No</label>
                <input type="text"  class="form-control" id="sno" name="sno" placeholder="#123ABC" required />
            </div>
            <div class="row mb-4">
                <label for="purchase_cost" class="form-label">Purchase Cost</label>
                <input type="number"  class="form-control" id="purchase_cost" name="purchase_cost" placeholder="1000" required />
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

<div class="modal fade" id="stockModal" tabindex="-1" aria-labelledby="stockModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="stockModalLabel">Stock</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="stock-form">
          @csrf
          <!-- Product Name -->
          <input type="hidden" class="form-control" id="id" name="id" value="" required />

          <div class="row mb-4">
            <div class="col-md-6">
            <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-package-variant"></i></span>
            <input type="text" class="form-control" id="product_edit" name="product" placeholder="Product Name" aria-label="Product Name" value="" readonly />
          </div>
            </div>
            <div class="col-md-6">
            <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-barcode"></i></span>
            <input type="text" class="form-control" id="hsn" name="hsn" placeholder="HSN Code" aria-label="HSN Code" value="" readonly />
            </div>

            </div>
          </div>

         <div class="row mb-4">
            <div class="col-md-6">
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                <input type="text" class="form-control" id="soldTo" name="soldTo" placeholder="Sold To" aria-label="Sold To" value="" readonly />
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                <input type="text" class="form-control" id="soldAt" name="soldAt" placeholder="Sold Date" aria-label="Sold Date" value="" readonly />
              </div>
            </div>
          </div>
          <div class="row mb-4">
          <div class="input-group input-group-merge">
                <select id="dealer_edit" name="dealer" class="form-select text-capitalize" required>
                  <option value="0">No Dealer</option>
                  @foreach($dealers as $dealer)
                    <option value="{{ $dealer->id }}">{{ $dealer->name }}</option>
                  @endforeach
                </select> 
           </div>                 
           </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-barcode"></i></span>
            <input type="text" class="form-control" id="sno_edit" name="sno" placeholder="#123ABC" aria-label="#123ABC" required/>
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-barcode"></i></span>
            <input type="number" class="form-control" id="purchase_cost_edit" name="purchase_cost" placeholder="1000" aria-label="1000" required/>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="stock-form">Update</button>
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
    const productInput = document.getElementById('product');
    const productIdInput = document.getElementById('product_id');

    const productList = {
        @foreach($products as $product)
            "{{ $product->name }}": { name: "{{ $product->name }}", id: "{{ $product->id }}" },
        @endforeach
    };


    // Listen for changes in the mobile input
    productInput.addEventListener('input', function () {
        const selectedProduct = productInput.value;

        // Check if the mobile number exists in the client list
        if (productList[selectedProduct]) {
            productIdInput.value = productList[selectedProduct].id;
        } else {
            clientIdInput.value = 0;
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
            let sno = row.getAttribute('data-sno');
            let product = row.getAttribute('data-product');
            let hsn = row.getAttribute('data-hsn');
            let soldTo = row.getAttribute('data-soldTo');
            let soldDate = row.getAttribute('data-soldDate');
            let dealer = row.getAttribute('data-dealer');
            let purchaseCost = row.getAttribute('data-purchaseCost');
        
            document.getElementById('id').value = id;
            document.getElementById('product_edit').value = product;
            document.getElementById('sno_edit').value = sno;
            document.getElementById('hsn').value = hsn;
            document.getElementById('soldTo').value = soldTo;
            document.getElementById('soldAt').value = soldDate;
            document.getElementById('dealer_edit').value = dealer; 
            document.getElementById('purchase_cost_edit').value = purchaseCost;
            
            var modal = new bootstrap.Modal(document.getElementById('stockModal'), {});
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
                    url: "{{ route('stock-create-sr') }}",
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
  $('#stock-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });
      
    $('#stock-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#stockModal').modal('hide');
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
                    url: "{{ route('stock-sno-update-sr') }}",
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
    // Cache the original HTML of the modal
    var originalModal = $('#PurchaseModal').html();

    // Reset the modal when it is closed
    $('#PurchaseModal').on('hidden.bs.modal', function () {
        $(this).html(originalModal);
    });
});
</script>

@endsection

