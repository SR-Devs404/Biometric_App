@php
use Carbon\Carbon;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'User')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>/* Custom width for modal */
.modal-lg-custom {
  max-width: 1150px; /* Adjust this value as needed */
}
.status-badge {
    cursor: pointer;
}
</style>
<style>
/* Ensure SweetAlert modal appears on top */
.swal2-popup {
    z-index: 9999999 !important; /* High z-index to make it appear on top */
}
</style>

<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Total User</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-account-group-outline  mdi-36px"></div>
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
            <p class="text-heading mb-1">Active User</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$activeCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-account-tie-outline mdi-36px scaleX-n1"></div>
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
            <p class="text-heading mb-1">In Active</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$inActiveCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-account-tie-outline mdi-36px"></div>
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
        <form method="GET" action="{{ route('user-list') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">

            <div class="col-md-5 user_plan">
                <select id="user_role" name="user_role" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Role</option>
                    @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ request('user_role') == $role->id ? 'selected' : '' }}>
                                {{ $role->role }}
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
          <a href="{{ route('user-list', [
                    'user_role' => request('user_role'),
                    'status_id' => request('status_id'),
                    'filter_date_range' => request('filter_date_range'),
                    'search' => request('search')
                ]) }}" class="btn btn-secondary">
                    <i class="mdi mdi-file-excel-outline"></i> Export
            </a>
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
             Add User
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">User Id</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Email</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Role</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Menu</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Sub Menu</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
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
            data-address="{{ $user->address}}"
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
            data-roleID = "{{ $user->role_id }}"
            data-mobileNo = "{{ $user->mobile_no }}"
             data-notify = "{{ $user->notify }}"
            data-voice = "{{ $user->voice }}"
            data-privilege = "{{ $user->privilege }}"
          >
            
          <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="hover-link mdi mdi-eye view-details " style="cursor:pointer;" title="View"></i>
                  <i class="mdi mdi-key password-details" style="cursor:pointer;"></i>
                <i class="mdi mdi-shield-key privilege-details" style="cursor:pointer;"></i>

                  
                  <!-- Delete icon -->
                  <!-- <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $user->id }}" data-type="user"></i> -->
              </div>
 
                <td style="text-align: center;">
                    {{ ($userList->currentPage() - 1) * $userList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $user->statusInfo->color }};" 
                          onclick="openStatusModal('{{ $user->id }}','{{$user->status}}')">
                          {{ $user->statusInfo->name }}
                      </span>
                  </td>
                <td style="min-width: 150px; max-width: 100%;">
                    <a href="#" 
                      onclick="handleClick(event, '{{ route('account-settings', ['id' => $user->id]) }}')" 
                      title="Edit" 
                      class="hover-link">
                        {{ $user->name }}
                    </a>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->user_id }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->email }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->roleInfo->role }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->menuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->subMenuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->createdByInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($user->created_at)->format($settings->dateFormate) }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $user->updated_at ? Carbon::parse($user->updated_at)->format($settings->dateFormate) : '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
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
          <input type="hidden" class="form-label" name="user_id" id="status-id" value="0"> 
          <div class="mb-4">
              <label for="user-status" class="form-label">Status</label>
              <select id="user-status" name="status" class="form-select text-capitalize w-100">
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
    $currentPage = $userList->currentPage();
    $lastPage = $userList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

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

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $userList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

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
          <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                      <input type="text" class="form-control" id="name" name="name" placeholder="Name" aria-label="Name" required />
                    </div>
                  </div>
                  
                </div>

                <!-- Mobile Number and Email -->
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                      <input type="text" class="form-control" id="mobile_no" name="mobile" 
                        placeholder="Mobile Number" aria-label="Mobile Number" required 
                        pattern="\d{10}" maxlength="10" minlength="10" title="Enter exactly 10 digits"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
                                          </div>
                  </div>
                  
                </div>

                <div class="row mb-4">
                  
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-email"></i></span>
                      <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" aria-label="example@gmail.com" />
                    </div>
                  </div>
                </div>

                <!-- Role -->
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div>
                      <select id="role" name="role" class="form-select text-capitalize" required>
                        <option value="" disabled selected>Select Role</option>
                        @foreach($roles as $role)
                          <option value="{{ $role->id }}">{{ $role->role }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row mb-4">
                <!-- Bank Address -->
                <div class="col-md-12">
                  <label for="address" class="form-label">Address</label>
                  <textarea id="address" name="address" class="form-control" rows="3" placeholder="Enter Address"></textarea>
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


<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="userModalLabel">User Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="user-form">
          @csrf
          <!-- Form fields here -->
          <input type="hidden" class="form-control" id="id" name="id" value="0"/>

          <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                      <input type="text" class="form-control" id="edit_name" name="name" placeholder="Name" aria-label="Name" required />
                    </div>
                  </div>
                  
                </div>

                <!-- Mobile Number and Email -->
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                      <input type="text" class="form-control" id="edit_mobile_no" name="mobile" 
                        placeholder="Mobile Number" aria-label="Mobile Number" required 
                        pattern="\d{10}" maxlength="10" minlength="10" title="Enter exactly 10 digits"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
                                          </div>
                  </div>
                  
                </div>

                <div class="row mb-4">
                  
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-email"></i></span>
                      <input type="email" class="form-control" id="edit_email" name="email" placeholder="example@gmail.com" aria-label="example@gmail.com" />
                    </div>
                  </div>
                </div>

                <!-- Role -->
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div>
                      <select id="edit_role" name="role" class="form-select text-capitalize" required>
                        <option value="" disabled selected>Select Role</option>
                        @foreach($roles as $role)
                          <option value="{{ $role->id }}">{{ $role->role }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row mb-4">
                <!-- Bank Address -->
                <div class="col-md-12">
                  <label for="edit_address" class="form-label">Address</label>
                  <textarea id="edit_address" name="address" class="form-control" rows="3" placeholder="Enter Address"></textarea>
                </div>
              </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="user-form">Update</button>
      </div>
    </div>
  </div>
</div>
<!-- Password -->
 <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="passwordModalLabel">Change Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="password-form">
          @csrf
          <input type="hidden" name="id" id="password_id" value="0">

          <!-- New Password -->
          <div class="mb-4 position-relative">
            <label for="new_password" class="form-label">New Password</label>
            <div class="input-group">
              <input type="password" id="new_password" name="new_password" class="form-control" placeholder="****" required>
              <button type="button" class="btn btn-outline-secondary toggle-password" data-target="new_password">
                <i class="mdi mdi-eye-off"></i>
              </button>
            </div>
            <small id="new_password_error" class="form-text"></small>
          </div>

          <!-- Confirm Password -->
          <div class="mb-4 position-relative">
            <label for="confirm_password" class="form-label">Confirm Password</label>
            <div class="input-group">
              <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="****" required>
              <button type="button" class="btn btn-outline-secondary toggle-password" data-target="confirm_password">
                <i class="mdi mdi-eye-off"></i>
              </button>
            </div>
            <small id="confirm_password_error" class="form-text"></small>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="password-form">Update</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="privilegeModal" tabindex="-1" aria-labelledby="privilegeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="privilegeModalLabel">Privilege</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <form id="privilege-form">
          @csrf
          <input type="hidden" name="id" id="privilege_id" value="0">

          <div class="mb-3 form-check">
            <input type="hidden" name="privilege" value="0">
            <input class="form-check-input" type="checkbox" id="privilege" name="privilege" value="1">
            <label class="form-check-label" for="privilege">Privilege</label>
          </div>

          <div class="mb-3 form-check">
            <input type="hidden" name="notify" value="0">
            <input class="form-check-input" type="checkbox" id="notify" name="notify" value="1">
            <label class="form-check-label" for="notify">Notification</label>
          </div>

          <div class="mb-3 form-check">
            <input type="hidden" name="voice" value="0">
            <input class="form-check-input" type="checkbox" id="voice" name="voice" value="1">
            <label class="form-check-label" for="voice">Voice Command</label>
          </div>

        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="privilege-form">Update</button>
      </div>

    </div>
  </div>
</div>


<!-- Alert container -->
@include('content.alert.alert')

@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('user_role').value = "0";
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
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('user-list') }}"
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let name = row.getAttribute('data-name');
            let first_name = row.getAttribute('data-first_name');
            let last_name = row.getAttribute('data-last_name');
            let email = row.getAttribute('data-email');
            let address = row.getAttribute('data-address');
          
            let id = row.getAttribute('data-id');

            let roleID = row.getAttribute('data-roleID');
            
            let mobile = row.getAttribute('data-mobileNo');
            // Populate modal fields
            
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_mobile_no').value = mobile;
            document.getElementById('edit_address').value = address;
            document.getElementById('id').value = id;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_role').value = roleID;

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('userModal'), {});
            modal.show();
        });
    });


});

