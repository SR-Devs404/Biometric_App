@extends('layouts/contentNavbarLayout')
@section('title', 'Product')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>/* Custom width for modal */
.modal-lg-custom {
  max-width: 1100px; /* Adjust this value as needed */
}
.status-badge {
    cursor: pointer;
}

</style>

<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Total Products</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalProduct}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-package-variant mdi-36px"></div>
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
            <p class="text-heading mb-1">Common Products</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$commonProduct}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-database mdi-36px scaleX-n1"></div>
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
            <p class="text-heading mb-1">HSN Pending</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$hsnPending}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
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
            <p class="text-heading mb-1">Rate Pending</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$ratePending}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-cash mdi-36px"></div>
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
        <form method="GET" action="{{ route('product-list') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
                <!-- Client Filter -->
                <div class="col-md-4 user_role">
                <select id="category" name="category" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Category</option>
                    @foreach($productCategory as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Bill Type Filter -->
                <div class="col-md-4 user_plan">
                <select id="product" name="product" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Product</option>
                    @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ request('product') == $product->id ? 'selected' : '' }}>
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
    <a href="{{ route('export-job-sr', [
                'category' => request('category'),
                'product' => request('product'),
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
             Add Product
           </button>
        </div>
    </div>
    </form>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: auto; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">HSN Code</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">SGST</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">CGST</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">GST</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Price</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Category</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productList as $index => $productlt)
            <!-- Main row -->
          
            <tr class="clickable-row"
             data-id="{{ $productlt->id }}" 
            data-name="{{$productlt->name}}" 
            data-hsncode="{{$productlt->hsncode}}" 
            data-price="{{$productlt->rate}}" 
            data-categoryid="{{$productlt->categoryInfo->name ?? ''}}" 
            data-cid="{{$productlt->categoryInfo->id ?? ''}}"
            data-sgst="{{$productlt->sgst}}"
            data-cgst="{{$productlt->cgst}}"
            data-gst="{{$productlt->gst}}"
            data-igst="{{$productlt->igst}}"
            data-created="{{ $productlt->created_at }}" 
            data-updated="{{ $productlt->updated_at }}" 
            data-updatedby="{{ $productlt->updatedByInfo->name ?? "" }}">
            <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                        @if (auth()->user()->id == 1)
                        <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $productlt->id }}" data-type="product"></i>
                        @endif
                    </div>
                </td> 
                <td style="text-align: center;">
                    {{ ($productList->currentPage() - 1) * $productList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 1000px; word-break: break-word; white-space: normal; overflow-wrap: anywhere;">
                    {{ $productlt->name }}
                </td>

                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->hsncode }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->sgst }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->cgst }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->gst }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->rate }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->categoryInfo->name ?? '' }}</td>
                <td style=" min-width: 150px; max-width: 100%;">
                    <span class="badge" style="background-color: {{ $productlt->statusInfo->color ?? '' }};">{{ $productlt->statusInfo->name ?? '' }}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->userInfo->name ?? '' }}</td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


