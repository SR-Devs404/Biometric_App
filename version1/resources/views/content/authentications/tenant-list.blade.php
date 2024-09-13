@extends('layouts/contentNavbarLayout')

@section('content')
<style>
  /* Centering the alert at the top */
  .alert-fixed {
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 1050;
      text-align: center;
      font-weight: bold;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 0.75rem 1.25rem;
      border-radius: 1.25rem;
      max-width: 50%;
      width: auto;
      min-width: 300px;
      transition: opacity 0.3s ease-in-out; /* Fade in/out transition */
  }

  /* Icons for alerts */
  .alert .icon-left {
      background-color: #f8f9fa;
      border-radius: 50%;
      width: 25px;
      height: 25px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 10px;
  }

  .alert-success .icon-left {
      color: #28a745; /* Green for success */
  }

  .alert-danger .icon-left {
      color: #dc3545; /* Red for error */
  }

  /* Progress bar for alerts */
  .alert .progress-container {
      position: relative;
      width: 100%;
      height: 3px;
      margin-top: 10px;
      background: #f1f1f1;
      border-radius: 3px;
      overflow: hidden;
  }

  .alert .progress-bar {
      height: 100%;
      background: currentColor; /* Match the color of the alert text */
      width: 100%; /* Starts with full width */
      transition: width 3s linear; /* Smooth transition for progress bar */
  }
</style>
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

  /* Ensure table headers are bold, centered, and text is justified */
  table th {
      font-weight: bold;
      text-align: center;
      color: #000; /* Ensure header text is black */
  }

  table td {
      color: #000; /* Black color for table data */
      text-align: center; /* Justify row data */
      white-space: nowrap; /* Prevent text from wrapping */
      text-overflow: ellipsis; /* Add ellipsis (...) for overflowing content */
      overflow: hidden; /* Hide overflow */
      padding: 10px;
      vertical-align: middle; /* Ensure proper vertical alignment */
  }

  /* Adjust width for the first column (S.NO) */
  table th:first-child, table td:first-child {
      width: 10px; /* Reduced width for S.NO */
      text-align: center; /* Center the S.NO column content */
  }

  /* Scrollbar customization for the table */
  .table-responsive {
      overflow-x: auto; /* Horizontal scroll bar for wide content */
      max-width: 100%;
      overflow-y: hidden; /* No vertical scroll */
  }

  .table-responsive::-webkit-scrollbar {
      height: 2px; /* Set height of the scrollbar (smaller size) */
  }

  .table-responsive::-webkit-scrollbar-thumb {
      background-color: #aa33ff; /* Set the thumb (draggable part) to violet */
      border-radius: 10px; /* Rounded corners for the scrollbar thumb */
  }

  .table-responsive::-webkit-scrollbar-track {
      background-color: #f1f1f1; /* Set scrollbar track background */
  }

  /* Min-width for table columns to prevent wrapping and maintain readability */
  table th, table td {
      min-width: 150px; /* Adjust minimum width for better visibility */
      max-width: 100%; /* Ensure the column takes up the full available width */
  }

  /* Style for the main rows and the expandable detail rows */
  .table-hover tbody tr {
      transition: background-color 0.3s; /* Smooth background color transition on hover */
  }

  .table-hover tbody tr:hover {
      background-color: #f1f1f1; /* Light grey background on hover */
  }

  .detail-row {
      background-color: #f8f9fa; /* Light background for detail rows */
      border: none; /* Remove borders for consistency */
  }

  .detail-row-content {
      padding: 10px; /* Same padding as main rows for consistency */
  }

  .detail-row table {
      width: 100%; /* Ensure the detail table takes up full width */
      border-collapse: collapse; /* Collapse borders for a seamless look */
  }

  .detail-row th,
  .detail-row td {
      font-weight: normal; /* Normal font weight for consistency */
      color: #000; /* Black color for table data */
      text-align: center; /* Center-align headers and data */
      padding: 10px; /* Padding for consistency */
      border: none; /* Remove borders */
  }

  /* Collapse behavior */
  .collapse {
      display: none;
  }

  .collapse.show {
      display: table-row;
  }
