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
<style> 
.sno-suggestions {
    background-color: #000; /* Black background */
    border: 1px solid #ddd;
    max-height: 150px;
    overflow-y: auto;
    position: absolute;
    width: 23%;
    z-index: 1000;
}

.sno-option {
    padding: 8px;
    cursor: pointer;
    color: #fff; /* White text */
    background-color: #000; /* Ensure background remains black */
}

.sno-option:hover {
    background-color: #444; /* Dark gray for hover effect */
}

</style>

<div class="container-fluid p-4">
    <!-- Back Arrow Above the Card -->
    <button class="back-arrow" onclick="window.history.back();">
        &#8592; <!-- Unicode for left arrow -->
    </button>

    <!-- Static Floating Card for Client Info and Estimation Details -->
    <div class="floating-card">
        <!-- Left Side: Client Info -->
        <div class="card-left">
            <h4 class="client-title">Client Information</h4>
            <p class="client-detail"><strong>Name:</strong> {{ $client->billing_name }}</p>
            <p class="client-detail"><strong>Mobile:</strong> {{ $client->billing_mobile }}</p>
            @if ($type == 1)
            <p class="client-detail"><strong>GST NO:</strong> {{ $client->gst_no }}</p>
            @endif
        </div>
        
        <!-- Center: Estimation Title -->
        <div class="card-center">
            <h1 class="estimation-title">SALES</h1>
        </div>
        
        <!-- Right Side: Date and Estimate No. -->
        <div class="card-right">
        <p class="estimate-detail"><strong>Invoice No:</strong> {{$invoiceNo}}</p>
        <p class="estimate-detail"><strong>Invoice_Date:</strong> {{ date($settings->dateFormate) }}</p>
        </div>
    </div>

    <!-- Editable Table for Estimation -->
    <form id="estimationForm">
    @csrf
    <input type="hidden" class="form-control" id="id" name="id" value="{{$client->id}}"/>
    <input type="hidden" class="form-control" id="job_id" name="job_id" value="{{$jobID}}"/>
    <input type="hidden" class="form-control" id="inv_no" name="inv_no" value="{{$invoiceNo}}"/>
    <input type="hidden" class="form-control" id="type" name="type" value="{{$type}}"/>

    <table class="table table-borderless floating-table" id="estimationTable">
    <thead style="background-color: #1a1a1a; color: {{ $theme->primaryColor}}; font-weight: 600; text-transform: uppercase;">
        <tr>
            <th style="width: 8%">#</th> <!-- Editable Serial Number Column -->
            <th style="width: 20%">Item Description</th> <!-- Category Column -->
            <th style="width: 30%">SNO</th>
            <th style="width: 6%">GST%</th>
            <th style="width: 9%">Qty</th>
            <th style="width: 15%">Net Amount</th>
            <th style="width: 16%">Amount</th>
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
            <textarea id="sno" name="sno[]" class="form-control sno-input" placeholder="SNO" required oninput="updateSnoDetails(this)"></textarea>
            <input type="hidden" id="hsn" name="hsn[]" class="form-control hsn-input" placeholder="HSN Code" required>
            <div class="sno-suggestions" style="display:none; position: absolute; background: #000; border: 1px solid #ddd; z-index: 1000; max-height: 150px; overflow-y: auto;"></div>
            <td style="padding-left: 1px;">
                <input type="number" class="form-control gst-input" name="gst[]" placeholder="%" readonly>
                <input type="hidden" class="form-control sgst-percent" name="sgstPercent[]" placeholder="%">
                <input type="hidden" class="form-control cgst-percent" name="cgstPercent[]" placeholder="%">
            </td>
            <td style="padding-left: 1px;"><input type="number" class="form-control qty-input" name="qty[]" placeholder="NOS"></td>
            <td style="padding-left: 1px;">
                <input type="number" class="form-control net-amount-input" name="netAmount[]" placeholder="Net Amount" step="0.01">
                <input type="hidden" class="form-control bill-net-amount-input" name="bill_netAmount[]" placeholder="Net Amount">
                <input type="hidden" class="form-control rate-input" name="rate[]">
                <input type="hidden" class="form-control bill-rate-input" name="bill_rate[]">
                <input type="hidden" class="form-control cost-input" name="cost[]">
            </td>

            <td style="padding-left: 1px; padding-right: 1px">
                <input type="text" class="form-control amount-input" name="amount[]" placeholder="Amount" readonly>
                <input type="hidden" class="form-control sgst-input" name="sgst[]" value="0">
                <input type="hidden" class="form-control cgst-input" name="cgst[]" value="0">
                <input type="hidden" class="form-control tax-input" name="tax[]" value="0">
                <input type="hidden" class="form-control total-rate-input" name="totalRate[]" value="0">

                <input type="hidden" class="form-control bill-sgst-input" name="bill_sgst[]" value="0">
                <input type="hidden" class="form-control bill-cgst-input" name="bill_cgst[]" value="0">
                <input type="hidden" class="form-control bill-tax-input" name="bill_tax[]" value="0">
                <input type="hidden" class="form-control bill-total-rate-input" name="bill_totalRate[]" value="0">
                <input type="hidden" class="form-control bill-amount-input" name="bill_amount[]" value="0">
                <input type="hidden" class="form-control total-cost-input" name="total_cost[]" value="0">
            </td>
            <td>
                <button class="btn btn-glow add-row">+</button>
                <button class="btn btn-glow remove-row">-</button>
            </td>
        </tr>
    </tbody>
    <tfoot>
    <tr>
        <td colspan="10">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px;">
                <!-- Total Rate -->
                <div style="flex: 1; text-align: center;">
                    <label for="totalRate" style="font-weight: bold; color: {{ $theme->textColor}};">Total Rate:</label>
                    <input type="text" class="form-control" id="totalRate" name="total_rate" readonly>
                    <input type="hidden" class="form-control" id="bill_totalRate" name="bill_total_rate">
                </div>
                <!-- SGST -->
                <div style="flex: 1; text-align: center;">
                    <label for="total_sgst" style="font-weight: bold; color: {{ $theme->textColor}};">SGST Value:</label>
                    <input type="text" class="form-control" id="total_sgst" name="total_sgst" readonly>
                    <input type="hidden" class="form-control" id="bill_total_sgst" name="bill_total_sgst">
                </div>
                <!-- CGST -->
                <div style="flex: 1; text-align: center;">
                    <label for="total_cgst" style="font-weight: bold; color: {{ $theme->textColor}};">CGST Value:</label>
                    <input type="text" class="form-control" id="total_cgst" name="total_cgst" readonly>
                    <input type="hidden" class="form-control" id="bill_total_cgst" name="bill_total_cgst">
                </div>
                <!-- Total Tax -->
                <div style="flex: 1; text-align: center;">
                    <label for="totalTax" style="font-weight: bold; color: {{ $theme->textColor}};">Total Tax Value:</label>
                    <input type="text" class="form-control" id="totalTax" name="total_tax" readonly>
                    <input type="hidden" class="form-control" id="bill_totalTax" name="bill_total_tax">
                </div>
                <div style="flex: 1; text-align: center;">
                    <label for="roundOff" style="font-weight: bold; color: {{ $theme->textColor}};">Round OFF:</label>
                    <input type="text" class="form-control" id="roundOff" name="roundOff" readonly>
                    <input type="hidden" class="form-control" id="bill_roundOff" name="bill_roundOff">
                </div>
                <!-- Total Estimate -->
                <div style="flex: 1; text-align: center;">
                    <label for="discount" style="font-weight: bold; color: {{ $theme->textColor}};">Discount:</label>
                    <input type="text" class="form-control" id="discount" name="discount" value="0" oninput="updateGrandTotal()">
                </div>
                <div style="flex: 1; text-align: center;">
                    <label for="totalAmount" style="font-weight: bold; color: {{ $theme->textColor}};">Total Amount:</label>
                    <input type="text" class="form-control" id="totalAmount" name="total_amount" readonly>
                    <input type="hidden" class="form-control" id="bill_totalAmount" name="bill_total_amount">
                    <input type="hidden" class="form-control" id="purchase_cost" name="purchase_cost">
                </div>
            </div>
        </td>
    </tr>
