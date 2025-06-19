@extends('layouts/contentNavbarLayout')
@section('title', 'Client')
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
            <p class="text-heading mb-1">Total Client</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$totalClientCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-account-multiple-outline  mdi-36px"></div>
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
            <p class="text-heading mb-1">Client</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$clientCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <div class="mdi mdi-account-outline mdi-36px scaleX-n1"></div>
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
            <p class="text-heading mb-1">Suplier/Dealer</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$suplierCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-truck-outline mdi-36px"></div>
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
            <p class="text-heading mb-1">Suplier/Client</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$suplierClientCount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi  mdi-handshake-outline mdi-36px"></div>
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
        <form method="GET" action="{{ route('client-list') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">

            <div class="col-md-5 user_plan">
                <select id="client_role" name="client_role" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Role</option>
                    @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ request('client_role') == $role->id ? 'selected' : '' }}>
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

<div class="card" style="margin-top: -10px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <a href="{{ route('export-stock-sr', [
                    'client_role' => request('client_role'),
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
             Add Client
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Name</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Client ID</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Email</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Mobile No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">GST No</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Role</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Menu</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Sub Menu</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Options</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated By</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created At</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientList as $index => $client)
            <!-- Main row -->
          
            <tr class="clickable-row" 
            data-id="{{ $client->id }}" 
            data-name="{{ $client->name }}" 
            data-userID="{{ $client->user_id}}" 
            data-email="{{ $client->email}}"
            data-roleID = "{{ $client->role_id }}"
            data-mobileNo = "{{ $client->mobile_no }}"
            data-address="{{ $client->address }}"
            data-first_name="{{ $client->first_name }}"
            data-last_name="{{ $client->last_name }}"
            data-gst_no="{{ $client->gst_no }}"
            data-company="{{ $client->company }}"
            data-contact_person="{{ $client->contact_person }}"
            data-contact_no="{{ $client->contact_no }}"
            data-billing_name="{{$client->billing_name}}"
            data-billing_mobile="{{$client->billing_mobile}}"
            data-billing_address="{{$client->billing_address}}"

            @foreach ( $client->bankInfo as $bank )
            data-bank-name = "{{ $bank->name }}"
            data-ac-no = "{{ $bank->ac_no }}"
            data-ifsc-code = "{{ $bank->ifsc }}"
            data-branch = "{{ $bank->branch }}"
            data-address-bank = "{{ $bank->address }}"
            data-bank-id = "{{ $bank->id }}"
            @endforeach
          >
            
            <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="mdi mdi-eye view-details" style="cursor:pointer;"></i>
                  
                  <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $client->id }}" data-type="user"></i>
              </div>

                </td> 
                <td style="text-align: center;">
                    {{ ($clientList->currentPage() - 1) * $clientList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">
                    <a href="#" 
                      onclick="handleClick(event, '{{ route('account-settings', ['id' => $client->id]) }}')" 
                      title="Edit" 
                      class="hover-link">
                        {{ $client->name }}
                    </a>
                </td>               
                 <td style="min-width: 150px; max-width: 100%;">{{ $client->user_id }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->email }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->mobile_no }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->gst_no }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->roleInfo->role }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->menuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->subMenuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->optionNames }}</td>
                <td style=" min-width: 150px; max-width: 100%;">
                    <span class="badge" style="background-color: {{ $client->statusInfo->color ?? "" }};">{{ $client->statusInfo->name ?? ""}}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->createdByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->created_at }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->updated_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


