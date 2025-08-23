@php
use Carbon\Carbon;
use App\Helpers\NumberFormatter;
@endphp
@extends('layouts/contentNavbarLayout')
@section('title', 'PayRoll')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>/* Custom width for modal */
.modal-lg-custom {
  max-width: 1100px; /* Adjust this value as needed */
}
.status-badge {
    cursor: pointer;
}

</style>


<!-- Divider -->
<hr class="my-4">

<div class="card" style="margin-top: -50px;">
    <div class="card-header border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Filters Heading -->
            <h6 class="card-title mb-0">Filters</h6>

            <!-- Reset Filters Button -->
            <button type="button" class="btn btn-danger ms-2" onclick="resetFilters()">Reset Filters</button>
        </div>
        <form method="GET" action="{{ route('pay-roll') }}" id="filterForm">
            
    </div>
</div>

<div class="card" style="margin-top: -10px;">
    <div class="card-header d-flex justify-content-between align-items-center">
    <div>
    
    </div>

        <div class="d-flex align-items-center">
            <!-- Single Date Field for Date Range -->
            <div class="ms-2">
                <div class="form-floating form-floating-outline">
                    <input type="text" id="filterDateRange" name="filter_date_range" value="{{ request('filter_date_range') }}" class="form-control" placeholder="Select Date Range">
                    <label for="filterDateRange"><i class="mdi mdi-calendar-range-outline"></i> Date Range</label>
                </div>           
             </div>
            <!-- Search Field -->
            <div class="ms-2">
                <div class="form-floating form-floating-outline">
                        <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search" id="searchInput">
                        <label for="searchInput"><i class="mdi mdi-magnify"></i> Search</label>
                </div>            
            </div>

            <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             Generate PayRoll
           </button>
        </div>
    </div>
    </form>


  <!-- Scrollable table -->
  <div class="card-datatable table-responsive" style="max-height: 500px; overflow-y: hidden; overflow-x: auto;">
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="width: 4px"></th>                
                <th style="width: 18px; text-align: center;">S.NO</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">PayRoll No</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">PayRoll From</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">PayRoll To</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">PayRoll Amount</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Note</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style=" min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payRollList as $index => $payRoll)
            <!-- Main row -->
            <tr class="clickable-row" 
            data-id="{{ $payRoll->id }}"
            data-pr_no="{{ $payRoll->pr_no }}"
            data-pr_from="{{ $payRoll->pr_from }}"
            data-pr_to="{{ $payRoll->pr_to }}"
            data-pr_amount="{{ $payRoll->pr_amount }}"
            data-note="{{ $payRoll->note }}"

            >
                <td>
                    <div class="circle-btn">
                    <a href="{{ route('payroll-items', $payRoll->id) }}">
                    <i class="hover-link mdi mdi-eye" style="cursor:pointer;" title="View"></i>
                    </a>
                    <i class="hover-link mdi mdi-cached regenerate-icon" style="cursor:pointer;" title="Regenerate" data-id="{{ $payRoll->id }}" data-type="payroll"></i>

                    <i class="hover-link mdi mdi-pencil note-details " style="cursor:pointer;" title="Note"></i>
                    @if ($payRoll->id == $lastId)
                    <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $payRoll->id }}" data-type="payroll"></i>
                    @endif
                    </div>
                </td> 
                <td style="text-align: center;">{{ ($payRollList->currentPage() - 1) * $payRollList->perPage() + $index + 1 }}</td>
                
                <td style=" min-width: 150px; max-width: 100%;">{{ $payRoll->pr_no }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ Carbon::parse($payRoll->pr_from)->format("d-m-Y") }}</td>  
                <td style=" min-width: 150px; max-width: 100%;">{{ Carbon::parse($payRoll->pr_to)->format("d-m-Y") }}</td>  
                <td style=" min-width: 150px; max-width: 100%;">{{ NumberFormatter::formatIndian($payRoll->pr_amount)  }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $payRoll->note }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $payRoll->createdByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ Carbon::parse($payRoll->created_at)->format($settings->dateFormate) }}</td>
                <td style=" min-width: 150px; max-width: 100%;">{{ $payRoll->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $payRoll->updated_at ? Carbon::parse($payRoll->updated_at)->format($settings->dateFormate) : '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<div class="modal fade" id="noteModal" tabindex="-1" aria-labelledby="noteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="noteModalLabel">Note</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="note-form">
          @csrf
          <input type="hidden" class="form-label" name="id" id="note_id" value="0">
          <div class="mb-4">
            <label for="note" class="form-label">Note</label>
            <textarea id="note" name="note" class="form-control" rows="3" placeholder="Enter Note"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="note-form">Update</button>
      </div>
    </div>
  </div>
</div>


<!-- Pagination -->
@php
    $currentPage = $payRollList->currentPage();
    $lastPage = $payRollList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $payRollList->firstItem() }}</strong> to <strong>{{ $payRollList->lastItem() }}</strong> of <strong>{{ $payRollList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $payRollList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $payRollList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $payRollList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $payRollList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $payRollList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">PayRoll Generation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
  <form id="tenant-form">
    @csrf

    <div class="form-floating form-floating-outline mb-4">
    <input type="text" class="form-control" id="pr_no" name="pr_no" placeholder="PayRoll No" value="{{ $prNo }}" required readonly />
    <label for="pr_no"><i class="mdi mdi-file-document-outline"></i> Payroll No</label>
    </div>

    <div class="form-floating form-floating-outline mb-4">
        <input type="text" class="form-control" id="pr_date" name="pr_date" placeholder="Payroll Date Range" required />
        <label for="pr_date"><i class="mdi mdi-calendar-range"></i> Payroll Date Range</label>
    </div>

    
  </form>
</div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="tenant-form">Generate</button>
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
  var menuID = "{{ $menuID }}";
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('config-department') }}?id=" + menuID
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>

