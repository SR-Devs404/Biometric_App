@extends('layouts/contentNavbarLayout')
@section('title', 'Entry List')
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
  <!-- Net Amount -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Net Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$netAmount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-primary rounded">
              <div class="mdi mdi-currency-inr mdi-36px"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Due Amount -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Due Amount</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$dueAmount}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-warning rounded">
              <div class="mdi mdi-credit-card-off mdi-36px scaleX-n1"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Due -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">Due</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$due}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-danger rounded">
              <div class="mdi mdi-alert-circle mdi-36px"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- In Order -->
  <div class="col-sm-6 col-xl-3 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="me-1">
            <p class="text-heading mb-1">In Order</p>
            <div class="d-flex align-items-center">
              <h4 class="mb-1 me-2">{{$inOrder}}</h4>
            </div>
          </div>
          <div class="avatar">
            <div class="avatar-initial bg-label-success rounded">
              <div class="mdi mdi-truck mdi-36px"></div>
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


<!-- Add margin to create space between the filters and the export/search/add section -->
<div class="card" style="margin-top: -50px;">
    <div class="card-header border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Filters Heading -->
            <h6 class="card-title mb-0">Filters</h6>
        </div>
        <form method="GET" action="{{ route('laptopEntry-list') }}" id="filterForm">
            <div class="d-flex justify-content-between align-items-center row pt-4 pb-2 gap-4 gap-md-0 gx-5">
            <input type="hidden" id="filter_menu_id" name="id" value="{{ $menuID }}">
            <div class="col-md-5 user_plan">
                <select id="entryName" name="entryName" class="form-select text-capitalize" onchange="this.form.submit()">
                    <option value="0">Select Name</option>
                    @foreach($entryList as $entry)
                            <option value="{{ $entry->id }}" {{ request('entryName') == $entry->id ? 'selected' : '' }}>
                                {{ $entry->name }}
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

      <button type="button" class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#tenantRegistrationModal">
             New Entry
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Order Date</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Category</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Note</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Status</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Created By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entryList as $index => $entrylt)
            <!-- Main row -->
          
            <tr class="clickable-row"
             data-id="{{ $entrylt->id }}" 
            data-name="{{$entrylt->name}}" 
            data-order_date="{{$entrylt->order_date}}" 
            data-recived_date="{{$entrylt->recived_date}}" 
            data-category="{{$entrylt->category}}"            
            data-mft="{{$entrylt->mft}}"
            data-Adv_amt="{{$entrylt->Adv_amt}}"
            data-Adv_date="{{$entrylt->Adv_date}}"
            data-net_amt="{{$entrylt->net_amt}}"
            data-final_pay="{{$entrylt->final_pay}}"
            data-note="{{$entrylt->note}}"
            data-status="{{$entrylt->status }}"
            data-createdby="{{ $entrylt->userInfo->name ?? "" }}" 
            data-created="{{ $entrylt->created_at }}" 
            data-updated="{{ $entrylt->updated_at }}" 
            data-updatedby="{{ $entrylt->updatedByInfo->name ?? "" }}">
            <td>
                    <div class="circle-btn">
                        <i class="mdi mdi-eye view-details" style="cursor:pointer;" title="View"></i>
                        <i class="mdi mdi-plus-circle add-details" style="cursor:pointer;" title="Add Laptop"></i>
                        <i class="mdi mdi-plus-circle addBank-details" style="cursor:pointer;" title="Add Account Details"></i>
                        @if (auth()->user()->id == 1)
                        <i class="hover-link mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" data-id="{{ $entrylt->id }}" data-type="laptopEntry"></i>
                        @endif
                    </div>
                </td> 
                <td style="text-align: center;">
                    {{ ($entryList->currentPage() - 1) * $entryList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ \Carbon\Carbon::parse($entrylt->order_date)->format($settings->dateFormate) }}  </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->category }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->note }}</td>
                <td style=" min-width: 150px; max-width: 100%;">
                    <span class="badge" style="background-color: {{ $entrylt->statusInfo->color ?? '' }};">{{ $entrylt->statusInfo->name ?? '' }}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $entrylt->userInfo->name ?? '' }}</td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</div>
