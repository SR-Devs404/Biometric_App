@extends('layouts/contentNavbarLayout')
@section('title', 'Menu')
@section('content')

<style>
    .menu-group-card {
    border-radius: 10px;
    background: #f9f9f9;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    padding: 10px 15px;
    margin-bottom: 15px;
}

.menu-group-card h6 {
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 8px;
    color: #555;
}

.sortable li {
    border-radius: 6px;
    background-color: #fff;
    padding: 8px 12px;
    margin-bottom: 6px;
    font-size: 13px;
    border: 1px solid #ddd;
    cursor: pointer;
}

.sortable li:hover {
    box-shadow: 0 1px 6px rgba(0,0,0,0.05);
    transform: scale(1.01);
    cursor: pointer;
}
.status-badge {
    cursor: pointer;
}

</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Total Menu</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-format-list-bulleted  mdi-36px"></div>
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
            <p class="text-heading mb-1">Active Menu</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$activeCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-checkbox-marked-circle-outline mdi-36px scaleX-n1"></div>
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
            <p class="text-heading mb-1">In Active Menu</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$inActiveCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-close-circle-outline mdi-36px"></div>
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
        </div>
        <form method="GET" action="{{ route('menu-list') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">

            <div class="col-md-5 user_plan">
                <select id="menu_header" name="menu_header" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="">Select Menu Header</option>
                    @foreach($menuHeaders as $menuHeader)
                            <option value="{{ $menuHeader->menuHeader }}" {{ request('menu_header') == $menuHeader->menuHeader ? 'selected' : '' }}>
                                {{ $menuHeader->menuHeader }}
                            </option>
                    @endforeach
                </select>
                </div>
                <!-- Client Filter -->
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
                
                <!-- Status Filter -->
                <div class="col-md-3 filter_reset">
                <button type="button" class="btn btn-danger ms-1" onclick="resetFilters()">Reset Filters</button>

                </div>
  
            </div>
    </div>
</div>

<!-- Add margin to create space between the filters and the export/search/add section -->
<div class="card" style="margin-top: -10px;">
  <div class="card-header d-flex justify-content-between align-items-center">
    <!-- Export button -->
    <div>
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#menuOrderModal">
        Change Order
      </button>      
    </div>


    <!-- Search bar and Add New User -->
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
             Add Menu
      </button>
    </div>
    </form>
  </div>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Menu</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Url</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Slug</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Menu Header</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Icon</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $index => $menu)
            <!-- Main row -->
            <tr class="clickable-row" 
            data-id="{{ $menu->id }}"
            data-menuHeader="{{ $menu->menuHeader }}"
            data-name="{{ $menu->name }}"
            data-slug="{{ $menu->slug }}"
            data-url="{{ $menu->url }}"
            data-icon="{{ $menu->icon }}"
            data-superAdmin="{{ $menu->super_admin }}"
            >
                <td>
                    <div class="circle-btn">
                        <i class="hover-link mdi mdi-eye view-details" style="cursor:pointer;" title="View"></i>
                    </div>
                </td>              </td>
                <td style="text-align: center;">{{ ($menus->currentPage() - 1) * $menus->perPage() + $index + 1 }}</td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $menu->statusInfo->color }};" 
                          onclick="openStatusModal('{{ $menu->id }}','{{$menu->status}}')">
                          {{ $menu->statusInfo->name }}
                      </span>
                  </td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $menu->name }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $menu->url }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $menu->slug }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $menu->menuHeader }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $menu->icon }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Pagination -->
