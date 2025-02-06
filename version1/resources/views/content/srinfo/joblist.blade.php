@extends('layouts/contentNavbarLayout')
@section('title', 'Job')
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

<div class="row g-4 mb-6">
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Today Jobs</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalJob}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-tools mdi-36px"></div>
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
            <p class="text-heading mb-1">Today Delivered</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$delivered}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-package-variant-closed mdi-36px scaleX-n1"></div>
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
            <p class="text-heading mb-1">Today Pending</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$pending}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <div class="mdi mdi-clock-outline mdi-36px"></div>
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
            <p class="text-heading mb-1">Total Pending</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalPending}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-alert-circle-outline mdi-36px"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Divider -->
<hr class="my-4">
<!-- Filters Starts -->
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
                <input type="hidden" id="filter_menu_id" name="id" value="{{ $menuID }}">
                <div class="col-md-4 user_role">
                <select id="jobService" name="job_service" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select ServiceType</option>
                    @foreach($selectList as $service)
                        @if ($service->type == 3)
                            <option value="{{ $service->id }}" {{ request('job_service') == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
                </div>
                <!-- Bill Type Filter -->
                <div class="col-md-4 user_plan">
                <select id="jobBrand" name="job_brand" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Brand</option>
                    @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ request('job_brand') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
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
    <a href="{{ route('export-job-sr', [
                'job_service' => request('job_service'),
                'job_brand' => request('job_brand'),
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
    
 <!-- Filters Ends -->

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
            data-mobile="{{ $job->clientInfo->mobile_no }}"
            data-client="{{ $job->clientInfo->name }}"
            data-complaint="{{$job->complaints}}"
            data-remark="{{$job->remarks}}"
            data-serviceType="{{$job->serviceTypeInfo->name ?? ''}}"
            data-brand="{{$job->brandInfo->name ?? '' }}"
            data-model="{{$job->modelInfo->name ?? '' }}"
            data-serviceAmount="{{$job->service_amount}}"
            data-advanceAmount="{{$job->advance_amount}}"
            data-orderAmount="{{$job->order_amount}}"
            data-balanceAmount="{{$job->balance_amount}}"
            data-totalAmount="{{$job->total_amount}}"
            data-paidAmount="{{$job->paid_amount}}"
            data-discount="{{$job->discount}}"
            data-mop="{{$job->mop}}"
            data-recievedAmount="{{$job->received_amount}}"
            data-givenAmount="{{$job->given_amount}}"
            data-bag="{{$job->bag}}"
            data-adapter="{{$job->adapter}}"
            data-power_cabel="{{$job->power_cabel}}"
            data-jobID="{{$job->job_id}}"
            data-orderInfo="{{ json_encode($job->orderInfo) }}"

          >
            
            <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="hover-link mdi mdi-eye view-details" style="cursor:pointer;" title="View"></i>

                  <!-- Delete icon -->
                  <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $job->id }}" data-type="job"></i>
              </div>

                </td> 
                <td style="text-align: center;">
                    {{ ($jobList->currentPage() - 1) * $jobList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                
                <td style="min-width: 150px; max-width: 100%;">
                      <span 
                          class="badge status-badge" 
                          style="background-color: {{ $job->statusInfo->color }};" 
                          onclick="openStatusModal('{{ $job->id }}','{{$job->status}}','{{$job->remarks}}','{{$job->service_amount}}','{{$job->order_amount}}')">
                          {{ $job->statusInfo->name }}
                      </span>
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
                <td style="min-width: 150px; max-width: 100%;">{{ $job->brandInfo->name ?? '' }} {{$job->modelInfo->name ?? ''}}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $job->serviceTypeInfo->name ?? '' }}</td>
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

</div>

