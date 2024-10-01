@extends('layouts/contentNavbarLayout')

@section('content')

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
      <a href="{{ route('client-add') }}" class="btn btn-primary">
    Add Client
</a>

    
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
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Client ID</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Email</th>
                <th style="min-width: 150px; max-width: 100%; text-align: center;">Mobile No</th>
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
            data-role="{{ $client->roleInfo->role }}" 
            data-created="{{ $client->created_at }}" 
            data-updated="{{ $client->updated_at }}" 
            data-createdby="{{ $client->createdByInfo->name }}" 
            data-updatedby="{{ $client->updatedByInfo->name ?? "" }}" 
            data-menu="{{ json_encode($client->menu) }}" 
            data-subMenu="{{ json_encode($client->subMenu) }}"
            data-menuNames="{{ $client->menuNames }}"
            data-subMenuNames="{{ $client->subMenuNames }}"
            data-options="{{ json_encode($client->option) }}" 
            data-optionNames="{{ $client->optionNames }}"
            data-roleID = "{{ $client->role_id }}"
            data-mobileNo = "{{ $client->mobile_no }}"
            @foreach ( $client->bankInfo as $bank )
            data-bank-name = "{{ $bank->name }}"
            data-ac-no = "{{ $bank->ac_no }}"
            data-ifsc-code = "{{ $bank->ifsc }}"
            data-branch = "{{ $bank->branch }}"
            data-address = "{{ $bank->address }}"
            data-bank-id = "{{ $bank->id }}"
            data-bank-created_by = "{{ $bank->created_by }}"
            data-bank-created_at = "{{ $bank->created_at }}"
            data-bank-updated_by = "{{ $bank->update_by }}"
            data-updated_at = "{{ $bank->updated_at }}"
            @endforeach
          >
            
            <td>
            <div class="circle-btn">
                  <!-- Icon to view details -->
                  <i class="mdi mdi-eye view-details" style="cursor:pointer;" title="View"></i>

                  <!-- Conditional icons based on bank info -->
                  @if(!$client->bankInfo->isEmpty())
                      <!-- Bank icon and Account icon if bankInfo exists -->
                      <i class="mdi mdi-bank bank-icon" style="cursor:pointer;" title="Bank Details"></i>
                  @else
                      <!-- Add bank icon if bankInfo is empty -->
                      <i class="mdi mdi-plus-circle add-bank-icon" style="cursor:pointer;" title="Add Bank"></i>
                  @endif


                  <i class="mdi mdi-pencil" style="cursor:pointer;" title="Edit"></i>

                  <!-- Delete icon -->
                  <i class="mdi mdi-delete delete-icon" style="cursor:pointer;" title="Delete" onclick="deleteData('{{ $client->id }}', 'user')"></i>
              </div>

                </td> 
                <td style="text-align: center;">
                    {{ ($clientList->currentPage() - 1) * $clientList->perPage() + $index + 1 }} <!-- Pagination S.NO -->
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->user_id }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->email }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->mobile_no }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->roleInfo->role }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->menuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->subMenuNames }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->optionNames }}</td>
                <td style=" min-width: 150px; max-width: 100%;">
                    <span class="badge" style="background-color: {{ $client->statusInfo->color }};">{{ $client->statusInfo->name }}</span>
                </td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->createdByInfo->name }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->updatedByInfo->name ?? '' }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->created_at }}</td>
                <td style="min-width: 150px; max-width: 100%;">{{ $client->updated_at }}</td>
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
                                <select id="edit-role" name="edit-role" class="form-select text-capitalize w-100">
                                    <option value="" disabled selected>Select Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->role }}</option>
                                    @endforeach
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

            <!-- Pagination Links -->
            @foreach ($clientList->getUrlRange(1, $clientList->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $clientList->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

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
        <h5 class="modal-title" id="tenantRegistrationModalLabel">User Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="tenant-form">
          @csrf

          <!-- Client Details Section -->
          <div id="client-details-section">
            <h6>Client Details</h6>
            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-account-group"></i></span>
              <input type="text" class="form-control" id="name" name="name" placeholder="Client Name" aria-label="Client Name" required />
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-account-group"></i></span>
              <input type="text" class="form-control" id="client_id" name="client_id" placeholder="Client ID" aria-label="Client ID" required />
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-email"></i></span>
              <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" aria-label="example@gmail.com" required />
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-phone"></i></span>
              <input type="text" class="form-control" id="mobile_no" name="mobile_no" placeholder="Mobile Number" aria-label="Mobile Number" required />
            </div>

            <div class="mb-4">
              <label for="role" class="form-label">Select Roles</label>
              <select id="role" name="role" class="form-select text-capitalize w-100">
                <option value="" disabled selected>Select Role</option>
                @foreach($roles as $role)
                  <option value="{{ $role->id }}">{{ $role->role }}</option>
                @endforeach
              </select>
            </div>
            
            <!-- Button to toggle Bank Details -->
            <button type="button" id="toggle-bank-details" class="btn btn-info w-100">Add Bank Details</button>
          </div>

          <!-- Bank Details Section (Initially hidden) -->
          <div id="bank-details-section" style="display:none;">
            <h6>Bank Details</h6>
            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-bank"></i></span>
              <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Bank Name" aria-label="Bank Name" />
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-bank"></i></span>
              <input type="text" class="form-control" id="ac_no" name="ac_no" placeholder="Account Number" aria-label="Account Number" />
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-bank-transfer"></i></span>
              <input type="text" class="form-control" id="ifsc" name="ifsc" placeholder="IFSC Code" aria-label="IFSC Code" />
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-bank-transfer"></i></span>
              <input type="text" class="form-control" id="branch" name="branch" placeholder="Branch" aria-label="Branch" />
            </div>

            <div class="mb-4">
              <label for="bank_address" class="form-label">Bank Address</label>
              <textarea id="bank_address" name="bank_address" class="form-control" rows="3" placeholder="Enter Bank Address"></textarea>
            </div>
            <!-- Button to toggle back to Client Details -->
            <button type="button" id="toggle-client-details" class="btn btn-secondary w-100">Back to Client Details</button>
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

<div class="modal fade" id="bankModal" tabindex="-1" aria-labelledby="tenantRegistrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tenantRegistrationModalLabel">User Creations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="bank-form">
          @csrf

          <!-- Client Details Section -->
          <div id="client-details-section">
            <h6>Bank Details</h6>
            <input type="hidden" class="form-control" id="hidden-id" name="id" value="">
            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-bank"></i></span>
              <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Bank Name" aria-label="Bank Name" />
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-bank"></i></span>
              <input type="text" class="form-control" id="ac_no" name="ac_no" placeholder="Account Number" aria-label="Account Number" />
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-bank-transfer"></i></span>
              <input type="text" class="form-control" id="ifsc" name="ifsc" placeholder="IFSC Code" aria-label="IFSC Code" />
            </div>

            <div class="input-group input-group-merge mb-4">
              <span class="input-group-text"><i class="mdi mdi-bank-transfer"></i></span>
              <input type="text" class="form-control" id="branch" name="branch" placeholder="Branch" aria-label="Branch" />
            </div>

            <div class="mb-4">
              <label for="bank_address" class="form-label">Bank Address</label>
              <textarea id="bank_address" name="bank_address" class="form-control" rows="3" placeholder="Enter Bank Address"></textarea>
            </div>     
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="bank-form">Submit</button>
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
$('#editModal2').draggable({
  handle: '.modal-header'
});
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
            url: "{{ route('client-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  $('#tenantRegistrationModal').modal('hide');

                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('client-list') }}";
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
            let updatedBy = row.getAttribute('data-bank-updated_at');
            let createdAt = row.getAttribute('data-bank-created_at');
            let updatedAt = row.getAttribute('data-bank-updated_at');


            // Populate modal fields
            document.getElementById('modal-bank-name').innerText = name;
            document.getElementById('modal-ac-no').innerText = ac_no;
            document.getElementById('modal-ifsc-code').innerText = ifsc;
            document.getElementById('modal-branch').innerText = branch;
            document.getElementById('modal-address').innerText = address;

            document.getElementById('modal-createdby').innerText = createdBy;
            document.getElementById('modal-updatedby').innerText = updatedBy;
            document.getElementById('modal-created-at').innerText = createdAt;
            document.getElementById('modal-updated-at').innerText = updatedAt;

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
                  document.getElementById('modal-updatedby').innerText = response.data.created_by;
                  document.getElementById('modal-createdby').innerText = response.data.updated_by;
                  document.getElementById('modal-created-at').innerText = response.data.created_at;
                  document.getElementById('modal-updated-at').innerText = response.data.updated_at;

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
$(document).ready(function () {
    // Function to handle deletion
    function deleteData(id, type) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Send AJAX request to server for deletion
                $.ajax({
                    url: "{{ route('data-delete') }}", // Route to the deletion logic
                    type: 'GET', // Method type as per your route
                    data: {
                        id: id,
                        type: type,
                        _token: "{{ csrf_token() }}" // CSRF token
                    },
                    success: function (response) {
                        if (response.success) {
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');

                            // Optionally hide the modal if applicable
                            setTimeout(() => {
                                window.location.href = "{{ route('client-list') }}"; // Redirect after success
                            }, 3000);
                        } else {
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');

                            // Optionally reload the page after some time
                            setTimeout(() => {
                                // location.reload(); // Uncomment if you want to reload the page on failure
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');

                        // Optionally reload the page after error
                        setTimeout(() => {
                            // location.reload(); // Uncomment if you want to reload the page on error
                        }, 3000);
                    }
                });
            }
        });
    }

    // Function to show alerts
    function showAlert(message, alertType, iconClass) {
        $('#alertMessage').text(message); // Set the alert message
        $('#alertContainer').removeClass('alert-success alert-danger').addClass(alertType); // Add the appropriate alert type class
        $('#alertContainer').show(); // Show the alert container
        $('#alertContainer .icon-left i').attr('class', iconClass); // Set the icon

        // Progress bar animation
        $('.progress-bar').css('width', '100%');
        setTimeout(() => {
            $('.progress-bar').css('width', '0%');
        }, 50);

        // Hide the alert after 3 seconds
        setTimeout(() => {
            $('#alertContainer').fadeOut();
        }, 3000);
    }

    // This is where you attach the delete function to your delete icon
    // Assuming the delete icon is inside a foreach loop as shown in the previous example
    $('.delete-icon').on('click', function () {
        var id = $(this).data('id'); // Assuming you have stored the id in a data attribute
        var type = $(this).data('type'); // Assuming you have stored the type in a data attribute
        deleteData(id, type); // Call the delete function
    });
});
</script>

@endsection

