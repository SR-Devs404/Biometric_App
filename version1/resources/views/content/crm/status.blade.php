@extends('layouts/contentNavbarLayout')
@section('title', 'Status')
@section('content')
<style>
  .form-control-color {
    height: calc(2.25rem + 2px); /* Match the height of the default form-control */
    width: 3rem; /* Adjust the width as needed */
    padding: 0.375rem 0.75rem; /* Adjust padding to match form-control */
    border: 1px solid #ced4da; /* Border styling to match form-control */
    border-radius: 0.25rem; /* Border radius to match form-control */
    display: inline-block; /* Ensure the display is inline */
    box-sizing: border-box; /* Ensure padding doesn't increase the size */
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
        Create New Status
      </button>
    
    </div>
  </div>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: auto; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Color</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Description</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($statues as $index => $status)
            <tr class="clickable-row" data-id="{{ $status->id }}" data-name="{{ $status->name }}" data-color="{{ $status->color }}" data-created="{{ $status->created_at }}" data-updated="{{ $status->updated_at }}" data-description="{{ $status->description }}" data-type="{{ $status->type }}">
                <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                        <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $status->id }}" data-type="status"></i>
                    </div>
                </td> 
                <td style="text-align: center;">{{ ($statues->currentPage() - 1) * $statues->perPage() + $index + 1 }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $status->name }}</td>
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

<!-- Modern and Colorful Modal -->
<div class="modal fade modern-modal" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="mdi mdi-information-outline"></i> Status Details</h5>
                <button type="button" id="close1" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload();"></button>
            </div>
            <div class="modal-body">
                <!-- Technology Name -->
                <div class="modal-row">
                <input type="hidden" id="hidden-status-id" value="">
                <input type="hidden" id="hidden-status-name" value="">
                <input type="hidden" id="hidden-status-color" value="">
                <input type="hidden" id="hidden-status-type" value="">
                <input type="hidden" id="hidden-status-description" value="">

                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Status Name</div>
                    <div class="modal-value" id="modal-status-name"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-status-name" style="cursor:pointer;"></i>
                </div>
                <!-- Tech Roles -->
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Color</div>
                    <div class="modal-value" id="modal-status-color" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-status-color" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Type</div>
                    <div class="modal-value" id="modal-status-type" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-status-type" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Description</div>
                    <div class="modal-value" id="modal-description"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-description" style="cursor:pointer;"></i>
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
                                <input type="text" id="editModalInput" name="name" class="form-control" />
                                <input type="color" id="status_color" name="status_color" class="form-control" />
                                <input type="text" id="description" name="description" class="form-control" />
                                <select id="edit-type" name="type" class="form-select text-capitalize w-100">
                                <option value="" disabled selected>Select Type</option>
                                <option value="1">Common Status</option>
                                <option value="2">Estimate Status</option>
                                <option value="3">Invoice Status</option>
                                </select>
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
              <select id="role" name="role" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Type</option>
                  <option value="1">Common Status</option>
                  <option value="2">Estimate Status</option>
                  <option value="3">Invoice Status</option>
              </select>
            </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-cloud-outline"></i></span>
            <input type="text" class="form-control" id="description" name="description" placeholder="Description" aria-label="Description" required />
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
    $('#status_color').hide();
    $('#description').hide();
    $('#description').hide();

    // Event listener for edit icons
    $('.edit-icon').on('click', function (e) {
        e.preventDefault();

        let $editIcon = $(this);
        let field = $editIcon.siblings('.modal-value').attr('id');
        let label = $editIcon.siblings('.modal-label').text();
        let currentValue = $editIcon.siblings('.modal-value').text();

        // Hide all input fields first
        $('#editModalInput').hide();
        $('#status_color').hide();
        $('#description').hide();
        $('#edit-type').hide();

        document.getElementById('id').value = $('#hidden-status-id').val();
        document.getElementById('editModalInput').value = $('#hidden-status-name').val();
        document.getElementById('status_color').value = $('#hidden-status-color').val();
        document.getElementById('description').value = $('#hidden-status-description').val();

        let type = $('#hidden-status-type').val();

        $('#edit-type').val(type);

        if (field === 'modal-status-name') {
            // Show only the input for technology name
            $('#editModalInput').show();
        } else if (field === 'modal-status-color') {
            // Show only the multi-select for menus
            $('#status_color').show();

        } else if (field === 'modal-description') {
           $('#description').show();
        }

        else if (field === 'modal-status-type'){
          $('#edit-type').show();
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
            top: "15%",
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

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let id =row.getAttribute('data-id')
            let type =row.getAttribute('data-type')
            let statusName = row.getAttribute('data-name');
            let statusColor = row.getAttribute('data-color');
            let description = row.getAttribute('data-description');
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');

              let typeName;
              if(type == 1){
                typeName = "Common Status";
              }
              else if(type == 2){
                typeName = "Estimate Status";
              }
              else if(type == 3){
                typeName = "Invoice Status";
              }
            // Populate modal fields
            document.getElementById('modal-status-name').innerText = statusName;
            document.getElementById('modal-status-type').innerText = typeName;
            document.getElementById('modal-status-color').style.backgroundColor = statusColor;
            document.getElementById('modal-status-color').style.color = '#fff';
            document.getElementById('modal-status-color').innerText = statusColor; // This will display the color value text
            document.getElementById('modal-description').innerText = description;
            document.getElementById('modal-created-at').innerText = createdAt;
            document.getElementById('modal-updated-at').innerText = updatedAt;

            document.getElementById('hidden-status-id').value = id;
            document.getElementById('hidden-status-name').value = statusName;
            document.getElementById('hidden-status-color').value = statusColor;
            document.getElementById('hidden-status-type').value = type;
            document.getElementById('hidden-status-description').value = description;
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
            url: "{{ route('status-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('staus-list') }}";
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
            url: "{{ route('status-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  let type = response.data.type;
                  let typeName;
                  if(type == 1){
                    typeName = "Common Status";
                  }
                  else if(type == 2){
                    typeName = "Estimate Status";
                  }
                  else if(type == 3){
                    typeName = "Invoice Status";
                  }

                  document.getElementById('modal-status-name').innerText = response.data.name;
            document.getElementById('modal-status-color').style.backgroundColor = response.data.status_color;
            document.getElementById('modal-status-color').style.color = '#fff';
            document.getElementById('modal-status-color').innerText =  response.data.status_color; // This will display the color value text
            document.getElementById('modal-description').innerText = response.data.description;
            document.getElementById('modal-created-at').innerText = response.data.created_at;
            document.getElementById('modal-updated-at').innerText = response.data.updated_at;

            document.getElementById('hidden-status-id').value = response.data.id;
            document.getElementById('hidden-status-name').value = response.data.name;
            document.getElementById('hidden-status-color').value = response.data.status_color;
            document.getElementById('hidden-status-type').value = typeName;
            document.getElementById('hidden-status-description').value = response.data.description;

            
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
<script>
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('staus-list') }}"
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>

@endsection