<!-- Pagination -->
@php
    $currentPage = $productList->currentPage();
    $lastPage = $productList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $productList->firstItem() }}</strong> to <strong>{{ $productList->lastItem() }}</strong> of <strong>{{ $productList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $productList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $productList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $productList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $productList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $productList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Product Name -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-package-variant"></i></span>
            <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Product Name" aria-label="Product Name" required />
          </div>

          <!-- HSN Code -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-barcode"></i></span>
            <input type="text" class="form-control" id="hsncode" name="hsncode" placeholder="HSN Code" aria-label="HSN Code" required />
          </div>

          <!-- SGST and CGST -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-percent"></i></span>
                <input type="number" class="form-control" id="sgst" name="sgst" placeholder="SGST" aria-label="SGST" value="9" min="0" required />
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-percent"></i></span>
                <input type="number" class="form-control" id="cgst" name="cgst" placeholder="CGST" aria-label="CGST" value="9" min="0" required />
              </div>
            </div>
          </div>

          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-percent"></i></span>
            <input type="number" class="form-control" id="igst" name="igst" placeholder="IGST" aria-label="IGST" value="18" min="0" step="0.01" required />
          </div>
          <!-- Category -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-format-list-bulleted"></i></span>
            <select id="categoryid" name="categoryid" class="form-select text-capitalize" required>
              <option value="" disabled selected>Select Type</option>
              @foreach($productCategory as $pdtCategory)
                <option value="{{ $pdtCategory->id }}">{{ $pdtCategory->name }}</option>
              @endforeach
            </select>
          </div>

          <!-- Price -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-cash"></i></span>
            <input type="number" class="form-control" id="price" name="price" placeholder="Price" aria-label="Price" min="0" step="0.01" required />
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



<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="product-form">
          @csrf
          <!-- Product Name -->
          <input type="hidden" class="form-control" id="id" name="id" value="" required />

          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-package-variant"></i></span>
            <input type="text" class="form-control" id="name_edit" name="name" placeholder="Product Name" aria-label="Product Name" value="" required />
          </div>

          <!-- HSN Code -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-barcode"></i></span>
            <input type="text" class="form-control" id="hsn_edit" name="hsn" placeholder="HSN Code" aria-label="HSN Code" value="" required />
          </div>

          <!-- SGST and CGST -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-percent"></i></span>
                <input type="number" class="form-control" id="sgst_edit" name="sgst" placeholder="SGST" aria-label="SGST" value="" min="0" required />
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-percent"></i></span>
                <input type="number" class="form-control" id="cgst_edit" name="cgst" placeholder="CGST" aria-label="CGST" value="" min="0" required />
              </div>
            </div>
          </div>

          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-percent"></i></span>
            <input type="number" class="form-control" id="igst_edit" name="igst" placeholder="IGST" aria-label="IGST" min="0" step="0.01" required />
          </div>
          <!-- Category -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-format-list-bulleted"></i></span>
            <select id="categoryid_edit" name="categoryid" class="form-select text-capitalize" required>
              <option value="" disabled selected>Select Type</option>
              @foreach($productCategory as $pdtCategory)
                <option value="{{ $pdtCategory->id }}">{{ $pdtCategory->name }}</option>
              @endforeach
            </select>
          </div>

          <!-- Price -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-cash"></i></span>
            <input type="number" class="form-control" id="price_edit" name="price" placeholder="Price" aria-label="Price" min="0" step="0.01" required />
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



<!-- Alert container -->
@include('content.alert.alert')

@endsection 
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('category').value = "0";
        document.getElementById('product').value = "0";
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
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let productName = row.getAttribute('data-name');
            let hsncode = row.getAttribute('data-hsncode');
            let cgst = row.getAttribute('data-cgst');
            let sgst = row.getAttribute('data-sgst');
            let price = row.getAttribute('data-price');
            let categoryid = row.getAttribute('data-categoryid');
            let gst = row.getAttribute('data-gst');
            let igst = row.getAttribute('data-igst');
            let cid = row.getAttribute('data-cid');
          
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let updatedBy = row.getAttribute('data-updatedby');
            let id = row.getAttribute('data-id');
           



            // Populate modal fields  Test
           
            document.getElementById('name_edit').value = productName;
            document.getElementById('id').value = id;
            document.getElementById('hsn_edit').value = hsncode; 
            document.getElementById('sgst_edit').value = sgst;                     
            document.getElementById('cgst_edit').value = cgst; 
            document.getElementById('igst_edit').value = igst; 
            document.getElementById('price_edit').value = price; 
            document.getElementById('categoryid_edit').value = cid
            


            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('productModal'), {});
            modal.show();
        });
    });


});

</script>

<script>
$(document).ready(function () {
    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        showLoader();
        $.ajax({
            url: "{{ route('product-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');
                  hideLoader();
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('product-list') }}";
          }, 3000);
        } else {
          $('#tenantRegistrationModal').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#tenantRegistrationModal').modal('hide');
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
    $('#product-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        showLoader();

        $.ajax({
            url: "{{ route('product-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#productModal').modal('hide');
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
        $('#tenantRegistrationModal').modal('hide');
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
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('product-list') }}"
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>


@endsection

