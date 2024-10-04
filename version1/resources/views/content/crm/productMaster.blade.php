@extends('layouts/contentNavbarLayout')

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
        Create New Product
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Description</th>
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
            data-name="{{$productlt->hsncode}}" 
            data-name="{{$productlt->brand}}" 
            data-name="{{$productlt->unit}}" 
            data-name="{{$productlt->categoryInfo->name}}" 
            data-name="{{$productlt->gstInfo->name}}" 
            data-description="{{$productlt->description}}"
            data-created="{{ $productlt->created_at }}" 
            data-updated="{{ $productlt->updated_at }}" 
            data-updatedby="{{ $productlt->updatedByInfo->name ?? "" }}">
            <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                    </div>
                </td> 
                <td style="text-align: center;">
                    {{ ($productList->currentPage() - 1) * $productList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->description }}</td>
                
                <td style=" min-width: 150px; max-width: 100%;">
                    <span class="badge" style="background-color: {{ $productlt->statusInfo->color }};">{{ $productlt->statusInfo->name }}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $productlt->userInfo->name }}</td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modern and Colorful Modal -->
<div class="modal fade modern-modal" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="mdi mdi-information-outline"></i> Product Details</h5>
                <button type="button" id="close1" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload();"></button>
            </div>
            <div class="modal-body">
                <!--  Name -->
                <div class="modal-row">
                <input type="hidden" id="hidden-product-id" value="">
                <input type="hidden" id="hidden-product_name" value="">                
                <input type="hidden" id="hidden-description" value="">
                
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Product Name</div>
                    <div class="modal-value" id="modal-product_name"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-product_name" style="cursor:pointer;"></i>
                </div>
                
             
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Description</div>
                    <div class="modal-value" id="modal-description" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-description" style="cursor:pointer;"></i>
                </div>


                
                <!-- Created At -->
                <div class="modal-row">
                    <i class="mdi mdi-calendar-check modal-icon"></i>
                    <div class="modal-label">Created At</div>
                    <div class="modal-value" id="modal-created"></div>
                </div>
                <!-- Updated At -->
                <div class="modal-row">
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Updated By</div>
                    <div class="modal-value" id="modal-updatedby"></div>
                   
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-calendar-refresh modal-icon"></i>
                    <div class="modal-label">Updated At</div>
                    <div class="modal-value" id="modal-updated"></div>
                </div>

            </div>
                        <div class="modal-footer">
                        <button type="button" id="close1" class="btn btn-secondary" data-bs-dismiss="modal" onclick="location.reload();">Close</button>
                        </div>
            
<!-- Secondary Modal for Editing (Initially Hidden) -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalTitle"></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                            <form id="tenant-form-name">
                            @csrf
                            <input type="hidden" id="id" name="id" class="form-control"  value="" />
                                <input type="text" id="product_name" name="product_name" class="form-control" value="" />
                                <input type="text" id="description" name="description" class="form-control" value=""  />
                               
                            </form>  
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" form="tenant-form-name">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
<!-- Secondary Modal for Editing (Initially Hidden) -->

        </div>
    </div>
</div>

