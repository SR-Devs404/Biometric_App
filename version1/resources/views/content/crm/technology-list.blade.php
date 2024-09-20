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

<style>
 /* Specific CSS for Modern and Colorful Modal */
.modern-modal .modal-header {
    background-color: #9e1fff; /* Green header */
    color: #fff;
    display: flex;
    align-items: center; /* Vertically center elements */
    justify-content: space-between; /* Space between title and close button */
    padding: 15px 20px; /* Adjust padding as needed */
    overflow: hidden;
}

.modern-modal .modal-title {
    display: flex;
    align-items: center; /* Vertically center icon and text */
    margin: 0; /* Remove top margin to avoid extra space */
    font-weight: bold;
    color: #f1f1f1;

}

.modern-modal .modal-title i {
    margin-right: 8px; /* Space between icon and title */
}

.modern-modal .btn-close {
    display: flex;
    align-items: center; /* Vertically center the close button */
    justify-content: center;
    padding: 0;
    background-color: transparent;
    border: none;
    color: #f1f1f1;
    font-size: 2.0rem; /* Increase size for better visibility */
    cursor: pointer;
    margin-right: 8px;
}

.modern-modal .btn-close:hover {
    color: #f8d7da; /* Lighten color on hover */
}

.modern-modal .modal-body {
    padding: 20px;
    background-color: #f5f5f5;
}

.modern-modal .modal-row {
    display: flex;
    align-items: center;
    background-color: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 5px;
    padding: 10px;
    margin-bottom: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
}

.modern-modal .modal-icon {
    font-size: 24px;
    color: #9e1fff; /* Teal color for icons */
    margin-right: 15px;
}

.modern-modal .modal-label {
    font-weight: bold;
    color: #444;
    width: 25%;
}

.modern-modal .modal-value {
    width: 60%;
    background-color: #f9f9f9;
    padding: 10px 15px;
    border-radius: 5px;
    overflow-wrap: break-word; /* Break long text into multiple lines */
    line-height: 1.5;
    font-weight: bold;
}

.modern-modal .edit-icon {
    color: #007bff; /* Blue for edit icons */
    font-size: 15px;
    margin-left: 15px;
}

.modern-modal .edit-icon:hover {
    color: #0056b3;
}

.modern-modal .modal-footer {
    background-color: #f1f1f1;
    border-top: 1px solid #e0e0e0;
}

.modern-modal .btn-secondary {
    background-color: #607D8B; /* Darker grey for close button */
    border: none;
}

.modern-modal .btn-secondary:hover {
    background-color: #455A64; /* Darker shade on hover */
}

/* CSS for Secondary Modal */
/* CSS for Secondary Modal */
#editModal {
    position: fixed; /* Fixed positioning to stay within the viewport */
    z-index: 1051; /* Ensure it appears above the main modal */
    width: 500px; /* Fixed width */
    max-width: 100%; /* Ensure it doesn't overflow */
    overflow: hidden;

}

#editModal .modal-dialog {
    margin: 0;
}

#editModal .modal-content {
    border: none; /* Remove border */
}

#editModal .modal-body {
    padding: 20px; /* Adjust padding */
}

#editModal .modal-footer {
    display: flex;
    justify-content: space-between; /* Align buttons */
}

#editModal .btn-secondary,
#editModal .btn-primary {
    padding: 0.5rem 1rem;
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
                    <i class="mdi mdi-pencil edit-icon" id="edit-tech-tenants" style="cursor:pointer;"></i>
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

    // Initialize with current selections
    updateSelectedTags();
    populateOptions(searchInput.value);
  });
});

    </script>

<script>
$(document).ready(function () {
    $('#tenant-form-name').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: '{{ route('tech-update') }}',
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

