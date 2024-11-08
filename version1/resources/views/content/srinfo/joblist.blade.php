@extends('layouts/contentNavbarLayout')
@section('title', 'Job')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>/* Custom width for modal */
.modal-lg-custom {
  max-width: 900px; /* Adjust this value as needed */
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
        <div class="d-flex justify-content-between align-items-center">
            <!-- Filters Heading -->
            <h6 class="card-title mb-0">Filters</h6>

            <!-- Reset Filters Button -->
            <button type="button" class="btn btn-danger ms-2" onclick="resetFilters()">Reset Filters</button>
        </div>
        <form method="GET" action="{{ route('job-list-sr') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
                <!-- Client Filter -->
                <div class="col-md-4 user_role">
                    <select id="jobService" name="job_service" class="form-select text-capitalize" onchange="this.form.submit()">
                        <option value="0">Select ServiceType</option>
                        @foreach($selectList as $service)
                          @if ($service->type == 3)
                          <option value="{{ $service->id }}" {{ request('client_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                          @endif
                        @endforeach
                    </select>
                </div>
                <!-- Bill Type Filter -->
                <div class="col-md-4 user_plan">
                    <select id="UserPlan" name="bill_type" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Client</option>
                        @foreach($clientList as $client)
                            <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <!-- Status Filter -->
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
                <div class="col-md-4"></div>
            </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
    <div>
    <a href="{{ route('export-estimates-akc', [
                'client_id' => request('client_id'),
                'bill_type' => request('bill_type'),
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

            <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             Add Job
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Job ID</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Client</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Mobile No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Complaint</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Brand</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Service Type</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Service Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Order Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Advance Amount</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Remarks</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jobList as $index => $job)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $job->id }}" 
          >
            
            <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="hover-link mdi mdi-eye view-details " style="cursor:pointer;" title="View"></i>

                  <a href="{{ route('account-settings', ['id' => $job->id]) }}" title="Edit" class="hover-link">
                    <i class="mdi mdi-pencil" style="cursor:pointer;"></i>
                  </a>
                  <!-- Delete icon -->
                  <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $job->id }}" data-type="job"></i>
              </div>

                </td> 
                <td style="text-align: center;">
                    {{ ($jobList->currentPage() - 1) * $jobList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style=" min-width: 150px; max-width: 100%;">
                    <span class="badge" style="background-color: {{ $job->statusInfo->color }};">{{ $job->statusInfo->name }}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                    <a href="#" 
                      onclick="handleClick(event, '{{ route('account-settings', ['id' => $job->id]) }}')" 
                      title="Edit" 
                      class="hover-link">
                        {{ $job->job_id }}
                    </a>
                </td>               
                 <td style="min-width: 150px; max-width: 100%;">{{ $job->clientInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->clientInfo->mobile_no }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->complaints }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->brandInfo->name }} {{$job->modelInfo->name ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->serviceTypeInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->service_amount }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->order_amount }}</td>   
                <td style="min-width: 150px; max-width: 100%;">{{ $job->advance_amount }}</td>             
                <td style="min-width: 150px; max-width: 100%;">{{ $job->remarks }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->createdByInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->created_at }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->updated_at }}</td>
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
                <h5 class="modal-title"><i class="mdi mdi-information-outline"></i>Client Details</h5>
                <button type="button" id="close1" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload();"></button>
            </div>
            <div class="modal-body">
                <!-- Technology Name -->
                <div class="modal-row">
                <input type="hidden" id="hidden-user-id" value="">
                <input type="hidden" id="hidden-user-name" value="">
                <input type="hidden" id="hidden-user-role" value="">
                <input type="hidden" id="hidden-user-email" value="">
                <input type="hidden" id="hidden-user-user_id" value="">

                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Client Name</div>
                    <div class="modal-value" id="modal-user-name"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-name" style="cursor:pointer;"></i>
                </div>
                <!-- Tech Roles -->
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Client ID</div>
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
                    <div class="modal-label">Mobile Number</div>
                    <div class="modal-value" id="modal-user-mobile" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-mobile" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Role</div>
                    <div class="modal-value" id="modal-user-role" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-user-role" style="cursor:pointer;"></i>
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
                                <input type="text" id="edit-mobile" name="mobile" class="form-control" />
                                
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
    <div class="modal fade modern-modal" id="detailModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="mdi mdi-information-outline"></i>Bank Details</h5>
                <button type="button" id="close1" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="location.reload();"></button>
            </div>
            <div class="modal-body">
                <!-- Technology Name -->
                <div class="modal-row">
                <input type="hidden" id="hidden-bank-id" value="">
                <input type="hidden" id="hidden-bank-name" value="">
                <input type="hidden" id="hidden-ac-no" value="">
                <input type="hidden" id="hidden-ifsc-code" value="">
                <input type="hidden" id="hidden-branch" value="">
                <input type="hidden" id="hidden-address" value="">

                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Bank Name</div>
                    <div class="modal-value" id="modal-bank-name"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-bank-name" style="cursor:pointer;"></i>
                </div>
                <!-- Tech Roles -->
                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Account No</div>
                    <div class="modal-value" id="modal-ac-no" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-ac-no" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">IFSC Code</div>
                    <div class="modal-value" id="modal-ifsc-code" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-ifsc-code" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Branch</div>
                    <div class="modal-value" id="modal-branch" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-branch" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-account-tie modal-icon"></i>
                    <div class="modal-label">Address</div>
                    <div class="modal-value" id="modal-address" style="padding: 5px; border-radius: 4px;"></div>
                    <i class="mdi mdi-pencil edit-icon" id="edit-address" style="cursor:pointer;"></i>
                </div>

                <div class="modal-row">
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Created By</div>
                    <div class="modal-value" id="modal-bank-createdby"></div>
                </div>
                <div class="modal-row">
                    <i class="mdi mdi-laptop modal-icon"></i>
                    <div class="modal-label">Updated By</div>
                    <div class="modal-value" id="modal-bank-updatedby"></div>
                </div>
                <!-- Created At -->
                <div class="modal-row">
                    <i class="mdi mdi-calendar-check modal-icon"></i>
                    <div class="modal-label">Created At</div>
                    <div class="modal-value" id="modal-bank-created-at"></div>
                </div>
                <!-- Updated At -->
                <div class="modal-row">
                    <i class="mdi mdi-calendar-refresh modal-icon"></i>
                    <div class="modal-label">Updated At</div>
                    <div class="modal-value" id="modal-bank-updated-at"></div>
                </div>
            </div>
                        <div class="modal-footer">
                        <button type="button" id="close1" class="btn btn-secondary" data-bs-dismiss="modal" onclick="location.reload();">Close</button>
                        </div>
            
