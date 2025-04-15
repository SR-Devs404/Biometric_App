@extends('layouts/contentNavbarLayout')
@section('title', 'Accounts')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>/* Custom width for modal */
.modal-Xg-custom {
  max-width: 1100px; /* Adjust this value as needed */
}
.status-badge {
    cursor: pointer;
}
.modal-lg-custom {
  max-width: 1150px; /* Adjust this value as needed */
}

</style>


<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Total Cash</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalCash}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-cash  mdi-36px"></div>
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
            <p class="text-heading mb-1">Sum Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$sumAmount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-cash  mdi-36px"></div>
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
            <p class="text-heading mb-1">Credit</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$credit}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-cash  mdi-36px"></div>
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
            <p class="text-heading mb-1">Debit</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$debit}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-cash  mdi-36px"></div>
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
        <div class="d-flex justify-content-between align-items-center">
            <!-- Filters Heading -->
            <h6 class="card-title mb-0">Filters</h6>
        </div>
        <form method="GET" action="{{ route('laptopAccount-list') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
            <input type="hidden" id="filter_menu_id" name="id" value="{{ $menuID }}"> 
            </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <a href="{{ route('export-stock-sr', [
                    'entryName' => request('entryName'),
                    'status_id' => request('status_id'),
                    'filter_date_range' => request('filter_date_range'),
                    'search' => request('search')
                ]) }}" class="btn btn-secondary">
                    <i class="mdi mdi-file-excel-outline"></i> Export
            </a>
         </div>


        <div class="d-flex align-items-center">
           
            <!-- Single Date Field for Date Range -->
            <div class="ms-2">
                <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
            </div>
            <!-- Search Field -->
            <div class="ms-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
            </div>

            <div class="ms-2">
                    <select id="FilterTransaction" name="status_id" class="form-select text-capitalize" onchange="this.form.submit()">
                        <option value="0">Select Status</option>
                        @foreach($statusList as $status)
                            <option value="{{ $status->name }}" {{ request('status_id') == $status->name ? 'selected' : '' }}>
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>            
              </div>
              <div class="cs-2 filter_reset">
                <button type="button" class="btn btn-danger ms-1" onclick="resetFilters()">Reset Filters</button>

                </div>
    </div>
  </div>
  </form>

  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>            
                <th style="width: 18px; text-align: center;">S.NO</th>     
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Paid Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Pay User</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Account Mode</th>                
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Mode of Payment</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Note</th>                
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laptopAccountList as $index => $entrylt)
            <!-- Main row -->          
            <tr class="clickable-row"
             data-id="{{ $entrylt->id }}" 
            data-payDate="{{$entrylt->payDate}}" 
            data-payUser="{{$entrylt->payUser}}" 
            data-payMode="{{$entrylt->payMode}}" 
            data-amount="{{$entrylt->amount}}"            
            data-accountMode="{{$entrylt->accountMode}}"
            data-type="{{$entrylt->type}}"
            data-note="{{$entrylt->note}}"
            data-status="{{$entrylt->status }}"
            data-createdby="{{ $entrylt->userInfo->name ?? "" }}" 
            data-created="{{ $entrylt->created_at }}" 
            data-updated="{{ $entrylt->updated_at }}" 
            data-updatedby="{{ $entrylt->updatedByInfo->name ?? "" }}" >
           
           <!-- <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;" title="View"></i>
                        
                        @if (auth()->user()->id == 1)
                        <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $entrylt->id }}" data-type="laptopAccountList"></i>
                        @endif
                    </div>
                </td> -->
                <td style="text-align: center;">
                    {{ ($laptopAccountList->currentPage() - 1) * $laptopAccountList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
             <?php
             if($entrylt->type == 1){
                       ?>
                 <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->EntryInfo->name ?? '' }}</td>
                 <?php
                      } else{
                       ?>
                           <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->laptopInfo->name ?? '' }}</td>
                           <?php  } ?>
                  
               <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->payDate ? \Carbon\Carbon::parse($entrylt->payDate)->format($settings->dateFormate) : '' }}  </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->payUser }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->amount }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->accountMode }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->payMode }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->note }}</td>                
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->userInfo->name ?? '' }}</td>                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