@php
    $currentPage = $menus->currentPage();
    $lastPage = $menus->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $menus->firstItem() }}</strong> to <strong>{{ $menus->lastItem() }}</strong> of <strong>{{ $menus->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $menus->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $menus->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $menus->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $menus->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $menus->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Menu Creation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf

          <!-- Menu Header with Suggestion Box (datalist) -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-menu"></i></span>
            <input type="text" list="menuHeaderSuggestions" id="menuHeader" name="menuHeader" class="form-control" placeholder="Type or Select Header" required />
            <datalist id="menuHeaderSuggestions">
              @foreach($menuHeaders as $header)
                <option value="{{ $header->menuHeader }}">{{ $header->menuHeader }}</option>
              @endforeach
            </datalist>
          </div>

          <!-- Menu Name Input with new icon -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-format-list-bulleted"></i></span>
            <input type="text" id="name" name="name" class="form-control" placeholder="Menu Name" aria-label="Menu Name" required />
          </div>

          <!-- Url Input -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-link"></i></span>
            <input type="text" id="url" name="url" class="form-control" placeholder="Url" aria-label="Url" required />
          </div>

          <!-- Slug Input -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-link-variant"></i></span>
            <input type="text" id="slug" name="slug" class="form-control" placeholder="Slug" aria-label="Slug" required />
          </div>

          <!-- Icon Input -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-image-outline"></i></span>
            <input type="text" id="icon" name="icon" class="form-control" placeholder="Icon" aria-label="Icon" required />
          </div>

          <div class="mb-4">
              <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="1" id="super_admin" name="super_admin">
                  <label class="form-check-label" for="super_admin">
                      <i class="mdi mdi-account-key"></i> Super Admin
                  </label>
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

<div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="menuModalLabel">Menu Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="menu-form">
                @csrf
                <input type="hidden" class="form-label" name="id" id="id" value="0"> 

                <!-- Menu Header with Suggestion Box (datalist) -->
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" list="menuHeaderEditSuggestions" id="edit_menuHeader" name="menuHeader" class="form-control" placeholder="Type or Select Header" required />
                        <label for="edit_menuHeader"><i class="mdi mdi-menu"></i> Menu Header</label>
                        <datalist id="menuHeaderEditSuggestions">
                            @foreach($menuHeaders as $header)
                                <option value="{{ $header->menuHeader }}">{{ $header->menuHeader }}</option>
                            @endforeach
                        </datalist>
                    </div>
                </div>

                <!-- Menu Name Input -->
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_name" name="name" class="form-control" placeholder="Menu Name" required />
                        <label for="edit_name"><i class="mdi mdi-format-list-bulleted"></i> Menu Name</label>
                    </div>
                </div>

                <!-- Url Input -->
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_url" name="url" class="form-control" placeholder="Url" required />
                        <label for="edit_url"><i class="mdi mdi-link"></i> URL</label>
                    </div>
                </div>

                <!-- Slug Input -->
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_slug" name="slug" class="form-control" placeholder="Slug" required />
                        <label for="edit_slug"><i class="mdi mdi-link-variant"></i> Slug</label>
                    </div>
                </div>

                <!-- Icon Input -->
                <div class="mb-4">
                    <div class="form-floating form-floating-outline">
                        <input type="text" id="edit_icon" name="icon" class="form-control" placeholder="Icon" required />
                        <label for="edit_icon"><i class="mdi mdi-image-outline"></i> Icon</label>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="edit_super_admin" name="super_admin">
                        <label class="form-check-label" for="super_admin">
                            <i class="mdi mdi-account-key"></i> Super Admin
                        </label>
                    </div>
                </div>
            </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="menu-form">Update</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="menuOrderModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content rounded-3 shadow-sm border-0">
      <div class="modal-header pb-2">
        <h5 class="modal-title fs-6 fw-semibold">Menu Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-3">
        <form id="order-form">
          @csrf

          @foreach($mainMenus as $header => $items)
              <div class="menu-group-card">
                  <h6>{{ $header }}</h6>
                  <ul class="list-group sortable" data-header="{{ $header }}">
                      @foreach($items as $mainMenu)
                          <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $mainMenu->id }}">
                              <span><strong class="menu-order-number"></strong>{{ $mainMenu->name }}</span>
                              <i class="bi bi-grip-vertical text-muted"></i>
                          </li>
                      @endforeach
                  </ul>
              </div>
          @endforeach

        </form>
      </div>

      <div class="modal-footer py-2">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="order-form">Update</button>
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
          <input type="hidden" class="form-label" name="menu_id" id="status-id" value="0"> 
          <div class="mb-4">
              <label for="menu-status" class="form-label">Status</label>
              <select id="menu-status" name="status" class="form-select text-capitalize w-100">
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


