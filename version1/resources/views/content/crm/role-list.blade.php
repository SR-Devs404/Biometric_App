@extends('layouts/contentNavbarLayout')
@section('title', 'Role')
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

<div class="card">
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
        Create New Role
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
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Role</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Main Menu</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Sub Menu</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roleList as $index => $role)
            <!-- Main row -->
            <tr class="clickable-row" 
            data-id="{{ $role->id }}"
            data-role="{{ $role->role }}"
            data-menu='{{ json_encode($role->menu) }}'
            data-subMenu="{{ json_encode($role->sub_menu) }}"
            data-option="{{ json_encode($role->option) }}"
            data-type="{{ $role->type }}"
            data-status="{{ $role->status }}"
            >
                <td>
                    <div class="circle-btn">
                    <i class="hover-link mdi mdi-account  role-details" style="cursor:pointer;" title="Role"></i>                        
                    <i class="hover-link mdi mdi-menu  menu-details" style="cursor:pointer;" title="Menu"></i>
                    <i class="hover-link mdi mdi-cogs  option-details" style="cursor:pointer;" title="Option"></i>
                    </div>
                </td> 
                <td style="text-align: center;">{{ ($roleList->currentPage() - 1) * $roleList->perPage() + $index + 1 }}</td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $role->statusInfo->color }};" 
                          onclick="openStatusModal('{{ $role->id }}','{{$role->status}}')">
                          {{ $role->statusInfo->name }}
                      </span>
                  </td>

                <td style=" min-width: 150px; max-width: 100%;">{{ $role->role }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $role->menuNames }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $role->subMenuNames }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $role->created_at }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $role->updated_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="roleModalLabel">Role Updations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="role-form">
          @csrf
          <input type="hidden" class="form-label" name="role_id" id="role-id" value="0"> 
          <div class="mb-4">
          <div class="form-floating form-floating-outline">
                <input type="text" class="form-control" id="role-role" name="role" value="" />
                <label for="role-role"><i class="mdi mdi-account"></i> Role</label>
          </div>
            </div>
            <div class="row mb-4">
            <div class="form-floating form-floating-outline">
                <select id="role_type" name="type" class="form-select text-capitalize" required>
                  <option value="" disabled selected>Select Type</option>
                  @foreach($types as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                  @endforeach
                </select> 
                <label for="role_type">Type</label>
            </div>         
          </div>  
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="role-form">Update</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="menuModalLabel">Menu Updations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="menu-form">
          @csrf
          <input type="hidden" class="form-label" name="role_id" id="menu-id" value="0"> 
          <div class="mb-4">
          <label class="form-label d-flex align-items-center">
              Main Menu
              <div class="d-flex align-items-center ms-0 ml-0" style="margin-left: 10px;">
                <input class="form-check-input ms-2" type="checkbox" id="edit-check-all-main" />
                <span class="ms-2">Check All</span>
              </div>
            </label>

            <div id="edit-mainMenu">
              @foreach ($menus as $menu)
                @if (empty($menu->parent_id)) <!-- Check if menu has no parent -->
                  <div class="form-check">
                    <input class="form-check-input edit-main-menu-checkbox" type="checkbox" value="{{ $menu->id }}" id="edit-menu-{{ $menu->id }}" name="menu[]">
                    <label class="form-check-label" for="edit-menu-{{ $menu->id }}">
                      {{ $menu->name }}
                    </label>
                  </div>

                  <!-- Check if this main menu has submenus -->
                  @php
                    $hasSubmenu = $menus->where('parent_id', $menu->id)->count() > 0;
                  @endphp

                  @if ($hasSubmenu) <!-- Only show submenu if it exists -->
                    <div class="edit-submenus" id="edit-submenus-{{ $menu->id }}" style="display:none;">
                      <label  class="form-label mt-3">Sub Menu</label>
                      @foreach ($menus as $submenu)
                        @if ($submenu->parent_id == $menu->id)
                          <div class="ms-4 form-check">
                            <input class="form-check-input edit-submenu-checkbox" type="checkbox" value="{{ $submenu->id }}" id="edit-submenu-{{ $submenu->id }}" name="sub_menu[]">
                            <label class="form-check-label" for="edit-submenu-{{ $submenu->id }}">
                              {{ $submenu->name }}
                            </label>
                          </div>
                        @endif
                      @endforeach
                    </div>
                  @endif
                @endif
              @endforeach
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

<div class="modal fade" id="optionModal" tabindex="-1" aria-labelledby="optionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="optionModalLabel">Option Updations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="option-form">
          @csrf
          <input type="hidden" class="form-label" name="role_id" id="option-id" value="0"> 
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
        <button type="submit" class="btn btn-primary" form="option-form">Update</button>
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
          <input type="hidden" class="form-label" name="role_id" id="status-id" value="0"> 
          <div class="mb-4">
              <label for="role-status" class="form-label">Status</label>
              <select id="role-status" name="status" class="form-select text-capitalize w-100">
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
        Showing <strong>{{ $roleList->firstItem() }}</strong> to <strong>{{ $roleList->lastItem() }}</strong> of <strong>{{ $roleList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $roleList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $roleList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links -->
            @foreach ($roleList->getUrlRange(1, $roleList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $roleList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <!-- Next Page Link -->
            <li class="page-item {{ $roleList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $roleList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Role Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Role Input -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
            <input type="text" class="form-control" id="role" name="role" placeholder="Role" aria-label="Role" required />
          </div>

          <div class="row mb-4">
               <label for="type" class="form-label">Type</label>
                <select id="type" name="type" class="form-select text-capitalize" required>
                  <option value="" disabled selected>Select Type</option>
                  @foreach($types as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                  @endforeach
                </select>          
          </div>

          <!-- Main Menu -->
          <div class="mb-4">
          <label class="form-label d-flex align-items-center">
              Main Menu
              <div class="d-flex align-items-center ms-0 ml-0" style="margin-left: 10px;">
                <input class="form-check-input ms-2" type="checkbox" id="check-all-main" />
                <span class="ms-2">Check All</span>
              </div>
            </label>

            <div id="mainMenu">
              @foreach ($menus as $menu)
                @if (empty($menu->parent_id)) <!-- Check if menu has no parent -->
                  <div class="form-check">
                    <input class="form-check-input main-menu-checkbox" type="checkbox" value="{{ $menu->id }}" id="menu-{{ $menu->id }}" name="menu[]">
                    <label class="form-check-label" for="menu-{{ $menu->id }}">
                      {{ $menu->name }}
                    </label>
                  </div>

                  <!-- Check if this main menu has submenus -->
                  @php
                    $hasSubmenu = $menus->where('parent_id', $menu->id)->count() > 0;
                  @endphp

                  @if ($hasSubmenu) <!-- Only show submenu if it exists -->
                    <div class="submenus" id="submenus-{{ $menu->id }}" style="display:none;">
                      <label  class="form-label mt-3">Sub Menu</label>
                      @foreach ($menus as $submenu)
                        @if ($submenu->parent_id == $menu->id)
                          <div class="ms-4 form-check">
                            <input class="form-check-input submenu-checkbox" type="checkbox" value="{{ $submenu->id }}" id="submenu-{{ $submenu->id }}" name="sub_menu[]">
                            <label class="form-check-label" for="submenu-{{ $submenu->id }}">
                              {{ $submenu->name }}
                            </label>
                          </div>
                        @endif
                      @endforeach
                    </div>
                  @endif
                @endif
              @endforeach
            </div>
          </div>

          <!-- Other fields can go here -->
          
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
                    url: "{{ route('role-create') }}",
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
  document.addEventListener('DOMContentLoaded', function () {
  // Handle main menu checkbox change
  document.querySelectorAll('.main-menu-checkbox').forEach(function (checkbox) {
    checkbox.addEventListener('change', function () {
      const menuId = this.value;
      const submenusContainer = document.getElementById(`submenus-${menuId}`);

      if (submenusContainer) { // Check if the submenu container exists
        if (this.checked) {
          // Show the submenus if the main menu is checked
          submenusContainer.style.display = 'block';

          // Automatically check all submenu checkboxes if the main menu is selected
          document.querySelectorAll(`#submenus-${menuId} .submenu-checkbox`).forEach(function (submenuCheckbox) {
            submenuCheckbox.checked = true;
          });
        } else {
          // Hide the submenus if the main menu is unchecked
          submenusContainer.style.display = 'none';

          // Uncheck all submenu checkboxes if the main menu is unselected
          document.querySelectorAll(`#submenus-${menuId} .submenu-checkbox`).forEach(function (submenuCheckbox) {
            submenuCheckbox.checked = false;
          });
        }
      }
    });
  });

  // Handle the "Check All" checkbox (on the right side of the label)
  document.getElementById('check-all-main').addEventListener('change', function () {
    const isChecked = this.checked;

    // Check/uncheck all main menu checkboxes
    document.querySelectorAll('.main-menu-checkbox').forEach(function (checkbox) {
      checkbox.checked = isChecked;

      const menuId = checkbox.value;
      const submenusContainer = document.getElementById(`submenus-${menuId}`);

      if (submenusContainer) { // Check if the submenu container exists
        if (isChecked) {
          // Show submenus and check all submenu checkboxes
          submenusContainer.style.display = 'block';
          document.querySelectorAll(`#submenus-${menuId} .submenu-checkbox`).forEach(function (submenuCheckbox) {
            submenuCheckbox.checked = true;
          });
        } else {
          // Hide submenus and uncheck all submenu checkboxes
          submenusContainer.style.display = 'none';
          document.querySelectorAll(`#submenus-${menuId} .submenu-checkbox`).forEach(function (submenuCheckbox) {
            submenuCheckbox.checked = false;
          });
        }
      }
    });
  });
});

</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
  // Handle main menu checkbox change
  document.querySelectorAll('.edit-main-menu-checkbox').forEach(function (checkbox) {
    checkbox.addEventListener('change', function () {
      const menuId = this.value;
      const submenusContainer = document.getElementById(`edit-submenus-${menuId}`);

      if (submenusContainer) { // Check if the submenu container exists
        if (this.checked) {
          // Show the submenus if the main menu is checked
          submenusContainer.style.display = 'block';

          // Automatically check all submenu checkboxes if the main menu is selected
          document.querySelectorAll(`#edit-submenus-${menuId} .edit-submenu-checkbox`).forEach(function (submenuCheckbox) {
            submenuCheckbox.checked = true;
          });
        } else {
          // Hide the submenus if the main menu is unchecked
          submenusContainer.style.display = 'none';

          // Uncheck all submenu checkboxes if the main menu is unselected
          document.querySelectorAll(`#edit-submenus-${menuId} .edit-submenu-checkbox`).forEach(function (submenuCheckbox) {
            submenuCheckbox.checked = false;
          });
        }
      }
    });
  });

  // Handle the "Check All" checkbox (on the right side of the label)
  document.getElementById('edit-check-all-main').addEventListener('change', function () {
    const isChecked = this.checked;

    // Check/uncheck all main menu checkboxes
    document.querySelectorAll('.edit-main-menu-checkbox').forEach(function (checkbox) {
      checkbox.checked = isChecked;

      const menuId = checkbox.value;
      const submenusContainer = document.getElementById(`edit-submenus-${menuId}`);

      if (submenusContainer) { // Check if the submenu container exists
        if (isChecked) {
          // Show submenus and check all submenu checkboxes
          submenusContainer.style.display = 'block';
          document.querySelectorAll(`#edit-submenus-${menuId} .edit-submenu-checkbox`).forEach(function (submenuCheckbox) {
            submenuCheckbox.checked = true;
          });
        } else {
          // Hide submenus and uncheck all submenu checkboxes
          submenusContainer.style.display = 'none';
          document.querySelectorAll(`#edit-submenus-${menuId} .edit-submenu-checkbox`).forEach(function (submenuCheckbox) {
            submenuCheckbox.checked = false;
          });
        }
      }
    });
  });
});

</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.role-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
            let role = row.getAttribute('data-role');
            let type = row.getAttribute('data-type');

            document.getElementById('role-id').value = id;
            document.getElementById('role-role').value = role;
            document.getElementById('role_type').value = type;
            
            var modal = new bootstrap.Modal(document.getElementById('roleModal'), {});
            modal.show();
        });
    });
});

