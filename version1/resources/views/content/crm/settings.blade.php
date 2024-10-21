@extends('layouts/contentNavbarLayout')

@section('title', 'Settings')
@section('content')
<div class="col-xl-10  justify-content-center align-items-center" >
    <div class="card mb-4">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Basic with Icons</h5> <small class="text-muted float-end">Merged input group</small>
      </div>
      <div class="card-body" style="width: 100%;">
        <form>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Name</label>
            <div class="col-sm-8">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" placeholder="John Doe" aria-label="John Doe" aria-describedby="basic-icon-default-fullname2" />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-company">Company</label>
            <div class="col-sm-8">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-company2" class="input-group-text"><i class="mdi mdi-office-building-outline"></i></span>
                <input type="text" id="basic-icon-default-company" class="form-control" placeholder="ACME Inc." aria-label="ACME Inc." aria-describedby="basic-icon-default-company2" />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-email">Email</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-email-outline"></i></span>
                <input type="text" id="basic-icon-default-email" class="form-control" placeholder="john.doe" aria-label="john.doe" aria-describedby="basic-icon-default-email2" />
                <span id="basic-icon-default-email2" class="input-group-text">@example.com</span>
              </div>
              <div class="form-text"> You can use letters, numbers & periods </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 form-label" for="basic-icon-default-phone">Phone No</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-phone2" class="input-group-text"><i class="mdi mdi-phone"></i></span>
                <input type="text" id="basic-icon-default-phone" class="form-control phone-mask" placeholder="658 799 8941" aria-label="658 799 8941" aria-describedby="basic-icon-default-phone2" />
              </div>
            </div>
          </div>
          
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Send</button>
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
           <img id="profile-image-preview"  alt="Profile Image" style="width: 130px; height: 130px;" />
        </div>        
        <div class="button-wrapper">
            <form id="profile-form" enctype="multipart/form-data">
                @csrf
                <!-- Hidden input to pass the user ID -->
                <input type="hidden" name="id" id="user_id" value="">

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
        <h5 class="mb-0">Basic with Icons</h5> <small class="text-muted float-end">Merged input group</small>
      </div>
      <div class="card-body" style="width: 100%;">
        <form>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Estimation Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" placeholder="AKC/EST/" aria-label="" aria-describedby="basic-icon-default-fullname2" />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Estimation Suffix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" placeholder="/24-25"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">PreInvoice Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" placeholder="AKC/PI/" aria-label="" aria-describedby="basic-icon-default-fullname2" />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">PreInvoice Suffix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" placeholder="/24-25"  />
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Invoice Prefix</label>
            
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" placeholder="AKC/Inv/"  />
              </div>
            </div>
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Invoice Suffix</label>
            <div class="col-sm-4">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-fullname2" class="input-group-text"><i class="mdi mdi-account-outline"></i></span>
                <input type="text" class="form-control" id="basic-icon-default-fullname" placeholder="/24-25"  />
              </div>
            </div>
          </div>
          
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Send</button>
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
        <h5 class="mb-0">Basic with Icons</h5> <small class="text-muted float-end">Merged input group</small>
      </div>
      <div class="card-body" style="width: 100%;">
        <form>

          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Primary Color</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
              <span id="input-group-text" class="input-group-text"><i class="mdi mdi-brush-outline"></i></span>
              <input type="color" class="form-control form-control-color" id="status_color" name="status_color" aria-label="Status Color">
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-fullname">Primary Color</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
              <span id="input-group-text" class="input-group-text"><i class="mdi mdi-brush-outline"></i></span>
              <input type="color" class="form-control form-control-color" id="status_color" name="status_color" aria-label="Status Color">
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 col-form-label" for="basic-icon-default-email">Email</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="mdi mdi-email-outline"></i></span>
                <input type="text" id="basic-icon-default-email" class="form-control" placeholder="john.doe" aria-label="john.doe" aria-describedby="basic-icon-default-email2" />
                <span id="basic-icon-default-email2" class="input-group-text">@example.com</span>
              </div>
              <div class="form-text"> You can use letters, numbers & periods </div>
            </div>
          </div>
          <div class="row mb-4">
            <label class="col-sm-2 form-label" for="basic-icon-default-phone">Phone No</label>
            <div class="col-sm-6">
              <div class="input-group input-group-merge">
                <span id="basic-icon-default-phone2" class="input-group-text"><i class="mdi mdi-phone"></i></span>
                <input type="text" id="basic-icon-default-phone" class="form-control phone-mask" placeholder="658 799 8941" aria-label="658 799 8941" aria-describedby="basic-icon-default-phone2" />
              </div>
            </div>
          </div>
          
          <div class="row justify-content-end">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-primary">Send</button>
            </div>
          </div>
        </form>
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
