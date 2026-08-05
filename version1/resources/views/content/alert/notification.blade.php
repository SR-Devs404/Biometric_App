<style>
    #notification-icon {
        position: absolute;
        bottom: 20px;
        right: 20px;
        font-size: 42px;  /* Increased size of bell */
        color: #f1c40f;   /* Gold/yellow bell */
        cursor: move;
        z-index: 9999;
        user-select: none;
        transition: transform 0.2s ease;
    }

    #notification-icon:hover {
        transform: scale(1.2);
        color: #f39c12; /* Slightly darker on hover */
    }

    #notification-count {
        position: absolute;
        top: 5px;   /* moved closer */
        right: -15px; /* moved closer */
        background: #2ed573;
        color: white;
        font-size: 13px;   /* slightly bigger */
        padding: 5px 5px;
        border-radius: 20%;
        font-weight: bold;
        line-height: 1;
    }
</style>
<style>
/* Updated popup styling */
.popup {
    padding: 12px;
    border-radius: 8px;
    color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    font-family: Arial, sans-serif;
    font-size: 13px;
    width: 300px; /* Increased width */
    margin-bottom: 6px; /* Space between popups */
    display: flex;
    flex-direction: column;
}

.popup-header {
    display: flex;
    justify-content: space-between;
    font-weight: normal; /* normal weight */
    font-size: 12px; /* smaller font */
}

.popup-body {
    margin: 6px 0;
    font-weight: bold; /* title bolder */
    font-size: 14px; 
}

.popup-footer {
    text-align: right;
    font-size: 12px;
    color: #fff; /* time white */
    opacity: 0.9;
}
#popup-container {
    /* absolute relative to wrapper, stacked vertically */
    display: flex;
    flex-direction: column;
}

</style>
@auth
{{ Auth::user()->notify }}
@if (auth()->user()->notify == 1)
<div id="notification-wrapper" class="relative inline-block">
    <div id="notification-icon" style="cursor: pointer;">
        <!-- Bell SVG -->
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="#ffb400" viewBox="0 0 16 16">
            <path d="M8 16a2 2 0 0 0 1.985-1.75H6.015A2 2 0 0 0 8 16zm.104-14a1 1 0 0 0-2.208 0A5.002 5.002 0 0 0 3 7v3.586l-.707.707A1 1 0 0 0 3 13h10a1 1 0 0 0 .707-1.707L13 10.586V7a5.002 5.002 0 0 0-4.896-5z"/>
        </svg>
        <span id="notification-count" class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full px-1">0</span>
    </div>

    <!-- Popup -->
    <div id="popup-container" class="absolute bottom-full left-0 w-72 hidden flex-col space-y-2 z-50"></div>
</div>

@endif
@endauth
