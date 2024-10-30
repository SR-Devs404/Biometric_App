@extends('layouts/contentNavbarLayout')
@section('title', 'Client')
@section('content')
<div class="row">
  <div class="col">
    <h6 class="mt-4">Form with Tabs</h6>
    <div class="card mb-6">
    <div class="card-header">
    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link waves-effect active" data-bs-toggle="tab" data-bs-target="#form-tabs-personal" role="tab" aria-selected="true">
                <span class="ri-user-line ri-20px d-sm-none"></span><span class="d-none d-sm-block">Personal Info</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link waves-effect" data-bs-toggle="tab" data-bs-target="#form-tabs-account" role="tab" aria-selected="false" tabindex="-1">
                <span class="ri-account-pin-circle-line ri-20px d-sm-none"></span><span class="d-none d-sm-block">Bank Details</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link waves-effect" data-bs-toggle="tab" data-bs-target="#form-tabs-social" role="tab" aria-selected="false" tabindex="-1">
                <span class="ri-facebook-fill ri-20px d-sm-none"></span><span class="d-none d-sm-block">Contact Info</span>
            </button>
        </li>
        <span class="tab-slider" style="left: 0px; width: 142.062px; bottom: 0px;"></span>
    </ul>
</div>

      <!-- Wrapping all content inside one form -->
      <form id="main-form">
    @csrf
    <div class="tab-content">
        <!-- Personal Info -->
        <div class="tab-pane fade active show" id="form-tabs-personal" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="first_name">First Name</label>
                        <div class="col-sm-9">
                            <input type="text" id="first_name" name="first_name" class="form-control" placeholder="John">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="last_name">Last Name</label>
                        <div class="col-sm-9">
                            <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Doe">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="client_id">Client ID</label>
                        <div class="col-sm-9">
                            <input type="text" id="client_id" name="client_id" class="form-control" placeholder="C-01">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="email">Email</label>
                        <div class="col-sm-9">
                            <input type="email" id="email" name="email" class="form-control" placeholder="example@gmail.com">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="mobile">Mobile No</label>
                        <div class="col-sm-9">
                            <input type="text" id="mobile" name="mobile" class="form-control" placeholder="9012345678">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="role">Role</label>
                        <div class="col-sm-9">
                            <select id="role" name="role" class="form-select text-capitalize w-100">
                                <option value="" disabled selected>Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->role }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Navigation buttons -->
            <div class="mt-3">
                <button type="button" class="btn btn-primary" onclick="nextTab('form-tabs-personal', 'form-tabs-account')">Next</button>
            </div>
        </div>

        <!-- Account Details -->
        <div class="tab-pane fade" id="form-tabs-account" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="bank_name">Bank Name</label>
                        <div class="col-sm-9">
                            <input type="text" id="bank_name" name="bank_name" class="form-control" placeholder="John's Bank">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="ac_no">Account No</label>
                        <div class="col-sm-9">
                            <input type="text" id="ac_no" name="ac_no" class="form-control" placeholder="123456">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="ifsc">IFSC Code</label>
                        <div class="col-sm-9">
                            <input type="text" id="ifsc" name="ifsc" class="form-control" placeholder="IFSC001">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="branch">Branch</label>
                        <div class="col-sm-9">
                            <input type="text" id="branch" name="branch" class="form-control" placeholder="Branch Name">
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-sm-9">
                            <small class="col-sm-3 col-form-label text-sm-end" for="address">Address</small>
                            <textarea id="address" name="address" class="form-control" rows="4" placeholder="Enter your address here..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Navigation buttons -->
            <div class="mt-3">
                <button type="button" class="btn btn-secondary" onclick="prevTab('form-tabs-account', 'form-tabs-personal')">Back</button>
                <button type="button" class="btn btn-primary" onclick="nextTab('form-tabs-account', 'form-tabs-social')">Next</button>
            </div>
        </div>

        <!-- Social Links -->
        <div class="tab-pane fade" id="form-tabs-social" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="company">Company Name</label>
                        <div class="col-sm-9">
                            <input type="text" id="company" name="company" class="form-control" placeholder="ABC">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="contact_person">Contact Person</label>
                        <div class="col-sm-9">
                            <input type="text" id="contact_person" name="contact_person" class="form-control" placeholder="John Doe">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <label class="col-sm-3 col-form-label text-sm-end" for="contact_no">Contact Number</label>
                        <div class="col-sm-9">
                            <input type="text" id="contact_no" name="contact_no" class="form-control" placeholder="9012345678">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Navigation buttons -->
            <div class="mt-3">
                <button type="button" class="btn btn-secondary" onclick="prevTab('form-tabs-social', 'form-tabs-account')">Back</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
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
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script>
// Get the tab slider element
const tabSlider = document.querySelector('.tab-slider');

// Function to move the tab slider
function moveTabSlider(targetTab) {
    const activeTab = document.querySelector('.nav-link.active');
    const target = document.querySelector(`[data-bs-target="${targetTab}"]`);
    const targetWidth = target.offsetWidth;
    const targetOffset = target.offsetLeft;

    // Animate tab slider movement
    tabSlider.style.transition = 'left 0.3s ease, width 0.3s ease';
    tabSlider.style.left = `${targetOffset}px`;
    tabSlider.style.width = `${targetWidth}px`;
}

// Function to go to the next tab
function nextTab(currentTab, nextTab) {
    // Remove active class from current tab and add to the next tab
    document.querySelector(`button[data-bs-target="#${currentTab}"]`).classList.remove('active');
    document.querySelector(`button[data-bs-target="#${nextTab}"]`).classList.add('active');

    // Show next tab and hide current tab
    document.getElementById(currentTab).classList.remove('active', 'show');
    document.getElementById(nextTab).classList.add('active', 'show');

    // Move tab slider
    moveTabSlider(`#${nextTab}`);
}

// Function to go to the previous tab
function prevTab(currentTab, prevTab) {
    // Remove active class from current tab and add to the previous tab
    document.querySelector(`button[data-bs-target="#${currentTab}"]`).classList.remove('active');
    document.querySelector(`button[data-bs-target="#${prevTab}"]`).classList.add('active');

    // Show previous tab and hide current tab
    document.getElementById(currentTab).classList.remove('active', 'show');
    document.getElementById(prevTab).classList.add('active', 'show');

    // Move tab slider
    moveTabSlider(`#${prevTab}`);
}

// Initial positioning of the tab slider
document.addEventListener('DOMContentLoaded', () => {
    moveTabSlider('#form-tabs-personal'); // Set initial position
});
</script>
<script>
function resetTab(tabId) {
  const tabContent = document.querySelector(`#${tabId}`);
  const inputs = tabContent.querySelectorAll('input, select');
  inputs.forEach(input => input.value = '');
}
</script>

<script>
$(document).ready(function () {
    $('#main-form').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('client-create') }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                  showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          setTimeout(() => {
            window.location.href = "{{ route('client-list') }}";
          }, 3000);
        } else {
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
          setTimeout(() => {
          //location.reload();
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        $('#tenantRegistrationModal').modal('hide');
        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
        setTimeout(() => {
        //location.reload();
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

