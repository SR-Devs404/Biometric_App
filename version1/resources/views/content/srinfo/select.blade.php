@extends('layouts/contentNavbarLayout')
@section('title', 'Select')
@section('content')

<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Session</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">21,459</h4>
              <p class="text-success mb-1">(+29%)</p>
            </div>
            <small class="mb-0">Total Users</small>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="ri-group-line ri-26px"></div>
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
            <p class="text-heading mb-1">Paid Users</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">4,567</h4>
              <p class="text-success mb-1">(+18%)</p>
            </div>
            <small class="mb-0">Last week analytics</small>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="ri-user-add-line ri-26px scaleX-n1"></div>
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
            <p class="text-heading mb-1">Active Users</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">19,860</h4>
              <p class="text-danger mb-1">(-14%)</p>
            </div>
            <small class="mb-0">Last week analytics</small>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="ri-user-follow-line ri-26px"></div>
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
            <p class="text-heading mb-1">Pending Users</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">237</h4>
              <p class="text-success mb-1">(+42%)</p>
            </div>
            <small class="mb-0">Last week analytics</small>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <div class="ri-user-search-line ri-26px"></div>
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
        <form method="GET" action="{{ route('select-list-sr') }}" id="filterForm">
  <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
</div>
</div>

<!-- Add margin to create space between the filters and the export/search/add section -->
<div class="card" style="margin-top: -10px;">
  <div class="card-header d-flex justify-content-between align-items-center">

     <div>
     <select id="FilterTransaction" name="type" class="form-select text-capitalize" onchange="this.form.submit()">
                        <option value="0">Select type</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
     </div>

    <div class="d-flex align-items-center">
      <div class="me-3">
      <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
      </div>
      <div class="me-3">
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
        Add Service
      </button>
      </div>
      <div class="me-3">
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#brandModal">
        Add Brand
      </button>
      </div>
      <div class="me-3">
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modelModal">
        Add Model
      </button>
      </div>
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Type</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Belongs To</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($slectList as $index => $select)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $select->id }}" 
            data-name="{{ $select->name }}"
            data-type="{{ $select->type }}"
            data-parent_id="{{ $select->parent_id }}"
          >
            
            <td>
            <div class="circle-btn">
                  
            <i class="hover-link mdi mdi-pencil edit-select " style="cursor:pointer;" title="Edit"></i>
                  
                  <!-- Delete icon -->
                  @if (auth()->user()->id == 1)
                  <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $select->id }}" data-type="select"></i>
                  @endif
              </div>

                </td> 
                <td style="text-align: center;">
                    {{ ($slectList->currentPage() - 1) * $slectList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                    <a href="#"  
                      title="Edit" 
                      class="hover-link">
                        {{ $select->name }}
                    </a>
                </td>               
                <td style="min-width: 150px; max-width: 100%;">{{ $select->typeInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $select->parent->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $select->created_at }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $select->updated_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<!-- Pagination -->
<!-- Pagination -->
@php
    $currentPage = $slectList->currentPage();
    $lastPage = $slectList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $slectList->firstItem() }}</strong> to <strong>{{ $slectList->lastItem() }}</strong> of <strong>{{ $slectList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $slectList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $slectList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $slectList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $slectList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $slectList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Service</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <input type="hidden" class="form-control" id="type" name="type" value="3" >
          <input type="hidden" class="form-control" id="parent_id" name="parent_id" value="0" >
          <!-- Client Details Section -->
          <div id="client-details-section">
            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-service"></i></span>
              <input type="text" class="form-control" id="service" name="name" placeholder="Service Type" aria-label="Service Type" required />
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

<div class="modal fade" id="brandModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Brand</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="brand-form">
          @csrf
          <input type="hidden" class="form-control" id="type" name="type" value="4" >
          <!-- Client Details Section -->
          <div id="client-details-section">
          <div class="mb-4">
              <label for="role" class="form-label">Select Service Type</label>
              <select id="parent_id" name="parent_id" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Service Type</option>
                @foreach($serviceTypes as $serviceType)
                  <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-monitor-multiple"></i></span>
              <input type="text" class="form-control" id="brand" name="name" placeholder="Brand Name" aria-label="Brand Name" />
            </div> 
               
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="brand-form">Submit</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modelModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Model</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="model-form">
          @csrf
          <input type="hidden" class="form-control" id="type" name="type" value="5" >
          <!-- Client Details Section -->
          <div id="client-details-section">
          <div class="mb-4">
              <label for="service_parent_id" class="form-label">Select Service Type</label>
              <select id="service_parent_id" name="service_parent_id" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Service Type</option>
                @foreach($serviceTypes as $serviceType)
                  <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-4">
              <label for="brand_parent_id" class="form-label">Select Brand</label>
              <select id="brand_parent_id" name="parent_id" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Brand</option>
                <!-- Brands will be dynamically loaded here -->
              </select>
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-format-line-weight"></i></span>
              <input type="text" class="form-control" id="model" name="name" placeholder="Model No" aria-label="Model No" />
            </div> 
                
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="model-form">Submit</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="serviceEdit" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Service Edit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="serviceEdit-form">
          @csrf
          <input type="hidden" class="form-control" id="service-id" name="id" value="" >
          <input type="hidden" class="form-control" id="type-Sevice" name="type" value="3" >
          <input type="hidden" class="form-control" id="parent_id-Service" name="parent_id" value="0" >
          <!-- Client Details Section -->
          <div id="client-details-section">
            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-service"></i></span>
              <input type="text" class="form-control" id="service-name" name="name" placeholder="Service Type" aria-label="Service Type" required />
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="serviceEdit-form">Submit</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="brandEdit" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Service Edit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="brandEdit-form">
          @csrf
          <input type="hidden" class="form-control" id="brand-id" name="id" value="" >
          <input type="hidden" class="form-control" id="type-brand" name="type" value="4" >
          <!-- Client Details Section -->
          <div id="client-details-section">
            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-service"></i></span>
              <input type="text" class="form-control" id="brand-name" name="name" placeholder="Service Type" aria-label="Service Type" required />
            </div>
            <div class="mb-4">
              <label for="role" class="form-label">Select Service Type</label>
              <select id="brand-parent_id" name="parent_id" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Service Type</option>
                @foreach($serviceTypes as $serviceType)
                  <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="brandEdit-form">Submit</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modelEdit" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Service Edit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="modelEdit-form">
          @csrf
          <input type="hidden" class="form-control" id="model-id" name="id" value="" >
          <input type="hidden" class="form-control" id="type-model" name="type" value="5" >
          <!-- Client Details Section -->
          <div id="client-details-section">
            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-service"></i></span>
              <input type="text" class="form-control" id="model-name" name="name" placeholder="Service Type" aria-label="Service Type" required />
            </div>
            <div class="mb-4">
              <label for="role" class="form-label">Select Service Type</label>
              <select id="model-parent_id" name="parent_id" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Service Type</option>
                @foreach($brands as $brand)
                  <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="modelEdit-form">Submit</button>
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
    function resetFilters() {

        document.getElementById('FilterTransaction').value = "0";
        document.getElementById('searchInput').value = "";

        document.getElementById('filterForm').submit();
    }
</script>
<script>
    document.getElementById('service_parent_id').addEventListener('change', function () {
      const brands = @json($brands);

    const serviceTypeId = this.value;
    const brandSelect = document.getElementById('brand_parent_id');

    // Clear the current options in the Brand dropdown
    brandSelect.innerHTML = '<option value="" disabled selected>Select Brand</option>';

    // Filter brands based on the selected service type
    const filteredBrands = brands.filter(brand => brand.parent_id == serviceTypeId);

    // Populate the Brand dropdown with filtered options
    filteredBrands.forEach(brand => {
        const option = document.createElement('option');
        option.value = brand.id;
        option.textContent = brand.name;
        brandSelect.appendChild(option);
    });

    // If no brands are found, show a placeholder
    if (filteredBrands.length === 0) {
        const noOption = document.createElement('option');
        noOption.value = "";
        noOption.textContent = "No brands available";
        noOption.disabled = true;
        brandSelect.appendChild(noOption);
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
        $('#edit-name').hide();
        $('#edit-role').hide();
        $('#edit-email').hide();
        $('#edit-emp_id').hide();
        $('#edit-mobile').hide();

        document.getElementById('id').value = $('#hidden-user-id').val();
        document.getElementById('edit-name').value = $('#hidden-user-name').val();
        document.getElementById('edit-email').value = $('#hidden-user-email').val();
        document.getElementById('edit-emp_id').value = $('#hidden-user-user_id').val();

        let role = $('#hidden-user-role').val();

        $('#edit-role').val(role);

        if (field === 'modal-user-name') {
            $('#edit-name').show();
        } 
        else if (field === 'modal-user-role') {
            $('#edit-role').show();
        }
        else if (field === 'modal-user-mobile') {
            $('#edit-mobile').show();
        }
        else if (field === 'modal-user-email') {
            $('#edit-email').show();
        }
        else if (field === 'modal-user-user_id') {
            $('#edit-emp_id').show();
        }
       
        $('#editModalTitle').text(`Edit ${label}`);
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
    document.querySelectorAll('.edit-select').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let name = row.getAttribute('data-name');
            let type = row.getAttribute('data-type');
            let id = row.getAttribute('data-id');
            let parentID = row.getAttribute('data-parent_id');

            if (type == 3){
            document.getElementById('service-id').value = id;
            document.getElementById('service-name').value = name;
            var modal = new bootstrap.Modal(document.getElementById('serviceEdit'), {});
            modal.show();

            }
            else if (type == 4){
                document.getElementById('brand-id').value = id;
            document.getElementById('brand-name').value = name;
            $('#brand-parent_id').val(parentID);
            var modal = new bootstrap.Modal(document.getElementById('brandEdit'), {});
            modal.show();
            }
            else if (type == 5){
                document.getElementById('model-id').value = id;
            document.getElementById('model-name').value = name;
            $('#model-parent_id').val(parentID);
            var modal = new bootstrap.Modal(document.getElementById('modelEdit'), {});
            modal.show();
            }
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
            url: "{{ route('select-create-sr') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');
                  hideLoader();
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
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
    $('#tenant-form-name').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('user-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-user-name').innerText = response.data.name;
                  document.getElementById('modal-user-user_id').innerText = response.data.emp_id;
                  document.getElementById('modal-user-email').innerText = response.data.email;
                  document.getElementById('modal-user-mobile').innerText = response.data.mobile_no;
                  document.getElementById('modal-user-role').innerText = response.data.role;
                  document.getElementById('modal-updatedby').innerText = response.data.created_by;
                  document.getElementById('modal-createdby').innerText = response.data.updated_by;
                  document.getElementById('modal-created-at').innerText = response.data.created_at;
                  document.getElementById('modal-updated-at').innerText = response.data.updated_at;

                  document.getElementById('hidden-user-name').value = response.data.name;
                  document.getElementById('hidden-user-id').value = response.data.id;
                  document.getElementById('hidden-user-user_id').value = response.data.emp_id;
                  document.getElementById('hidden-user-role').value = response.data.role_id;


            
          setTimeout(() => {
            var modal = new bootstrap.Modal(document.getElementById('detailModal'), {});
            modal.show();
          }, 3000);
        } else {
          $('#editModal').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#editModal').modal('hide');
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
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.add-bank-icon').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            let id = row.getAttribute('data-id');
           

            document.getElementById('hidden-id').value = id;
            
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('bankModal'), {});
            modal.show();
        });
    });


});

