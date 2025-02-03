<style>
/* Loader Overlay Styling */
#loadingOverlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7); /* Dark transparent background */
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Futuristic Loader Design */
.neon-loader {
    width: 60px;
    height: 60px;
    border: 4px solid transparent;
    border-radius: 50%;
    border-top: 4px solid {{ $theme->textColor}}; /* Neon Blue */
    border-right: 4px solid {{ $theme->primaryColor}}; /* Neon Purple */
    animation: spin 1.2s linear infinite, pulse 1.5s infinite ease-in-out;
    box-shadow: 0 0 10px {{ $theme->textColor}}, 0 0 20px {{ $theme->primaryColor}};
}

/* Rotation Animation */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Glowing Pulse Animation */
@keyframes pulse {
    0% { box-shadow: 0 0 10px {{ $theme->textColor}}, 0 0 20px {{ $theme->primaryColor}}; }
    50% { box-shadow: 0 0 15px {{ $theme->textColor}}, 0 0 30px {{ $theme->primaryColor}}; }
    100% { box-shadow: 0 0 10px {{ $theme->textColor}}, 0 0 20px {{ $theme->primaryColor}}; }
}
</style>


<div id="loadingOverlay">
    <div class="neon-loader"></div>
</div>