</tfoot>


</table>
<button type="submit" class="btn-neon" form="estimationForm">Submit Invoice</button>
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

    // Function to calculate row totals
    function calculateRowTotals(row) {
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const netAmount = parseFloat(row.querySelector('.net-amount-input').value) || 0;
        const billnetAmount = parseFloat(row.querySelector('.bill-net-amount-input').value) || 0;
        const gstPercentage = parseFloat(row.querySelector('.gst-input').value) || 18;
        const sgstPercentage = parseFloat(row.querySelector('.sgst-percent').value) || 9;
        const cgstPercentage = parseFloat(row.querySelector('.cgst-percent').value) || 9;

        const cost = parseFloat(row.querySelector('.cost-input').value) || 0;
        // Calculate rate excluding GST
        const rate = netAmount / (1 + (gstPercentage / 100));

        const billrate = billnetAmount / (1 + (gstPercentage / 100));
        // Calculate total rate and tax values

        const totalCost = rate * cost;
        const totalRate = rate * qty;
        const sgstValue = (totalRate * sgstPercentage) / 100;
        const cgstValue = (totalRate * cgstPercentage) / 100;
        const gstAmount = sgstValue + cgstValue;
        const totalAmount = qty * netAmount;

        const billtotalRate = billrate * qty;
        const billsgstValue = (billtotalRate * sgstPercentage) / 100;
        const billcgstValue = (billtotalRate * cgstPercentage) / 100;
        const billgstAmount = billsgstValue + billcgstValue;
        const billtotalAmount = qty * billnetAmount;


        // Update row values
        row.querySelector('.total-cost-input').value = totalCost.toFixed(2);
        row.querySelector('.rate-input').value = rate.toFixed(2);
        row.querySelector('.total-rate-input').value = totalRate.toFixed(2);
        row.querySelector('.tax-input').value = gstAmount.toFixed(2);
        row.querySelector('.sgst-input').value = sgstValue.toFixed(2);
        row.querySelector('.cgst-input').value = cgstValue.toFixed(2);
        row.querySelector('.amount-input').value = totalAmount.toFixed(2);

        row.querySelector('.bill-rate-input').value = billrate.toFixed(2);
        row.querySelector('.bill-total-rate-input').value = billtotalRate.toFixed(2);
        row.querySelector('.bill-tax-input').value = billgstAmount.toFixed(2);
        row.querySelector('.bill-sgst-input').value = billsgstValue.toFixed(2);
        row.querySelector('.bill-cgst-input').value = billcgstValue.toFixed(2);
        row.querySelector('.bill-amount-input').value = billtotalAmount.toFixed(2);
        updateGrandTotal();
    }

    // Function to update the grand total and roundOff value
    function updateGrandTotal() {
        let totalRate = 0;
        let totalTax = 0;
        let totalAmount = 0;
        let totalSGST = 0;
        let totalCGST = 0;

        let billtotalRate = 0;
        let billtotalTax = 0;
        let billtotalAmount = 0;
        let billtotalSGST = 0;
        let billtotalCGST = 0;
        let purchaseCost = 0;


        // Loop through table rows to calculate totals
        document.querySelectorAll('#estimationTable tbody tr').forEach(row => {
            totalRate += parseFloat(row.querySelector('.total-rate-input').value) || 0;
            totalTax += parseFloat(row.querySelector('.tax-input').value) || 0;
            totalAmount += parseFloat(row.querySelector('.amount-input').value) || 0;
            totalSGST += parseFloat(row.querySelector('.sgst-input').value) || 0;
            totalCGST += parseFloat(row.querySelector('.cgst-input').value) || 0;

            billtotalRate += parseFloat(row.querySelector('.bill-total-rate-input').value) || 0;
            billtotalTax += parseFloat(row.querySelector('.bill-tax-input').value) || 0;
            billtotalAmount += parseFloat(row.querySelector('.bill-amount-input').value) || 0;
            billtotalSGST += parseFloat(row.querySelector('.bill-sgst-input').value) || 0;
            billtotalCGST += parseFloat(row.querySelector('.bill-cgst-input').value) || 0;

            purchaseCost += parseFloat(row.querySelector('.total-cost-input').value) || 0;
        });

        // Get the discount value
        const discount = parseFloat(document.getElementById('discount').value) || 0;

        // Subtract discount from total amount
        const discountedTotal = totalAmount - discount;

        const billdiscountedTotal = billtotalAmount - discount;

        // Calculate roundOff value
        const roundedTotal = Math.round(discountedTotal);
        const roundOff = (roundedTotal - discountedTotal).toFixed(2);

        const billroundedTotal = Math.round(billdiscountedTotal);
        const billroundOff = (billroundedTotal - billdiscountedTotal).toFixed(2);


        // Update values in the respective input fields
        document.getElementById('purchase_cost').value = purchaseCost.toFixed(2);
        document.getElementById('totalRate').value = totalRate.toFixed(2);
        document.getElementById('totalTax').value = totalTax.toFixed(2);
        document.getElementById('totalAmount').value = roundedTotal.toFixed(2);
        document.getElementById('total_sgst').value = totalSGST.toFixed(2);
        document.getElementById('total_cgst').value = totalCGST.toFixed(2);
        document.getElementById('roundOff').value = roundOff;

        document.getElementById('bill_totalRate').value = billtotalRate.toFixed(2);
        document.getElementById('bill_totalTax').value = billtotalTax.toFixed(2);
        document.getElementById('bill_totalAmount').value = billroundedTotal.toFixed(2);
        document.getElementById('bill_total_sgst').value = billtotalSGST.toFixed(2);
        document.getElementById('bill_total_cgst').value = billtotalCGST.toFixed(2);
        document.getElementById('bill_roundOff').value = billroundOff;
    }

    // Function to handle product selection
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