<!-- Secondary Modal for Editing (Initially Hidden) -->
<div class="modal fade" id="editModal2" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModal2Title"></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                            <form id="bank-form-name">
                            @csrf
                            <input type="hidden" id="bank-id" name="id" class="form-control"  value="" />
                                <input type="text" id="bank-name" name="name" class="form-control" />
                                <input type="text" id="ac-no" name="ac_no" class="form-control" />
                                <input type="text" id="ifsc-code" name="ifsc" class="form-control" />
                                <input type="text" id="branch" name="branch" class="form-control" />
                                <textarea id="address" name="bank_address" class="form-control" rows="3" placeholder="Enter Bank Address"></textarea>
                                </form>  
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" form="bank-form-name">Save</button>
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
        Showing <strong>{{ $jobList->firstItem() }}</strong> to <strong>{{ $jobList->lastItem() }}</strong> of <strong>{{ $jobList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $jobList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $jobList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links -->
            @foreach ($jobList->getUrlRange(1, $jobList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $jobList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <!-- Next Page Link -->
            <li class="page-item {{ $jobList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $jobList->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

</div>
<!-- Tenant Registration Modal -->
<div class="modal fade" id="tenantRegistrationModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg-custom"> <!-- Custom class added here -->
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Job</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          
          <!-- Client Details Section -->
          <div id="job-details-section">
            <h6>Job Details</h6>
            <input type="hidden" class="form-control" id="client_id" name="client_id" value="0" />
            <input type="hidden" class="form-control" id="model_id" name="model_id" value="0" />
            <div class="row mb-4">
              <div class="col-md-6">
              <datalist id="mobileSuggestions">
                    @foreach($clientList as $client)
                        <option value="{{ $client->mobile_no }}">{{ $client->name }}</option>
                    @endforeach
                </datalist>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                  <input type="text" list="mobileSuggestions" class="form-control" id="mobile" name="mobile" placeholder="Mobile No" aria-label="Mobile No" required />
                  
                </div>
              </div>
              <div class="col-md-6">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                  <input type="text" class="form-control" id="client" name="client" placeholder="Client Name" aria-label="Client Name" required />
                </div>
              </div>
            </div>

            <div class="row mb-4">
              <div class="col-md-4">
                <label for="service" class="form-label">Select Service Type</label>
                <select id="service" name="service" class="form-select text-capitalize">
                  <option value="" disabled selected>Select Service Type</option>
                  @foreach ($selectList as $selectService)
                    @if ($selectService->type == 3)
                      <option value="{{ $selectService->id }}">{{ $selectService->name }}</option>
                    @endif
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label for="brand" class="form-label">Select Brand</label>
                <select id="brand" name="brand" class="form-select text-capitalize">
                  <option value="" disabled selected>Select Brand</option>
                </select>
              </div>
              <div class="col-md-4">
                <label for="model" class="form-label">Select Model</label>
                <input type="text" list="modelSuggestions" class="form-control" id="model" name="model" placeholder="Model No" aria-label="Model No" required />
                <datalist id="modelSuggestions">
                  <!-- Options will be populated here dynamically -->
                </datalist>
              </div>

            </div>

            <div class="row mb-4">
              <div class="col-md-6">
                <label for="complaint" class="form-label">Complaint</label>
                <textarea id="complaint" name="complaint" class="form-control" rows="3" placeholder="Enter Complaint"></textarea>
              </div>

              <div class="col-md-6">
                <label for="remark" class="form-label">Remark</label>
                <textarea id="remark" name="remark" class="form-control" rows="3" placeholder="Enter Remark"></textarea>
              </div>
            </div>
            <div class="row mb-4">
              <div class="col-md-6">
              <button type="button" id="toggle-order-details" class="btn btn-primary w-100">Order</button>
              </div>

              <div class="col-md-6">
              <button type="button" id="toggle-client-details" class="btn btn-primary w-100">Add Client Details</button>
              </div>
            </div>
          </div>

          <!-- Bank Details Section (Initially hidden) -->
          <div id="client-details-section" style="display:none;">
              <h6>Client Details</h6>

              <!-- First Row -->
              <div class="row mb-4">
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-email"></i></span>
                    <input type="text" class="form-control" id="email" name="email" placeholder="Email" aria-label="Email" />
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-pin"></i></span>
                    <input type="text" class="form-control" id="zipcode" name="zipcode" placeholder="Zip Code" aria-label="Zip Code" />
                  </div>
                </div>
              </div>

              <!-- Second Row -->
              <div class="row mb-4">
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank"></i></span>
                    <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Bank Name" aria-label="Bank Name" />
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank"></i></span>
                    <input type="text" class="form-control" id="ac_no" name="ac_no" placeholder="Account Number" aria-label="Account Number" />
                  </div>
                </div>
              </div>

              <!-- Third Row -->
              <div class="row mb-4">
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank-transfer"></i></span>
                    <input type="text" class="form-control" id="ifsc" name="ifsc" placeholder="IFSC Code" aria-label="IFSC Code" />
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank-transfer"></i></span>
                    <input type="text" class="form-control" id="branch" name="branch" placeholder="Branch" aria-label="Branch" />
                  </div>
                </div>
              </div>

              <!-- Fourth Row -->
              <div class="row mb-4">
                <div class="col-md-6">
                  <div class="mb-4">
                    <label for="address" class="form-label">Address</label>
                    <textarea id="address" name="address" class="form-control" rows="3" placeholder="Enter Address"></textarea>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-4">
                    <label for="bank_address" class="form-label">Bank Address</label>
                    <textarea id="bank_address" name="bank_address" class="form-control" rows="3" placeholder="Enter Bank Address"></textarea>
                  </div>
                </div>
              </div>

              <!-- Back Button -->
              <button type="button" id="toggle-job-details" class="btn btn-secondary w-100">Back to Job</button>
            </div>
            <div id="order-details-section" style="display:none;">
  <h6>Order Details</h6>

  <div class="row mb-4">
    <div class="col-md-4">
      <label for="product" class="form-label">Select Product</label>
      <input type="text" list="productSuggestions" name="product[]" class="form-control" placeholder="Select Product" oninput="updateProductId(this)">
      <datalist id="productSuggestions">
        @foreach ($products as $product)
          <option data-id="{{ $product->id }}" value="{{ $product->name }}"></option>
        @endforeach
      </datalist>
      <input type="hidden" name="product_id[]" class="product-id">
    </div>
    
    <div class="col-md-4">
      <label for="dealer" class="form-label">Select Dealer</label>
      <input type="text" list="dealerSuggestions" name="dealer[]" class="form-control" placeholder="Select Dealer" oninput="updateDealerId(this)">
      <datalist id="dealerSuggestions">
        @foreach ($dealers as $dealer)
          <option data-id="{{ $dealer->id }}" value="{{ $dealer->name }}"></option>
        @endforeach
      </datalist>
      <input type="hidden" name="dealer_id[]" class="dealer-id">
    </div>

    <div class="col-md-3">
      <label for="amount" class="form-label">Amount</label>
      <div class="input-group input-group-merge">
        <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
        <input type="text" class="form-control order-amount" name="amount[]" placeholder="Order Amount" oninput="calculateTotalAmount()" />
      </div>
    </div>
    
    <div class="col-md-1 d-flex align-items-end">
      <button type="button" class="btn btn-outline-primary" onclick="addProductRow()">+</button>
    </div>
  </div>

  <div id="product-rows"></div>

  <div class="row mb-4">
    <div class="col-md-6">
      <label for="total_amount" class="form-label">Total Amount</label>
      <div class="input-group input-group-merge">
        <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
        <input type="text" class="form-control" id="total_amount" name="total_amount" placeholder="Total Amount" readonly />
      </div>
    </div>
    
    <div class="col-md-6">
      <label for="advance_amount" class="form-label">Advance Amount</label>
      <div class="input-group input-group-merge">
        <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
        <input type="text" class="form-control" id="advance_amount" name="advance_amount" placeholder="Advance Amount" />
      </div>
    </div>
  </div>

  <!-- Back Button -->
  <button type="button" id="toggle-job1-details" class="btn btn-secondary w-100">Back to Job</button>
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
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    function resetFilters() {
        // Reset select fields
        document.getElementById('UserRole').value = "0";
        document.getElementById('UserPlan').value = "0";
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
        }, 600); 
    }

    // Attach the debounce function to the search input
    document.getElementById('searchInput').addEventListener('input', debounceSearch);
</script>
<script>
function addProductRow() {
    const newRow = document.createElement('div');
    newRow.classList.add('row', 'mb-4');
    newRow.innerHTML = `
      <div class="col-md-4">
        <input type="text" list="productSuggestions" name="product[]" class="form-control" placeholder="Select Product" oninput="updateProductId(this)">
        <input type="hidden" name="product_id[]" class="product-id">
      </div>
      <div class="col-md-4">
        <input type="text" list="dealerSuggestions" name="service[]" class="form-control" placeholder="Select Dealer" oninput="updateDealerId(this)">
        <input type="hidden" name="dealer_id[]" class="dealer-id">
      </div>
      <div class="col-md-3">
        <div class="input-group input-group-merge">
          <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
          <input type="text" class="form-control order-amount" name="amount[]" placeholder="Order Amount" oninput="calculateTotalAmount()">
        </div>
      </div>
      <div class="col-md-1 d-flex align-items-end">
        <button type="button" class="btn btn-outline-danger" onclick="removeProductRow(this)">-</button>
      </div>
    `;
    document.getElementById('product-rows').appendChild(newRow);
  }

  function removeProductRow(button) {
    button.closest('.row').remove();
    calculateTotalAmount(); // Recalculate total when a row is removed
  }

  function calculateTotalAmount() {
    let total = 0;
    document.querySelectorAll('.order-amount').forEach(input => {
      const value = parseFloat(input.value);
      if (!isNaN(value)) {
        total += value;
      }
    });
    document.getElementById('total_amount').value = total.toFixed(2);
  }

  window.updateProductId = function (input) {
    const selectedOption = Array.from(document.getElementById('productSuggestions').options).find(option => option.value === input.value);
    input.closest('.col-md-4').querySelector('.product-id').value = selectedOption ? selectedOption.getAttribute('data-id') : '';
  };

  window.updateDealerId = function (input) {
    const selectedOption = Array.from(document.getElementById('dealerSuggestions').options).find(option => option.value === input.value);
    input.closest('.col-md-4').querySelector('.dealer-id').value = selectedOption ? selectedOption.getAttribute('data-id') : '';
  };
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const mobileInput = document.getElementById('mobile');
    const clientInput = document.getElementById('client');
    const clientIdInput = document.getElementById('client_id');

    // Create a mapping of mobile numbers to client details (name and id)
    const clientList = {
        @foreach($clientList as $client)
            "{{ $client->mobile_no }}": { name: "{{ $client->name }}", id: "{{ $client->id }}" },
        @endforeach
    };

    // Listen for changes in the mobile input
    mobileInput.addEventListener('input', function () {
        const selectedMobile = mobileInput.value;

        // Check if the mobile number exists in the client list
        if (clientList[selectedMobile]) {
            // Set the client name and ID based on the selected mobile number
            clientInput.value = clientList[selectedMobile].name;
            clientIdInput.value = clientList[selectedMobile].id;
        } else {
            // Clear the client name and ID if no match is found
            clientInput.value = '';
            clientIdInput.value = 0;
        }
    });
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const modelInput = document.getElementById('model');
    const modelIdInput = document.getElementById('model_id');

    // Create a mapping of mobile numbers to client details (name and id)
    const modelList = {
        @foreach($selectList as $select)
            "{{ $select->name }}": { id: "{{ $select->id }}" },
        @endforeach
    };

    // Listen for changes in the mobile input
    modelInput.addEventListener('input', function () {
        const selectedModel = modelInput.value;

        // Check if the mobile number exists in the client list
        if (modelList[selectedModel]) {
          
          modelIdInput.value = modelList[selectedModel].id;
        } else {
            // Clear the client name and ID if no match is found
            modelIdInput.value = 0;
        }
    });
  });
