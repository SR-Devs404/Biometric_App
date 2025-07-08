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


<!-- Divider -->
<hr class="my-4">

<div class="card" style="margin-top: -50px;">
<div class="card-header border-bottom">
  <h6 class="card-title mb-0">Filters</h6>
  <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
    <div class="col-md-4 user_role">
      <select id="UserRole" class="form-select text-capitalize">
        <option value=""> Select Role </option>
        <option value="Admin">Admin</option>
        <option value="Author">Author</option>
        <option value="Editor">Editor</option>
        <option value="Maintainer">Maintainer</option>
        <option value="Subscriber">Subscriber</option>
      </select>
    </div>
    <div class="col-md-4 user_plan">
      <select id="UserPlan" class="form-select text-capitalize">
        <option value=""> Select Plan </option>
        <option value="Basic">Basic</option>
        <option value="Company">Company</option>
        <option value="Enterprise">Enterprise</option>
        <option value="Team">Team</option>
      </select>
    </div>
    <div class="col-md-4 user_status">
      <select id="FilterTransaction" class="form-select text-capitalize">
        <option value=""> Select Status </option>
        <option value="Pending" class="text-capitalize">Pending</option>
        <option value="Active" class="text-capitalize">Active</option>
        <option value="Inactive" class="text-capitalize">Inactive</option>
      </select>
    </div>
  </div>
</div>

<!-- Add margin to create space between the filters and the export/search/add section -->
<div class="card" style="margin-top: -10px;">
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
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#menuOrderModal">
        Change Order
      </button>
      </div>
      
      <div class="me-3">
        <input type="search" class="form-control" placeholder="Search User">
      </div>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
        Add New Menu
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
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Menu</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Url</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Slug</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Menu Header</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $index => $menu)
            <!-- Main row -->
            <tr class="clickable-row" data-id="{{ $menu->id }}">
                <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye"></i> <!-- Or use mdi-plus for a plus icon -->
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
            </tr>
            @endforeach
        </tbody>
    </table>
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
@include('content.alert.alert')

@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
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

@endsection