</script>

<script>
 document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.menu-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            let id = row.getAttribute('data-id');

            // Ensure data-menu and data-subMenu are arrays, defaulting to empty arrays if null or invalid
            let selectedMenus = row.getAttribute('data-menu') ? JSON.parse(row.getAttribute('data-menu')) : [];
            let selectedSubMenus = row.getAttribute('data-subMenu') ? JSON.parse(row.getAttribute('data-subMenu')) : [];

            // Check if selectedMenus is indeed an array
            if (!Array.isArray(selectedMenus)) {
                selectedMenus = [];
            }

            // Check if selectedSubMenus is indeed an array
            if (!Array.isArray(selectedSubMenus)) {
                selectedSubMenus = [];
            }

            // Set the menu-id value
            document.getElementById('menu-id').value = id;

            // Uncheck all checkboxes before checking the relevant ones
            document.querySelectorAll('.edit-main-menu-checkbox, .edit-submenu-checkbox').forEach(checkbox => {
                checkbox.checked = false;
            });

            // Check the main menus if they are selected
            selectedMenus.forEach(menuId => {
                let menuCheckbox = document.getElementById(`edit-menu-${menuId}`);
                if (menuCheckbox) {
                    menuCheckbox.checked = true;

                    // Show submenus if any main menu is checked
                    let subMenuDiv = document.getElementById(`edit-submenus-${menuId}`);
                    if (subMenuDiv) {
                        subMenuDiv.style.display = "block";
                    }
                }
            });

            // Check the submenus if they are selected
            selectedSubMenus.forEach(subMenuId => {
                let subMenuCheckbox = document.getElementById(`edit-submenu-${subMenuId}`);
                if (subMenuCheckbox) {
                    subMenuCheckbox.checked = true;
                }
            });

            // Open the modal
            var modal = new bootstrap.Modal(document.getElementById('menuModal'), {});
            modal.show();
        });
    });

    // Show submenus when the main menu is checked
    document.querySelectorAll('.edit-main-menu-checkbox').forEach(menuCheckbox => {
        menuCheckbox.addEventListener('change', function () {
            let subMenuDiv = document.getElementById(`edit-submenus-${this.value}`);
            if (subMenuDiv) {
                subMenuDiv.style.display = this.checked ? "block" : "none";
            }
        });
    });
});

</script>


<script>
  function openStatusModal(roleID, status) {


    // Clear previous values
    document.getElementById('status-id').value = roleID;

    $('#role-status').val(status).trigger('change');

    // Show the modal
    var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
    modal.show();
}
</script>

<script>
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#role-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#role-form').on('submit', function (e) {
        e.preventDefault();
        $('#roleModal').modal('hide');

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
                    url: "{{ route('role-update') }}",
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
    // Prevent form submission on Enter key press
    $('#menu-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#menu-form').on('submit', function (e) {
        e.preventDefault();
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
                showLoader();
                $.ajax({
                    url: "{{ route('role-update') }}",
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
                    url: "{{ route('role-status-update') }}",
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

