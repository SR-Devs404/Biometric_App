@extends('layouts/contentNavbarLayout')
@section('title', 'Product')
@section('content')
 <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="javascript:void(0);">Product</a>
        </li>
        <li class="breadcrumb-item">
          <a href="javascript:void(0);">List</a>
        </li>
        
      </ol>
    </nav>

<!-- Divider -->
<hr class="my-4">

<div class="card">


<!-- Add margin to create space between the filters and the export/search/add section -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <!-- Export button -->
    <div>
      <button class="btn btn-secondary dropdown-toggle">
        <i class="mdi mdi-download"></i> Export
      </button>
    </div>

    <!-- Search bar and Add New User -->
    <div class="d-flex align-items-center">
      <div class="me-3">
        <input type="search" class="form-control" placeholder="Search User">
      </div>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
        New Entry
      </button>
    
    </div>
  </div>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Order Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Category</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Note</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entryList as $index => $entrylt)
            <!-- Main row -->
          
            <tr class="clickable-row"
             data-id="{{ $entrylt->id }}" 
            data-name="{{$entrylt->name}}" 
            data-order_date="{{$entrylt->order_date}}" 
            data-recived_date="{{$entrylt->recived_date}}" 
            data-category="{{$entrylt->category}}"            
            data-mft="{{$entrylt->mft}}"
            data-Adv_amt="{{$entrylt->Adv_amt}}"
            data-Adv_date="{{$entrylt->Adv_date}}"
            data-net_amt="{{$entrylt->net_amt}}"
            data-final_pay="{{$entrylt->final_pay}}"
            data-note="{{$entrylt->note}}"
            data-status="{{$entrylt->statusInfo->name?? "" }}"
            data-created="{{ $entrylt->created_at }}" 
            data-updated="{{ $entrylt->updated_at }}" 
            data-updatedby="{{ $entrylt->updatedByInfo->name ?? "" }}">
            <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                        @if (auth()->user()->id == 1)
                        <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $entrylt->id }}" data-type="job"></i>
                        @endif
                    </div>
                </td> 
                <td style="text-align: center;">
                    {{ ($entryList->currentPage() - 1) * $entryList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->order_date }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->category }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->note }}</td>
                <td style=" min-width: 150px; max-width: 100%;">
                    <span class="badge" style="background-color: {{ $entrylt->statusInfo->color ?? '' }};">{{ $entrylt->statusInfo->name ?? '' }}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->userInfo->name ?? '' }}</td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


<!-- Pagination -->
<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $entryList->firstItem() }}</strong> to <strong>{{ $entryList->lastItem() }}</strong> of <strong>{{ $entryList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $entryList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $entryList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links -->
            @foreach ($entryList->getUrlRange(1, $entryList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $entryList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <!-- Next Page Link -->
            <li class="page-item {{ $entryList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $entryList->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

</div>
<!--  Registration Modal -->
<div class="modal fade" id="tenantRegistrationModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Entry</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Product Name -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-package-variant"></i></span>
            <input type="text" class="form-control" id="entry_name" name="entry_name" placeholder="Entry Name" aria-label="Entry Name" required />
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

<!-- Update Model ---->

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
            <input type="text" class="form-control" id="name_edit" name="name" placeholder="Entry Name" aria-label="Entry Name" value="" required />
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

          <!-- Category -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-format-list-bulleted"></i></span>
            <select id="categoryid_edit" name="categoryid" class="form-select text-capitalize" required>
              <option value="" disabled selected>Select Type</option>
              @foreach($productCategory as $etyCategory)
                <option value="{{ $pdtCategory->id }}">{{ $etyCategory->name }}</option>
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
</div>


<!-- Alert container -->
@include('content.alert.alert')

@endsection 
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script> 
  $('#editModal').draggable({
  handle: '.modal-header'
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let entryName = row.getAttribute('data-name');
            let hsncode = row.getAttribute('data-hsncode');
            let cgst = row.getAttribute('data-cgst');
            let sgst = row.getAttribute('data-sgst');
            let price = row.getAttribute('data-price');
            let categoryid = row.getAttribute('data-categoryid');
            let gst = row.getAttribute('data-gst');
            let cid = row.getAttribute('data-cid');
          
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let updatedBy = row.getAttribute('data-updatedby');
            let id = row.getAttribute('data-id');
           



            // Populate modal fields  Test
           
            document.getElementById('name_edit').value = entryName;
            document.getElementById('id').value = id;
            document.getElementById('hsn_edit').value = hsncode; 
            document.getElementById('sgst_edit').value = sgst;                     
            document.getElementById('cgst_edit').value = cgst; 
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

        $.ajax({
            url: "{{ route('laptopEntry-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route( 'laptopEntry-list') }}";
          }, 3000);
        } else {
          $('#tenantRegistrationModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#tenantRegistrationModal').modal('hide');
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        // location.reload();
        }, 3000);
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
    $('#product-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('laptopEntry-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#productModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        } else {
          $('#productModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#tenantRegistrationModal').modal('hide');
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        // location.reload();
        }, 3000);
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

@endsection

