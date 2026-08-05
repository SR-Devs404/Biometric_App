@extends('layouts/contentNavbarLayout')

@section('title', 'Account Settings - Preferences')

@section('content')
@include('content.alert.alert')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Account Settings /</span> Preferences
</h4>

<div class="row">
  <div class="col-md-12">
    <ul class="nav nav-pills flex-column flex-md-row mb-4 gap-2 gap-lg-0">
      <li class="nav-item">
        <a class="nav-link" href="{{ route('my-profile') }}">
          <i class="mdi mdi-account-outline mdi-20px me-1"></i> Account
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="javascript:void(0);">
          <i class="mdi mdi-bell-outline mdi-20px me-1"></i> Settings
        </a>
      </li>
    </ul>

    <div class="card shadow-sm border-0 rounded-3">
      <h5 class="card-header bg-light fw-semibold">
        <i class="mdi mdi-tune-variant me-2"></i> App Preferences
      </h5>

      <div class="card-body">
        <form id="settingsForm">
          <div class="row g-4">

            <!-- Notifications -->
            <div class="col-md-6">
              <div class="d-flex align-items-center justify-content-between border rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                  <div class="bg-success bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px;">
                    <i class="mdi mdi-bell-alert-outline mdi-24px"></i>
                  </div>
                  <div>
                    <h6 class="mb-1">Notifications</h6>
                    <small class="text-muted">Enable or disable alerts and updates.</small>
                  </div>
                </div>
                <div class="form-check form-switch m-0">
                  <input class="form-check-input" type="checkbox" id="notify" name="notify"
                    {{ auth()->user()->notify ? 'checked' : '' }}>
                </div>
              </div>
            </div>

            <!-- Voice Navigation -->
            <div class="col-md-6">
              <div class="d-flex align-items-center justify-content-between border rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                  <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px;">
                    <i class="mdi mdi-microphone-outline mdi-24px"></i>
                  </div>
                  <div>
                    <h6 class="mb-1">Voice Navigation</h6>
                    <small class="text-muted">Enable voice-guided navigation in the app.</small>
                  </div>
                </div>
                <div class="form-check form-switch m-0">
                  <input class="form-check-input" type="checkbox" id="voice" name="voice"
                    {{ auth()->user()->voice ? 'checked' : '' }}>
                </div>
              </div>
            </div>

          </div>

          <div class="mt-4 text-end">
            <button type="submit" class="btn btn-primary px-4">
              <i class="mdi mdi-content-save-outline me-1"></i> Save Changes
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
  // Prevent duplicate binding
  $(document).off('submit.settingsForm');

  $(document).on('submit.settingsForm', '#settingsForm', function (e) {
    e.preventDefault();

    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');

    // Disable button and show loader
    $btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin me-1"></i> Saving...');

    // Ensure numeric values (1 or 0) instead of "on"
    const formData = new FormData();
    formData.append('notify', $('#notify').is(':checked') ? 1 : 0);
    formData.append('voice', $('#voice').is(':checked') ? 1 : 0);

    $.ajax({
      url: "{{ route('profile-settings-update') }}",
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },

      success: function (response) {
        // Restore button state
        $btn.prop('disabled', false)
            .html('<i class="mdi mdi-content-save-outline me-1"></i> Save Changes');

        if (response.success) {
          // ✅ Success alert
          showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
          // Reload after 3 seconds
          setTimeout(() => location.reload(), 3000);
        } else {
          // ❌ Error alert
          showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
        }
      },

      error: function (xhr) {
        // Restore button on error
        $btn.prop('disabled', false)
            .html('<i class="mdi mdi-content-save-outline me-1"></i> Save Changes');

        const message = xhr.responseJSON?.message || 'An unexpected error occurred.';
        showAlert(message, 'alert-danger', 'mdi mdi-alert-outline');
      }
    });
  });
});
</script>
@endpush