<!-- Pagination -->
@php
    $currentPage = $clientList->currentPage();
    $lastPage = $clientList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $clientList->firstItem() }}</strong> to <strong>{{ $clientList->lastItem() }}</strong> of <strong>{{ $clientList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $clientList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $clientList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $clientList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $clientList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $clientList->nextPageUrl() }}" aria-label="Next">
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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">Client Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf

          <!-- Client Details Section -->
          <div id="client-details-section">
                <h6>Client Details</h6>

                <!-- First Name and Last Name -->
                <div class="row mb-4">
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                      <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" aria-label="First Name" required />
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                      <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" aria-label="Last Name" required />
                    </div>
                  </div>
                </div>

                <!-- Mobile Number and Email -->
                <div class="row mb-4">
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                      <input type="text" class="form-control" id="mobile_no" name="mobile" 
                        placeholder="Mobile Number" aria-label="Mobile Number" required 
                        pattern="\d{10}" maxlength="10" minlength="10" title="Enter exactly 10 digits"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
                                          
                      </div>
                  </div>
                  <div class="col-md-6">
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

                <!-- GST Number -->
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-file-document"></i></span>
                      <input type="text" class="form-control" id="gst_no" name="gst_no" placeholder="GST NO" aria-label="GST NO" />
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

                <!-- Buttons -->
                <div class="row mb-4">
                  <div class="col-md-6">
                    <button type="button" id="toggle-contact-details" class="btn btn-primary w-100">Add Contact Person</button>
                  </div>
                  <div class="col-md-6">
                    <button type="button" id="toggle-bank-details" class="btn btn-primary w-100">Add Bank Details</button>
                  </div>
                </div>
              </div>



          <!-- Bank Details Section (Initially hidden) -->
          <div id="bank-details-section" style="display:none;">
              <h6>Bank Details</h6>
              
              <div class="row mb-4">
                <!-- Bank Name -->
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank"></i></span>
                    <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Bank Name" aria-label="Bank Name" />
                  </div>
                </div>
                <!-- Branch -->
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank-outline"></i></span>
                    <input type="text" class="form-control" id="branch" name="branch" placeholder="Branch" aria-label="Branch" />
                  </div>
                </div>
              </div>

              <div class="row mb-4">
                <!-- Account Number -->
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-numeric"></i></span>
                    <input type="text" class="form-control" id="ac_no" name="ac_no" placeholder="Account Number" aria-label="Account Number" />
                  </div>
                </div>
                <!-- IFSC Code -->
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank-transfer"></i></span>
                    <input type="text" class="form-control" id="ifsc" name="ifsc" placeholder="IFSC Code" aria-label="IFSC Code" />
                  </div>
                </div>
              </div>

              <div class="row mb-4">
                <!-- Bank Address -->
                <div class="col-md-12">
                  <label for="bank_address" class="form-label">Bank Address</label>
                  <textarea id="bank_address" name="bank_address" class="form-control" rows="3" placeholder="Enter Bank Address"></textarea>
                </div>
              </div>

              <!-- Button to toggle back to Client Details -->
              <button type="button" id="toggle-client-details" class="btn btn-secondary w-100">Back to Client Details</button>
          
            </div>

            <div id="contact-details-section" style="display:none;">
                <h6>Contact Person Details</h6>
                
                <div class="row mb-4">
                  <!-- Company Name -->
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-office-building"></i></span>
                      <input type="text" class="form-control" id="company" name="company" placeholder="Company Name" aria-label="Company Name" />
                    </div>
                  </div>
                </div>

                <div class="row mb-4">
                  <!-- Contact Person -->
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                      <input type="text" class="form-control" id="contact_person" name="contact_person" placeholder="Contact Person" aria-label="Contact Person" />
                    </div>
                  </div>
                  <!-- Contact Number -->
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                      <input type="text" class="form-control" id="contact_no" name="contact_no" placeholder="Contact Number" aria-label="Contact Number" />
                    </div>
                  </div>
                </div>
                <div class="row mb-4">
                  <!-- Contact Person -->
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                      <input type="text" class="form-control" id="billing_name" name="billing_name" placeholder="Billing Name" aria-label="Billing Name" />
                    </div>
                  </div>
                  <!-- Contact Number -->
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-phone-outline"></i></span>
                      <input type="text" class="form-control" id="billing_mobile" name="billing_mobile" 
    placeholder="Billing Mobile" aria-label="Billing Mobile"
    pattern="\d{10}" maxlength="10" minlength="10" title="Enter exactly 10 digits"
    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
                    </div>
                  </div>
                </div>
                <div class="row mb-4">
                <!-- Bank Address -->
                <div class="col-md-12">
                  <label for="billing_address" class="form-label">Billing Address</label>
                  <textarea id="billing_address" name="billing_address" class="form-control" rows="3" placeholder="Enter Billing Address"></textarea>
                </div>
              </div>
                <!-- Back to Client Details Button -->
                <button type="button" id="toggle-client-details1" class="btn btn-secondary w-100">Back to Client Details</button>
                   </form>
              </div>



      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="tenant-form">Submit</button>
      </div>
    </div>
  </div>
