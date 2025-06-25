@extends('layouts/contentNavbarLayout')

@section('title', 'Settings')
@section('content')
<div class="col-xl-10  justify-content-center align-items-center" >
    <div class="card mb-4">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Basic Info</h5> <small class="text-muted float-end">App Settings</small>
      </div>
      <div class="card-body" style="width: 100%;">
        <form id="basic-info">
        @csrf
        <input class="form-control" type="hidden" id="id" name="id" value="{{ $settings->id ?? 0 }}" autofocus />

          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="name">Name</label>
            <div class="col-sm-8">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="name" name="name" value="{{ $settings->Name ?? '' }}" placeholder="John Doe" aria-label="John Doe" aria-describedby="basic-icon-default-fullname2" />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="company">Company</label>
            <div class="col-sm-8">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-company2" class="input-group-text"><i class="mdi mdi-office-building-outline"></i></span>
                <input type="text" id="company" name="company" class="form-control" value="{{ $settings->company ?? '' }}" placeholder="ACME Inc." aria-label="ACME Inc." aria-describedby="basic-icon-default-company2" />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="email">Email</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-email-outline"></i></span>
                <input type="text" id="email" name="email" class="form-control" value="{{ $settings->email ?? '' }}" placeholder="john.doe" aria-label="john.doe" aria-describedby="basic-icon-default-email2" />
                <span id="basic-icon-default-email2" class="input-group-text">@example.com</span>
              </div>
              <div class="form-text"> You can use letters, numbers & periods </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 form-label" for="phone">Phone No</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-phone2" class="input-group-text"><i class="mdi mdi-phone"></i></span>
                <input type="text" id="mobile" name="mobile" class="form-control phone-mask" value="{{ $settings->mobile ?? '' }}" placeholder="658 799 8941" aria-label="658 799 8941" aria-describedby="basic-icon-default-phone2" />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 form-label" for="website">Website</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-website" class="input-group-text"><i class="mdi mdi-earth"></i></span>
                <input type="text" id="website" name="website" class="form-control website-mask" value="{{ $settings->website ?? '' }}" placeholder="https://example.com" aria-label="https://example.com" aria-describedby="basic-icon-default-website" />
              </div>
            </div>
          </div>
          <div class="row mb-4">
    <label class="col-sm-2 form-label" for="youtube_link">YouTube Link</label>
    <div class="col-sm-6">
        <div class="input-group input-group-merge">
            <span id="basic-icon-default-youtube" class="input-group-text text-danger">
                <i class="mdi mdi-youtube"></i>
            </span>
            <input type="text" id="youtube_link" name="youtube_link" class="form-control website-mask" value="{{ $settings->youtube_link ?? '' }}" placeholder="https://youtube.com/..." aria-label="YouTube Link" aria-describedby="basic-icon-default-youtube" />
        </div>
    </div>
