@extends('layouts/contentNavbarLayout')

@section('content')
 <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="javascript:void(0);">GST</a>
        </li>
        <li class="breadcrumb-item">
          <a href="javascript:void(0);">List</a>
        </li>
        
      </ol>
    </nav>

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
        Create New Gst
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">SGST</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">CGST</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">IGST</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($gstList as $index => $gstlt)
            <!-- Main row -->
          
            <tr class="clickable-row" data-id="{{ $gstlt->id }}" data-name="{{$gstlt->name}}" data-sgst="{{$gstlt->sgst}}" data-cgst="{{$gstlt->cgst}}" data-igst="{{$gstlt->igst}}" data-description="{{$gstlt->description}}" data-created="{{ $gstlt->created_at }}" data-updated="{{ $gstlt->updated_at }}" data-updatedby="{{ $gstlt->userInfo->name }}">
            <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                    </div>
                </td> 
                <td style="text-align: center;">
                    {{ ($gstList->currentPage() - 1) * $gstList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $gstlt->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $gstlt->sgst }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $gstlt->cgst }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $gstlt->igst }}</td>
                <td style=" min-width: 150px; max-width: 100%;">
                    <span class="badge" style="background-color: {{ $gstlt->statusInfo->color }};">{{ $gstlt->statusInfo->name }}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $gstlt->userInfo->name }}</td>
                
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
                <h5 class="modal-title"><i class="mdi mdi-information-outline"></i> GST Details</h5>
                <button type="button" id="close1" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload();"></button>
            </div>
            <div class="modal-body">
                <!-- Technology Name -->
                <div class="modal-row">
                <input type="hidden" id="hidden-gst-id" value="">
                <input type="hidden" id="hidden-gst_name" value="">
                <input type="hidden" id="hidden-sgst" value="">
                <input type="hidden" id="hidden-cgst" value="">
                <input type="hidden" id="hidden-igst" value="">
                <input type="hidden" id="hidden-description" value="">
                
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Gst Name</div>
                    <div class="modal-value" id="modal-gst_name"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-gst_name" style="cursor:pointer;"></i>
                </div>
                <!-- Tech Roles -->
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">SGST</div>
                    <div class="modal-value" id="modal-sgst" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-sgst" style="cursor:pointer;"></i>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">CGST</div>
                    <div class="modal-value" id="modal-cgst" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-cgst" style="cursor:pointer;"></i>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">IGST</div>
                    <div class="modal-value" id="modal-igst" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-igst" style="cursor:pointer;"></i>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Description</div>
                    <div class="modal-value" id="modal-description" style="padding: 5px; border-radius: 4px;"></div>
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
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Updated By</div>
                    <div class="modal-value" id="modal-updatedby"></div>
                   
                </div>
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
                                <input type="text" id="gst_name" name="gst_name" class="form-control" value="" />
                                <input type="text" id="sgst" name="sgst" class="form-control" value="" />
                                <input type="text" id="cgst" name="cgst" class="form-control" value=""  />
                                <input type="text" id="igst" name="igst" class="form-control"  value="" />
                                <input type="text" id="description" name="description" class="form-control" value=""  />
                               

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
        Showing <strong>{{ $gstList->firstItem() }}</strong> to <strong>{{ $gstList->lastItem() }}</strong> of <strong>{{ $gstList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $gstList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $gstList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links -->
            @foreach ($gstList->getUrlRange(1, $gstList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $gstList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <!-- Next Page Link -->
            <li class="page-item {{ $gstList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $gstList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Gst Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Form fields here -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="gst_name" name="gst_name" placeholder="Gst Name" aria-label="Gst Name" required />
          </div>
          <!-- Other fields -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="sgst" name="sgst" placeholder="SGST" />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="cgst" name="cgst" placeholder="CGST" />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="igst" name="igst" placeholder="IGST" />
          </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="description" name="description" placeholder="Description" />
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
        $('#gst_name').hide();
        $('#sgst').hide();
        $('#cgst').hide();
        $('#igst').hide();
        $('#description').hide();
        

        document.getElementById('id').value = $('#hidden-gst-id').val();
        document.getElementById('gst_name').value = $('#hidden-gst_name').val();
        document.getElementById('sgst').value = $('#hidden-sgst').val();
        document.getElementById('cgst').value = $('#hidden-cgst').val();
        document.getElementById('igst').value = $('#hidden-igst').val();
        document.getElementById('description').value = $('#hidden-description').val();

       
        if (field === 'modal-gst_name') {
            // Show only the input for technology name
            $('#gst_name').show();
        } else if (field === 'modal-sgst') {
            // Show only the multi-select for menus
            $('#sgst').show();
        } 
        else if (field === 'modal-cgst') {
            // Show only the multi-select for menus
            $('#cgst').show();
        } 

        else if (field === 'modal-igst') {
            // Show only the multi-select for menus
            $('#igst').show();
        } 
        else if (field === 'modal-description') {
            // Show only the multi-select for menus
            $('#description').show();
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

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let gstName = row.getAttribute('data-name');
            let sgst = row.getAttribute('data-sgst');
            let cgst = row.getAttribute('data-cgst');
            let igst = row.getAttribute('data-igst');
            let description = row.getAttribute('data-description');
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let updatedBy = row.getAttribute('data-updatedby');
            let id = row.getAttribute('data-id');
           



            // Populate modal fields  Test
            document.getElementById('modal-gst_name').innerText = gstName;
            document.getElementById('modal-sgst').innerText = sgst;
            document.getElementById('modal-cgst').innerText = cgst;
            document.getElementById('modal-igst').innerText = igst;
            document.getElementById('modal-description').innerText = description;

            document.getElementById('hidden-gst_name').value = gstName;
            document.getElementById('hidden-gst-id').value = id;
            document.getElementById('hidden-sgst').innerText = sgst;
            document.getElementById('hidden-cgst').innerText = cgst;
            document.getElementById('hidden-igst').innerText = igst;
            document.getElementById('hidden-description').innerText = description;
            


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
            url: "{{ route('gst-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('gst-list') }}";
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
            url: "{{ route('gst-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-gst_name').innerText = response.data.gstName;
                  document.getElementById('modal-sgst').innerText = response.data.sgst;
                  document.getElementById('modal-cgst').innerText = response.data.cgst;
                  document.getElementById('modal-igst').innerText = response.data.igst;
                  document.getElementById('modal-description').innerText = response.data.description;
                  document.getElementById('modal-createdby').innerText = response.data.created_by;
                  document.getElementById('modal-created').innerText = response.data.created_at;
                  document.getElementById('modal-updatedby').innerText = response.data.updated_by;
                  document.getElementById('modal-updated').innerText = response.data.created_at;
                  document.getElementById('hidden-gst_name').value = response.data.gstName;
                  document.getElementById('hidden-gst-id').value = response.data.id;
                  document.getElementById('hidden-cgst').value = response.data.cgst;
                  document.getElementById('hidden-sgst').value = response.data.sgst;
                  document.getElementById('hidden-igst').value = response.data.igst;
                  document.getElementById('hidden-description').value = response.data.description;
                  ocument.getElementById('hidden-createdby').innerText = response.data.created_by;
                  document.getElementById('hidden-created').innerText = response.data.created_at;
                  document.getElementById('hidden-updatedby').innerText = response.data.updated_by;
                  document.getElementById('hidden-updated').innerText = response.data.created_at;
            
          setTimeout(() => {
            var modal = new bootstrap.Modal(document.getElementById('detailModal'), {});
            modal.show();
          }, 3000);
        } else {
          $('#editModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#editModal').modal('hide');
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

@endsection