</script>
<script>
$(document).ready(function () {
    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();
        $('#tenantRegistrationModal').modal('hide');
        confirmAndSubmit('#tenant-form', "{{ route('user-create') }}");
    });
});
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
<script>
  function openStatusModal(roleID, status) {


    // Clear previous values
    document.getElementById('status-id').value = roleID;

    $('#user-status').val(status).trigger('change');

    // Show the modal
    var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
    modal.show();
}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.password-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');
          
            let id = row.getAttribute('data-id');
  
            document.getElementById('password_id').value = id;
          
            var modal = new bootstrap.Modal(document.getElementById('passwordModal'), {});
            modal.show();
        });
    });
});

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.privilege-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get values from row attributes
            let id = row.getAttribute('data-id');
            let privilege = row.getAttribute('data-privilege');
            let voice = row.getAttribute('data-voice');
            let notify = row.getAttribute('data-notify');

            // Set hidden input (user id)
            document.getElementById('privilege_id').value = id;

            // Set checkbox states (checked if 1, unchecked if 0)
            document.getElementById('privilege').checked = privilege == '1';
            document.getElementById('voice').checked = voice == '1';
            document.getElementById('notify').checked = notify == '1';

            // Show modal
            var modal = new bootstrap.Modal(document.getElementById('privilegeModal'));
            modal.show();
        });
    });
});
</script>
<script>
$(document).ready(function () {
    $('#password-form').on('submit', function (e) {
        e.preventDefault();
        $('#passwordModal').modal('hide');
        confirmAndSubmit('#password-form', "{{ route('user-change-password') }}");
    });
});
</script>  
<script>
$(document).ready(function () {
    $('#privilege-form').on('submit', function (e) {
        e.preventDefault();
        $('#privilegeModal').modal('hide');
        confirmAndSubmit('#privilege-form', "{{ route('user-privilege-update') }}");
    });
});
</script>
<script>
$(document).ready(function () {
    $('#status-form').on('submit', function (e) {
        e.preventDefault();
        $('#statusModal').modal('hide');
        confirmAndSubmit('#status-form', "{{ route('user-status-update') }}");
    });
});
</script>
<script>
$(document).ready(function () {
    $('#user-form').on('submit', function (e) {
        e.preventDefault();
        $('#userModal').modal('hide');
        confirmAndSubmit('#user-form', "{{ route('user-update') }}");
    });
});
</script>
<script>
const newPassword = document.getElementById("new_password");
const confirmPassword = document.getElementById("confirm_password");
const newPasswordError = document.getElementById("new_password_error");
const confirmPasswordError = document.getElementById("confirm_password_error");
const form = document.getElementById("password-form");

