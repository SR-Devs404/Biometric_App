@extends('layouts/blankLayout')

@section('title', 'Sales')

@section('content')

<style>
    /* Back Arrow Styling */
    .back-arrow {
        background-color: transparent;
        border: none;
        color: {{ $theme->primaryColor}}; /* Maroon color */
        font-size: 2rem; /* Increased font size */
        cursor: pointer;
        margin: 1px; /* Add some spacing around */
        position: absolute; /* Absolute position */
        z-index: 10; /* Ensure it's above other content */
        left: 20px; /* Position from the left */
        top: 1px; /* Position from the top */
        transition: transform 0.3s ease, color 0.3s ease; /* Smooth transition */
    }

    .back-arrow:hover {
        transform: scale(1.15); /* Hover effect with scale */
        color: #ffffff; /* Invert on hover */
    }

    /* Floating Card */
    .floating-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8f9fa; /* Light gray */
        color: #333333; /* Dark text */
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3); /* Soft shadow */
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
        margin-top: 20px;
    }

    /* Card Sections */
    .card-left, .card-right {
        flex: 1;
        padding: 5px;
    }

    .card-center {
        flex: 2;
        text-align: center;
    }

    .estimation-title {
        font-size: 2rem; /* Large font */
        font-weight: bold;
        color: {{ $theme->primaryColor}}; /* Maroon color */
        letter-spacing: 1.5px; /* Wide letter-spacing */
        margin: 0;
    }

    .client-title, .estimate-detail, .client-detail{
        color: #333333; /* Dark text */
        font-size: 1rem;
        font-weight: 600;
    }

    .client-detail, .estimate-detail {
        color: #333333; /* Dark text */
        font-size: 1rem;
    }

    /* Table Header */
    thead th {
        font-weight: 700 !important;
        background-color: {{ $theme->primaryColor}} !important; /* Dark grey for a modern look */
        color: white !important;
        border-bottom: 2px solid #495057; /* Subtle separation for the header */
    }

    /* Table Styling */
    #estimationTable {
        background-color: #f8f9fa; /* Light gray */
        border-radius: 8px;
        border: none;
        color: #333333; /* Dark text */
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        transition: all 0.4s ease-in-out;
    }

    .floating-table {
        width: 100%;
        position: relative;
        z-index: 1;
    }

    /* Neon Buttons */
    .btn-neon {
        background-color: {{ $theme->primaryColor}}; /* Maroon button */
        border: 2px solid {{ $theme->primaryColor}}; /* Matching border */
        color: #ffffff; /* White text */
        transition: all 0.3s ease;
        padding: 6px 28px;
        border-radius: 8px; /* Circular button */
        font-weight: 700;
        text-transform: uppercase;
        margin-left: 500px;
    }

    .btn-neon:hover {
        background-color: #ffffff; /* White on hover */
        color: {{ $theme->primaryColor}}; /* Maroon text on hover */
        box-shadow: 0px 0px 30px rgba(97, 30, 25, 0.8); /* Glow effect */
    }

    /* Glowing Remove Button */
    .btn-glow {
        background-color: {{ $theme->hoverColor}}; /* Red background */
        color: #ffffff; /* White text */
        border: none;
        text-shadow: 0px 0px 12px {{ $theme->hoverColor}}; /* Glowing effect */
        transition: background-color 0.3s ease;
    }

    .btn-glow:hover {
        background-color: {{ $theme->focusColor}}; /* Darker red on hover */
        text-shadow: 0px 0px 18px {{ $theme->focusColor}}; /* Stronger glow on hover */
    }

    /* Inputs */
    .form-control {
        background-color: transparent; /* Transparent background */
        color: #333333; /* Dark text */
        border: 1px solid #6c757d; /* Light border */
        border-radius: 5px; /* Rounded corners */
        transition: border-color 0.3s ease !important, box-shadow 0.3s ease; /* Use !important to ensure the style is applied */
    }

    .form-control:focus {
        border-color: {{ $theme->primaryColor}} !important; /* Maroon border on focus */
        box-shadow: 0 0 12px rgba(97, 30, 25, 0.75); /* Maroon glow on focus */
    }

    .area-input, .rate-input, .total-amount, .remarks-input {
        width: 100%; /* Full width */
        padding: 8px; /* Padding for inputs */
    }

    /* Smooth transition for total row */
    #grandTotal {
        font-weight: bold; /* Bold text */
        color: #333333; /* Dark text */
        border-color: {{ $theme->primaryColor}}; /* Maroon border */
    }

    .description-textarea {
        position: relative;
        width: 100%;
        resize: none; /* Prevent resizing the textarea directly */
    }

    .zoom-icon {
        position: relative;
        bottom: 20px;
        right: 10px;
        left: 125px;
        cursor: pointer;
        font-size: 1.2rem;
        color: #333;
    }

    .zoom-icon:hover {
        color: #000;
    }

    .suggestions-container {
    position: absolute; /* Ensure it appears above other elements */
    z-index: 1000; /* Ensure it overlaps other elements */
    max-height: 200px; /* Set a max height to limit size */
    overflow-y: auto; /* Allow scrolling */
    background-color: white; /* Make it visually distinct */
    border: 1px solid #ccc; /* Optional styling */
}
    .suggestions-container .suggestion-item {
        padding: 10px;
        cursor: pointer;
        color: #6c757d; /* Light text color for suggestions */
    }

    .suggestions-container .suggestion-item:hover {
        background-color: #1a1a1a;
    }
</style>
<style>
    #saveDescription:hover {
        background-color: #ffffff;
        color: {{ $theme->primaryColor}};
        border: 2px solid {{ $theme->primaryColor}};
    }