<!-- Pagination -->
@php
    $currentPage = $entryList->currentPage();
    $lastPage = $entryList->lastPage();
    $start = max(1, $currentPage - 4); // Ensure the first page starts correctly
    $end = min($lastPage, $start + 9); // Limit to 10 pages
@endphp

<div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">
    <div>
        Showing <strong>{{ $entryList->firstItem() }}</strong> to <strong>{{ $entryList->lastItem() }}</strong> of <strong>{{ $entryList->total() }}</strong> entries
    </div>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <!-- Previous Page Link -->
            <li class="page-item {{ $entryList->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $entryList->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <!-- Pagination Links (Limited to 10) -->
            @for ($page = $start; $page <= $end; $page++)
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $entryList->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            <li class="page-item {{ $entryList->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $entryList->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

</div>
<!--  Registration Modal -->
<div class="modal fade" id="tenantRegistrationModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">New Entry</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf
          <!-- Product Name -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-package-variant"></i></span>
            <input type="text" class="form-control" id="entry_name" name="entry_name" placeholder="Entry Name" aria-label="Entry Name" required />
          </div>

          <!-- Order Date -->
          <div class="form-floating form-floating-outline mb-4">
          <input class="form-control" type="date" id="order_date" name="order_date" />
          <label for="order_date">Date</label>
        </div>          

          <!-- Category -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-format-list-bulleted"></i></span>
            <select id="categoryid" name="categoryid" class="form-select text-capitalize" required>
              <option value="" disabled selected>Select Type</option>
              @foreach($productCategory as $pdtCategory)
                <option value="{{ $pdtCategory->name }}">{{ $pdtCategory->name }}</option>
              @endforeach
            </select>
          </div>
           <!-- Price -->
          <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-currency-inr"></i></span>
            <input type="text" class="form-control" id="Adv_amt" name="Adv_amt" placeholder="Advance Amount" />
          </div>

          <!-- NOte -->
          <div class="form-floating form-floating-outline mb-4">
          <textarea class="form-control h-px-100" id="note" name="note" placeholder="Comments here..."></textarea>
          <label for="note"> textarea</label>
        </div>

           <!-- Status -->
           <div class="input-group input-group-merge mb-4">
            <span id="input-group-text" class="input-group-text"><i class="mdi mdi-format-list-bulleted"></i></span>
            <select id="statusid" name="statuid" class="form-select text-capitalize" required>
              <option value="" disabled selected>Select Type</option>
              @foreach($statusList as $stList)
                <option value="{{ $stList->id }}">{{ $stList->name }}</option>
              @endforeach
            </select>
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


<!-- Update Model ---->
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
              <label for="name_edit" class="form-label">Name</label>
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
</div>

<!-- Add Laptop Model -->
 