function showLoader() {
        $('#loadingOverlay').fadeIn();
    }

    function hideLoader() {
        $('#loadingOverlay').fadeOut();
    }

    // Update product details function
function updateProductDetails(inputElement) {
    const row = inputElement.closest('tr');
    const productName = inputElement.value.trim();

    // If the product name is empty, hide the suggestion list and exit
    if (!productName) {
        row.querySelector('.sno-suggestions').style.display = 'none';
        return;
    }
    //showLoader();
    $.ajax({
        url: '/get-product-details',
        method: 'GET',
        data: { name: productName },
        success: function (response) {
            if (response.success) {
                //hideLoader();
                const selectedProduct = response.product;
                const gstPercentage = @json($settings->gst_percentage);
                const snos = response.snos;

                // Generate the options for the custom suggestion list
                let snoOptions = '';
                let productRate = 0;
                snos.forEach(sno => {
                    snoOptions += `<li class="sno-option" data-id="${sno.id}" data-sno="${sno.sno}">${sno.sno}</li>`;
                    productRate = sno.purchase_cost;
                });
                alert(productRate);

                // Insert the generated options into the suggestion list
                const snoSuggestions = row.querySelector('.sno-suggestions');
                snoSuggestions.innerHTML = snoOptions;
                snoSuggestions.style.display = snoOptions ? 'block' : 'none'; // Show or hide the suggestion list

                // Update product details in the row
                row.querySelector('.hsn-input').value = selectedProduct.hsncode || '';
                row.querySelector('.gst-input').value = selectedProduct.gst || 18;
                row.querySelector('.sgst-percent').value = selectedProduct.sgst || 9;
                row.querySelector('.cgst-percent').value = selectedProduct.cgst || 9;
                row.querySelector('.qty-input').value = 1;
                row.querySelector('.net-amount-input').value = selectedProduct.rate || 0;
                row.querySelector('.bill-net-amount-input').value = ((selectedProduct.rate || 0) * (1 + (gstPercentage || 0) / 100)).toFixed(2);
                row.querySelector('.product-id').value = selectedProduct.id || 0;
                row.querySelector('.cost-input').value = productRate || 0;

                calculateRowTotals(row);
                updateGrandTotal();
            } else {
                //hideLoader();
                showAlert(response.message, 'alert-danger', 'mdi mdi-alert-outline');
            }
        },
        error: function (xhr) {
            //hideLoader();
        }
    });
}