const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_\-+=<>?{}~]).{8,}$/;

function setValid(input, messageElement, message) {
  input.classList.remove("is-invalid");
  input.classList.add("is-valid");
  messageElement.textContent = message;
  messageElement.style.color = "green";
}

function setInvalid(input, messageElement, message) {
  input.classList.remove("is-valid");
  input.classList.add("is-invalid");
  messageElement.textContent = message;
  messageElement.style.color = "red";
}

function validateNewPassword() {
  const value = newPassword.value.trim();
  if (!passwordRegex.test(value)) {
    setInvalid(newPassword, newPasswordError,
      "Must contain uppercase, lowercase, number, special char, and min 8 characters.");
    return false;
  } else {
    setValid(newPassword, newPasswordError, "Password format looks good ✅");
    return true;
  }
}

function validateConfirmPassword() {
  const newPass = newPassword.value.trim();
  const confirmPass = confirmPassword.value.trim();

  if (newPass !== confirmPass || confirmPass === "") {
    setInvalid(confirmPassword, confirmPasswordError, "Passwords do not match ❌");
    return false;
  } else {
    setValid(confirmPassword, confirmPasswordError, "Passwords match ✅");
    return true;
  }
}

newPassword.addEventListener("input", validateNewPassword);
confirmPassword.addEventListener("input", validateConfirmPassword);

form.addEventListener("submit", function (e) {
  const valid = validateNewPassword() && validateConfirmPassword();
  if (!valid) e.preventDefault();
});

// 👁️ Toggle show/hide password
document.querySelectorAll(".toggle-password").forEach(btn => {
  btn.addEventListener("click", () => {
    const targetId = btn.getAttribute("data-target");
    const input = document.getElementById(targetId);
    const icon = btn.querySelector("i");

    if (input.type === "password") {
      input.type = "text";
      icon.classList.replace("mdi-eye-off", "mdi-eye");
    } else {
      input.type = "password";
      icon.classList.replace("mdi-eye", "mdi-eye-off");
    }
  });
});
</script>


@endsection