<div class="modal fade" id="laptopEntryModal" tabindex="-1" aria-labelledby="laptopEntryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="laptopEntryModalLabel">New Laptop</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="laptop-entry-form">
          @csrf
          <!-- Product Name -->
          <input type="hidden" class="form-control" id="entry_id" name="id" value="0" required />

        <div class="form-floating form-floating-outline mb-4">
          <input class="form-control" type="date" id="order_date" name="order_date" />
          <label for="order_date">Date</label>
        </div>

         <div id="product-rows">
            <div class="row mb-4 align-items-end">
              <div class="col-md-2">
              <label for="laptop_name_add" class="form-label">Laptop Name</label>
                <input type="text" list="laptopSuggestions" id="laptop_name_add" name="name[]" class="form-control" placeholder="Laptop Name">
              </div>
              <div class="col-md-3">
              <label for="sno_add" class="form-label">Serial No</label>
                <input type="text" class="form-control sno-add" id="sno_add" name="sno[]" placeholder="Serial No"/>
              </div>
              <div class="col-md-3">
              <label for="configuration_add" class="form-label">Configuration</label>
                <input type="text" class="form-control configuration-add" id="configuration_add" name="configuration[]" placeholder="Configuration"/>
              </div>
              <div class="col-md-3">
              <label for="note_add" class="form-label">Note</label>
                <input type="text" class="form-control note-add" id="note_add" name="note[]" placeholder="Note"/>
                
              </div>
              
              <div class="col-md-1 d-flex justify-content-between align-items-center"  style="padding-left: 6px;">
                <button type="button" class="btn btn-outline-primary btn-lm me-1" onclick="addProductRow()">+</button>
              </div>
            </div>
          </div>

          <datalist id="laptopSuggestions">
            @foreach($laptops as $laptop)
              <option  value="{{ $laptop->name }}"></option>
            @endforeach
          </datalist>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="laptop-entry-form">Update</button>
      </div>
    </div>
  </div>
</div>

<!-- Add Bank Details Model -->
 
<div class="modal fade" id="EntryBankModal" tabindex="-1" aria-labelledby="EntryBankModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="EntryBankModalLabel">Account Debit Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="bank-entry-form">
          @csrf
          <!-- Product Name -->
          <input type="hidden" class="form-control" id="bank_entry_id" name="id" value="0" required />
          <input type="hidden" class="form-control" id="accountMode" name="accountMode" value="Debit" required />
          <input type="hidden" class="form-control" id="type" name="type" value="1" required />
       
         <div id="bank-rows">
            <div class="row mb-4 align-items-end">
              <div class="col-md-2">
              <label for="payDate-add" class="form-label">Date</label>
              <input class="form-control" type="date" id="payDate-add" name="payDate[]" />
                  </div>
              <div class="col-md-2">
              <label for="laptop_name_add" class="form-label">User</label>
                <input type="text" list="laptopSuggestions" id="payUser-add" name="payUser[]" class="form-control" placeholder="User">
             
               </div>
              <div class="col-md-2">
              <label for="payMode-add" class="form-label">Payment Mode</label>
                <input type="text" class="form-control payMode-add" id="payMode-add" name="payMode[]" placeholder="Payment Mode"/>
              </div>
              <div class="col-md-2">
              <label for="amount-add" class="form-label">Amount</label>
                <input type="text" class="form-control amount-add" id="amount-add" name="amount[]" placeholder="Amount"/>
              </div>
              <div class="col-md-2">
              <label for="note_add" class="form-label">Note</label>
                <input type="text" class="form-control note-add" id="note_add" name="note[]" placeholder="Note"/>
                
              </div>
              
              <div class="col-md-1 d-flex justify-content-between align-items-center"  style="padding-left: 6px;">
                <button type="button" class="btn btn-outline-primary btn-lm me-1" onclick="addbankRow()">+</button>
              </div>
            </div>
          </div>

          <datalist id="laptopSuggestions">
            @foreach($laptops as $laptop)
              <option  value="{{ $laptop->name }}"></option>
            @endforeach
          </datalist>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="bank-entry-form">Update</button>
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
        document.getElementById('entryName').value = "0";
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

