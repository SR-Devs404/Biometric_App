@extends('layouts/contentNavbarLayout')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/table.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/alert.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/select.css') }}">
<style>
  /* Ensure the content is scrollable horizontally */
  #scrollable-container {
      overflow-x: auto;
      position: relative; /* Ensure it's positioned relative for children positioning */
  }

  /* Ensure the buttons move with the horizontal scrollbar but fixed vertically */
  .dt-action-buttons, .add-new, #DataTables_Table_0_filter {
      position: sticky;
      top: 0; /* Fixed to the top for vertical scroll */
      z-index: 10; /* Ensure it appears above the table during scroll */
      padding: 10px;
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
        Create New Technology
      </button>
    
    </div>
  </div>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 400px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Techology</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Total Roles</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Total Main Menu</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Total Sub Menu</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Total Tenants</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($technologyList as $index => $tech)
            <!-- Main row -->
            <tr class="clickable-row" data-id="{{ $tech->id }}">
                <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye"></i> <!-- Or use mdi-plus for a plus icon -->
                    </div>
                </td> 
                <td style="text-align: center;">{{ ($technologyList->currentPage() - 1) * $technologyList->perPage() + $index + 1 }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $tech->name }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $tech->roleCount }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $tech->menuCount }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $tech->submenuCount }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $tech->tenantCount }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $tech->created_at }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $tech->updated_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="card-footer d-flex justify-content-between align-items-center">
    <div>
        Showing {{ $technologyList->firstItem() }} to {{ $technologyList->lastItem() }} of {{ $technologyList->total() }} entries
    </div>
    <nav>
        {{ $technologyList->links() }} <!-- Laravel's pagination links -->
    </nav>
</div>


</div>
<!-- Tenant Registration Modal -->
<div class="modal fade" id="tenantRegistrationModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Technology Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Form fields here -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-cloud-outline"></i></span>
            <input type="text" class="form-control" id="name" name="name" placeholder="Technology Name" aria-label="Technology Name" required />
          </div>
          <!-- Other fields -->
          <div class="input-group input-group-merge mb-4">
  <label for="ms1-roles" class="form-label">Select Roles</label>
  <div class="custom-multi-select">
    <select id="ms1-roles" name="roles[]" multiple style="display: none;">
      @foreach($roles as $role)
        <option value="{{ $role->role }}">{{ $role->role }}</option>
      @endforeach
    </select>
    <div class="form-multi-select" aria-expanded="false">
      <div class="form-multi-select-input-group">
        <div class="form-multi-select-selection form-multi-select-selection-tags">
          <span class="form-multi-select-placeholder">Select roles...</span> <!-- Placeholder here -->
        </div>
        <div class="form-multi-select-buttons">
          <button type="button" class="form-multi-select-cleaner" style="display: none;">x</button>
          <button type="button" class="form-multi-select-indicator"></button>
        </div>
      </div>
      <div class="form-multi-select-dropdown">
        <input class="form-multi-select-search" placeholder="Search roles..." style="border: none; outline: none; width: 100%;">
        <button type="button" class="form-multi-select-select-all">Select all roles</button>
        <div class="form-multi-select-options">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="input-group input-group-merge mb-4">
  <label for="ms1-menus" class="form-label">Select Menus</label>
  <div class="custom-multi-select">
    <select id="ms1-menus" name="menus[]" multiple style="display: none;">
      @foreach($menus as $menu)
        <option value="{{ $menu->id }}">{{ $menu->name }}</option>
      @endforeach
    </select>
    <div class="form-multi-select" aria-expanded="false">
      <div class="form-multi-select-input-group">
        <div class="form-multi-select-selection form-multi-select-selection-tags">
          <span class="form-multi-select-placeholder">Select menus...</span> <!-- Placeholder here -->
        </div>
        <div class="form-multi-select-buttons">
          <button type="button" class="form-multi-select-cleaner" style="display: none;">x</button>
          <button type="button" class="form-multi-select-indicator"></button>
        </div>
      </div>
      <div class="form-multi-select-dropdown">
        <input class="form-multi-select-search" placeholder="Search menus..." style="border: none; outline: none; width: 100%;">
        <button type="button" class="form-multi-select-select-all">Select all menus</button>
        <div class="form-multi-select-options">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="input-group input-group-merge mb-4">
  <label for="ms1-sub_menus" class="form-label">Select Sub Menus</label>
  <div class="custom-multi-select">
    <select id="ms1-sub_menus" name="sub_menus[]" multiple style="display: none;">
      @foreach($subMenus as $subMenu)
        <option value="{{ $subMenu->id }}">{{ $subMenu->name }}</option>
      @endforeach
    </select>
    <div class="form-multi-select" aria-expanded="false">
      <div class="form-multi-select-input-group">
        <div class="form-multi-select-selection form-multi-select-selection-tags">
          <span class="form-multi-select-placeholder">Select menus...</span> <!-- Placeholder here -->
        </div>
        <div class="form-multi-select-buttons">
          <button type="button" class="form-multi-select-cleaner" style="display: none;">x</button>
          <button type="button" class="form-multi-select-indicator"></button>
        </div>
      </div>
      <div class="form-multi-select-dropdown">
        <input class="form-multi-select-search" placeholder="Search menus..." style="border: none; outline: none; width: 100%;">
        <button type="button" class="form-multi-select-select-all">Select all menus</button>
        <div class="form-multi-select-options">
        </div>
      </div>
    </div>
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

