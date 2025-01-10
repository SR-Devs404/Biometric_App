@extends('layouts/contentNavbarLayout')

@section('content')
 <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="javascript:void(0);">Expense</a>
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
      <a href="{{ route('expense-add') }}" class="btn btn-primary">
      Create Bulk Entry
      </a>
      
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
        Create New Expense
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Description</th>                
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($expenseList as $index => $expenselt)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $expenselt->id }}" 
            data-name="{{$expenselt->headerInfo->name}}" 
            data-amount="{{$expenselt->amount}}" 
            data-headerid="{{$expenselt->headerInfo->id}}" 
             data-description="{{$expenselt->description}}" 
             data-created="{{ $expenselt->created_at }}" 
             data-updated="{{ $expenselt->updated_at }}" 
             data-updatedby="{{ $expenselt->updatedByInfo->name ?? "" }}">
            <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                    </div>
                </td> 
                <td style="text-align: center;">
                    {{ ($expenseList->currentPage() - 1) * $expenseList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;"> {{ \Carbon\Carbon::parse($expenselt->in_date)->format('d/m/Y') }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $expenselt->headerInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $expenselt->amount }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $expenselt->description }}</td>                           
                <td style="min-width: 150px; max-width: 100%;">{{ $expenselt->userInfo->name }}</td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-Xg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="product-form">
          @csrf
          <!-- Product Name -->
          <input type="hidden" class="form-control" id="id" name="id" value="" required />
          
          <div class="row mb-4">
          <div class="col-md-4">
            <div class="form-floating form-floating-outline ">             
              <input type="text" class="form-control" id="name_edit" name="name" placeholder="Entry Name" aria-label="Entry Name" value="" readonly />
              <label for="name_edit" class="form-label">Expense Name</label>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating form-floating-outline">
              <input class="form-control" type="date" id="order_date_edit" name="recived_date" />
              <label for="order_date_edit">Order Date</label>
            </div>
          </div>
          <div class="col-md-4">
              <div class="form-floating form-floating-outline">
                             
              <input type="text" class="form-control" id="mft_edit" name="mft" placeholder="Mode of Transport" aria-label="Mode of Transport" value="" required />
               <label for="mft_edit"><i class="mdi mdi-barcode">  </i>Mode of Transport</label> 
              </div>
            </div>
        </div>

          <!-- Mode of Transport and Recived Date -->
      

          <!-- Advance Amount and Advance Date -->
          <div class="row mb-4">
          <div class="col-md-4">
              <div class="form-floating form-floating-outline">
                <input class="form-control" type="date" id="recived_date_edit" name="recived_date" />
                <label for="recived_date_edit">Received Date</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-floating form-floating-outline">               
                <input type="text" class="form-control" id="Adv_amt_edit" name="Adv_amt" placeholder="Advance Amount" aria-label="Advance Amount" value="" min="0"  />
                <label for="Adv_amt_edit"><i class="mdi mdi-percent"></i> Advance Amount</label>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-floating form-floating-outline">              
                <input type="date" class="form-control" id="Adv_date_edit" name="Adv_date" placeholder="Advance Date" aria-label="Advance Date" value=""  />
                <label for="Adv_date_edit"><i class="mdi mdi-calendar-check"></i> Advance Date</label>
              </div>
            </div>
          </div>

          <!-- Net Amount and Final Amount -->
          <div class="row mb-4">
            <div class="col-md-4">
              <div class="form-floating form-floating-outline">
               
                <input type="number" class="form-control" id="net_amt_edit" name="net_amt" placeholder="Net Amount" aria-label="Net Amount" min="0" step="0.01" />
                <label for="net_amt_edit"><i class="mdi mdi-cash"></i> Net Amount</label>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-floating form-floating-outline">
              <input type="date" class="form-control" id="final_pay_edit" name="final_pay" placeholder="Final Date" aria-label="Final Date" value=""  />
                <label for="final_pay_edit"><i class="mdi mdi-calendar-check"></i> Final Date</label>             
               
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-floating form-floating-outline">
              <select id="statusid_edit" name="statuid" class="form-select text-capitalize" required>
              <option value="" disabled selected>Select Type</option>
              @foreach($statusList as $stList)
                <option value="{{ $stList->id }}">{{ $stList->name }}</option>
              @endforeach
               </select>
                    <label for="statusid_edit">Status</label>
              </div>
            </div>
          </div>

          <!-- Created By and Created At -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
         
                <input type="text" class="form-control" id="createdBy_edit" name="createdBy" placeholder="Created By" aria-label="Created By" readonly />
                <label for="createdBy_edit"><i class="mdi mdi-account-circle"></i> Created By</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
               
                <input type="text" class="form-control" id="createdAt_edit" name="createdAt" placeholder="Created At" aria-label="Created At" readonly />
                <label for="createdAt_edit"><i class="mdi mdi-clock"></i> Created At</label>
              </div>
            </div>
          </div>

          <!-- Updated By and Updated At -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                
                <input type="text" class="form-control" id="updatedBy_edit" name="updatedBy" placeholder="Updated By" aria-label="Updated By" readonly />
                <label for="updatedBy_edit"><i class="mdi mdi-account-edit"></i> Updated By</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
             
                <input type="text" class="form-control" id="updatedAt_edit" name="updatedAt" placeholder="Updated At" aria-label="Updated At" readonly />
                <label for="updatedAt_edit"><i class="mdi mdi-clock"></i> Updated At</label>
              </div>
            </div>
          </div>

          <!-- Notes -->
          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control h-px-100" id="note_edit" name="note" placeholder="New Comments"></textarea>
                <label for="note_edit">New Note</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
                <textarea class="form-control h-px-100" id="old_note_edit" name="old_note" placeholder="Old Comments" readonly></textarea>
                <label for="old_note_edit">Old Note</label>
              </div>
            </div>
          </div>        

        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="product-form">Update</button>
      </div>
    </div>
  </div>
</div>



<!-- Modern and Colorful Modal -->
<div class="modal fade modern-modal" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="mdi mdi-information-outline"></i> Expense Details</h5>
                <button type="button" id="close1" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload();"></button>
            </div>
            <div class="modal-body">
                <!--  Name -->
                <div class="modal-row">          
                
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Expense Name</div>
                    <div class="modal-value" id="modal-expense_name"></div>
                     </div>
                
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Amount</div>
                    <div class="modal-value" id="modal-amount" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil " id="edit-amount" style="cursor:pointer;"></i>
                </div>
             
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Description</div>
                    <div class="modal-value" id="modal-description" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil " id="edit-description" style="cursor:pointer;"></i>
                </div>


                
                <!-- Created At -->
                <div class="modal-row">
                    <i class="mdi mdi-calendar-check modal-icon"></i>
                    <div class="modal-label">Created At</div>
                    <div class="modal-value" id="modal-created"></div>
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
                    <div class="modal-value" id="modal-updated"></div>
                </div>

            </div>
                        <div class="modal-footer">
                        <button type="button" id="close1" class="btn btn-secondary" data-bs-dismiss="modal" onclick="location.reload();">Close</button>
                        </div>
            


        </div>
    </div>
</div>

<!-- Pagination -->
<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $expenseList->firstItem() }}</strong> to <strong>{{ $expenseList->lastItem() }}</strong> of <strong>{{ $expenseList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $expenseList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $expenseList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links -->
            @foreach ($expenseList->getUrlRange(1, $expenseList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $expenseList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <!-- Next Page Link -->
            <li class="page-item {{ $expenseList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $expenseList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Expense Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Form fields here -->
          <div class="input-group input-group-merge mb-4">
            <select id="headerid" name="headerid" class="form-select text-capitalize" required>
                <option value="" disabled selected>Select  Header</option> <!-- Placeholder option -->
                @foreach($headerList as $headerlt)
                    <option value="{{ $headerlt->id }}">{{ $headerlt->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-floating form-floating-outline mb-4">
          <input class="form-control" type="date" id="in_date" name="in_date" required/>
          <label for="date-input">Date</label>
        </div>
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
            <input type="text" class="form-control" id="amount" name="amount" placeholder="Expense Amount" aria-label="Expense Amount" required />
          </div>

          <!-- Other fields -->
         
          <div class="input-group input-group-merge mb-4">
          <span id="input-group-text" class="input-group-text"><i class="mdi mdi-account-group"></i></span>
              <textarea id="description" name="description" class="form-control" rows="3" placeholder="Description"></textarea>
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
@include('content.alert.alert')

@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script> 
  $('#editModal').draggable({
  handle: '.modal-header'
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let expenseName = row.getAttribute('data-name');
            let amount = row.getAttribute('data-amount');
            let description = row.getAttribute('data-description');
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let updatedBy = row.getAttribute('data-updatedby');
            let id = row.getAttribute('data-id');
           



            // Populate modal fields  Test
            document.getElementById('modal-amount').innerText = amount;
            document.getElementById('modal-expense_name').innerText = expenseName;
            document.getElementById('modal-description').innerText = description;                       
            document.getElementById('modal-created').innerText = createdAt;
            document.getElementById('modal-updatedby').innerText = updatedBy;
            document.getElementById('modal-updated').innerText = updatedAt;

           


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
            url: "{{ route('expense-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('expense-list') }}";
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
            url: "{{ route('expense-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-expense_name').innerText = response.data.expenseName;      
                  document.getElementById('modal-amount').innerText = response.data.amount;              
                  document.getElementById('modal-description').innerText = response.data.description;
                  document.getElementById('modal-createdby').innerText = response.data.created_by;
                  document.getElementById('modal-created').innerText = response.data.created_at;
                  document.getElementById('modal-updatedby').innerText = response.data.updatedBy;
                  document.getElementById('modal-updated').innerText = response.data.updated_at;
               
                  
                  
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