function addProductRow() {
  const newRow = document.createElement('div');
  newRow.classList.add('row', 'mb-4', 'align-items-end');
  newRow.innerHTML = `
      <div class="col-md-2">
                <input type="text" list="laptopSuggestions" id="laptop_name_add" name="name[]" class="form-control" placeholder="Laptop Name">
                <input type="hidden" name="laptop_id_add[]" class="laptop-id-add">
              </div>
              <div class="col-md-3">
                <input type="text" class="form-control sno-add" id="sno_add" name="sno[]" placeholder="Serial No"/>
              </div>
              <div class="col-md-3">
                <input type="text" class="form-control configuration-add" id="configuration_add" name="configuration[]" placeholder="Configuration"/>
              </div>
              <div class="col-md-3">
                <input type="text" class="form-control note-add" id="note_add" name="note[]" placeholder="Note"/>
                
              </div>
      
      <div class="col-md-1 d-flex justify-content-between align-items-center"  style="padding-left: 6px;">
                <button type="button" class="btn btn-outline-primary btn-sm me-1" onclick="addProductRow()">+</button>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeProductRow(this)">-</button>
      </div>
  `;
  document.getElementById('product-rows').appendChild(newRow);
}
function removeProductRow(button) {
  button.closest('.row').remove();
}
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
    document.querySelectorAll('.add-details').forEach(item => {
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
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.addBank-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');
            
            let id = row.getAttribute('data-id');

            document.getElementById('bank_entry_id').value = id;
            
            var modal = new bootstrap.Modal(document.getElementById('EntryBankModal'), {});
            modal.show();
        });
    });


});

</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(item => {
        item.addEventListener('click', function () {
            let row = this.closest('tr');
            
            // Get data from row attributes
            let entryName = row.getAttribute('data-name');           
            let recived_date = row.getAttribute('data-recived_date');
            let mft = row.getAttribute('data-mft');
            let Adv_amt = row.getAttribute('data-Adv_amt');
            let Adv_date = row.getAttribute('data-Adv_date');
            let net_amt = row.getAttribute('data-net_amt');
            let final_pay = row.getAttribute('data-final_pay');   
            let note = row.getAttribute('data-note'); 
            let createdBy = row.getAttribute('data-createdby');        
            let createdAt = row.getAttribute('data-created');
            let updatedAt = row.getAttribute('data-updated');
            let updatedBy = row.getAttribute('data-updatedby');
            let status_id=row.getAttribute('data-status');
            let order_date =row.getAttribute('data-order_date');
            let id = row.getAttribute('data-id');

            // Populate modal fields  Test
          // alert(net_amt);
            document.getElementById('name_edit').value = entryName;
            document.getElementById('id').value = id;
            document.getElementById('recived_date_edit').value = recived_date; 
            document.getElementById('mft_edit').value = mft;                     
            document.getElementById('Adv_amt_edit').value = Adv_amt; 
            document.getElementById('Adv_date_edit').value = Adv_date; 
            document.getElementById('net_amt_edit').value = net_amt;
            document.getElementById('final_pay_edit').value = final_pay;
            document.getElementById('old_note_edit').value = note;
            document.getElementById('createdBy_edit').value = createdBy;
            document.getElementById('createdAt_edit').value = createdAt;
            document.getElementById('updatedBy_edit').value = updatedBy;
            document.getElementById('updatedAt_edit').value = updatedAt;
            document.getElementById('statusid_edit').value=status_id;
            document.getElementById('order_date_edit').value=order_date;
            


            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('productModal'), {});
            modal.show();
        });
    });


});

</script>
<script>
  
    window.routes = {
        dataDelete: "{{ route('data-delete') }}",
        clientList: "{{ route('laptopEntry-list') }}",
    };
    csrfToken = "{{ csrf_token() }}";  // Corrected the variable name
</script>
<script>
$(document).ready(function () {
    // Prevent form submission on Enter key press
    $('#laptop-entry-form').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#laptop-entry-form').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        $('#laptopEntryModal').modal('hide');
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
                    url: "{{ route('laptop-add-sr') }}",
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


<script>
$(document).ready(function () {
    $('#tenant-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('laptopEntry-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route( 'laptopEntry-list') }}";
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
    $('#laptop-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('laptopEntry-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#laptopRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route( 'laptopEntry-list') }}";
          }, 3000);
        } else {
          $('#laptopRegistrationModal').modal('hide');
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          // location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#laptopRegistrationModal').modal('hide');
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
    $('#product-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('laptopEntry-update') }}",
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