<div class="modal fade dtr-bs-modal show" style="display: block;" aria-modal="true" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header"><h4 class="modal-title">Details of Zsazsa McCleverty</h4>
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table">
          <tbody>
            <tr data-dt-row="14" data-dt-column="2">
              <td>User:</td> 
              <td>
                <div class="d-flex justify-content-start align-items-center user-name">
                  <div class="avatar-wrapper">
                    <div class="avatar avatar-sm me-4">
                      <img src="" alt="Avatar" class="rounded-circle">
                    </div>
                  </div>
                  <div class="d-flex flex-column">
                    <a href="" class="text-heading text-truncate">
                      <span class="fw-medium">Zsazsa McCleverty</span>
                    </a><small>@zmcclevertye</small>
                  </div>
                </div>
              </td>
            </tr>
            <tr data-dt-row="14" data-dt-column="3">
              <td>Email:</td> 
              <td><span>zmcclevertye@soundcloud.com</span></td>
            </tr>
            <tr data-dt-row="14" data-dt-column="4">
              <td>Role:</td> 
              <td>
                <span class="text-truncate d-flex align-items-center text-heading">
                  <i class="ri-pie-chart-line ri-22px text-success me-2"></i>Maintainer
                </span>
              </td>
            </tr>
            <tr data-dt-row="14" data-dt-column="5">
              <td>Plan:</td> 
              <td><span class="text-heading">Enterprise</span></td>
            </tr>
            <tr data-dt-row="14" data-dt-column="6">
              <td>Status:</td> 
              <td><span class="badge rounded-pill bg-label-success" text-capitalized="">Active</span></td>
            </tr>
            <tr data-dt-row="14" data-dt-column="7">
              <td>Actions:</td> 
              <td><div class="d-flex align-items-center">
                <a href="javascript:;" class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect delete-record" data-bs-toggle="tooltip" title="Delete Invoice">
                  <i class="ri-delete-bin-7-line ri-22px"></i>
                </a>
                <a href="" class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect" data-bs-toggle="tooltip" title="Preview">
                  <i class="ri-eye-line ri-22px"></i>
                </a>
                <button class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="ri-more-2-line ri-22px"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end m-0">
                  <a href="" class="dropdown-item">
                    <i class="ri-eye-line me-2"></i>
                    <span>View</span>
                  </a>
                  <a href="javascript:;" class="dropdown-item">
                    <i class="ri-edit-box-line me-2"></i>
                    <span>Edit</span></a>
                    <a href="javascript:;" class="dropdown-item delete-record">
                      <i class="ri-delete-bin-7-line me-2"></i>
                      <span>Delete</span>
                    </a>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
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