<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="statusModalLabel">Status Updations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="status-form">
          @csrf
          <input type="hidden" class="form-label" name="job_id" id="job-id" value="0">
          <div class="mb-4">
            <label for="role" class="form-label">Status</label>
            <select id="job-status" name="status" class="form-select text-capitalize w-100">
              <option value="" disabled selected>Select Status</option>
              @foreach($statusList as $status)
                <option value="{{ $status->id }}">{{ $status->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-4 d-none" id="paid-amount-group">

          <label for="type" class="form-label">Bill Type</label>
                <select id="type" name="type" class="form-select">
                  <option value="1">GST</option>
                  <option value="2">Non GST</option>
                  <option value="3">Service</option>
                </select>

                <div class="mb-4 d-none" id="service-group">

                <label for="d-service-amount" class="form-label mt-3">Service Amount</label>
                  <input type="number" id="d-service-amount" name="d_service_amount" class="form-control" placeholder="Enter Service Amount">

                  <label for="paid-amount" class="form-label mt-3">Paid Amount</label>
                  <input type="number" id="paid-amount" name="paid_amount" class="form-control" placeholder="Enter Paid Amount">

                  <label for="discount" class="form-label mt-3">Discount</label>
                  <input type="number" id="discount" name="discount" class="form-control" placeholder="Enter Discount">

                  <!-- Mode of Payment -->
                  <label for="mode-of-payment" class="form-label mt-3">Mode of Payment</label>
                  <select id="mode-of-payment" name="mode_of_payment" class="form-select">
                    <option value="" selected disabled>Select Payment Mode</option>
                    <option value="G-Pay">G-Pay</option>
                    <option value="Cash">Cash</option>
                    <option value="Both">Both</option>
                  </select>
                  
                  <!-- Conditional Fields for Cash -->
                  <div id="cash-fields" class="mt-3 d-none">
                    <div id="both-fields" class="d-none">
                    <label for="gpay" class="form-label">G-Pay Amount</label>
                    <input type="number" id="gpay" name="gpay" class="form-control" placeholder="Enter G-Pay Amount">
                    </div>
                    <label for="received-amount" class="form-label mt-3">Cash Amount</label>
                    <input type="number" id="received-amount" name="received_amount" class="form-control" placeholder="Enter Received Amount">

                    <label for="given-amount" class="form-label mt-3">Given Amount</label>
                    <input type="number" id="given-amount" name="given_amount" class="form-control" placeholder="Enter Given Amount">
                  </div>
                </div>
                
          
          </div>

          <div class="mb-4 d-none" id="service-amount-group">
            <label for="service-amount" class="form-label">Service Amount</label>
            <input type="number" id="service-amount" name="service_amount" class="form-control" placeholder="Enter Service Amount">

            <label for="order-amount" class="form-label mt-3">Product Amount</label>
            <input type="number" id="order-amount" name="order_amount" class="form-control" placeholder="Enter Product Amount">
          </div>
          <div class="mb-4 d-none" id="return-note-group">
            <label for="remark" class="form-label">Remark</label>
            <textarea id="return_remark" name="remark" class="form-control" rows="3" placeholder="Enter Remark"></textarea>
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
    $currentPage = $jobList->currentPage();
    $lastPage = $jobList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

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

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $jobList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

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
              <div class="col-md-4">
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
              <div class="col-md-4">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                  <input type="text" class="form-control" id="client" name="client" placeholder="Client Name" aria-label="Client Name" required />
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-cash"></i></span>
                  <input type="number" class="form-control" id="adavance" name="adavance" placeholder="Advance Amount" aria-label="Advance Amount" />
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
              <div class="col-md-12">
                <label class="form-label">Accessories Included</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="bag" name="bag" value="1">
                  <label class="form-check-label" for="bag">Bag</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="adapter" name="adapter" value="1">
                  <label class="form-check-label" for="adapter">Adapter</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="powerCable" name="power_cable" value="1">
                  <label class="form-check-label" for="powerCable">Power Cable</label>
                </div>
              </div>
            </div>
            <div class="row mb-4">
            <div style="text-align: center;">
              <button type="button" id="toggle-order-details" class="btn btn-primary w-50">Order</button>
            </div>  
            </div>
          </div>

            <div id="order-details-section" style="display:none;">
  <h6>Order Details</h6>

  <div class="row mb-2 align-items-end">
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
            
            <div class="col-md-3">
                <label for="dealer" class="form-label">Select Dealer</label>
                <input type="text" list="dealerSuggestions" name="dealer[]" class="form-control" placeholder="Select Dealer" oninput="updateDealerId(this)">
                <datalist id="dealerSuggestions">
                    @foreach ($dealers as $dealer)
                        <option data-id="{{ $dealer->id }}" value="{{ $dealer->name }}"></option>
                    @endforeach
                </datalist>
                <input type="hidden" name="dealer_id[]" class="dealer-id">
            </div>
            
            <div class="col-md-2">
                <label for="qty" class="form-label">Quantity</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-cube-outline"></i></span> <!-- Replaced icon for Quantity -->
                    <input type="number" class="form-control order-qty" name="qty[]" placeholder="Qty"/>
                </div>
            </div>
            
            <div class="col-md-2">
                <label for="amount" class="form-label">Sale Amount</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                    <input type="number" class="form-control order-sale-amount" name="sale_amount[]" placeholder="Sale" oninput="calculateTotalAmount()" />
                </div>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-primary" onclick="addProductRow()">+</button>
            </div>
          </div>

          <div id="product-rows"></div>
          <div class="row mb-4">
            <div style="text-align: center;">
              <label for="total_amount_sale" class="form-label">Total Sale Amount</label>
              <div class="input-group input-group-merge" style="max-width: 300px; margin: 0 auto;">
                <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                <input type="text" class="form-control" id="total_amount_sale" name="total_amount_sale" placeholder="Total Amount" readonly />
              </div>
            </div>
          </div>

  <!-- Back Button -->
  <div style="text-align: center;">
  <button type="button" id="toggle-job1-details" class="btn btn-secondary w-50">Back to Job</button>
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

<!-- Job Details -->

<div class="modal fade" id="jobDeatilsModel" tabindex="-1" aria-labelledby="jobModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="jobModalLabel"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="job-form">
          @csrf
          
          <!-- Client Details Section -->
          <div id="job-details">
            <h6>Job Details</h6>
            <input type="hidden" class="form-control" id="id" name="id" value="" />
            <div class="row mb-4">
              <div class="col-md-6">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                  <input type="text" class="form-control" id="job-mobile" name="job-mobile" value="" readonly />
                </div>
              </div>
              <div class="col-md-6">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                  <input type="text" class="form-control" id="job-client" name="job-client" value="" readonly />
                </div>
              </div>
            </div>

            <div class="row mb-4">
              <div class="col-md-4">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-briefcase"></i></span>
                  <input type="text" class="form-control" id="job-serviceName" name="job-serviceName" value="" readonly />
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-tag"></i></span>
                  <input type="text" class="form-control" id="job-brandName" name="job-brandName" value="" readonly />
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-laptop"></i></span>
                  <input type="text" class="form-control" id="job-modelName" name="job-modelName" value="" readonly />
                </div>
              </div>
            </div>

            <div class="row mb-4">
              <div class="col-md-6">
                <label for="job-complaint" class="form-label">Complaint</label>
                <textarea id="job-complaint" name="job-complaint" class="form-control" rows="3" readonly></textarea>
              </div>

              <div class="col-md-6">
                <label for="job-remark" class="form-label">Remark</label>
                <textarea id="job-remark" name="job_remark" class="form-control" rows="3"></textarea>
              </div>
            </div>

            <div class="row mb-4">
              <div class="col-md-12">
                <label class="form-label">Accessories Included</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="job-bag" name="job_bag" value="1">
                  <label class="form-check-label" for="job-bag">Bag</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="job-adapter" name="job_adapter" value="1">
                  <label class="form-check-label" for="job-adapter">Adapter</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="job-powerCable" name="job_power_cabel" value="1">
                  <label class="form-check-label" for="job-powerCable">Power Cable</label>
                </div>
              </div>
            </div>

            <!-- Toggle Buttons for Order and Amount Details -->
            <div class="row mb-4">
              <div class="col-md-6">
              <button type="button" id="toggle-job-order-details" class="btn btn-primary w-100">Order</button>
              </div>

              <div class="col-md-6">
              <button type="button" id="toggle-job-amount-details" class="btn btn-primary w-100">Amount Details</button>
              </div>
            </div>
            <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="job-form">Update</button>
      </div>
          </div>

          <!-- Amount Details Section -->
          <div id="amount-details-section" style="display:none;">
            <h6>Amount Details</h6>

            <div class="row mb-4">
              <div class="col-md-4">
                <label for="job-serviceAmount" class="form-label">Service Amount</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                  <input type="text" class="form-control" id="job-serviceAmount" name="job-serviceAmount" value="" readonly />
                </div>
              </div>
              <div class="col-md-4">
                <label for="job-orderAmount" class="form-label">Order Amount</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                  <input type="text" class="form-control" id="job-orderAmount" name="job-orderAmount" value="" readonly />
                </div>
              </div>
              <div class="col-md-4">
                <label for="job-advanceAmount" class="form-label">Advance Amount</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                  <input type="text" class="form-control" id="job-advanceAmount" name="job-advanceAmount" value="" readonly />
                </div>
              </div>
            </div>

            <div class="row mb-4">
              <div class="col-md-6">
                <label for="job-totalAmount" class="form-label">Total Amount</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-calculator"></i></span>
                  <input type="text" class="form-control" id="job-totalAmount" name="job-totalAmount" value="" readonly />
                </div>
              </div>
              <div class="col-md-6">
                <label for="job-balanceAmount" class="form-label">Balance Amount</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-scale-balance"></i></span>
                  <input type="text" class="form-control" id="job-balanceAmount" name="job-balanceAmount" value="" readonly />
                </div>
              </div>
              
            </div>

            <div class="row mb-4">
            <div class="col-md-6">
                <label for="job-discount" class="form-label">Discount</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                  <input type="text" class="form-control" id="job-discount" name="job-discount" value="" readonly />
                </div>
              </div>
              <div class="col-md-6">
                <label for="job-paidAmount" class="form-label">Paid Amount</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-cash"></i></span>
                  <input type="text" class="form-control" id="job-paidAmount" name="job-paidAmount" value="" readonly />
                </div>
              </div>
            </div>

            <div class="row mb-4 d-none" id="deliver-group">
            <div class="col-md-4">
              <label for="job-mop" class="form-label">Mode of Payment</label>
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-credit-card"></i></span>
                <input type="text" class="form-control" id="job-mop" name="job-mop" value="" readonly />
              </div>
            </div>

              <div class="d-none" id="mop-group">
              <div class="col-md-4">
                <label for="job-receivedAmount" class="form-label">Received Amount</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                  <input type="text" class="form-control" id="job-receivedAmount" name="job-receivedAmount" value="" readonly />
                </div>
              </div>
              <div class="col-md-4">
                <label for="job-givenAmount" class="form-label">Given Amount</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                  <input type="text" class="form-control" id="job-givenAmount" name="job-givenAmount" value="" readonly />
                </div>
              </div>

              </div>
              </div>


            <!-- Back Button -->
            <button type="button" id="toggle-job-details-back" class="btn btn-secondary w-100">Back to Job</button>
          </div>
          <div id="job-order-details-section" style="display: none;">
              <h6>Order Details</h6>
              <div id="order-details-container"></div>
              
              <!-- Back Button -->
              <button type="button" id="toggle-job-details-back1" class="btn btn-secondary w-100">Back to Job</button>
          </div>

        </form>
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
        // Reset select fields
        document.getElementById('jobService').value = "0";
        document.getElementById('jobBrand').value = "0";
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
  document.addEventListener('DOMContentLoaded', function () {
    const purchaseStatus = document.getElementById('job-status');
    const paidAmountGroup = document.getElementById('paid-amount-group');
    const serviceAmountGroup = document.getElementById('service-amount-group');
    const returnNoteGroup = document.getElementById('return-note-group');

    purchaseStatus.addEventListener('change', function () {
      if (this.value === '7') { // Show Paid Amount input if status value is 3
        serviceAmountGroup.classList.remove('d-none');
        paidAmountGroup.classList.add('d-none');
        returnNoteGroup.classList.add('d-none');
      } 
      else if (this.value === '8') { // Show Paid Amount input if status value is 3
        paidAmountGroup.classList.remove('d-none');
        serviceAmountGroup.classList.add('d-none');
        returnNoteGroup.classList.add('d-none');
      }
      else if (this.value === '11') { // Show Paid Amount input if status value is 3
        returnNoteGroup.classList.remove('d-none');
        paidAmountGroup.classList.add('d-none');
        serviceAmountGroup.classList.add('d-none');
      }
      else { // Hide Paid Amount input for other status values
        paidAmountGroup.classList.add('d-none');
        serviceAmountGroup.classList.add('d-none');
        returnNoteGroup.classList.add('d-none');
      }
    });
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
  const modeOfPayment = document.getElementById("mode-of-payment");
  const cashFields = document.getElementById("cash-fields");
  const bothFields = document.getElementById("both-fields");

  modeOfPayment.addEventListener("change", function () {
    if (this.value === "Cash") {
      cashFields.classList.remove("d-none");
      bothFields.classList.add("d-none");
    } 
    else if(this.value === "Both"){
      cashFields.classList.remove("d-none");
      bothFields.classList.remove("d-none");

    }
    else {
      cashFields.classList.add("d-none");
      bothFields.classList.add("d-none");
    }
  });
});

</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
  const type = document.getElementById("type");
  const serviceGroup = document.getElementById("service-group");

  type.addEventListener("change", function () {
    if (this.value === "3") {
      serviceGroup.classList.remove("d-none");
    } 
    
    else {
      serviceGroup.classList.add("d-none");
    }
  });
});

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
            
            <div class="col-md-3">
                <input type="text" list="dealerSuggestions" name="dealer[]" class="form-control" placeholder="Select Dealer" oninput="updateDealerId(this)">
                <input type="hidden" name="dealer_id[]" class="dealer-id">
            </div>
            
            <div class="col-md-2">
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-cube-outline"></i></span> <!-- Replaced icon for Quantity -->
                    <input type="number" class="form-control order-qty" name="qty[]" placeholder="Qty"/>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
                    <input type="number" class="form-control order-sale-amount" name="sale_amount[]" placeholder="Sale" oninput="calculateTotalAmount()" />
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
    calculateTotalAmountPurchase()
  }

  function calculateTotalAmount() {
    let total = 0;
    document.querySelectorAll('.order-sale-amount').forEach(input => {
      const value = parseFloat(input.value);
      if (!isNaN(value)) {
        total += value;
      }
    });
    document.getElementById('total_amount_sale').value = total.toFixed(2);
  }
  
  window.updateProductId = function (input) {
    const selectedOption = Array.from(document.getElementById('productSuggestions').options).find(option => option.value === input.value);
    input.closest('.col-md-4').querySelector('.product-id').value = selectedOption ? selectedOption.getAttribute('data-id') : '';
  };

  window.updateDealerId = function (input) {
    const selectedOption = Array.from(document.getElementById('dealerSuggestions').options).find(option => option.value === input.value);
    input.closest('.col-md-3').querySelector('.dealer-id').value = selectedOption ? selectedOption.getAttribute('data-id') : '';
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
  
  document.getElementById('toggle-order-details').addEventListener('click', function() {
    document.getElementById('job-details-section').style.display = 'none';
    document.getElementById('order-details-section').style.display = 'block';
  });
  
  document.getElementById('toggle-job1-details').addEventListener('click', function() {
    document.getElementById('order-details-section').style.display = 'none';
    document.getElementById('job-details-section').style.display = 'block';
  });
  document.getElementById('toggle-job-amount-details').addEventListener('click', function() {
    document.getElementById('job-details').style.display = 'none';
    document.getElementById('amount-details-section').style.display = 'block';
  });
  document.getElementById('toggle-job-order-details').addEventListener('click', function() {
    document.getElementById('job-details').style.display = 'none';
    document.getElementById('job-order-details-section').style.display = 'block';
  });
  document.getElementById('toggle-job-details-back').addEventListener('click', function() {
    document.getElementById('amount-details-section').style.display = 'none';
    document.getElementById('job-details').style.display = 'block';
  });
  document.getElementById('toggle-job-details-back1').addEventListener('click', function() {
    document.getElementById('job-order-details-section').style.display = 'none';
    document.getElementById('job-details').style.display = 'block';
  });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

            // Get data from row attributes
            let id = row.getAttribute('data-id');
            let client = row.getAttribute('data-client');
            let mobile = row.getAttribute('data-mobile');
            let jobID = row.getAttribute('data-jobID');
            let serviceName = row.getAttribute('data-serviceType');
            let brandName = row.getAttribute('data-brand');
            let model = row.getAttribute('data-model');
            let complaint = row.getAttribute('data-complaint');
            let remark = row.getAttribute('data-remark');
            let bag = row.getAttribute('data-bag');
            let adapter = row.getAttribute('data-adapter');
            let power_cabel = row.getAttribute('data-power_cabel');
            let serviceAmount = row.getAttribute('data-serviceAmount');
            let advanceAmount = row.getAttribute('data-advanceAmount');
            let orderAmount = row.getAttribute('data-orderAmount');

            let totalAmount = row.getAttribute('data-totalAmount');
            let balanceAmount = row.getAttribute('data-balanceAmount');
            let paidAmount = row.getAttribute('data-paidAmount');
            let discountAmount = row.getAttribute('data-discount');
            let mop = row.getAttribute('data-mop');
            let recievedAmount = row.getAttribute('data-recievedAmount');
            let givenAmount = row.getAttribute('data-givenAmount');

            let orderInfos = row.getAttribute('data-orderInfo');
let orders = JSON.parse(orderInfos);
let orderDetailsContainer = document.getElementById('order-details-container');

document.getElementById('order-details-container').innerHTML = '';

orders.forEach(order => {
    // Create a container for each order
    let orderRow = document.createElement('div');
    orderRow.classList.add('row', 'mb-4');

    // Product field
    let productField = `
        <div class="col-md-4">
            <label for="product" class="form-label">Select Product</label>
            <input type="text" list="productSuggestions" name="product[]" class="form-control" placeholder="Select Product" value="${order.product_info ? order.product_info.name : ''}" oninput="updateProductId(this)" readonly>
            <input type="hidden" name="product_id[]" class="product-id" value="${order.product_info ? order.product_info.id : ''}">
        </div>
    `;

    // Dealer field
    let dealerField = `
        <div class="col-md-4">
            <label for="dealer" class="form-label">Select Dealer</label>
            <input type="text" list="dealerSuggestions" name="dealer[]" class="form-control" placeholder="Select Dealer" value="${order.dealer_info ? order.dealer_info.name : ''}" oninput="updateDealerId(this)" readonly>
            <input type="hidden" name="dealer_id[]" class="dealer-id" value="${order.dealer_info ? order.dealer_info.id : ''}">
        </div>
    `;

    // Amount field
    let statusField = `
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <div class="input-group input-group-merge">
                <span 
                    class="badge status-badge" 
                      style="background-color: ${order.status_info ? order.status_info.color : ''};">
                          ${order.status_info ? order.status_info.name : ''}
                </span>
            </div>
        </div>
    `;

    // Append fields to the orderRow div
    orderRow.innerHTML = productField + dealerField + statusField;
    
    // Append the orderRow to the orderDetailsContainer
    orderDetailsContainer.appendChild(orderRow);
});



            // Populate modal fields
            document.getElementById('jobModalLabel').innerText = `Job ID: ${jobID}`;
            document.getElementById('id').value = id;
            document.getElementById('job-client').value = client;
            document.getElementById('job-mobile').value = mobile;
            document.getElementById('job-serviceName').value = serviceName;
            document.getElementById('job-brandName').value = brandName;
            document.getElementById('job-modelName').value = model;
            document.getElementById('job-complaint').value = complaint;
            document.getElementById('job-remark').value = remark;
            document.getElementById('job-serviceAmount').value = serviceAmount;
            document.getElementById('job-advanceAmount').value = advanceAmount;
            document.getElementById('job-orderAmount').value = orderAmount;

            document.getElementById('job-totalAmount').value = totalAmount;
            document.getElementById('job-balanceAmount').value = balanceAmount;
            document.getElementById('job-paidAmount').value = paidAmount;
            document.getElementById('job-discount').value = discountAmount;

            document.getElementById('job-mop').value = mop;
            document.getElementById('job-receivedAmount').value = recievedAmount;
            document.getElementById('job-givenAmount').value = givenAmount;

            // Set checkboxes based on data attributes (convert to boolean)
            document.getElementById('job-bag').checked = bag === '1';
            document.getElementById('job-adapter').checked = adapter === '1';
            document.getElementById('job-powerCable').checked = power_cabel === '1';

            const deliverGroup = document.getElementById('deliver-group');

            if (mop === '') { // Show Paid Amount input if status value is 3
              deliverGroup.classList.add('d-none');
              } 
              else { // Hide Paid Amount input for other status values
                deliverGroup.classList.remove('d-none');
              }

            const mopGroup = document.getElementById('mop-group');

              if (mop === 'Cash') { // Show Paid Amount input if status value is 3
                mopGroup.classList.remove('d-none');
              } 
              else { // Hide Paid Amount input for other status values
                mopGroup.classList.add('d-none');
              }
          

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('jobDeatilsModel'), {});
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
        
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Submit',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            customClass: {
                popup: 'modern-alert',
                confirmButton: 'modern-confirm',
                cancelButton: 'modern-cancel'
            },
            html: `
                <style>
                    #paymentDetails {
                        margin-top: 10px;
                    }
                    #cashDetails {
                        margin-top: 10px;
                    }
                </style>
                <div>
                    <input type="checkbox" id="directDelivery" value="1">
                    <label for="directDelivery"> Direct Delivery</label>
                </div>
                <div class="mb-4" id="paymentDetails" style="display: none;">
                
                    <label for="serviceAmount" class="form-label mt-3">Service Amount</label>
                    <input type="number" id="serviceAmount" class="form-control" placeholder="Enter service amount">
          
                    <label for="paidAmount" class="form-label mt-3">Paid Amount</label>
                    <input type="number" id="paidAmount" class="form-control" placeholder="Enter paid amount">
          
                <label for="paymentMethod" class="form-label mt-3">Payment Method</label>
                   <select id="paymentMethod" class="form-select">
                        <option value="">Select Payment Method</option>
                        <option value="G-Pay">GPay</option>
                        <option value="Cash">Cash</option>
                        <option value="Both">Both</option>
                    </select>
              
                    
                    <div class="mb-4" id="cashDetails" style="display: none;">
                      
                        <div id="bothDetails" style="display: none;">
                        <label for="gpayAmount" class="form-label mt-3">G-Pay Amount</label>
                        <input type="number" id="gpayAmount" class="form-control" placeholder="Enter received amount">
                        </div>
            
                     <label for="receivedAmount" class="form-label mt-3">Cash Amount</label>
                        <input type="number" id="receivedAmount" class="form-control" placeholder="Enter received amount">
            
                       <label for="givenAmount" class="form-label mt-3">Given Amount</label>
                        <input type="number" id="givenAmount" class="form-control" placeholder="Enter given amount">

                    </div>
                </div>
            `,
            didOpen: () => {
                $('#directDelivery').on('change', function () {
                    if ($(this).is(':checked')) {
                        $('#paymentDetails').slideDown();
                    } else {
                        $('#paymentDetails').slideUp();
                        $('#cashDetails').slideUp();
                        $('#bothDetails').slideUp();
                    }
                });

                $('#paymentMethod').on('change', function () {
                    if ($(this).val() === 'Cash') {
                        $('#cashDetails').slideDown();
                        $('#bothDetails').slideUp();
                    } 
                    else if($(this).val() === 'Both'){
                      $('#cashDetails').slideDown();
                      $('#bothDetails').slideDown();
                    }
                    else {
                        $('#cashDetails').slideUp();
                        $('#bothDetails').slideUp();
                    }
                });
            }
        }).then((result) => {
            if (result.isConfirmed) {
                showLoader();

                let directDelivery = $('#directDelivery').is(':checked') ? 1 : 0;
                let serviceAmount = $('#serviceAmount').val();
                let paidAmount = $('#paidAmount').val();
                let paymentMethod = $('#paymentMethod').val();
                let receivedAmount = $('#receivedAmount').val();
                let givenAmount = $('#givenAmount').val();
                let gpayAmount = $('#gpayAmount').val();
                
                const formData = $(this).serialize() +
                    `&directDelivery=${directDelivery}` +
                    `&serviceAmount=${serviceAmount}` +
                    `&paidAmount=${paidAmount}` +
                    `&paymentMethod=${paymentMethod}` +
                    `&receivedAmount=${receivedAmount}` +
                    `&givenAmount=${givenAmount}` +
                    `&gpayAmount=${gpayAmount}`;

                $.ajax({
                    url: "{{ route('job-create-sr') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        hideLoader();
                        if (response.success) {
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                        } else {
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                        }
                        setTimeout(() => location.reload(), 3000);
                    },
                    error: function (xhr) {
                        hideLoader();
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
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
        setTimeout(() => $('.progress-bar').css('width', '0%'), 50);
        setTimeout(() => $('#alertContainer').fadeOut(), 3000);
    }
});

</script>  
<script>
$(document).ready(function () {
    $('#job-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#jobDeatilsModel').modal('hide');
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
              showLoader();
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('job-update-sr') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            $('#jobDeatilsModel').modal('hide');
                            hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        } else {
                            $('#jobDeatilsModel').modal('hide');
                            hideLoader();
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            setTimeout(() => {
                                //location.reload();
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                        $('#jobDeatilsModel').modal('hide');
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
  var menuID = "{{ $menuID }}";
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('job-list-sr') }}?id=" + menuID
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
<script>
  function openStatusModal(jobId, status, remarks, service_amount, order_amount) {
    // Hide all conditional sections
    document.getElementById('paid-amount-group').classList.add('d-none');
    document.getElementById('service-amount-group').classList.add('d-none');
    document.getElementById('return-note-group').classList.add('d-none');

    // Clear previous values
    document.getElementById('job-id').value = jobId;
    document.getElementById('return_remark').value = remarks || '';
    document.getElementById('d-service-amount').value = service_amount || '';
    document.getElementById('order-amount').value = order_amount || '';

    $('#job-status').val(status).trigger('change');

    // Show the modal
    var modal = new bootstrap.Modal(document.getElementById('statusModal'), {});
    modal.show();
}
</script>
<script>
$(document).ready(function () {
    $('#status-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#statusModal').modal('hide');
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
              showLoader();
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('job-status-update-sr') }}",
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

@endsection

