@extends('layouts/blankLayout')

@section('title', 'Blank layout - Layouts')

@section('content')

<style>
    /* Back Arrow Styling */
    .back-arrow {
        background-color: transparent;
        border: none;
        color: #611e19; /* Maroon color */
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
        color: #611e19; /* Maroon color */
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
        font-weight: bold !important;
        background-color: #611e19 !important; /* Dark grey for a modern look */
        color: white !important;
        border-bottom: 2px solid #495057; /* Subtle separation for the header */
    }

    /* Table Styling */
    #estimationTable {
    display: block; /* Enable block display for responsiveness */
    overflow-x: auto; /* Allow horizontal scrolling */
    background-color: #f8f9fa; /* Light gray */
    border-radius: 8px;
    border: none;
    color: #333333; /* Dark text */
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    transition: all 0.4s ease-in-out;
}

tfoot tr {
    border-top: 2px solid #611e19; /* Maroon border for separation */
}

tfoot td {
    padding: 10px; /* Add padding for better spacing */
    border-left: 1px solid #611e19;
}

    .floating-table {
        width: 100%;
        position: relative;
        z-index: 1;
    }

    /* Neon Buttons */
    .btn-neon {
        background-color: #611e19; /* Maroon button */
        border: 2px solid #611e19; /* Matching border */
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
        color: #611e19; /* Maroon text on hover */
        box-shadow: 0px 0px 30px rgba(97, 30, 25, 0.8); /* Glow effect */
    }

    /* Glowing Remove Button */
    .btn-glow {
        background-color: #ff4d4d; /* Red background */
        color: #ffffff; /* White text */
        border: none;
        text-shadow: 0px 0px 12px #ff4d4d; /* Glowing effect */
        transition: background-color 0.3s ease;
    }

    .btn-glow:hover {
        background-color: #d90429; /* Darker red on hover */
        text-shadow: 0px 0px 18px #d90429; /* Stronger glow on hover */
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
        border-color: #611e19 !important; /* Maroon border on focus */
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
        border-color: #611e19; /* Maroon border */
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
        left: 135px;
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
        color: #611e19;
        border: 2px solid #611e19;
    }