</script>

<script>
$(document).ready(function () {
    $('#brand-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        showLoader();
        $.ajax({
            url: "{{ route('select-create-sr') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#brandModal').modal('hide');
                  hideLoader();
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        } else {
          $('#brandModal').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#brandModal').modal('hide');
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
    $('#model-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        showLoader();
        $.ajax({
            url: "{{ route('select-create-sr') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#modleModal').modal('hide');
                  hideLoader();
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        } else {
          $('#modelModal').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#modelModal').modal('hide');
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
    $('#serviceEdit-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        showLoader();
        $.ajax({
            url: "{{ route('select-update-sr') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#serviceEdit').modal('hide');
                  hideLoader();
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        } else {
          $('#serviceEdit').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#serviceEdit').modal('hide');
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
    $('#brandEdit-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        showLoader();
        $.ajax({
            url: "{{ route('select-update-sr') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#brandEdit').modal('hide');
                  hideLoader();
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        } else {
          $('#brandEdit').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#brandEdit').modal('hide');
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
    $('#modelEdit-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        showLoader();
        $.ajax({
            url: "{{ route('select-update-sr') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#modelEdit').modal('hide');
                  hideLoader();
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        } else {
          $('#modelEdit').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#modelEdit').modal('hide');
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
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.bank-icon').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let name = row.getAttribute('data-bank-name');
            let ac_no = row.getAttribute('data-ac-no');
            let ifsc = row.getAttribute('data-ifsc-code');
            let branch = row.getAttribute('data-branch');
            let address = row.getAttribute('data-address');
            let id = row.getAttribute('data-bank-id');
            let createdBy = row.getAttribute('data-bank-created_by');
            let updatedBy = row.getAttribute('data-bank-updated_by');
            let createdAt = row.getAttribute('data-bank-created_at');
            let updatedAt = row.getAttribute('data-bank-updated_at');


            // Populate modal fields
            document.getElementById('modal-bank-name').innerText = name;
            document.getElementById('modal-ac-no').innerText = ac_no;
            document.getElementById('modal-ifsc-code').innerText = ifsc;
            document.getElementById('modal-branch').innerText = branch;
            document.getElementById('modal-address').innerText = address;

            document.getElementById('modal-bank-createdby').innerText = createdBy;
            document.getElementById('modal-bank-updatedby').innerText = updatedBy;
            document.getElementById('modal-bank-created-at').innerText = createdAt;
            document.getElementById('modal-bank-updated-at').innerText = updatedAt;

            document.getElementById('hidden-bank-name').value = name;
            document.getElementById('hidden-bank-id').value = id;
            document.getElementById('hidden-ac-no').value = ac_no;
            document.getElementById('hidden-ifsc-code').value = ifsc;
            document.getElementById('hidden-branch').value = branch;
            document.getElementById('hidden-address').value = address;


            var modal = new bootstrap.Modal(document.getElementById('detailModal2'), {});
            modal.show();


        });
    });


});

</script>

<script>
$(document).ready(function () {
    let $detailModal = $('#detailModal2');
    let $editModal = $('#editModal2');
    // Event listener for edit icons
    $('.edit-icon').on('click', function (e) {
        e.preventDefault();

        let $editIcon = $(this);
        let field = $editIcon.siblings('.modal-value').attr('id');
        let label = $editIcon.siblings('.modal-label').text();
        let currentValue = $editIcon.siblings('.modal-value').text();

        // Hide all input fields first
        $('#bank-name').hide();
        $('#ac-no').hide();
        $('#ifsc-code').hide();
        $('#branch').hide();
        $('#address').hide();

        document.getElementById('bank-id').value = $('#hidden-bank-id').val();
        document.getElementById('bank-name').value = $('#hidden-bank-name').val();
        document.getElementById('ac-no').value = $('#hidden-ac-no').val();
        document.getElementById('ifsc-code').value = $('#hidden-ifsc-code').val();
        document.getElementById('branch').value = $('#hidden-branch').val();
        document.getElementById('address').value = $('#hidden-address').val();

        if (field === 'modal-bank-name') {
            $('#bank-name').show();
        } 
        else if (field === 'modal-ac-no') {
            $('#ac-no').show();
        }
        else if (field === 'modal-ifsc-code') {
            $('#ifsc-code').show();
        }
        else if (field === 'modal-branch') {
            $('#branch').show();
        }
        else if (field === 'modal-address') {
            $('#address').show();
        }
       
        $('#editModal2Title').text(`Edit ${label}`);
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

$('#editModal2').on('show.bs.modal', function() {
    $('body').addClass('modal-open');
});

$('#detailModal2').on('hidden.bs.modal', function() {
    $('#editModal2').modal('hide'); // Hide edit modal if it's open
});

</script>

<script>
$(document).ready(function () {
    $('#bank-form-name').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('bank-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal2').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-bank-name').innerText = response.data.name;
                  document.getElementById('modal-ac-no').innerText = response.data.ac_no;
                  document.getElementById('modal-ifsc-code').innerText = response.data.ifsc;
                  document.getElementById('modal-branch').innerText = response.data.branch;
                  document.getElementById('modal-address').innerText = response.data.address;
                  document.getElementById('modal-bank-updatedby').innerText = response.data.updated_by;
                  document.getElementById('modal-bank-createdby').innerText = response.data.created_by;
                  document.getElementById('modal-bank-created-at').innerText = response.data.created_at;
                  document.getElementById('modal-bank-updated-at').innerText = response.data.updated_at;

                  document.getElementById('hidden-bank-name').value = response.data.name;
                  document.getElementById('hidden-bank-id').value = response.data.id;
                  document.getElementById('hidden-ac-no').value = response.data.ac_no;
                  document.getElementById('hidden-ifsc-code').value = response.data.ifsc;
                  document.getElementById('hidden-branch').value = response.data.branch;
                  document.getElementById('hidden-address').value = response.data.address;

            
          setTimeout(() => {
            var modal = new bootstrap.Modal(document.getElementById('detailModal2'), {});
            modal.show();
          }, 3000);
        } else {
          $('#editModal2').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#editModal2').modal('hide');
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
@endsection