</div>
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary" form="basic-info">Send</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-----XXXXXXXXXX------->
  <div class="col-xl-10  justify-content-center align-items-center" >
  <div class="card mb-4">
      <h4 class="card-header">Logo Image</h4>
      <!-- Account -->
      <div class="card-body">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
        <div class="profile-image-wrapper">
        <img id="profile-image-preview" 
     src="{{ $settings && $settings->icon_path ? asset('profile_images/' . $settings->icon_path) : asset('imag/avatars/1.png') }}" 
     alt="Profile Image" 
     style="width: 130px; height: 130px;" />

        </div>        
        <div class="button-wrapper">
            <form id="profile-form" enctype="multipart/form-data">
                @csrf
                <!-- Hidden input to pass the user ID -->
                <input type="hidden" name="id" id="settings_id" value="{{ $settings->id ?? 0 }}">

                <!-- File input field -->
                <label for="upload" class="btn btn-primary me-2 mb-3" tabindex="0">
                    <span class="d-none d-sm-block">Upload Logo</span>
                    <i class="mdi mdi-tray-arrow-up d-block d-sm-none"></i>
                    <input type="file" id="upload" name="profile_image" class="account-file-input" hidden accept="image/png, image/jpeg" />
                </label>
                <div class="text-muted small">Allowed JPG, GIF or PNG. Max size of 800KB</div>
            </form>
        </div>

        </div>
      </div>
      
      <!-- /Account -->
    </div>
    </div> <!-----XXXXXXXXXX------->
   <div class="col-xl-10  justify-content-center align-items-center" >
    <div class="card mb-4">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Basic with Icons</h5> <small class="text-muted float-end">Prefix & Suffix</small>
      </div>
      <div class="card-body" style="width: 100%;">
        <form id="prefix-suffix">
          @csrf
        <input type="hidden" name="id" id="settings_id-2" value="{{ $settings->id ?? 0 }}">
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Estimation Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="est_prefix" value="{{ $settings->estimation_prefix ?? '' }}" placeholder="AKC/EST/" aria-label="" aria-describedby="basic-icon-default-fullname2" />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Estimation Suffix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="est_suffix" value="{{ $settings->estimation_sufix ?? '' }}" placeholder="/24-25"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">PreInvoice Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="pre_inv_prefix" value="{{ $settings->preinvoice_prefix ?? '' }}" placeholder="AKC/PI/" aria-label="" aria-describedby="basic-icon-default-fullname2" />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">PreInvoice Suffix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="pre_inv_suffix" value="{{ $settings->preinvoice_sufix ?? '' }}" placeholder="/24-25"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Invoice Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="inv_prefix" value="{{ $settings->invoice_prefix ?? '' }}" placeholder="AKC/Inv/"  />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Invoice Suffix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="inv_suffix" value="{{ $settings->invoice_sufix ?? '' }}" placeholder="/24-25"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Purchase Return Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="purchase_return_prefix" value="{{ $settings->purchase_return_prefix ?? '' }}" placeholder="SR"  />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Purchase Return Suffix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="purchase_return_suffix" value="{{ $settings->purchase_return_suffix ?? '' }}" placeholder="/24-25"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Purchase Order Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="purchase_order_prefix" value="{{ $settings->purchase_order_prefix ?? '' }}" placeholder="SR"  />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Purchase Order Suffix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="purchase_order_suffix" value="{{ $settings->purchase_order_suffix ?? '' }}" placeholder="/24-25"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Open Invoice Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="sales_open_prefix" value="{{ $settings->sales_open_prefix ?? '' }}" placeholder="SR"  />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Open Invoice Suffix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="sales_open_suffix" value="{{ $settings->sales_open_suffix ?? '' }}" placeholder="/24-25"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Job Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="job_prefix" value="{{ $settings->job_prefix ?? '' }}" placeholder="JB"  />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Purchase Prefix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="purchase_prefix" value="{{ $settings->purchase_prefix ?? '' }}" placeholder="PR"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Order Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="order_prefix" value="{{ $settings->order_prefix ?? '' }}" placeholder="OR"  />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Profit %</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-percent"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" name="gst_percentage" value="{{ $settings->gst_percentage ?? '' }}" placeholder="5"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
              <!-- Invoice Count -->
              <label class="col-sm-2 col-form-label" for="invoice_count">Invoice Count</label>
              <div class="col-sm-4">
                  <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-file-document-outline"></i></span>
                      <input type="text" class="form-control" id="invoice_count" name="invoice_count" value="{{ $settings->invoice_count ?? '' }}" placeholder="0" />
                  </div>
              </div>

              <!-- Job Count -->
              <label class="col-sm-2 col-form-label" for="job_count">Job Count</label>
              <div class="col-sm-4">
                  <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-briefcase-outline"></i></span>
                      <input type="text" class="form-control" id="job_count" name="job_count" value="{{ $settings->job_count ?? '' }}" placeholder="0" />
                  </div>
              </div>
          </div>
          <div class="row mb-4">
              <!-- Invoice Count -->
              <label class="col-sm-2 col-form-label" for="purchase_return_count">Purchase Return Count</label>
              <div class="col-sm-4">
                  <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-file-document-outline"></i></span>
                      <input type="text" class="form-control" id="purchase_return_count" name="purchase_return_count" value="{{ $settings->purchase_return_count ?? '' }}" placeholder="0" />
                  </div>
              </div>

              <label class="col-sm-2 col-form-label" for="purchase_order_count">Purchase Order Count</label>
              <div class="col-sm-4">
                  <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-file-document-outline"></i></span>
                      <input type="text" class="form-control" id="purchase_order_count" name="purchase_order_count" value="{{ $settings->purchase_order_count ?? '' }}" placeholder="0" />
                  </div>
              </div>
              
          </div>
          <div class="row mb-4">
              <!-- Invoice Count -->
              <label class="col-sm-2 col-form-label" for="sales_open_count">Open Invoice Count</label>
              <div class="col-sm-4">
                  <div class="input-group input-group-merge">
                      <span class="input-group-text"><i class="mdi mdi-file-document-outline"></i></span>
                      <input type="text" class="form-control" id="sales_open_count" name="sales_open_count" value="{{ $settings->sales_open_count ?? '' }}" placeholder="0" />
                  </div>
              </div>
          </div>
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary" form="prefix-suffix">Send</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!------ xxxx -->

  <div class="col-xl-10  justify-content-center align-items-center" >
    <div class="card mb-4">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">App Theme</h5> <small class="text-muted float-end">Theme Colors</small>
      </div>
      <div class="card-body" style="width: 100%;">
        <form id="theme">
          @csrf
        <input type="hidden" name="id" id="settings_id-2" value="{{ $theme->id ?? 0 }}">
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Primary Color</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
              <span id="input-group-text" class="input-group-text"><i class="mdi mdi-brush-outline"></i></span>
              <input type="color" class="form-control form-control-color" id="primary_color" name="primary_color" value="{{ $theme->primaryColor ?? '' }}" aria-label="Status Color">
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Hover Color</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
              <span id="input-group-text" class="input-group-text"><i class="mdi mdi-brush-outline"></i></span>
              <input type="color" class="form-control form-control-color" id="hover_color" name="hover_color" value="{{ $theme->hoverColor ?? '' }}" aria-label="Status Color">
              </div>
            </div>
          </div>
          <div class="row mb-4">
          <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Focus Color</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
              <span id="input-group-text" class="input-group-text"><i class="mdi mdi-brush-outline"></i></span>
              <input type="color" class="form-control form-control-color" id="focus_color" name="focus_color" value="{{ $theme->focusColor ?? '' }}" aria-label="Status Color">
              </div>
            </div>
            </div>
          <div class="row mb-4">
          <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Text Color</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
              <span id="input-group-text" class="input-group-text"><i class="mdi mdi-brush-outline"></i></span>
              <input type="color" class="form-control form-control-color" id="text_color" name="text_color" value="{{ $theme->textColor ?? '' }}" aria-label="Status Color">
              </div>
            </div>
          </div>
          
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary" form="theme">Send</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