</style>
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
        Register New Tenant
      </button>
    
    </div>
  </div>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 400px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 10px; text-align: center;">S.NO</th>
                <th style="text-align: center;">Tenant</th>
                <th style="text-align: center;">Url</th>
                <th style="text-align: center;">Email</th>
                <th style="text-align: center;">Company</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: center;">Created At</th>
                <th style="text-align: center;">Updated At</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tenants as $index => $tenant)
            <!-- Main row -->
            <tr class="clickable-row" data-id="{{ $tenant->id }}">
                <td style="text-align: center;">{{ ($tenants->currentPage() - 1) * $tenants->perPage() + $index + 1 }}</td>
                <td>{{ $tenant->name }}</td>
                <td>{{ $tenant->url }}</td>
                <td>{{ $tenant->email }}</td>
                <td>{{ $tenant->company }}</td>
                <td>
                    <span class="badge" style="background-color: {{ $tenant->statusInfo->color }}">{{ $tenant->statusInfo->name }}</span>
                </td>
                <td>{{ $tenant->created_at }}</td>
                <td>{{ $tenant->updated_at }}</td>
                <td>
                    <div class="d-flex">
                        <button class="btn btn-sm btn-light"><i class="mdi mdi-eye"></i></button>
                        <button class="btn btn-sm btn-light"><i class="mdi mdi-pencil"></i></button>
                        <button class="btn btn-sm btn-light"><i class="mdi mdi-delete"></i></button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="card-footer d-flex justify-content-between align-items-center">
    <div>
        Showing {{ $tenants->firstItem() }} to {{ $tenants->lastItem() }} of {{ $tenants->total() }} entries
    </div>
    <nav>
        {{ $tenants->links() }} <!-- Laravel's pagination links -->
    </nav>
</div>


</div>
<!-- Tenant Registration Modal -->
<div class="modal fade" id="tenantRegistrationModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Tenant Registration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Form fields here -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
            <input type="text" class="form-control" id="tenant_name" name="tenant_name" placeholder="Full Name" aria-label="Full Name" required />
          </div>
          <!-- Other fields -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-office-building-outline"></i></span>
            <input type="text" id="company" name="company" class="form-control" placeholder="Company" aria-label="Company" required />
          </div>
          <div class="mb-4">
            <div class="input-group input-group-merge">
              <span class="input-group-text"><i class="mdi mdi-email-outline"></i></span>
              <input type="email" id="email" name="email" class="form-control" placeholder="Email" aria-label="Email" required />
              <span id="basic-icon-default-email2" class="input-group-text">@example.com</span>
            </div>
            <div class="form-text"> You can use letters, numbers & periods </div>
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-phone"></i></span>
            <input type="text" id="phone" name="phone" class="form-control phone-mask" placeholder="Phone No" aria-label="Phone No" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-link"></i></span>
            <input type="text" id="tenant_url" name="tenant_url" class="form-control" placeholder="Tenant Url" aria-label="Tenant Url" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-database"></i></span>
            <input type="text" id="database_name" name="database_name" class="form-control" placeholder="Database Name" aria-label="Database Name" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-server"></i></span>
            <input type="text" id="database_host" name="database_host" class="form-control" placeholder="Database Host" aria-label="Database Host" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account"></i></span>
            <input type="text" id="database_username" name="database_username" class="form-control" placeholder="Database Username" aria-label="Database Username" required />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-lock"></i></span>
            <input type="password" id="database_password" name="database_password" class="form-control" placeholder="Database Password" aria-label="Database Password" required />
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
        url: '{{ route('tenant-create') }}',
        type: 'POST',
        data: formData,
        success: function (response) {
          if (response.success) {
            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
            setTimeout(() => {
              $('#tenantRegistrationModal').modal('hide');
              // Optionally, you can redirect or perform additional actions
            }, 3000);
          } else {
            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
            setTimeout(() => {
              location.reload();
            }, 3000);
          }
        },
        error: function (xhr, status, error) {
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
  
@endsection