</script>
<script>
  const templates = @json($selectList); // Convert Laravel data to JavaScript object

  document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('service');
    const brandSelect = document.getElementById('brand');
    const modelDatalist = document.getElementById('modelSuggestions');

    // Listen for changes in the "Service Type" dropdown
    typeSelect.addEventListener('change', function () {
      const selectedType = this.value;

      // Clear previous brand options
      brandSelect.innerHTML = '<option value="" disabled selected>Select Brand</option>';

      // Filter templates by selected type and append them to the brand dropdown
      templates.forEach(template => {
        if (template.parent_id == selectedType) {
          const option = document.createElement('option');
          option.value = template.id;
          option.textContent = template.name;
          brandSelect.appendChild(option);
        }
      });

      // Clear previous model suggestions
      modelDatalist.innerHTML = '';
    });

    // Listen for changes in the "Brand" dropdown
    brandSelect.addEventListener('change', function () {
      const selectedBrand = this.value;

      // Clear previous model suggestions
      modelDatalist.innerHTML = '';

      // Filter templates by selected brand and append them to the datalist
      templates.forEach(template => {
        if (template.parent_id == selectedBrand) {
          const option = document.createElement('option');
          option.value = template.name; // Set the option's value to the template name
          modelDatalist.appendChild(option);
        }
      });
    });
  });