// Handle input and suggestions display for SNO
function updateSnoSuggestions(inputElement) {
    const row = inputElement.closest('tr');
    const snoInput = inputElement;
    const snoSuggestions = row.querySelector('.sno-suggestions');
    const snoText = snoInput.value.trim();
    const selectedSnos = snoInput.value.split(',').map(sno => sno.trim()); // Get list of selected SNOs

    if (!snoText) {
        snoSuggestions.style.display = 'none'; // Hide suggestion list if no input
        return;
    }

    // Filter out selected SNOs from the suggestions list
    const availableSnos = row.querySelectorAll('.sno-option');
    availableSnos.forEach(option => {
        const sno = option.getAttribute('data-sno');
        if (selectedSnos.includes(sno)) {
            option.style.display = 'none'; // Hide selected SNOs from the suggestion list
        } else {
            option.style.display = 'block'; // Show remaining SNOs
        }
    });

    snoSuggestions.style.display = snoSuggestions.children.length > 0 ? 'block' : 'none'; // Show/hide based on available options
}

// Handle selection of a suggestion
$(document).on('click', '.sno-option', function () {
    const snoText = $(this).data('sno');
    const row = $(this).closest('tr');
    const textarea = row.find('.sno-input');
    const qtyInput = row.find('.qty-input');

    // Append the selected SNO to the textarea (comma-separated)
    let currentText = textarea.val();
    if (currentText) {
        currentText += ',' + snoText;
    } else {
        currentText = snoText;
    }

    
    textarea.val(currentText); // Set the new value
    row.find('.sno-suggestions').hide(); // Hide the suggestion list after selection
    const serialNumbers = textarea.val().split(',').map(sno => sno.trim()).filter(sno => sno !== '');
    qtyInput.val(serialNumbers.length);
    
    calculateRowTotals(row[0]);

    // Re-trigger suggestion list display if comma is added
    updateSnoSuggestions(textarea[0]);

});