</style>

<div class="container-fluid p-4">
    <!-- Back Arrow Above the Card -->
    <button class="back-arrow" onclick="window.history.back();">
        &#8592; <!-- Unicode for left arrow -->
    </button>

    <!-- Static Floating Card for Client Info and Estimation Details -->
    <div class="floating-card">
    
        <div class="card-center">
            <h1 class="estimation-title">STOCK</h1>
        </div>
    
    </div>

    <!-- Editable Table for Estimation -->
    <form id="estimationForm">
    @csrf
    
    <table class="table table-borderless floating-table" id="estimationTable">
    <thead style="background-color: #1a1a1a; color: {{ $theme->primaryColor}}; font-weight: 600; text-transform: uppercase;">
        <tr>
            <th style="width: 8%">#</th> <!-- Editable Serial Number Column -->
            <th style="width: 30%">Item Description</th> <!-- Category Column -->
            <th style="width: 20%">Dealer</th>
            <th style="width: 30%">SNO</th>
            <th style="width: 10%">QTY</th>
            <th style="width: 1%">Actions</th>
        </tr>
    </thead>
    <tbody>
        <!-- Example Row -->
        <tr style="background-color: rgba(255, 255, 255, 0.05);">
            <td>
                <input type="text" class="form-control serial-number" name="s_no[]" value="1"/>
            </td>
            <td style="padding-left: 1px;">
            <input type="text" list="productSuggestions" id="product" name="product[]" class="form-control product-input" placeholder="Select Product" oninput="updateProductDetails(this)" required>
            <input type="hidden" name="product_id[]" class="product-id" value="0">
             <datalist id="productSuggestions">
                    @foreach($products as $product)
                    <option data-id="{{ $product->id }}" value="{{ $product->name }}"></option>
                    @endforeach
             </datalist>
            </td>
            <td style="padding-left: 1px;">
            <input type="text" list="dealerSuggestions" id="dealer" name="dealer[]" class="form-control dealer-input" placeholder="Select Dealer" oninput="updateDealerDetails(this)" required>
            <input type="hidden" name="dealer_id[]" class="dealer-id" value="0">
             <datalist id="dealerSuggestions">
                    @foreach($dealers as $dealer)
                    <option data-id="{{ $dealer->id }}" value="{{ $dealer->name }}"></option>
                    @endforeach
             </datalist>
            </td>
            <td style="padding-left: 1px;">
            <textarea id="sno" name="sno[]" class="form-control sno-input" placeholder="SNO" required oninput="updateSnoDetails(this)"></textarea>
            </td> 
            <td style="padding-left: 1px;"><input type="number" class="form-control qty-input" name="qty[]" placeholder="NOS"></td>           
            <td>
                <button class="btn btn-glow add-row">+</button>
                <button class="btn btn-glow remove-row">-</button>
            </td>
        </tr>
    </tbody>
    
</table>
<button type="submit" class="btn-neon" form="estimationForm">Submit</button>
</form>

@include('content.alert.alert')

@endsection

@section('page-script')

<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Function to update serial numbers in rows

    function updateSerialNumbers() {
        const rows = document.querySelectorAll('#estimationTable tbody tr');
        rows.forEach((row, index) => {
            const serialInput = row.querySelector('.serial-number');
            serialInput.value = `${index + 1}`;
        });
    }


    function updateProductDetails(inputElement) {
        const row = inputElement.closest('tr');
        const productId = inputElement.value;

        const selectedProduct = @json($products).find(product => product.name === productId);


        if (selectedProduct) {
            
            row.querySelector('.product-id').value = selectedProduct.id || 0;

        }
    }

    function updateDealerDetails(inputElement) {
        const row = inputElement.closest('tr');
        const dealerId = inputElement.value;

        const selectedDealer = @json($dealers).find(dealer => dealer.name === dealerId);


        if (selectedDealer) {
            
            row.querySelector('.dealer-id').value = selectedDealer.id || 0;

        }
    }

    function updateSnoDetails(textareaElement) {
    const row = textareaElement.closest('tr');
    const snoInput = textareaElement.value.trim(); 
    const serialNumbers = snoInput.split(',').map(sno => sno.trim());

            row.querySelector('.qty-input').value = serialNumbers.length;
    
}

    // Event listener for adding and removing rows
    document.querySelector('#estimationTable tbody').addEventListener('click', function(event) {
        if (event.target.classList.contains('add-row')) {
            const row = event.target.closest('tr');
            const newRow = row.cloneNode(true);

            // Clear values for the new row
            newRow.querySelectorAll('input').forEach(input => input.value = '');
            newRow.querySelector('.sno-input').value = '';
            newRow.querySelector('.qty-input').value = 1;

            const addRowButton = newRow.querySelector('.add-row');
            addRowButton.style = ''; // Clear inline styles
            addRowButton.className = 'btn btn-glow add-row'; // Reset classes


            row.after(newRow);
            updateSerialNumbers();
        }

        if (event.target.classList.contains('remove-row')) {
            const row = event.target.closest('tr');
            if (document.querySelectorAll('#estimationTable tbody tr').length > 1) {
                row.remove();
                updateSerialNumbers();
            }
        }
    });
</script>
<script>
$(document).ready(function () {

    $('#estimationForm').on('keydown', function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); // Stop form submission
        }
    });

    $('#estimationForm').on('submit', function (e) {
        e.preventDefault();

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
                    url: "{{ route('stock-bulk-creation-sr') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                var menuID = "{{ $menuID }}"; // Blade variable passed from the server
                                window.location.href = "{{ route('stock-list-sr') }}?id=" + menuID;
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