<!-- Pagination -->
@php
    $currentPage = $laptopAccountList->currentPage();
    $lastPage = $laptopAccountList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $laptopAccountList->firstItem() }}</strong> to <strong>{{ $laptopAccountList->lastItem() }}</strong> of <strong>{{ $laptopAccountList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $laptopAccountList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $laptopAccountList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $laptopAccountList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $laptopAccountList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $laptopAccountList->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

</div>

<!-- Update Model ---->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-Xg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Laptop Account Details</h5>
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
              <input type="text" class="form-control" id="name_edit" name="name" placeholder="Laptop Name" aria-label="Laptop Name" value="" />
              <label for="name_edit" class="form-label">Name</label>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating form-floating-outline">
            <input type="text" class="form-control" id="serial_no_edit" name="serial_no" placeholder="Entry Name" aria-label="Entry Name" value="" />
            <label for="serial_no_edit" class="form-label">Serial Number</label>
            </div>
          </div>
          <div class="col-md-4">
              <div class="form-floating form-floating-outline">
                             
              <input type="text" class="form-control" id="config_edit" name="config" placeholder="Advance Amount" aria-label="Advance Amount" value="" min="0"  />
              <label for="config_edit"><i class="mdi mdi-percent"></i> Configuration</label>
              </div>
            </div>
        </div>

          <div class="row mb-4">
          <div class="col-md-4">
              <div class="form-floating form-floating-outline">
              <input type="number" class="form-control" id="cost_edit" name="cost" placeholder="Advance Date" aria-label="Advance Date" value=""  />
              <label for="cost_edit"><i class="mdi mdi-calendar-check"></i>Cost</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-floating form-floating-outline">               
                <input type="number" class="form-control" id="selling_price_edit" name="selling_price" placeholder="Advance Amount" aria-label="Advance Amount" value="" min="0"  />
                <label for="selling_price_edit"><i class="mdi mdi-percent"></i>Selling Price</label>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-floating form-floating-outline">              
                <input type="date" class="form-control" id="selling_date_edit" name="selling_date"   />
                <label for="selling_date_edit"><i class="mdi mdi-calendar-check"></i>Selling Date</label>
              </div>
            </div>
          </div>

          <!-- Net Amount and Final Amount -->
          <div class="row mb-4">
            <div class="col-md-4">
              <div class="form-floating form-floating-outline">
               
                <input type="text" class="form-control" id="customer_name_edit" name="customer_name" placeholder="Customer Name" value="" />
                <label for="customer_name_edit"><i class="mdi mdi-cash"></i>Customer Name</label>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-floating form-floating-outline">
              <input type="number" class="form-control" id="mobile_edit" name="mobile" placeholder="Mobile" aria-label="Final Date" value=""  />
                <label for="mobile_edit"><i class="mdi mdi-calendar-check"></i>Mobile</label>             
               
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
                <label for="createdBy_edit"><i class="mdi mdi-account-circle"></i>Created By</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-floating form-floating-outline">
               
                <input type="text" class="form-control" id="createdAt_edit" name="createdAt" placeholder="Created At" aria-label="Created At" readonly />
                <label for="createdAt_edit"><i class="mdi mdi-clock"></i>Created At</label>
              </div>
            </div>
          </div>

          <!-- Updated By and Updated At -->
          <div class="row mb-4">
            <div class="col-md-6">]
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
</div>


@include('content.alert.alert')

@endsection 
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    function resetFilters() {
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
        clientList: "{{ route('laptop-list') }}",
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');


            
            // Get data from row attributes
            let entryName = row.getAttribute('data-name');           
            let recived_date = row.getAttribute('data-recived_date');
            let serial_no = row.getAttribute('data-serial_no');
            let config = row.getAttribute('data-config');
            let cost = row.getAttribute('data-cost');
            let selling_price = row.getAttribute('data-selling_price');
            let customer_name = row.getAttribute('data-customer_name');  
            let mobile = row.getAttribute('data-mobile');   
            let selling_date = row.getAttribute('data-selling_date');  
            let note = row.getAttribute('data-note'); 
            let createdBy = row.getAttribute('data-createdby');        
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let updatedBy = row.getAttribute('data-updatedby');
            let status_id=row.getAttribute('data-status');          
            let id = row.getAttribute('data-id');

            // Populate modal fields  Test
          // alert(net_amt);
            document.getElementById('name_edit').value = entryName;
            document.getElementById('id').value = id;           
            document.getElementById('serial_no_edit').value = serial_no;                     
            document.getElementById('config_edit').value = config; 
            document.getElementById('cost_edit').value = cost; 
            document.getElementById('selling_price_edit').value = selling_price;
            document.getElementById('selling_date_edit').value = selling_date;
            document.getElementById('customer_name_edit').value = customer_name;
            document.getElementById('mobile_edit').value = mobile;
            document.getElementById('old_note_edit').value = note;
            document.getElementById('createdBy_edit').value = createdBy;
            document.getElementById('createdAt_edit').value = createdAt;
            document.getElementById('updatedBy_edit').value = updatedBy;
            document.getElementById('updatedAt_edit').value = updatedAt;
            document.getElementById('statusid_edit').value=status_id;
          
            

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('productModal'), {});
            modal.show();
        });
    });

});

</script>


<script>

function addbankRow() {
  const newRow = document.createElement('div');
  newRow.classList.add('row', 'mb-4', 'align-items-end');
  newRow.innerHTML = `
      <div class="col-md-2">
                <input class="form-control" type="date" id="payDate-add" name="payDate[]" />
                 <input type="hidden" name="bank_id_add[]" class="bank-id-add">
              </div>
              <div class="col-md-2">
                <input type="text" list="laptopSuggestions" id="payUser-add" name="payUser[]" class="form-control" placeholder="User">
             </div>
              <div class="col-md-2">
                <input type="text" class="form-control payMode-add" id="payMode-add" name="payMode[]" placeholder="Payment Mode"/>
            </div>
            <div class="col-md-2">
            <input type="text" class="form-control amount-add" id="amount-add" name="amount[]" placeholder="Amount"/>
             </div>
              <div class="col-md-2">
                <input type="text" class="form-control note-add" id="note_add" name="note[]" placeholder="Note"/>
                
              </div>
      
      <div class="col-md-1 d-flex justify-content-between align-items-center"  style="padding-left: 6px;">
                <button type="button" class="btn btn-outline-primary btn-sm me-1" onclick="addbankRow()">+</button>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeProductRow(this)">-</button>
      </div>
  `;
  document.getElementById('bank-rows').appendChild(newRow);
}
function removeProductRow(button) {
  button.closest('.row').remove();
}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.addBank-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');
            
            let id = row.getAttribute('data-id');

            document.getElementById('entry_id').value = id;
            
            var modal = new bootstrap.Modal(document.getElementById('laptopEntryModal'), {});
            modal.show();
        });
    });


});

</script>

<script>
$(document).ready(function () {
    $('#product-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('laptopList-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#productModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
          }, 3000);
        } else {
          $('#productModal').modal('hide');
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
    // Prevent form submission on Enter key press
    $('#bank-entry-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });
    $('#bank-entry-form').on('submit', function (e) {
        e.preventDefault();
        // Show SweetAlert confirmation
        $('#EntryBankModal').modal('hide');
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
                    url: "{{ route('bank-add-sr') }}",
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