</div>
</div>

<div class="modal fade" id="clientModal" tabindex="-1" aria-labelledby="clientModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="clientModalLabel">Client Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="client-form">
          @csrf

          <div id="client-details-section-edit">
                <h6>Client Details</h6>
                <input type="hidden" class="form-control" id="client_id" name="client_id" value="" />
                <input type="hidden" class="form-control" id="name_edit" name="name" value="" />
                <!-- First Name and Last Name -->
                <div class="row mb-4">
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                      <input type="text" class="form-control" id="first_name_edit" name="first_name" placeholder="First Name" aria-label="First Name" value="" />
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                      <input type="text" class="form-control" id="last_name_edit" name="last_name" placeholder="Last Name" aria-label="Last Name" value="" />
                    </div>
                  </div>
                </div>

                <!-- Mobile Number and Email -->
                <div class="row mb-4">
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                      <input type="text" class="form-control" id="mobile_no_edit" name="mobile" 
                        placeholder="Mobile Number" aria-label="Mobile Number" required 
                        pattern="\d{10}" maxlength="10" minlength="10" title="Enter exactly 10 digits"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
                                          </div>
                  </div>
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-email"></i></span>
                      <input type="email" class="form-control" id="email_edit" name="email" placeholder="example@gmail.com" aria-label="example@gmail.com" value="" />
                    </div>
                  </div>
                </div>

                <!-- Role -->
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div>
                      <select id="role_edit" name="role" class="form-select text-capitalize" required>
                        <option value="" disabled selected>Select Role</option>
                        @foreach($roles as $role)
                          <option value="{{ $role->id }}">{{ $role->role }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>

                <!-- GST Number -->
                <div class="row mb-4">
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-file-document"></i></span>
                      <input type="text" class="form-control" id="gst_no_edit" name="gst_no" placeholder="GST NO" aria-label="GST NO" value="" />
                    </div>
                  </div>
                </div>

                <div class="row mb-4">
                <!-- Bank Address -->
                <div class="col-md-12">
                  <label for="address" class="form-label">Address</label>
                  <textarea id="address_edit" name="address" class="form-control" rows="3" placeholder="Enter Address"></textarea>
                </div>
              </div>
                <!-- Buttons -->
                <div class="row mb-4">
                  <div class="col-md-6">
                    <button type="button" id="toggle-contact-details-edit" class="btn btn-primary w-100">Contact Person</button>
                  </div>
                  <div class="col-md-6">
                    <button type="button" id="toggle-bank-details-edit" class="btn btn-primary w-100">Bank Details</button>
                  </div>
                </div>
              </div>



          <!-- Bank Details Section (Initially hidden) -->
          <div id="bank-details-section-edit" style="display:none;">
              <h6>Bank Details</h6>
              <input type="hidden" class="form-control" id="bank_id" name="bank_id" value="" />
              <div class="row mb-4">
                <!-- Bank Name -->
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank"></i></span>
                    <input type="text" class="form-control" id="bank_name_edit" name="bank_name" placeholder="Bank Name" aria-label="Bank Name" value="" />
                  </div>
                </div>
                <!-- Branch -->
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank-outline"></i></span>
                    <input type="text" class="form-control" id="branch_edit" name="branch" placeholder="Branch" aria-label="Branch" value="" />
                  </div>
                </div>
              </div>

              <div class="row mb-4">
                <!-- Account Number -->
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-numeric"></i></span>
                    <input type="text" class="form-control" id="ac_no_edit" name="ac_no" placeholder="Account Number" aria-label="Account Number" value="" />
                  </div>
                </div>
                <!-- IFSC Code -->
                <div class="col-md-6">
                  <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="mdi mdi-bank-transfer"></i></span>
                    <input type="text" class="form-control" id="ifsc_edit" name="ifsc" placeholder="IFSC Code" aria-label="IFSC Code" value="" />
                  </div>
                </div>
              </div>

              <div class="row mb-4">
                <!-- Bank Address -->
                <div class="col-md-12">
                  <label for="bank_address_edit" class="form-label">Bank Address</label>
                  <textarea id="bank_address_edit" name="bank_address" class="form-control" rows="3" placeholder="Enter Bank Address"></textarea>
                </div>
              </div>

              <!-- Button to toggle back to Client Details -->
              <button type="button" id="toggle-client-details-edit" class="btn btn-secondary w-100">Back to Client Details</button>
          
            </div>

            <div id="contact-details-section-edit" style="display:none;">
                <h6>Contact Person Details</h6>
                
                <div class="row mb-4">
                  <!-- Company Name -->
                  <div class="col-md-12">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-office-building"></i></span>
                      <input type="text" class="form-control" id="company_edit" name="company" placeholder="Company Name" aria-label="Company Name" value="" />
                    </div>
                  </div>
                </div>

                <div class="row mb-4">
                  <!-- Contact Person -->
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account"></i></span>
                      <input type="text" class="form-control" id="contact_person_edit" name="contact_person" placeholder="Contact Person" aria-label="Contact Person" value="" />
                    </div>
                  </div>
                  <!-- Contact Number -->
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
                      <input type="text" class="form-control" id="contact_no_edit" name="contact_no" placeholder="Contact Number" aria-label="Contact Number" value=""/>
                    </div>
                  </div>
                </div>
                <div class="row mb-4">
                  <!-- Contact Person -->
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                      <input type="text" class="form-control" id="billing_name_edit" name="billing_name" placeholder="Billing Name" aria-label="Billing Name" />
                    </div>
                  </div>
                  <!-- Contact Number -->
                  <div class="col-md-6">
                    <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-phone-outline"></i></span>
                      <input type="text" class="form-control" id="billing_mobile_edit" name="billing_mobile" 
    placeholder="Billing Mobile" aria-label="Billing Mobile" required 
    pattern="\d{10}" maxlength="10" minlength="10" title="Enter exactly 10 digits"
    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />                    
  </div>
                  </div>
                </div>
                <div class="row mb-4">
                <!-- Bank Address -->
                <div class="col-md-12">
                  <label for="billing_address_edit" class="form-label">Billing Address</label>
                  <textarea id="billing_address_edit" name="billing_address" class="form-control" rows="3" placeholder="Enter Billing Address"></textarea>
                </div>
              </div>

                <!-- Back to Client Details Button -->
                <button type="button" id="toggle-client-details1-edit" class="btn btn-secondary w-100">Back to Client Details</button>
                   </form>
              </div>



      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="client-form">Update</button>
      </div>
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
        document.getElementById('client_role').value = "0";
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
  document.getElementById('toggle-bank-details').addEventListener('click', function() {
    document.getElementById('client-details-section').style.display = 'none';
    document.getElementById('bank-details-section').style.display = 'block';
  });

  document.getElementById('toggle-client-details').addEventListener('click', function() {
    document.getElementById('bank-details-section').style.display = 'none';
    document.getElementById('client-details-section').style.display = 'block';
  });

  document.getElementById('toggle-contact-details').addEventListener('click', function() {
    document.getElementById('client-details-section').style.display = 'none';
    document.getElementById('contact-details-section').style.display = 'block';
  });

  document.getElementById('toggle-client-details1').addEventListener('click', function() {
    document.getElementById('contact-details-section').style.display = 'none';
    document.getElementById('client-details-section').style.display = 'block';
  });
</script>

<script>
  document.getElementById('toggle-bank-details-edit').addEventListener('click', function() {
    document.getElementById('client-details-section-edit').style.display = 'none';
    document.getElementById('bank-details-section-edit').style.display = 'block';
  });

  document.getElementById('toggle-client-details-edit').addEventListener('click', function() {
    document.getElementById('bank-details-section-edit').style.display = 'none';
    document.getElementById('client-details-section-edit').style.display = 'block';
  });

  document.getElementById('toggle-contact-details-edit').addEventListener('click', function() {
    document.getElementById('client-details-section-edit').style.display = 'none';
    document.getElementById('contact-details-section-edit').style.display = 'block';
  });

  document.getElementById('toggle-client-details1-edit').addEventListener('click', function() {
    document.getElementById('contact-details-section-edit').style.display = 'none';
    document.getElementById('client-details-section-edit').style.display = 'block';
  });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');

          
            let name = row.getAttribute('data-name');
            let email = row.getAttribute('data-email');
            let userID = row.getAttribute('data-userID');
            let id = row.getAttribute('data-id');
            let first_name = row.getAttribute('data-first_name');
            let last_name = row.getAttribute('data-last_name');
            let gst_no = row.getAttribute('data-gst_no');
            let address = row.getAttribute('data-address');

            let company = row.getAttribute('data-company');
            let contact_no = row.getAttribute('data-contact_no');
            let contact_person = row.getAttribute('data-contact_person');

            let roleID = row.getAttribute('data-roleID');
            let mobile = row.getAttribute('data-mobileNo');

            let billing_name = row.getAttribute('data-billing_name');
            let billing_mobile = row.getAttribute('data-billing_mobile');
            let billing_address = row.getAttribute('data-billing_address');


            let bank_name = row.getAttribute('data-bank-name');
            let ac_no = row.getAttribute('data-ac-no');
            let ifsc = row.getAttribute('data-ifsc-code');
            let branch = row.getAttribute('data-branch');
            let bank_address = row.getAttribute('data-address-bank');
            let bank_id = row.getAttribute('data-bank-id') || 0;

           document.getElementById('client_id').value = id;
           document.getElementById('name_edit').value = name;
            document.getElementById('first_name_edit').value = first_name;
            document.getElementById('last_name_edit').value = last_name;
            document.getElementById('email_edit').value = email;
            document.getElementById('mobile_no_edit').value = mobile;
            document.getElementById('role_edit').value = roleID;
            document.getElementById('gst_no_edit').value = gst_no;
            document.getElementById('address_edit').value = address;
            
            document.getElementById('bank_id').value = bank_id;
            document.getElementById('bank_name_edit').value = bank_name;
            document.getElementById('branch_edit').value = branch;
            document.getElementById('ac_no_edit').value = ac_no;
            document.getElementById('ifsc_edit').value = ifsc;
            document.getElementById('bank_address_edit').value = bank_address;

            document.getElementById('company_edit').value = company;
            document.getElementById('contact_person_edit').value = contact_person;
            document.getElementById('contact_no_edit').value = contact_no;

            document.getElementById('billing_name_edit').value = billing_name;
            document.getElementById('billing_mobile_edit').value = billing_mobile;
            document.getElementById('billing_address_edit').value = billing_address;

            
            
            var modal = new bootstrap.Modal(document.getElementById('clientModal'), {});
            modal.show();
        });
    });
});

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
                    url: "{{ route('client-create') }}",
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
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#client-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#client-form').on('submit', function (e) {
        e.preventDefault();
        $('#clientModal').modal('hide');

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
                    url: "{{ route('client-update') }}",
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