@endsection
@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: '{{ route('tech-create') }}',
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = '{{ route('tech-list') }}';
          }, 3000);
        } else {
          $('#tenantRegistrationModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
            //location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#tenantRegistrationModal').modal('hide');
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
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
    document.addEventListener('DOMContentLoaded', function () {
      const multiSelects = document.querySelectorAll('.form-multi-select');

      multiSelects.forEach(multiSelect => {
        const selectElement = multiSelect.previousElementSibling;
        const dropdown = multiSelect.querySelector('.form-multi-select-dropdown');
        const searchInput = dropdown.querySelector('.form-multi-select-search');
        const selectAllButton = dropdown.querySelector('.form-multi-select-select-all');
        const clearAllButton = multiSelect.querySelector('.form-multi-select-cleaner');
        const selectedTagsContainer = multiSelect.querySelector('.form-multi-select-selection');
        let placeholder = multiSelect.querySelector('.form-multi-select-placeholder');

        const colors = [
          '#FF6347', '#FF4500', '#FF1493', '#1E90FF', '#32CD32', 
          '#FFD700', '#FF69B4', '#8A2BE2', '#6A5ACD', '#20B2AA',
          '#FF8C00', '#D2691E', '#9932CC', '#00BFFF', '#2E8B57',
          '#8B0000', '#4682B4', '#8B4513'
        ];

        if (!placeholder) {
          placeholder = document.createElement('span');
          placeholder.classList.add('form-multi-select-placeholder');
          placeholder.textContent = 'Select';
          selectedTagsContainer.appendChild(placeholder);
        }

        multiSelect.addEventListener('click', function (e) {
          e.stopPropagation();
          dropdown.classList.toggle('show');
          searchInput.focus(); // Focus the search input when opening the dropdown
        });

        dropdown.addEventListener('click', function (e) {
          e.stopPropagation();
        });

        searchInput.addEventListener('click', function (e) {
          e.stopPropagation();
        });

        function populateOptions(filter = '') {
          const optionsContainer = dropdown.querySelector('.form-multi-select-options');
          optionsContainer.innerHTML = '';

          Array.from(selectElement.options).forEach(option => {
            if (option.text.toLowerCase().includes(filter.toLowerCase()) && !option.selected) {
              const optionElement = document.createElement('div');
              optionElement.classList.add('form-multi-select-option');
              optionElement.textContent = option.text;
              optionElement.dataset.value = option.value;

              if (option.selected) {
                optionElement.classList.add('selected');
              }

              optionElement.addEventListener('click', function () {
                optionElement.classList.toggle('selected');
                option.selected = !option.selected;
                updateSelectedTags();
                populateOptions(filter);
              });

              optionsContainer.appendChild(optionElement);
            }
          });

          clearAllButton.style.display = selectElement.selectedOptions.length > 0 ? 'block' : 'none';
        }

        function updateSelectedTags() {
          selectedTagsContainer.innerHTML = ''; 

          if (selectElement.selectedOptions.length === 0) {
            placeholder = document.createElement('span');
            placeholder.classList.add('form-multi-select-placeholder');
            placeholder.textContent = 'Select...';
            selectedTagsContainer.appendChild(placeholder);
          } else {
            placeholder.style.display = 'none';
          }

          Array.from(selectElement.selectedOptions).forEach((option, index) => {
            const tagElement = document.createElement('div');
            tagElement.classList.add('form-multi-select-tag');
            tagElement.textContent = option.text;

            // Assign color
            const colorIndex = index % colors.length;
            tagElement.style.backgroundColor = colors[colorIndex];
            tagElement.style.color = '#fff';

            const removeButton = document.createElement('button');
            removeButton.textContent = '×';
            removeButton.addEventListener('click', function () {
              option.selected = false;
              tagElement.remove();
              updateSelectedTags(); // Update the tags and placeholder
              populateOptions(searchInput.value);
            });

            tagElement.appendChild(removeButton);
            selectedTagsContainer.appendChild(tagElement);
          });

          updateSearchDisplay();
        }

        function updateSearchDisplay() {
          const hasSelectedOptions = selectElement.selectedOptions.length > 0;
          multiSelect.style.height = hasSelectedOptions ? 'auto' : '40px';
        }

        selectAllButton.addEventListener('click', function (event) {
          event.stopPropagation();
          Array.from(selectElement.options).forEach(option => {
            option.selected = true;
          });
          updateSelectedTags();
          populateOptions(searchInput.value);
        });

        clearAllButton.addEventListener('click', function () {
          Array.from(selectElement.options).forEach(option => {
            option.selected = false;
          });
          updateSelectedTags();
          populateOptions(searchInput.value);
        });

        searchInput.addEventListener('input', function () {
          populateOptions(searchInput.value);
        });

        populateOptions(searchInput.value);
      });
    });
    </script>
@endsection