<!-- Alert container -->
@include('content.alert.alert')

@endsection
@section('page-script')
<script>
$(document).ready(function () {
    $('#basic-info').on('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Confirmation',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'No, cancel!',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                
                // Serialize the form data and append the temp and templateName
                const formData = $(this).serialize();
                showLoader();

                // Make the AJAX request
                $.ajax({
                    url: "{{ route('basicInfo-update') }}",  // Make sure this route is correct
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                          hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                window.location.href = "{{ route('app-settings') }}"; // Redirect after 3 seconds
                            }, 3000);
                        } else {
                          hideLoader()
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            setTimeout(() => {
                                location.reload(); // Redirect after 3 seconds
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                      hideLoader();
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                        setTimeout(() => {
                                location.reload(); // Redirect after 3 seconds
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

    // Show alert function
    function showAlert(message, alertType, iconClass) {
        $('#alertMessage').text(message);
        $('#alertContainer').removeClass('alert-success alert-danger').addClass(alertType);
        $('#alertContainer').show();
        $('#alertContainer .icon-left i').attr('class', iconClass);

        // Reset progress bar animation
        $('.progress-bar').css('width', '100%');
        setTimeout(() => {
            $('.progress-bar').css('width', '0%');
        }, 50);

        // Hide the alert after 3 seconds
        setTimeout(() => {
            $('#alertContainer').fadeOut();
        }, 3000);
    }
});
</script>
<script>
$(document).ready(function () {
    // Trigger form submission automatically when a file is selected
    $('#upload').on('change', function () {
        if (this.files.length > 0) {
            const file = this.files[0];
            
            // Check if the selected file is an image
            if (file && file.type.match('image.*')) {
                const reader = new FileReader();
                
                // Set up the FileReader to update the image preview
                reader.onload = function (e) {
                    // Update the src of the image preview
                    $('#profile-image-preview').attr('src', e.target.result);
                };
                
                // Read the file as a Data URL
                reader.readAsDataURL(file);
                
                // Prepare FormData for submission
                let formData = new FormData($('#profile-form')[0]); // FormData includes the file and hidden user_id field
                showLoader();
                // Perform AJAX request
                $.ajax({
                    url: "{{ route('settings-profile-update') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,  // Important for FormData
                    contentType: false,  // Important for FormData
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
                        }
                    },
                    error: function (xhr, status, error) {
                      hideLoader();
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                    }
                });
            } else {
              hideLoader();
                showAlert('Please select a valid image file (JPEG, PNG).', 'alert-danger', 'mdi mdi-alert-outline');
            }
        }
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
    $('#theme').on('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Confirmation',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'No, cancel!',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                
                // Serialize the form data and append the temp and templateName
                const formData = $(this).serialize();

                showLoader();
                // Make the AJAX request
                $.ajax({
                    url: "{{ route('theme-update') }}",  // Make sure this route is correct
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                          hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                window.location.href = "{{ route('app-settings') }}"; // Redirect after 3 seconds
                            }, 3000);
                        } else {
                          hideLoader();
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                        }
                    },
                    error: function (xhr, status, error) {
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

    // Show alert function
    function showAlert(message, alertType, iconClass) {
        $('#alertMessage').text(message);
        $('#alertContainer').removeClass('alert-success alert-danger').addClass(alertType);
        $('#alertContainer').show();
        $('#alertContainer .icon-left i').attr('class', iconClass);

        // Reset progress bar animation
        $('.progress-bar').css('width', '100%');
        setTimeout(() => {
            $('.progress-bar').css('width', '0%');
        }, 50);

        // Hide the alert after 3 seconds
        setTimeout(() => {
            $('#alertContainer').fadeOut();
        }, 3000);
    }
});
</script>
<script>
$(document).ready(function () {
    $('#prefix-suffix').on('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Confirmation',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'No, cancel!',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                
                // Serialize the form data and append the temp and templateName
                const formData = $(this).serialize();

                showLoader();
                // Make the AJAX request
                $.ajax({
                    url: "{{ route('prefix-suffix-update') }}",  // Make sure this route is correct
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                          hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                window.location.href = "{{ route('app-settings') }}"; // Redirect after 3 seconds
                            }, 3000);
                        } else {
                          hideLoader();
                            showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
                            setTimeout(() => {
                                location.reload(); // Redirect after 3 seconds
                            }, 3000);
                        }
                    },
                    error: function (xhr, status, error) {
                      hideLoader();
                        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
                        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
                        setTimeout(() => {
                                location.reload(); // Redirect after 3 seconds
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
    // Show alert function
    function showAlert(message, alertType, iconClass) {
        $('#alertMessage').text(message);
        $('#alertContainer').removeClass('alert-success alert-danger').addClass(alertType);
        $('#alertContainer').show();
        $('#alertContainer .icon-left i').attr('class', iconClass);

        // Reset progress bar animation
        $('.progress-bar').css('width', '100%');
        setTimeout(() => {
            $('.progress-bar').css('width', '0%');
        }, 50);

        // Hide the alert after 3 seconds
        setTimeout(() => {
            $('#alertContainer').fadeOut();
        }, 3000);
    }
});
</script>
@endsection