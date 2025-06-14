@extends('layouts/contentNavbarLayout')
@section('title', 'Status')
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
            <p class="text-heading mb-1">Total Status</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalStatus}}</h4>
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
            <p class="text-heading mb-1">Menu Status</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$menuStatus}}</h4>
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
            <p class="text-heading mb-1">Billing Status</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$billingStatus}}</h4>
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
            <p class="text-heading mb-1">Non Category</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$nonCategory}}</h4>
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
        <form method="GET" action="{{ route('staus-list') }}" id="filterForm">
            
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
              <select id="category" name="category" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Category</option>
                    @foreach($statusCategorys as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                    @endforeach
                </select>            
              </div>
            <!-- Search Field -->
            <div class="ms-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
            </div>

            <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             Add Status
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status ID</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Color</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Description</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($statues as $index => $status)
            <tr class="clickable-row" data-id="{{ $status->id }}" data-name="{{ $status->name }}" data-color="{{ $status->color }}" data-created="{{ $status->created_at }}" data-updated="{{ $status->updated_at }}" data-description="{{ $status->description }}" data-category="{{ $status->category }}">
                <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                        <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $status->id }}" data-type="status"></i>
                    </div>
                </td> 
                <td style="text-align: center;">{{ ($statues->currentPage() - 1) * $statues->perPage() + $index + 1 }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $status->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">S-{{ $status->id }}</td>
                <td style="min-width: 150px; max-width: 100%;"> 
                <span class="badge" style="background-color: {{ $status->color }};">{{ $status->color }}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $status->description }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $status->created_at }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $status->updated_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</div>

<!-- Pagination -->
<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $statues->firstItem() }}</strong> to <strong>{{ $statues->lastItem() }}</strong> of <strong>{{ $statues->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $statues->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $statues->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links -->
            @foreach ($statues->getUrlRange(1, $statues->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $statues->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <!-- Next Page Link -->
            <li class="page-item {{ $statues->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $statues->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Staus Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Form fields here -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-cloud-outline"></i></span>
            <input type="text" class="form-control" id="name" name="name" placeholder="Status Name" aria-label="Status Name" required />
          </div>
          <!-- Other fields -->
          <div class="input-group input-group-merge mb-4">
                <span id="input-group-text" class="input-group-text"><i class="mdi mdi-brush-outline"></i></span>
                <input type="color" class="form-control form-control-color" id="status_color" name="status_color" aria-label="Status Color">
          </div>
          <div class="mb-4">
              <select id="category" name="category" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Category</option>
                @foreach($statusCategorys as $statusCategory)
                  <option value="{{ $statusCategory->id }}">{{ $statusCategory->name }}</option>
                @endforeach
              </select>
            </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-cloud-outline"></i></span>
            <input type="text" class="form-control" id="description" name="description" placeholder="Description" aria-label="Description"/>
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

<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="statusModalLabel">Staus Updation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="status-form">
          @csrf
          <!-- Form fields here -->
          <input type="hidden" class="form-control" id="id" name="id" value="0" required/>

          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-cloud-outline"></i></span>
            <input type="text" class="form-control" id="name_edit" name="name" placeholder="Status Name" aria-label="Status Name" required />
          </div>
          <!-- Other fields -->
          <div class="input-group input-group-merge mb-4">
                <span id="input-group-text" class="input-group-text"><i class="mdi mdi-brush-outline"></i></span>
                <input type="color" class="form-control form-control-color" id="status_color_edit" name="status_color" aria-label="Status Color">
          </div>
          <div class="mb-4">
              <select id="category_edit" name="category" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Category</option>
                @foreach($statusCategorys as $statusCategory)
                  <option value="{{ $statusCategory->id }}">{{ $statusCategory->name }}</option>
                @endforeach
              </select>
            </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-cloud-outline"></i></span>
            <input type="text" class="form-control" id="description_edit" name="description" placeholder="Description" aria-label="Description"/>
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



<!-- Alert container -->
@include('content.alert.alert')

@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('category').value = "0";
        document.getElementById('searchInput').value = "";

        // Submit the form after resetting
        document.getElementById('filterForm').submit();
    }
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
            let id =row.getAttribute('data-id')
            let category =row.getAttribute('data-category')
            let statusName = row.getAttribute('data-name');
            let statusColor = row.getAttribute('data-color');
            let description = row.getAttribute('data-description');


            document.getElementById('id').value = id;
            document.getElementById('name_edit').value = statusName;
            document.getElementById('status_color_edit').value = statusColor;
            document.getElementById('category_edit').value = category;
            document.getElementById('description_edit').value = description;
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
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
            url: "{{ route('status-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  hideLoader();
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('staus-list') }}";
          }, 3000);
        } else {
          $('#tenantRegistrationModal').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#tenantRegistrationModal').modal('hide');
        hideLoader();
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
          location.reload();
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
    $('#status-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
showLoader();
        $.ajax({
            url: "{{ route('status-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  hideLoader();
                  $('#statusModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        } else {
          $('#statusModal').modal('hide');
          hideLoader();
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#statusModal').modal('hide');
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
        clientList: "{{ route('staus-list') }}"
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>

@endsection