</style>
<div class="container-fluid p-3">
    <!-- Back Arrow Above the Card -->
    <button class="back-arrow" onclick="window.history.back();">
        &#8592; <!-- Unicode for left arrow -->
    </button>

    <!-- Static Floating Card for Client Info and Estimation Details -->
    <div class="floating-card">
        <!-- Left Side: Client Info -->
        <div class="card-left">
            <h4 class="client-title">Client Information</h4>
            <p class="client-detail"><strong>Name:</strong> {{ $client->name }}</p>
            <p class="client-detail"><strong>Project:</strong> {{ $client->project }}</p>
        </div>
        
        <!-- Center: Estimation Title -->
        <div class="card-center">
            <h1 class="estimation-title">Invoice</h1>
        </div>
        
        <!-- Right Side: Date and Estimate No. -->
        <div class="card-right">
            <p class="estimate-detail"><strong>Date:</strong> {{ date('Y-m-d') }}</p>
            <p class="estimate-detail"><strong>Estimate No:</strong> {{$invNo}}</p>
        </div>
    </div>

    <!-- Editable Table for Estimation -->
    <form id="estimationForm">
    @csrf
    <input type="hidden" class="form-control" id="id" name="id" value="{{$client->id}}"/>
    <input type="hidden" class="form-control" id="est_no" name="est_no" value="{{$invNo}}"/>
    <input type="hidden" class="form-control" id="tempType" name="tempType" value="4"/>

    <table class="table table-borderless floating-table" id="estimationTable">
    <thead style="background-color: #1a1a1a; color: #800000; font-weight: 600; text-transform: uppercase;">
        <tr>
        <th style="width: 8%">#</th> <!-- Editable Serial Number Column -->
            <th style="width: 19%">Category</th> <!-- Category Column -->
            <th style="width: 30%">Description of Work</th>
            <th style="width: 4%; font-size: 9px;">Percentage of amount to be released</th>
            <th style="width: 5%; font-size: 9px;">Achieved Percentage of works</th>
            <th style="width: 11%">Total Amount (Rs)</th>
            <th style="width: 12%; font-size: 10px;">Amount of Completed works</th>
            <th style="width: 25%;">Remarks</th>
        </tr>
    </thead>
    <tbody>
        <!-- Example Row -->
         @foreach ( $invoice->invServiceInfo as $invSerivce )
         <tr style="background-color: rgba(255, 255, 255, 0.05);">
            <td>
                <input type="hidden" class="form-control area-input" name="areas[]" value="0" />
                <input type="hidden" class="form-control rate-input" name="rates[]" value="0" />

                <input type="text" class="form-control serial-number" name="s_no[]" value="{{$invSerivce->s_no}}"/>
            </td>
            <td>
                <input type="text" list="categorySuggestions" class="form-control category-input" name="categories[]" value="{{$invSerivce->category}}" placeholder="Category" required />
                <datalist id="categorySuggestions">
                    @foreach($categories as $category)
                        <option value="{{ $category->name }}">{{ $category->name }}</option>
                    @endforeach
                </datalist>
            </td>
            <td style="position: relative;">
                <!-- Textarea for Description -->
                <textarea class="form-control description-textarea" rows="3" name="descriptions[]" placeholder="Click to enter description">{{$invSerivce->description}}</textarea>
                <!-- Zoom icon for modal -->
                <span class="zoom-icon" data-bs-toggle="modal" data-bs-target="#descriptionModal">&#x1F50D;</span>
                <!-- Custom suggestions dropdown -->
                <div class="suggestions-container" style="position: relative; display: flex; flex-direction: column; background-color: black; -webkit-text-fill-color: whitesmoke; border: 1px solid #ccc; max-height: 110px; border-radius: 10px; overflow-y: auto; display: none; width: 100%; z-index: 1100;"></div>

            </td>
            <td><input type="number" class="form-control unit-input-1" name="unit1[]" value="{{$invSerivce->unit}}" placeholder="%" readonly></td>
            <td><input type="number" class="form-control unit-input-2" name="unit2[]"  placeholder="%"></td>
            <td><input type="text" class="form-control total-amount-1" name="totals1[]" value="{{$invSerivce->amount}}" placeholder="Total" readonly></td>
            <td><input type="text" class="form-control total-amount-2" name="totals2[]"  placeholder="Total"></td>
            <td><input type="text" class="form-control remarks-input" name="remarks[]" value="{{$invSerivce->remarks}}" placeholder="Remarks"></td>
        </tr>
         @endforeach
        
    </tbody>
    <tfoot>
    <tr>
        <td colspan="4" style="font-weight: bold; color: #e01e10; text-align: right;">Total Estimate:</td>
        <td colspan="2">
            <input type="text" class="form-control total-input" id="totalEstimate-1" name="total_amount" value="{{$invoice->total_amount}}" readonly>
        </td>
    
        <td colspan="2">
            <div style="display: flex; align-items: center;">
                <span style="margin-right: 10px; color: #611e19;">A:</span>
                <input type="text" class="form-control total-input" id="totalEstimate-2" name="total_amount" readonly>
            </div>
        </td>

    </tr>
    <tr>
        @if ($client->advance_amount != 0 && $newBill == 0)
        <td colspan="6" style="font-weight: bold; color: #e01e10; text-align: right;">Received amount as on {{ $client->advance_date->format('d-m-y') }}:</td>
        <td colspan="2">
           <div style="display: flex; align-items: center;">
                <span style="margin-right: 10px; color: #611e19;">B:</span>
                <input type="text" class="form-control received-input" id="received" name="received" value="{{$client->advance_amount}}" readonly>
            </div>
        </td>
        @elseif ($client->advance_amount == 0 && $newBill == 0)
        <td colspan="6" style="font-weight: bold; color: #e01e10; text-align: right;">Received amount:</td>
        <td colspan="2">
           <div style="display: flex; align-items: center;">
                <span style="margin-right: 10px; color: #611e19;">B:</span>
                <input type="text" class="form-control received-input" id="received" name="received" value="0" readonly>
            </div>
        </td>
        @elseif ($newBill == 1)
            @if ($invoice->paid_amount == 0 && $client->advance_amount != 0)
            <td colspan="6" style="font-weight: bold; color: #e01e10; text-align: right;">Received amount as on {{ $client->advance_date->format('d-m-y') }}:</td>
                <td colspan="2">
                <div style="display: flex; align-items: center;">
                        <span style="margin-right: 10px; color: #611e19;">B:</span>
                        <input type="text" class="form-control received-input" id="received" name="received" value="{{$client->advance_amount}}" readonly>
                    </div>
                </td>
            @elseif ($invoice->paid_amount == 0 && $client->advance_amount == 0)   
            <td colspan="6" style="font-weight: bold; color: #e01e10; text-align: right;">Received amount:</td>
                <td colspan="2">
                <div style="display: flex; align-items: center;">
                        <span style="margin-right: 10px; color: #611e19;">B:</span>
                        <input type="text" class="form-control received-input" id="received" name="received" value="0" readonly>
                    </div>  
            </td> 
            @elseif ($invoice->paid_amount != 0)
            <td colspan="6" style="font-weight: bold; color: #e01e10; text-align: right;">Received amount as on {{ $invoice->paid_date->format('d-m-y') }}:</td>
                <td colspan="2">
                <div style="display: flex; align-items: center;">
                        <span style="margin-right: 10px; color: #611e19;">B:</span>
                        <input type="text" class="form-control received-input" id="received" name="received" value="{{$invoice->paid_amount}}" readonly>
                    </div>
            </td>
            @endif
        @endif
    </tr>
    <tr>
        <td colspan="6" style="font-weight: bold; color: #e01e10; text-align: right;">Balance Amount to be paid at this stage-(C) = (A)-(B)</td>
        <td colspan="2">
            <input type="text" class="form-control grand-total-input" id="grandTotal" name="grand_total" value="{{$invoice->grand_total}}">
        </td>
    </tr>