</script>

<script> 
  $('#editModal').draggable({
  handle: '.modal-header'
});
$('#editModal2').draggable({
  handle: '.modal-header'
});
</script>
<script>
  document.getElementById('toggle-client-details').addEventListener('click', function() {
    document.getElementById('job-details-section').style.display = 'none';
    document.getElementById('client-details-section').style.display = 'block';
  });
  document.getElementById('toggle-order-details').addEventListener('click', function() {
    document.getElementById('job-details-section').style.display = 'none';
    document.getElementById('order-details-section').style.display = 'block';
  });
  document.getElementById('toggle-job-details').addEventListener('click', function() {
    document.getElementById('client-details-section').style.display = 'none';
    document.getElementById('job-details-section').style.display = 'block';
  });
  document.getElementById('toggle-job1-details').addEventListener('click', function() {
    document.getElementById('order-details-section').style.display = 'none';
    document.getElementById('job-details-section').style.display = 'block';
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
        $('#edit-mobile').hide();

        document.getElementById('id').value = $('#hidden-user-id').val();
        document.getElementById('edit-name').value = $('#hidden-user-name').val();
        document.getElementById('edit-email').value = $('#hidden-user-email').val();
        document.getElementById('edit-emp_id').value = $('#hidden-user-user_id').val();

        let role = $('#hidden-user-role').val();

        $('#edit-role').val(role);

        if (field === 'modal-user-name') {
            $('#edit-name').show();
        } 
        else if (field === 'modal-user-role') {
            $('#edit-role').show();
        }
        else if (field === 'modal-user-mobile') {
            $('#edit-mobile').show();
        }
        else if (field === 'modal-user-email') {
            $('#edit-email').show();
        }
        else if (field === 'modal-user-user_id') {
            $('#edit-emp_id').show();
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
            let mobile = row.getAttribute('data-mobileNo');
            // Populate modal fields
            document.getElementById('modal-user-name').innerText = name;
            document.getElementById('modal-user-email').innerText = email;
            document.getElementById('modal-user-user_id').innerText = userID;
            document.getElementById('modal-user-role').innerText = role;
            document.getElementById('modal-user-mobile').innerText = mobile;

            document.getElementById('modal-createdby').innerText = createdBy;
            document.getElementById('modal-updatedby').innerText = updatedBy;
            document.getElementById('modal-created-at').innerText = createdAt;
            document.getElementById('modal-updated-at').innerText = updatedAt;

            document.getElementById('hidden-user-name').value = name;
            document.getElementById('hidden-user-id').value = id;
            document.getElementById('hidden-user-user_id').value = userID;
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
            url: "{{ route('job-create-sr') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            location.reload();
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
            url: "{{ route('user-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-user-name').innerText = response.data.name;
                  document.getElementById('modal-user-user_id').innerText = response.data.emp_id;
                  document.getElementById('modal-user-email').innerText = response.data.email;
                  document.getElementById('modal-user-mobile').innerText = response.data.mobile_no;
                  document.getElementById('modal-user-role').innerText = response.data.role;
                  document.getElementById('modal-updatedby').innerText = response.data.created_by;
                  document.getElementById('modal-createdby').innerText = response.data.updated_by;
                  document.getElementById('modal-created-at').innerText = response.data.created_at;
                  document.getElementById('modal-updated-at').innerText = response.data.updated_at;

                  document.getElementById('hidden-user-name').value = response.data.name;
                  document.getElementById('hidden-user-id').value = response.data.id;
                  document.getElementById('hidden-user-user_id').value = response.data.emp_id;
                  document.getElementById('hidden-user-role').value = response.data.role_id;


            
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.add-bank-icon').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            let id = row.getAttribute('data-id');
           

            document.getElementById('hidden-id').value = id;
            
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('bankModal'), {});
            modal.show();
        });
    });


});