// Hide suggestions if the product input is cleared
$(document).on('input', '.product-input', function () {
    const row = $(this).closest('tr');
    const productName = $(this).val().trim();

    if (!productName) {
        row.find('.sno-suggestions').hide(); // Hide suggestions if the product name is empty
    }
});

// Show suggestions when input is cleared or updated
$(document).on('input', '.sno-input', function () {
    const row = $(this).closest('tr');
    const snoInput = $(this)[0];

    // Show suggestions only when there is text in the input
    if (snoInput.value.trim()) {
        updateSnoSuggestions(snoInput); // Display suggestions
    } else {
        row.find('.sno-suggestions').hide(); // Hide suggestions if input is empty
    }
});

// Handle input changes (comma separated) in the SNO field
$(document).on('input', '.sno-input', function () {
    const row = $(this).closest('tr');
    const snoText = $(this).val().trim();
    const selectedSnos = snoText.split(',').map(sno => sno.trim());

    // Re-show suggestion if comma is used and input is not empty
    if (snoText && selectedSnos[selectedSnos.length - 1]) {
        row.find('.sno-suggestions').show(); // Show suggestions when typing
    } else {
        row.find('.sno-suggestions').hide(); // Hide suggestions if no valid input
    }
});

// This function will run when the SNO field is empty, ensuring suggestions show again
function resetSnoSuggestions(inputElement) {
    const row = inputElement.closest('tr');
    const snoSuggestions = row.querySelector('.sno-suggestions');
    snoSuggestions.style.display = 'block'; // Show suggestions when input is cleared
}