</tfoot>
</table>
<button type="submit" class="btn-neon">Submit Estimation</button>
</form>

<!-- Modal for Description -->
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="descriptionModalLabel">Enter Description</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <textarea id="modalDescription" class="form-control" rows="5" placeholder="Type your description here..."></textarea>
                <!-- Custom suggestion dropdown for the modal -->
                <div class="suggestions-container" style="position: absolute; background-color: black; -webkit-text-fill-color: whitesmoke; border: 1px solid #ccc; max-height: 150px; border-radius: 10px; overflow-y: auto; display: none; width: 90%; z-index: 1000;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" style="background-color: #611e19; border: 2px solid #611e19; color: #ffffff; transition: all 0.3s ease; box-shadow: 0px 0px 30px rgba(97, 30, 25, 0.8);" id="saveDescription">Save </button>            </div>
        </div>
    </div>
</div>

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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentRow = null; // Track the currently opened row
    const descriptions = @json($descriptions);

    // Function to open the modal and pre-fill with the row's description
    function openModalWithDescription(row) {
        currentRow = row;
        const descriptionTextarea = currentRow.querySelector('.description-textarea');
        const description = descriptionTextarea.value;

        // Set the modal textarea to the description of the current row
        document.getElementById('modalDescription').value = description;

        // Clear any previous suggestions
        const modalSuggestionContainer = document.querySelector('#descriptionModal .suggestions-container');
        modalSuggestionContainer.innerHTML = '';
        modalSuggestionContainer.style.display = 'none';

        // Attach suggestion handler for the modal textarea
    }

    // Save description from modal to the correct row
    document.getElementById('saveDescription').addEventListener('click', function() {
        const description = document.getElementById('modalDescription').value;
        if (currentRow) {
            currentRow.querySelector('.description-textarea').value = description;
        }
        const modal = bootstrap.Modal.getInstance(document.getElementById('descriptionModal'));
        modal.hide();
    });

    function attachSuggestionHandler(textarea) {
    const suggestionContainer = textarea.parentElement.querySelector('.suggestions-container');
    let highlightedIndex = -1; // Track the currently highlighted suggestion index

    textarea.addEventListener('input', function () {
        const value = this.value;
        const words = value.split(' ');
        const lastWord = words[words.length - 1];

        // Return if the last character is a space
        if (lastWord.trim() === '') {
            suggestionContainer.style.display = 'none';
            return; // Early return to avoid processing suggestions
        }

        const filteredSuggestions = descriptions.filter(description =>
            description.toLowerCase().includes(lastWord.toLowerCase())
        );

        suggestionContainer.innerHTML = '';
        highlightedIndex = -1; // Reset highlighted index
        if (filteredSuggestions.length > 0) {
            filteredSuggestions.forEach((suggestion, index) => {
                const suggestionDiv = document.createElement('div');
                suggestionDiv.textContent = suggestion;
                suggestionDiv.classList.add('suggestion-item');
                suggestionDiv.style.color = '#6c757d';

                suggestionDiv.addEventListener('click', function () {
                    words[words.length - 1] = suggestion;
                    textarea.value = words.join(' ') + ' '; // Add a space after the suggestion
                    suggestionContainer.style.display = 'none';
                });

                suggestionContainer.appendChild(suggestionDiv);
            });
            suggestionContainer.style.display = 'block';
        } else {
            suggestionContainer.style.display = 'none';
        }
    });

    textarea.addEventListener('keydown', function (event) {
        const suggestionItems = suggestionContainer.children;

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            highlightedIndex = (highlightedIndex + 1) % suggestionItems.length; // Move down
            updateSuggestionHighlight();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            highlightedIndex = (highlightedIndex - 1 + suggestionItems.length) % suggestionItems.length; // Move up
            updateSuggestionHighlight();
        } else if (event.key === 'Enter' || event.key === 'ArrowRight') {
            event.preventDefault();
            if (highlightedIndex >= 0 && highlightedIndex < suggestionItems.length) {
                const suggestion = suggestionItems[highlightedIndex].textContent;
                const words = this.value.split(' ');
                words[words.length - 1] = suggestion; // Replace last word with suggestion
                textarea.value = words.join(' ') + ' '; // Add a space after the suggestion
                suggestionContainer.style.display = 'none';
            } else if (suggestionItems.length > 0) {
                // If no suggestion is highlighted, select the first suggestion by default
                const suggestion = suggestionItems[0].textContent;
                const words = this.value.split(' ');
                words[words.length - 1] = suggestion; // Replace last word with suggestion
                textarea.value = words.join(' ') + ' '; // Add a space after the suggestion
                suggestionContainer.style.display = 'none';
            }
        } else if (event.key === ' ') { // If space is pressed
            suggestionContainer.style.display = 'none'; // Hide suggestions
        }
    });

    function updateSuggestionHighlight() {
        const suggestionItems = suggestionContainer.children;
        Array.from(suggestionItems).forEach((item, index) => {
            item.style.backgroundColor = (index === highlightedIndex) ? '#1a1a1a' : 'transparent'; // Highlight the selected suggestion
        });
    }

    document.addEventListener('click', function (event) {
        if (!textarea.contains(event.target) && !suggestionContainer.contains(event.target)) {
            suggestionContainer.style.display = 'none';
        }
    });
}

