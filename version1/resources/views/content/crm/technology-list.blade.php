@extends('layouts/contentNavbarLayout')
@section('title', 'Technology')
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
        Create New Technology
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Technology</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Tech Roles</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Tech Main Menu</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Tech Sub Menu</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Tech Tenants</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($technologyList as $index => $tech)
            <!-- Main row -->
            <tr class="clickable-row" data-id="{{ $tech->id }}" data-name="{{ $tech->name }}" data-role="{{ $tech->roleNames }}" data-menu="{{ $tech->menuNames }}" data-submenu="{{ $tech->subMenuNames }}" data-tenants="{{ $tech->tenantNames }}" data-created="{{ $tech->created_at }}" data-updated="{{ $tech->updated_at }}">
                <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                    </div>
                </td> 
                <td style="text-align: center;">{{ ($technologyList->currentPage() - 1) * $technologyList->perPage() + $index + 1 }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $tech->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $tech->roleNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $tech->menuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $tech->subMenuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $tech->tenantNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $tech->created_at }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $tech->updated_at }}</td>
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
                <h5 class="modal-title"><i class="mdi mdi-information-outline"></i> Technology Details</h5>
                <button type="button" id="close1" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload();"></button>
            </div>
            <div class="modal-body">
                <!-- Technology Name -->
                <div class="modal-row">
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Technology</div>
                    <div class="modal-value" id="modal-tech-name"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-tech-name" style="cursor:pointer;"></i>
                </div>
                <!-- Tech Roles -->
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Tech Roles</div>
                    <div class="modal-value" id="modal-tech-roles"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-tech-roles" style="cursor:pointer;"></i>
                </div>
                <!-- Tech Main Menu -->
                <div class="modal-row">
                    <i class="mdi mdi-menu modal-icon"></i>
                    <div class="modal-label">Tech Main Menu</div>
                    <div class="modal-value" id="modal-tech-menu"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-tech-menu" style="cursor:pointer;"></i>
                </div>
                <!-- Tech Sub Menu -->
                <div class="modal-row">
                    <i class="mdi mdi-subdirectory-arrow-right modal-icon"></i>
                    <div class="modal-label">Tech Sub Menu</div>
                    <div class="modal-value" id="modal-tech-submenu"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-tech-submenu" style="cursor:pointer;"></i>
                </div>
                <!-- Tech Tenants -->
                <div class="modal-row">
                    <i class="mdi mdi-office-building modal-icon"></i>
                    <div class="modal-label">Tech Tenants</div>
                    <div class="modal-value" id="modal-tech-tenants"></div>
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
                                <input type="hidden" id="id" name="id" class="form-control"  value="{{$tech->id}}" />
                                <input type="text" id="editModalInput" name="name" class="form-control" />
                                @php
                               $selectedMenus = $tech->menu?? [];
                               $selectedSubMenus = $tech->sub_menu?? [];
                               $roleNamesArray = !empty($tech->roleNames) ? explode(',', $tech->roleNames) : [];
                               @endphp
                          <div class="custom-multi-select">
                              <select id="ms1-roles" name="roles[]" multiple style="display: none;">
                                @foreach($roles as $role)
                                  <option value="{{ $role->role }}" @if(in_array($role->role, $roleNamesArray)) selected @endif>
                                  {{ $role->role }}
                                </option>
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
                                <div class="custom-multi-select">
                                  <select id="ms1-menus" name="menus[]" multiple style="display: none;">
                                    @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}" 
                                              @if(in_array($menu->id, $selectedMenus)) selected @endif>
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
                                    <option value="{{ $subMenu->id }}"
                                    @if(in_array($menu->id, $selectedSubMenus)) selected @endif>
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
        Showing <strong>{{ $technologyList->firstItem() }}</strong> to <strong>{{ $technologyList->lastItem() }}</strong> of <strong>{{ $technologyList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $technologyList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $technologyList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links -->
            @foreach ($technologyList->getUrlRange(1, $technologyList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $technologyList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <!-- Next Page Link -->
            <li class="page-item {{ $technologyList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $technologyList->nextPageUrl() }}" aria-label="Next">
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

    // Initially hide all input fields in the edit modal
    $('#editModalInput').hide();
    $('#ms1-menus').closest('.custom-multi-select').hide();
    $('#ms1-sub_menus').closest('.custom-multi-select').hide();

    // Event listener for edit icons
    $('.edit-icon').on('click', function (e) {
        e.preventDefault();

        let $editIcon = $(this);
        let field = $editIcon.siblings('.modal-value').attr('id');
        let label = $editIcon.siblings('.modal-label').text();
        let currentValue = $editIcon.siblings('.modal-value').text();

        // Hide all input fields first
        $('#editModalInput').hide();
        $('#ms1-menus').closest('.custom-multi-select').hide();
        $('#ms1-sub_menus').closest('.custom-multi-select').hide();
        $('#ms1-roles').closest('.custom-multi-select').hide();

        if (field === 'modal-tech-name') {
            // Show only the input for technology name
            $('#editModalInput').val(currentValue).show();
        } else if (field === 'modal-tech-menu') {
            // Show only the multi-select for menus
            $('#ms1-menus').closest('.custom-multi-select').show();
        } else if (field === 'modal-tech-submenu') {
            // Show only the multi-select for sub-menus
            $('#ms1-sub_menus').closest('.custom-multi-select').show();
        } else if (field === 'modal-tech-roles') {
          $('#ms1-roles').closest('.custom-multi-select').show();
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
            top: top,
            left: left,
            position: 'absolute',
            transform: 'none',
            overflow: 'hidden',
        });

        // Save button click handler
        $('#editModalSave').off('click').on('click', function () {
            let updatedValue = $('#editModalInput').val();
            $editIcon.siblings('.modal-value').text(updatedValue);
            $editModal.modal('hide');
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
            let techName = row.getAttribute('data-name');
            let techRoles = row.getAttribute('data-role');
            let techMenu = row.getAttribute('data-menu');
            let techSubMenu = row.getAttribute('data-submenu');
            let techTenants = row.getAttribute('data-tenants');
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');

            // Populate modal fields
            document.getElementById('modal-tech-name').innerText = techName;
            document.getElementById('modal-tech-roles').innerText = techRoles;
            document.getElementById('modal-tech-menu').innerText = techMenu;
            document.getElementById('modal-tech-submenu').innerText = techSubMenu;
            document.getElementById('modal-tech-tenants').innerText = techTenants;
            document.getElementById('modal-created-at').innerText = createdAt;
            document.getElementById('modal-updated-at').innerText = updatedAt;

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
            url: "{{ route('tech-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('tech-list') }}";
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
$(document).ready(function () {
    $('#tenant-form-name').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('tech-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

            document.getElementById('modal-tech-name').innerText = response.data.name;
            document.getElementById('modal-tech-roles').innerText = response.data.roles;
            document.getElementById('modal-tech-menu').innerText = response.data.menu;
            document.getElementById('modal-tech-submenu').innerText = response.data.sub_menu;
            document.getElementById('modal-tech-tenants').innerText = response.data.tenants;
            document.getElementById('modal-created-at').innerText = createdAt;
            document.getElementById('modal-updated-at').innerText = updatedAt;
            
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

