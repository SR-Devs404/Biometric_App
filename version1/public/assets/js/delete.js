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
                    type: 'POST', // Method type as per your route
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