// Attach suggestion handler for modal textarea
function attachModalSuggestionHandler() {
    const modalTextarea = document.getElementById('modalDescription');
    const modalSuggestionContainer = document.querySelector('#descriptionModal .suggestions-container');
    let highlightedIndex = -1; // Track the highlighted suggestion index

    modalTextarea.addEventListener('input', function () {
        const value = this.value;
        const words = value.split(' ');
        const lastWord = words[words.length - 1];

        // Return if the last character is a space
        if (lastWord.trim() === '') {
            modalSuggestionContainer.style.display = 'none';
            return; // Early return to avoid processing suggestions
        }

        const filteredSuggestions = descriptions.filter(description =>
            description.toLowerCase().includes(lastWord.toLowerCase())
        );

        modalSuggestionContainer.innerHTML = '';
        highlightedIndex = -1; // Reset highlighted index
        if (filteredSuggestions.length > 0) {
            filteredSuggestions.forEach((suggestion, index) => {
                const suggestionDiv = document.createElement('div');
                suggestionDiv.textContent = suggestion;
                suggestionDiv.classList.add('suggestion-item');
                suggestionDiv.style.color = '#6c757d';

                suggestionDiv.addEventListener('click', function () {
                    words[words.length - 1] = suggestion;
                    modalTextarea.value = words.join(' ') + ' '; // Add a space after the suggestion
                    modalSuggestionContainer.style.display = 'none';
                });

                modalSuggestionContainer.appendChild(suggestionDiv);
            });
            modalSuggestionContainer.style.display = 'block';
        } else {
            modalSuggestionContainer.style.display = 'none';
        }
    });

    modalTextarea.addEventListener('keydown', function (event) {
        const suggestionItems = modalSuggestionContainer.children;

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            highlightedIndex = (highlightedIndex + 1) % suggestionItems.length; // Move down
            updateSuggestionHighlight();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            highlightedIndex = (highlightedIndex - 1 + suggestionItems.length) % suggestionItems.length; // Move up
            updateSuggestionHighlight();
        } else if (event.key === 'Enter' || event.key === 'ArrowRight') {
            event.preventDefault();
            if (highlightedIndex >= 0 && highlightedIndex < suggestionItems.length) {
                const suggestion = suggestionItems[highlightedIndex].textContent;
                const words = this.value.split(' ');
                words[words.length - 1] = suggestion; // Replace last word with suggestion
                modalTextarea.value = words.join(' ') + ' '; // Add a space after the suggestion
                modalSuggestionContainer.style.display = 'none';
            } else if (suggestionItems.length > 0) {
                // If no suggestion is highlighted, select the first suggestion by default
                const suggestion = suggestionItems[0].textContent;
                const words = this.value.split(' ');
                words[words.length - 1] = suggestion; // Replace last word with suggestion
                modalTextarea.value = words.join(' ') + ' '; // Add a space after the suggestion
                modalSuggestionContainer.style.display = 'none';
            }
        } else if (event.key === ' ') { // If space is pressed
            modalSuggestionContainer.style.display = 'none'; // Hide suggestions
        }
    });

    function updateSuggestionHighlight() {
        const suggestionItems = modalSuggestionContainer.children;
        Array.from(suggestionItems).forEach((item, index) => {
            item.style.backgroundColor = (index === highlightedIndex) ? '#1a1a1a' : 'transparent'; // Highlight the selected suggestion
        });
    }

    document.addEventListener('click', function (event) {
        if (!modalTextarea.contains(event.target) && !modalSuggestionContainer.contains(event.target)) {
            modalSuggestionContainer.style.display = 'none';
        }
    });
}



    // Function to update the serial number in all rows
    function updateSerialNumbers() {
        const rows = document.querySelectorAll('#estimationTable tbody tr');
        rows.forEach((row, index) => {
            const serialInput = row.querySelector('.serial-number');
            serialInput.value = `${index + 1}`; // Automatically update based on the row index
        });
    }

    // Add row functionality
    document.querySelector('#estimationTable tbody').addEventListener('click', function(event) {
        if (event.target.classList.contains('add-row')) {
            const row = event.target.closest('tr');
            const newRow = row.cloneNode(true);

            newRow.querySelector('.serial-number').value = ''; 
            newRow.querySelector('.category-input').value = '';
            newRow.querySelector('.description-textarea').value = '';
            newRow.querySelector('.area-input').value = 0;
            newRow.querySelector('.rate-input').value = 0;
            newRow.querySelector('.total-amount').value = '';
            newRow.querySelector('.remarks-input').value = '';
            newRow.querySelector('.unit-input').value = '';


            row.after(newRow);

            // Attach suggestion handler to the new row's textarea
            attachSuggestionHandler(newRow.querySelector('.description-textarea'));
            updateSerialNumbers(); // Update serial numbers when a new row is added
        }

        if (event.target.classList.contains('remove-row')) {
            const row = event.target.closest('tr');
            if (document.querySelectorAll('#estimationTable tbody tr').length > 1) {
                row.remove();
                updateSerialNumbers(); // Update serial numbers after removing a row
            }
        }

        if (event.target.classList.contains('zoom-icon')) {
            const row = event.target.closest('tr');
            openModalWithDescription(row); // Open the modal with the clicked row's description
        }
    });

    // Attach suggestion handlers to the initial textarea
    document.querySelectorAll('.description-textarea').forEach(attachSuggestionHandler);
    attachModalSuggestionHandler();

    // Calculate total amount
    document.querySelector('#estimationTable tbody').addEventListener('input', function(e) {
    if (e.target.classList.contains('unit-input-2')) {
        const row = e.target.closest('tr');
        const unit = parseFloat(row.querySelector('.unit-input-2').value) || 0;
        const rate = parseFloat("{{$invoice->total_amount}}") || 0;
        
        // Assuming "unit" is a percentage of the rate (for example, if unit is 15, calculate 15% of the rate)
        const total = (unit / 100) * rate;  // Calculate as percentage of rate
        row.querySelector('.total-amount-2').value = total.toFixed(2);

        updateGrandTotal(); // Recalculate grand total every time a row is updated
    }
});


    // Listen for changes in the discount input to recalculate the grand total
    document.getElementById('discount').addEventListener('input', function() {
        updateGrandTotal(); // Recalculate grand total whenever the discount is changed
    });

    // Function to update grand total
    function updateGrandTotal() {
        let totalEstimate = 0;

        // Calculate total estimate by summing all row totals
        document.querySelectorAll('.total-amount-2').forEach(input => {
            totalEstimate += parseFloat(input.value) || 0;
        });

        // Display total estimate in the Total Estimate field
        document.getElementById('totalEstimate-2').value = totalEstimate.toFixed(2);

        // Get the discount value
        const discount = parseFloat(document.getElementById('discount').value) || 0;

        // Calculate grand total by subtracting the discount from the total estimate
        const grandTotal = totalEstimate - discount;

        // Display grand total in the Grand Total field
        document.getElementById('grandTotal').value = grandTotal.toFixed(2);
    }

    // Attach suggestion handlers to the initial textarea
});
</script>