<!-- Alert container -->
@include('content.alert.alert')

@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('menu_header').value = "";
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
$(document).ready(function () {
    const sortableLists = document.querySelectorAll('.sortable');

    sortableLists.forEach(list => {
    const sortable = Sortable.create(list, {
        animation: 150,
        onEnd: function () {
            updateOrderNumbers(list);
        }
    });

    // Initial numbering
    updateOrderNumbers(list);
});
    sortableLists.forEach(list => {
    list.querySelectorAll('li').forEach((item, index) => {
        item.querySelector('.menu-order-number').innerText = (index + 1) + '. ';
    });
});

    $('#order-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#menuOrderModal').modal('hide');
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                const groupedOrders = {};

                sortableLists.forEach(list => {
                    const header = list.getAttribute('data-header');
                    const ids = [];
                    list.querySelectorAll('li').forEach(item => {
                        ids.push(item.getAttribute('data-id'));
                    });
                    groupedOrders[header] = ids;
                });

                $.ajax({
                    url: "{{ route('menu-update-order') }}",
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        orders: groupedOrders,
                        _token: '{{ csrf_token() }}'
                    }),
                    success: function (response) {
                        if (response.success) {
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 2000);
                        } else {
                            showAlert(response.message || 'Update failed.', 'alert-danger', 'mdi mdi-alert-outline');
                        }
                    },
                    error: function (xhr, status, error) {
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                    }
                });
            }
        });
    });

    function updateOrderNumbers(list) {
    list.querySelectorAll('li').forEach((item, index) => {
        const numberSpan = item.querySelector('.menu-order-number');
        if (numberSpan) {
            numberSpan.innerText = (index + 1) + '. ';
        }
    });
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
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
            let menuHeader = row.getAttribute('data-menuHeader');
            let name = row.getAttribute('data-name');
            let slug = row.getAttribute('data-slug');
            let url = row.getAttribute('data-url');
            let icon = row.getAttribute('data-icon');
            let superAdmin = row.getAttribute('data-superAdmin');

            document.getElementById('id').value = id;
            document.getElementById('edit_menuHeader').value = menuHeader;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_slug').value = slug;
            document.getElementById('edit_url').value = url;
            document.getElementById('edit_icon').value = icon;
            document.getElementById('edit_super_admin').checked = superAdmin == 1;

            var modal = new bootstrap.Modal(document.getElementById('menuModal'), {});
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
            url: "{{ route('menu-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('menu-list') }}";
          }, 3000);
        } else {
          $('#tenantRegistrationModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#tenantRegistrationModal').modal('hide');
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
          location.reload();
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
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.clickable-row');
    rows.forEach(row => {
        row.addEventListener('dblclick', function() {
            const detailRow = document.getElementById('details-' + this.getAttribute('data-id'));
            if (detailRow.style.display === 'none' || detailRow.style.display === '') {
                detailRow.style.display = 'table-row';
            } else {
                detailRow.style.display = 'none';
            }
        });
    });
});
</script>
  <script>
  function openStatusModal(roleID, status) {


    // Clear previous values
    document.getElementById('status-id').value = roleID;

    $('#menu-status').val(status).trigger('change');

    // Show the modal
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

                $.ajax({
                    url: "{{ route('menu-status-update') }}",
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
    $('#menu-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#menuModal').modal('hide');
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

                $.ajax({
                    url: "{{ route('menu-update') }}",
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

@endsection