<script>
    function resetFilters() {
        
        document.getElementById('filterDateRange').value = "";
        document.getElementById('searchInput').value = "";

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

flatpickr("#pr_date", {
    mode: "range", // Enable date range selection
    dateFormat: "Y-m-d", // Format the selected dates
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
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#tenant-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();
        $('#tenantRegistrationModal').modal('hide');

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
                showLoader();
                $.ajax({
                    url: "{{ route('pay-roll-create') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                          hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        } else {
                          hideLoader();
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            setTimeout(() => {
                                // location.reload();
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                      hideLoader();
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

    function showLoader() {
        $('#loadingOverlay').fadeIn();
    }

    function hideLoader() {
        $('#loadingOverlay').fadeOut();
    }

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
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
            let name = row.getAttribute('data-name');
             let description = row.getAttribute('data-description');

            document.getElementById('id').value = id;
            document.getElementById('edit_name').value = name;
             document.getElementById('edit_description').value = description;
            
            var modal = new bootstrap.Modal(document.getElementById('groupModal'), {});
            modal.show();
        });
    });
});

</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.note-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let id = row.getAttribute('data-id');
            let note = row.getAttribute('data-note');
            
            document.getElementById('note_id').value = id;
            document.getElementById('note').value = note;
            


            
            var modal = new bootstrap.Modal(document.getElementById('noteModal'), {});
            modal.show();
        });
    });
});

</script>
<script>
$(document).ready(function () {
    $('#note-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#noteModal').modal('hide');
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
                showLoader();
                $.ajax({
                    url: "{{ route('pay-roll-note-update') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                          hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        } else {
                          hideLoader();
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                      hideLoader();
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                        setTimeout(() => {
                            location.reload();
                        }, 3000);
                    }
                });
            }
        });
    });

    function showLoader() {
        $('#loadingOverlay').fadeIn();
    }

    function hideLoader() {
        $('#loadingOverlay').fadeOut();
    }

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

    // -------------------------------
    // Handle Regenerate Payroll Click
    // -------------------------------
    $(document).on('click', '.regenerate-icon', function (e) {
        e.preventDefault();

        const payrollId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure you want to regenerate this payroll?',
            text: "This will overwrite the existing payroll items.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, regenerate it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                showLoader();
                $.ajax({
                    url: "{{ route('pay-roll-regenerate') }}", // ✅ correct regenerate route
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: payrollId
                    },
                    success: function (response) {
                        hideLoader();
                        if (response.success) {
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => { location.reload(); }, 3000);
                        } else {
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            setTimeout(() => { location.reload(); }, 3000);
                        }
                    },
                    error: function (xhr) {
                        hideLoader();
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                        setTimeout(() => { location.reload(); }, 3000);
                    }
                });
            }
        });
    });

    // -------------------------------
    // Loader Functions
    // -------------------------------
    function showLoader() {
        $('#loadingOverlay').fadeIn();
    }

    function hideLoader() {
        $('#loadingOverlay').fadeOut();
    }

    // -------------------------------
    // Alert Function
    // -------------------------------
    function showAlert(message, alertType, iconClass) {
        $('#alertMessage').text(message);
        $('#alertContainer')
            .removeClass('alert-success alert-danger')
            .addClass(alertType);
        $('#alertContainer').show();
        $('#alertContainer .icon-left i').attr('class', iconClass);

        // Progress bar animation
        $('.progress-bar').css('width', '100%');
        setTimeout(() => { $('.progress-bar').css('width', '0%'); }, 50);

        // Auto-hide
        setTimeout(() => { $('#alertContainer').fadeOut(); }, 3000);
    }

});
</script>

@endsection