// Hide suggestions when the Tab key is pressed
$(document).on('keydown', '.sno-input', function (event) {
    if (event.key === 'Tab') {
        const row = $(this).closest('tr');
        row.find('.sno-suggestions').hide(); // Hide suggestions when tab key is pressed
    }
});

// Show suggestions when the SNO textarea is clicked
$(document).on('focusin', 'input', function () {
    if (!$(this).hasClass('sno-input')) {
        $('.sno-suggestions').hide();
    }
});

$(document).on('click', '.sno-input', function () {
    const row = $(this).closest('tr');
        row.find('.sno-suggestions').show();
    
});

    function updateSnoDetails(textareaElement) {
    const row = textareaElement.closest('tr');
    const snoInput = textareaElement.value.trim();
    const serialNumbers = snoInput.split(',').map(sno => sno.trim());

    // Fetch latest products and stocks from the server
    fetch("{{ route('fetch-product-stock') }}")
        .then(response => response.json())
        .then(data => {
            const { stocks, products} = data;
            const gst_percentage  = @json($settings->gst_percentage);

            // Find matching stocks
            const matchingStocks = serialNumbers.map(sno => stocks.find(stock => stock.sno === sno)).filter(Boolean);

            if (matchingStocks.length > 0) {
                const productId = matchingStocks[0].product_id; // Assume all SNOs belong to the same product
                const productRate = matchingStocks[0].purchase_cost;
                const selectedProduct = products.find(product => product.id === productId);

                alert(productRate);
                if (selectedProduct) {
                    row.querySelector('.product-input').value = selectedProduct.name || '';
                    row.querySelector('.hsn-input').value = selectedProduct.hsncode || '';
                    row.querySelector('.gst-input').value = selectedProduct.gst || 18;
                    row.querySelector('.sgst-percent').value = selectedProduct.sgst || 9;
                    row.querySelector('.cgst-percent').value = selectedProduct.cgst || 9;
                    row.querySelector('.qty-input').value = serialNumbers.length;
                    row.querySelector('.net-amount-input').value = selectedProduct.rate || 0;
                    row.querySelector('.bill-net-amount-input').value = ((selectedProduct.rate || 0) * (1 + (gst_percentage || 0) / 100)).toFixed(2);
                    row.querySelector('.product-id').value = selectedProduct.id || 0;
                    row.querySelector('.cost-input').value = productRate || 0;
                    calculateRowTotals(row);
                    updateGrandTotal();
                }
            }
        })
        .catch(error => console.error('Error fetching product and stock data:', error));
}


    // Event listener for adding and removing rows
    document.querySelector('#estimationTable tbody').addEventListener('click', function(event) {
        if (event.target.classList.contains('add-row')) {
            const row = event.target.closest('tr');
            const newRow = row.cloneNode(true);

            // Clear values for the new row
            newRow.querySelectorAll('input').forEach(input => input.value = '');
            newRow.querySelector('.qty-input').value = 1; // Default quantity
            newRow.querySelector('.gst-input').value = 18;
            newRow.querySelector('.sgst-percent').value = 9;
            newRow.querySelector('.cgst-percent').value = 9;
            newRow.querySelector('.sno-input').value = '';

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
                updateGrandTotal();
            }
        }
    });

    // Event listener for input changes in qty, rate, or gst
    document.querySelector('#estimationTable tbody').addEventListener('input', function(event) {
        if (event.target.matches('.qty-input, .sno-input, .net-amount-input, .gst-input')) {
            const row = event.target.closest('tr');
            calculateRowTotals(row);
            updateGrandTotal();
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
                    url: "{{ route('sales-create-sr') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            hideLoader();
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                var menuID = "{{ $menuID }}"; // Blade variable passed from the server
                                if (window.opener) {
                                    window.opener.location.reload(); // Reload the parent tab
                                    window.close(); // Close the current tab
                                } else {
                                    window.location.href = "{{ route('sales-list-sr') }}?id=" + menuID;
                                }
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
    window.onload = function() {
        updateGrandTotal();
    };
</script>

@endsection