<!-- Pagination -->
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

            <!-- Pagination Links -->
            @foreach ($productList->getUrlRange(1, $productList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $productList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">product Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Form fields here -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="product_name" name="product_name" placeholder="product Name" aria-label="product Name" required />
          </div>
          <!-- Other fields -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="product_hsncode" name="product_hsncode" placeholder="product HSN Code" aria-label="product HSN Code" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="product_type" name="product_type" placeholder="Product Type" aria-label="product Type" required />
          </div>
         
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="product_gst" name="product_gst" placeholder="Product GST" aria-label="product GST" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="product_price" name="product_price" placeholder="Product Price" aria-label="product price" required />
          </div>

          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="textarea" class="form-control" id="description" name="description" placeholder="Description" />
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


<!-- Alert container -->
<div id="alertContainer" class="alert alert-fixed" style="display:none;">
  <div class="d-flex align-items-center">
    <div class="icon-left">
      <i class="mdi mdi-bell-ring-outline"></i>
    </div>
    <span id="alertMessage">Something went wrong</span>
  </div>
  <div class="progress-container">
    <div class="progress-bar"></div>
  </div>
</div>

<!-- Alert container -->
<div id="alertContainer" class="alert alert-fixed" style="display:none;">
  <div class="d-flex align-items-center">
    <div class="icon-left">
      <i class="mdi mdi-bell-ring-outline"></i>
    </div>
    <span id="alertMessage">Something went wrong</span>
  </div>
  <div class="progress-container">
    <div class="progress-bar"></div>
  </div>
</div>

@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script> 
  $('#editModal').draggable({
  handle: '.modal-header'
});
</script>
<script>
$(document).ready(function () {
    let $detailModal = $('#detailModal');
    let $editModal = $('#editModal');
    // Event listener for edit icons
    $('.edit-icon').on('click', function (e) {
        e.preventDefault();

        let $editIcon = $(this);
        let field = $editIcon.siblings('.modal-value').attr('id');
        let label = $editIcon.siblings('.modal-label').text();
        let currentValue = $editIcon.siblings('.modal-value').text();

        // Hide all input fields first
        $('#product_name').hide();
        $('#description').hide();
        

        document.getElementById('id').value = $('#hidden-product-id').val();
        document.getElementById('product_name').value = $('#hidden-product_name').val();
        document.getElementById('description').value = $('#hidden-description').val();

       
        if (field === 'modal-product_name') {
            // Show only the input for technology name
            $('#product_name').show();
       
        } 
        else if (field === 'modal-description') {
            // Show only the multi-select for menus
            $('#description').show();
        } 

        $('#editModalTitle').text(`Edit ${label}`);
        // Show and center the secondary modal over the main modal
        $editModal.modal('show');

        // Center the secondary modal within the viewport
        let $detailModalDialog = $detailModal.find('.modal-dialog');
        let detailModalOffset = $detailModalDialog.offset();
        let detailModalWidth = $detailModalDialog.outerWidth();
        let detailModalHeight = $detailModalDialog.outerHeight();
        let editModalWidth = $editModal.outerWidth();
        let editModalHeight = $editModal.outerHeight();

        let top = detailModalOffset.top + (detailModalHeight - editModalHeight);
        let left = detailModalOffset.left + (detailModalWidth - editModalWidth) / 10;

        $editModal.css({
            top: "10%",
            left: left,
            position: 'absolute',
            transform: 'none',
            overflow: 'hidden',
        });

    });

    // Ensure the main modal remains open when the secondary modal is closed
    $editModal.on('hidden.bs.modal', function () {
        // $detailModal.modal('show');
    });
});

$('#editModal').on('show.bs.modal', function() {
    $('body').addClass('modal-open');
});

$('#detailModal').on('hidden.bs.modal', function() {
    $('#editModal').modal('hide'); // Hide edit modal if it's open
});

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let productName = row.getAttribute('data-name');
            let description = row.getAttribute('data-description');
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let updatedBy = row.getAttribute('data-updatedby');
            let id = row.getAttribute('data-id');
           



            // Populate modal fields  Test
            document.getElementById('modal-product_name').innerText = productName;
            document.getElementById('modal-description').innerText = description;                       
            document.getElementById('modal-created').innerText = createdAt;
            document.getElementById('modal-updatedby').innerText = updatedBy;
            document.getElementById('modal-updated').innerText = updatedAt;

            document.getElementById('hidden-product_name').value = productName;
            document.getElementById('hidden-product-id').value = id;
            
            document.getElementById('hidden-description').value = description;
            


            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('detailModal'), {});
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
            url: "{{ route('product-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('productproduct-list') }}";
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
    $('#tenant-form-name').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('product-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-product_name').innerText = response.data.productName;
                  
                  document.getElementById('modal-description').innerText = response.data.description;
                  document.getElementById('modal-createdby').innerText = response.data.created_by;
                  document.getElementById('modal-created').innerText = response.data.created_at;
                  document.getElementById('modal-updatedby').innerText = response.data.updatedBy;
                  document.getElementById('modal-updated').innerText = response.data.updated_at;
                  document.getElementById('hidden-product_name').value = response.data.productName;
                  document.getElementById('hidden-description').value = response.data.description;
                  
          setTimeout(() => {
            var modal = new bootstrap.Modal(document.getElementById('detailModal'), {});
            modal.show();
          }, 3000);
        } else {
          $('#editModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#editModal').modal('hide');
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

