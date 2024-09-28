@extends('layouts/contentNavbarLayout')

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
        Add Employee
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Employee Id</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Email</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Role</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Menu</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Sub Menu</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Options</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($userList as $index => $user)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $user->id }}" 
            data-name="{{ $user->name }}" 
            data-userID="{{ $user->user_id}}" 
            data-email="{{ $user->email}}"
            data-role="{{ $user->roleInfo->role }}" 
            data-created="{{ $user->created_at }}" 
            data-updated="{{ $user->updated_at }}" 
            data-createdby="{{ $user->createdByInfo->name }}" 
            data-updatedby="{{ $user->updatedByInfo->name ?? "" }}" 
            data-menu="{{ json_encode($user->menu) }}" 
            data-subMenu="{{ json_encode($user->subMenu) }}"
            data-menuNames="{{ $user->menuNames }}"
            data-subMenuNames="{{ $user->subMenuNames }}"
            data-options="{{ json_encode($user->option) }}" 
            data-optionNames="{{ $user->optionNames }}"
            data-roleID = "{{ $user->role }}"
          >
            
            <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                    </div>
                </td> 
                <td style="text-align: center;">
                    {{ ($userList->currentPage() - 1) * $userList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->user_id }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->email }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->roleInfo->role }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->menuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->subMenuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->optionNames }}</td>
                <td style=" min-width: 150px; max-width: 100%;">
                    <span class="badge" style="background-color: {{ $user->statusInfo->color }};">{{ $user->statusInfo->name }}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->createdByInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->created_at }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->updated_at }}</td>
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
                <h5 class="modal-title"><i class="mdi mdi-information-outline"></i>Employee Details</h5>
                <button type="button" id="close1" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload();"></button>
            </div>
            <div class="modal-body">
                <!-- Technology Name -->
                <div class="modal-row">
                <input type="hidden" id="hidden-user-id" value="">
                <input type="hidden" id="hidden-user-name" value="">
                <input type="hidden" id="hidden-user-role" value="">
                <input type="hidden" id="hidden-user-menu" value="">
                <input type="hidden" id="hidden-user-sub_menu" value="">
                <input type="hidden" id="hidden-user-option" value="">
                <input type="hidden" id="hidden-user-email" value="">
                <input type="hidden" id="hidden-user-user_id" value="">

                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Employee Name</div>
                    <div class="modal-value" id="modal-user-name"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-name" style="cursor:pointer;"></i>
                </div>
                <!-- Tech Roles -->
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Employee ID</div>
                    <div class="modal-value" id="modal-user-user_id" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-user_id" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Email</div>
                    <div class="modal-value" id="modal-user-email" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-email" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Role</div>
                    <div class="modal-value" id="modal-user-role" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-role" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Menu</div>
                    <div class="modal-value" id="modal-user-menu" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-menu" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Sub Menu</div>
                    <div class="modal-value" id="modal-user-sub_menu" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-sub_menu" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Options</div>
                    <div class="modal-value" id="modal-user-option" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-option" style="cursor:pointer;"></i>
                </div>


                <div class="modal-row">
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Created By</div>
                    <div class="modal-value" id="modal-createdby"></div>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Updated By</div>
                    <div class="modal-value" id="modal-updatedby"></div>
                </div>
                <!-- Created At -->
                <div class="modal-row">
                    <i class="mdi mdi-calendar-check modal-icon"></i>
                    <div class="modal-label">Created At</div>
                    <div class="modal-value" id="modal-created-at"></div>
                </div>
                <!-- Updated At -->
                <div class="modal-row">
                    <i class="mdi mdi-calendar-refresh modal-icon"></i>
                    <div class="modal-label">Updated At</div>
                    <div class="modal-value" id="modal-updated-at"></div>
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
                                <input type="text" id="edit-name" name="name" class="form-control" />
                                <input type="text" id="edit-emp_id" name="emp_id" class="form-control" />
                                <input type="text" id="edit-email" name="email" class="form-control" />
                                <select id="edit-role" name="edit-role" class="form-select text-capitalize w-100">
                                    <option value="" disabled selected>Select Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->role }}</option>
                                    @endforeach
                                </select>

                                <div class="custom-multi-select">
                              <select id="ms1-option" name="option[]" multiple style="display: none;">
                                @foreach($options as $option)
                                  <option value="{{ $option->id }}">
                                  {{ $option->name }}
                                </option>
                                @endforeach
                              </select>
                              <div class="form-multi-select" aria-expanded="false">
                                <div class="form-multi-select-input-group">
                                  <div class="form-multi-select-selection form-multi-select-selection-tags">
                                    <span class="form-multi-select-placeholder">Select options...</span> <!-- Placeholder here -->
                                  </div>
                                  <div class="form-multi-select-buttons">
                                    <button type="button" class="form-multi-select-cleaner" style="display: none;">x</button>
                                    <button type="button" class="form-multi-select-indicator"></button>
                                  </div>
                                </div>
                                <div class="form-multi-select-dropdown">
                                  <input class="form-multi-select-search" placeholder="Search roles..." style="border: none; outline: none; width: 100%;">
                                  <button type="button" class="form-multi-select-select-all">Select all options</button>
                                  <div class="form-multi-select-options">
                                  </div>
                                </div>
                              </div>
                            </div>
                                <div class="custom-multi-select">
                                  <select id="ms1-menus" name="menus[]" multiple style="display: none;">
                                    @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}">
                                              {{ $menu->name }}
                                          </option>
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
                                
                                <div class="custom-multi-select">
                                <select id="ms1-sub_menus" name="sub_menus[]" multiple style="display: none;">
                                  @foreach($subMenus as $subMenu)
                                    <option value="{{ $subMenu->id }}">
                                    {{ $subMenu->name }}
                                  </option>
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
        Showing <strong>{{ $userList->firstItem() }}</strong> to <strong>{{ $userList->lastItem() }}</strong> of <strong>{{ $userList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $userList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $userList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links -->
            @foreach ($userList->getUrlRange(1, $userList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $userList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <!-- Next Page Link -->
            <li class="page-item {{ $userList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $userList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">User Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Form fields here -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="name" name="name" placeholder="Employee Name" aria-label="Employee Name" required />
          </div>

          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="emp_id" name="emp_id" placeholder="Employee ID" aria-label="Employee ID" required />
          </div>
          <!-- Other fields -->
          <div class="mb-4">
            <label for="role" class="form-label">Select Roles</label>
            <select id="role" name="role" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->role }}</option>
                @endforeach
            </select>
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
        $('#edit-name').hide();
        $('#edit-role').hide();
        $('#edit-email').hide();
        $('#edit-emp_id').hide();
        $('#ms1-menus').closest('.custom-multi-select').hide();
        $('#ms1-sub_menus').closest('.custom-multi-select').hide();
        $('#ms1-option').closest('.custom-multi-select').hide();

        document.getElementById('id').value = $('#hidden-user-id').val();
        document.getElementById('edit-name').value = $('#hidden-user-name').val();
        document.getElementById('edit-email').value = $('#hidden-user-email').val();
        document.getElementById('edit-emp_id').value = $('#hidden-user-user_id').val();

        let menu = JSON.parse($('#hidden-user-menu').val()); // Decoded array of selected menu IDs
    let option = JSON.parse($('#hidden-user-option').val()); // Decoded array of selected option IDs
    let subMenu = JSON.parse($('#hidden-user-sub_menu').val()); // Decoded array of selected subMenu IDs

    // Preselect the options in the multi-select dropdowns based on the decoded values
    $('#ms1-menus').val(menu).trigger('change'); // Preselect menus
    $('ms1-option').val(option).trigger('change'); // Preselect options
    $('#ms1-sub_menus').val(subMenu).trigger('change'); // Preselect submenus

    // Update custom multi-select UI for menus, options, and submenus
    updateMultiSelect(menu, '#ms1-menus', '.form-multi-select-selection-tags-menus', '.form-multi-select-placeholder-menus');
    updateMultiSelect(option, 'ms1-option', '.form-multi-select-selection-tags-options', '.form-multi-select-placeholder-options');
    updateMultiSelect(subMenu, '#ms1-sub_menus', '.form-multi-select-selection-tags-submenus', '.form-multi-select-placeholder-submenus');
        
        if (field === 'modal-user-name') {
            $('#edit-name').show();
        } 
        else if (field === 'modal-user-role') {
            $('#edit-role').show();
        }
        else if (field === 'modal-user-email') {
            $('#edit-email').show();
        }
        else if (field === 'modal-user-user_id') {
            $('#edit-emp_id').show();
        }
        else if (field === 'modal-user-menu') {
          $('#ms1-menus').closest('.custom-multi-select').show();
        } 
        else if (field === 'modal-user-sub_menu') {
          $('#ms1-sub_menus').closest('.custom-multi-select').show();
        } 
        else if (field === 'modal-user-option') {
          $('#ms1-option').closest('.custom-multi-select').show();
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
function updateMultiSelect(selectedItems, selectElementId, tagsContainerClass, placeholderClass) {
        // Clear existing tags
        $(tagsContainerClass).empty();

        if (selectedItems.length > 0) {
            selectedItems.forEach(function (itemId) {
                let itemName = $(selectElementId + ' option[value="' + itemId + '"]').text(); // Get item name from option
                let tagHtml = `<span class="form-multi-select-tag">${itemName}</span>`;
                $(tagsContainerClass).append(tagHtml);
            });

            $(placeholderClass).hide(); // Hide the placeholder
        } else {
            $(placeholderClass).show(); // Show the placeholder if no item is selected
        }
    }

    // Handle custom search functionality for each multi-select dropdown
    $('.form-multi-select-search').on('input', function () {
        let searchTerm = $(this).val().toLowerCase();
        $(this).closest('.form-multi-select-dropdown').find('option').each(function () {
            let optionText = $(this).text().toLowerCase();
            if (optionText.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Handle 'Select All' functionality for each multi-select
    $('.form-multi-select-select-all').on('click', function () {
        let selectElement = $(this).closest('.form-multi-select-dropdown').siblings('select');
        selectElement.find('option').prop('selected', true);
        selectElement.trigger('change'); // Trigger change event to update the multi-select

        updateMultiSelect(selectElement.val(), selectElement.attr('id'), '.' + selectElement.attr('id') + '-tags', '.' + selectElement.attr('id') + '-placeholder');
    });

    // Clear selected items button functionality for each multi-select
    $('.form-multi-select-cleaner').on('click', function () {
        let selectElement = $(this).closest('.form-multi-select-dropdown').siblings('select');
        selectElement.val([]).trigger('change'); // Clear all selections
        updateMultiSelect([], selectElement.attr('id'), '.' + selectElement.attr('id') + '-tags', '.' + selectElement.attr('id') + '-placeholder');
    });

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let name = row.getAttribute('data-name');
            let email = row.getAttribute('data-email');
            let userID = row.getAttribute('data-userID');
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let id = row.getAttribute('data-id');
            let role = row.getAttribute('data-role');

            let roleID = row.getAttribute('data-roleID');
            let menu = row.getAttribute('data-menu');
            let menuNames = row.getAttribute('data-menuNames');
            let createdBy = row.getAttribute('data-createdby');
            let updatedBy = row.getAttribute('data-updatedby');
            let subMenu = row.getAttribute('data-subMenu');
            let subMenuNames = row.getAttribute('data-subMenuNames');
            let option = row.getAttribute('data-options');
            let optionNames = row.getAttribute('data-optionNames');
            // Populate modal fields
            document.getElementById('modal-user-name').innerText = name;
            document.getElementById('modal-user-email').innerText = email;
            document.getElementById('modal-user-menu').innerText = menuNames;
            document.getElementById('modal-user-sub_menu').innerText = subMenuNames;
            document.getElementById('modal-user-option').innerText = optionNames;
            document.getElementById('modal-user-user_id').innerText = userID;
            document.getElementById('modal-user-role').innerText = role;

            document.getElementById('modal-createdby').innerText = createdBy;
            document.getElementById('modal-updatedby').innerText = updatedBy;
            document.getElementById('modal-created-at').innerText = createdAt;
            document.getElementById('modal-updated-at').innerText = updatedAt;

            document.getElementById('hidden-user-name').value = name;
            document.getElementById('hidden-user-id').value = id;
            document.getElementById('hidden-user-user_id').value = userID;
            document.getElementById('hidden-user-menu').value = menu;
            document.getElementById('hidden-user-sub_menu').value = subMenu;
            document.getElementById('hidden-user-option').value = option;
            document.getElementById('hidden-user-email').value = email;
            document.getElementById('hidden-user-role').value = roleID;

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
            url: "{{ route('user-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('user-list') }}";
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
            url: "{{ route('group-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-group-name').innerText = response.data.groupName;
                  document.getElementById('modal-group-type').innerText = response.data.groupType;
                  document.getElementById('modal-createdby').innerText = response.data.createdBy;
                  document.getElementById('modal-created-at').innerText = response.data.createdAt;
                  document.getElementById('modal-updated-at').innerText = response.data.updatedAt;

                  document.getElementById('hidden-group-name').value = response.data.groupName;
                  document.getElementById('hidden-group-id').value = response.data.id;
                  document.getElementById('hidden-group-type').value = response.data.type;

            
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

@endsection