<script>
$(document).ready(function () {
    // Listen for form submission
    $('#estimationForm').on('submit', function (e) {
        e.preventDefault();

        // Show SweetAlert confirmation
        Swal.fire({
            title: 'Confirmation',
            html: `
                <div>
                    <input type="checkbox" id="saveTemplate" />
                    <label for="saveTemplate"> Note: Do you want to save it as a template?</label>
                </div>
                <div id="templateNameContainer" style="display:none; margin-top: 10px;">
                    <label for="templateName">Template Name:</label>
                    <input type="text" id="templateName" class="swal2-input" placeholder="Enter template name" />
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'No, cancel!',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: true,
            preConfirm: () => {
                // If checkbox is checked but no template name provided, show validation error
                if ($('#saveTemplate').is(':checked') && !$('#templateName').val()) {
                    Swal.showValidationMessage('Please enter the template name.');
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Get checkbox value (1 if checked, 0 if not)
                const temp = $('#saveTemplate').is(':checked') ? 1 : 0;
                let templateName = '';

                // If template is to be saved, get the name from the input field
                if (temp) {
                    templateName = $('#templateName').val();
                }

                // Serialize the form data and append the temp and templateName
                const formData = $(this).serialize() + '&temp=' + temp + '&tempName=' + templateName ;

                // Make the AJAX request
                $.ajax({
                    url: "{{ route('esitmate-create-akc') }}",
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            showAlert(response.message, 'alert-success', 'mdi mdi-check-circle-outline');
                            setTimeout(() => {
                                window.location.href = "{{ route('estimate-list-akc') }}";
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
            }
        });

        // Show/hide the template name input based on checkbox status
        $(document).on('change', '#saveTemplate', function () {
            if ($(this).is(':checked')) {
                $('#templateNameContainer').show();
            } else {
                $('#templateNameContainer').hide();
                $('#templateName').val(''); // Clear template name input if checkbox is unchecked
            }
        });
    });

    // Function to display alerts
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