</script>

<script>
$(document).ready(function () {
    $('#bank-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('bank-add') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#bankModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('client-list') }}";
          }, 3000);
        } else {
          $('#bankModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#bankModal').modal('hide');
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
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.bank-icon').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let name = row.getAttribute('data-bank-name');
            let ac_no = row.getAttribute('data-ac-no');
            let ifsc = row.getAttribute('data-ifsc-code');
            let branch = row.getAttribute('data-branch');
            let address = row.getAttribute('data-address');
            let id = row.getAttribute('data-bank-id');
            let createdBy = row.getAttribute('data-bank-created_by');
            let updatedBy = row.getAttribute('data-bank-updated_by');
            let createdAt = row.getAttribute('data-bank-created_at');
            let updatedAt = row.getAttribute('data-bank-updated_at');


            // Populate modal fields
            document.getElementById('modal-bank-name').innerText = name;
            document.getElementById('modal-ac-no').innerText = ac_no;
            document.getElementById('modal-ifsc-code').innerText = ifsc;
            document.getElementById('modal-branch').innerText = branch;
            document.getElementById('modal-address').innerText = address;

            document.getElementById('modal-bank-createdby').innerText = createdBy;
            document.getElementById('modal-bank-updatedby').innerText = updatedBy;
            document.getElementById('modal-bank-created-at').innerText = createdAt;
            document.getElementById('modal-bank-updated-at').innerText = updatedAt;

            document.getElementById('hidden-bank-name').value = name;
            document.getElementById('hidden-bank-id').value = id;
            document.getElementById('hidden-ac-no').value = ac_no;
            document.getElementById('hidden-ifsc-code').value = ifsc;
            document.getElementById('hidden-branch').value = branch;
            document.getElementById('hidden-address').value = address;


            var modal = new bootstrap.Modal(document.getElementById('detailModal2'), {});
            modal.show();


        });
    });


});

