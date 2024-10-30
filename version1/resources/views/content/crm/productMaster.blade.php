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
            data-hsncode="{{$productlt->hsncode}}" 
            data-brand="{{$productlt->brand}}" 
            data-unit="{{$productlt->unit}}" 
            data-price="{{$productlt->price}}" 
            data-categoryid="{{$productlt->categoryInfo->name}}" 
            data-cid="{{$productlt->categoryInfo->id}}" 
            data-gstid="{{$productlt->gstInfo->name}}" 
            data-gid="{{$productlt->gstInfo->id}}" 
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
                <input type="hidden" id="hidden-hsncode" value="">
                <input type="hidden" id="hidden-brand" value="">
                <input type="hidden" id="hidden-price" value="">
                <input type="hidden" id="hidden-unit" value="">
                <input type="hidden" id="hidden-categoryid" value="">
                <input type="hidden" id="hidden-gstid" value="">
                
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Product Name</div>
                    <div class="modal-value" id="modal-product_name"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-product_name" style="cursor:pointer;"></i>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">HSN Code</div>
                    <div class="modal-value" id="modal-hsncode" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-hsncode" style="cursor:pointer;"></i>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Brand</div>
                    <div class="modal-value" id="modal-brand" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-brand" style="cursor:pointer;"></i>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Price</div>
                    <div class="modal-value" id="modal-price" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-price" style="cursor:pointer;"></i>
                </div>
             
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Unit</div>
                    <div class="modal-value" id="modal-unit" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-unit" style="cursor:pointer;"></i>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Type</div>
                    <div class="modal-value" id="modal-categoryid" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-categoryid" style="cursor:pointer;"></i>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">GST</div>
                    <div class="modal-value" id="modal-gstid" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-gstid" style="cursor:pointer;"></i>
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
                                <input type="text" id="hsncode" name="hsncode" class="form-control" value=""  />
                                <input type="text" id="brand" name="brand" class="form-control" value=""  />
                                <input type="text" id="price" name="price" class="form-control" value=""  />
                                <input type="text" id="unit" name="unit" class="form-control" value=""  />
                                 <!-- Other fields -->
          <div class="mb-4">
          
            <select id="categoryid" name="categoryid" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Type</option>
                @foreach($productCategory as $pdtCategory)
                    <option value="{{ $pdtCategory->id }}">{{ $pdtCategory->name }}</option>
                @endforeach
            </select>
        </div>
         <!-- Other fields -->
         <div class="mb-4">
            
            <select id="gstid" name="gstid" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select GST</option>
                @foreach($productGst as $pdtGst)
                    <option value="{{ $pdtGst->id }}">{{ $pdtGst->name }}</option>
                @endforeach
            </select>
        </div>
                                

                               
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Product Creations</h5>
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
            <input type="text" class="form-control" id="hsncode" name="hsncode" placeholder="Product HSN Code" aria-label="product HSN Code" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <select id="categoryid" name="categoryid" class="form-select text-capitalize">
                <option value="" disabled selected>Select  Type</option> <!-- Placeholder option -->
                @foreach($productCategory as $pdtCategory)
                    <option value="{{ $pdtCategory->id }}">{{ $pdtCategory->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="input-group input-group-merge mb-4">
            <select id="gstid" name="gstid" class="form-select text-capitalize">
                <option value="" disabled selected>Select  GST</option> <!-- Placeholder option -->
                @foreach($productGst as $pdtGst)
                    <option value="{{ $pdtGst->id }}">{{ $pdtGst->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="brand" name="brand" placeholder="Product Brand" aria-label="product price" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="unit" name="unit" placeholder="Product Unit" aria-label="product price" required />
          </div>
          
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="price" name="price" placeholder="Product Price" aria-label="product price" required />
          </div>
          <div class="input-group input-group-merge mb-4">
          <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>   
          <textarea id="description" name="description" class="form-control" rows="3" placeholder="Description"></textarea>
                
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
        $('#hsncode').hide();
        $('#brand').hide();
        $('#price').hide();
        $('#unit').hide();
        $('#categoryid').hide();
        $('#gstid').hide();
        

        document.getElementById('id').value = $('#hidden-product-id').val();
        document.getElementById('product_name').value = $('#hidden-product_name').val();
        document.getElementById('description').value = $('#hidden-description').val();
        document.getElementById('hsncode').value = $('#hidden-hsncode').val();
        document.getElementById('brand').value = $('#hidden-brand').val();
        document.getElementById('price').value = $('#hidden-price').val();
        document.getElementById('unit').value = $('#hidden-unit').val();
        document.getElementById('categoryid').value = $('#hidden-categoryid').val();
        document.getElementById('gstid').value = $('#hidden-gstid').val();
        
        let cid = $('#hidden-categoryid').val();

         $('#categoryid').val(cid);
         let gid = $('#hidden-gstid').val();

             $('#gstid').val(gid);
       
        if (field === 'modal-product_name') {
            // Show only the input for technology name
            $('#product_name').show();
       
        } 
        else if (field === 'modal-description') {
            // Show only the multi-select for menus
            $('#description').show();
        } 
        else if (field === 'modal-hsncode') {
            // Show only the multi-select for menus
            $('#hsncode').show();
        } 
        else if (field === 'modal-brand') {
            // Show only the multi-select for menus
            $('#brand').show();
        } 
        else if (field === 'modal-unit') {
            // Show only the multi-select for menus
            $('#unit').show();
        } 
        else if (field === 'modal-price') {
            // Show only the multi-select for menus
            $('#price').show();
        } 
        else if (field === 'modal-categoryid') {
            // Show only the multi-select for menus
            $('#categoryid').show();
        } 
        else if (field === 'modal-gstid') {
            // Show only the multi-select for menus
            $('#gstid').show();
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
            let hsncode = row.getAttribute('data-hsncode');
            let brand = row.getAttribute('data-brand');
            let unit = row.getAttribute('data-unit');
            let price = row.getAttribute('data-price');
            let categoryid = row.getAttribute('data-categoryid');
            let gstid = row.getAttribute('data-gstid');
            let cid = row.getAttribute('data-cid');
            let gid = row.getAttribute('data-gid');
          
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let updatedBy = row.getAttribute('data-updatedby');
            let id = row.getAttribute('data-id');
           



            // Populate modal fields  Test
            document.getElementById('modal-product_name').innerText = productName;
            document.getElementById('modal-description').innerText = description;   
            document.getElementById('modal-hsncode').innerText = hsncode; 
            document.getElementById('modal-brand').innerText = brand;                     
            document.getElementById('modal-unit').innerText = unit; 
            document.getElementById('modal-price').innerText = price; 
            document.getElementById('modal-categoryid').innerText = categoryid; 
            document.getElementById('modal-gstid').innerText = gstid; 
           
            document.getElementById('modal-created').innerText = createdAt;
            document.getElementById('modal-updatedby').innerText = updatedBy;
            document.getElementById('modal-updated').innerText = updatedAt;

            document.getElementById('hidden-product_name').value = productName;
            document.getElementById('hidden-product-id').value = id;
            
            document.getElementById('hidden-description').value = description;
            document.getElementById('hidden-hsncode').value = hsncode; 
            document.getElementById('hidden-brand').value = brand;                     
            document.getElementById('hidden-unit').value = unit; 
            document.getElementById('hidden-price').value = price; 
            document.getElementById('hidden-categoryid').value = cid; 
            document.getElementById('hidden-gstid').value = gid; 
            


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
            window.location.href = "{{ route('product-list') }}";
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
                  document.getElementById('modal-hsncode').innerText = response.data.hsncode; 
                  document.getElementById('modal-brand').innerText = response.data.brand;                     
                  document.getElementById('modal-unit').innerText = response.data.unit; 
                  document.getElementById('modal-price').innerText = response.data.price; 
                  document.getElementById('modal-categoryid').innerText = response.data.categoryid; 
                  document.getElementById('modal-gstid').innerText = response.data.gstid; 
                  document.getElementById('modal-createdby').innerText = response.data.created_by;
                  document.getElementById('modal-created').innerText = response.data.created_at;
                  document.getElementById('modal-updatedby').innerText = response.data.updatedBy;
                  document.getElementById('modal-updated').innerText = response.data.updated_at;
                  document.getElementById('hidden-product_name').value = response.data.productName;
                  document.getElementById('hidden-description').value = response.data.description;
                  document.getElementById('hidden-hsncode').innerText = response.data.hsncode; 
                  document.getElementById('hidden-brand').innerText = response.data.brand;                     
                  document.getElementById('hidden-unit').innerText = response.data.unit; 
                  document.getElementById('hidden-price').innerText = response.data.price; 
                  document.getElementById('hidden-categoryid').innerText = response.data.categoryid; 
                  document.getElementById('hidden-gstid').innerText = response.data.gstid; 
                  
          setTimeout(() => {
            var modal = new bootstrap.Modal(document.getElementById('detailModal'), {});
            modal.show();
          }, 3000);
        } else {
          $('#editModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
         location.reload();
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

