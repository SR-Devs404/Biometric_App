$(document).ready(function () {
    // Show loader when the page starts loading
    $('#loadingOverlay').show();

    // Hide loader when the page is fully loaded
    $(window).on('load', function () {
        setTimeout(() => {
            $('#loadingOverlay').fadeOut();
        }, 500); // Smooth transition delay
    });

    // Fallback: Hide loader if the page takes too long to load
    setTimeout(() => {
        $('#loadingOverlay').fadeOut();
    }, 3000); // Adjust this timeout if needed

    // Function to show loader (for AJAX requests)
    window.showLoader = function () {
        $('#loadingOverlay').fadeIn();
    };

    // Function to hide loader (after AJAX response)
    window.hideLoader = function () {
        $('#loadingOverlay').fadeOut();
    };
});