</script>

<script>
$(document).ready(function () {
    let $detailModal = $('#detailModal2');
    let $editModal = $('#editModal2');
    // Event listener for edit icons
    $('.edit-icon').on('click', function (e) {
        e.preventDefault();

        let $editIcon = $(this);
        let field = $editIcon.siblings('.modal-value').attr('id');
        let label = $editIcon.siblings('.modal-label').text();
        let currentValue = $editIcon.siblings('.modal-value').text();

        // Hide all input fields first
        $('#bank-name').hide();
        $('#ac-no').hide();
        $('#ifsc-code').hide();
        $('#branch').hide();
        $('#address').hide();

        document.getElementById('bank-id').value = $('#hidden-bank-id').val();
        document.getElementById('bank-name').value = $('#hidden-bank-name').val();
        document.getElementById('ac-no').value = $('#hidden-ac-no').val();
        document.getElementById('ifsc-code').value = $('#hidden-ifsc-code').val();
        document.getElementById('branch').value = $('#hidden-branch').val();
        document.getElementById('address').value = $('#hidden-address').val();

        if (field === 'modal-bank-name') {
            $('#bank-name').show();
        } 
        else if (field === 'modal-ac-no') {
            $('#ac-no').show();
        }
        else if (field === 'modal-ifsc-code') {
            $('#ifsc-code').show();
        }
        else if (field === 'modal-branch') {
            $('#branch').show();
        }
        else if (field === 'modal-address') {
            $('#address').show();
        }
       
        $('#editModal2Title').text(`Edit ${label}`);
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

$('#editModal2').on('show.bs.modal', function() {
    $('body').addClass('modal-open');
});

$('#detailModal2').on('hidden.bs.modal', function() {
    $('#editModal2').modal('hide'); // Hide edit modal if it's open
});

</script>

<script>
$(document).ready(function () {
    $('#bank-form-name').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('bank-update') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#editModal2').modal('hide');
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                  document.getElementById('modal-bank-name').innerText = response.data.name;
                  document.getElementById('modal-ac-no').innerText = response.data.ac_no;
                  document.getElementById('modal-ifsc-code').innerText = response.data.ifsc;
                  document.getElementById('modal-branch').innerText = response.data.branch;
                  document.getElementById('modal-address').innerText = response.data.address;
                  document.getElementById('modal-bank-updatedby').innerText = response.data.updated_by;
                  document.getElementById('modal-bank-createdby').innerText = response.data.created_by;
                  document.getElementById('modal-bank-created-at').innerText = response.data.created_at;
                  document.getElementById('modal-bank-updated-at').innerText = response.data.updated_at;

                  document.getElementById('hidden-bank-name').value = response.data.name;
                  document.getElementById('hidden-bank-id').value = response.data.id;
                  document.getElementById('hidden-ac-no').value = response.data.ac_no;
                  document.getElementById('hidden-ifsc-code').value = response.data.ifsc;
                  document.getElementById('hidden-branch').value = response.data.branch;
                  document.getElementById('hidden-address').value = response.data.address;

            
          setTimeout(() => {
            var modal = new bootstrap.Modal(document.getElementById('detailModal2'), {});
            modal.show();
          }, 3000);
        } else {
          $('#editModal2').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#editModal2').modal('hide');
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
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('client-list') }}"
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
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
@endsection

