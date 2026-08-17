<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outside Attendance Punch</title>
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: #f4f6f9; color: #333; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .container { width: 100%; max-width: 500px; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); overflow: hidden; padding: 25px; }
        .header { text-align: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0; }
        .header h2 { font-size: 22px; color: #1e293b; font-weight: 600; }
        .header p { font-size: 13px; color: #64748b; margin-top: 4px; }
        .info-box { background: #f8fafc; border-radius: 8px; padding: 15px; margin-bottom: 20px; }
        .info-row { display: flex; justify-content: space-between; align-items: center; font-size: 14px; padding: 10px 0; }
        .info-row:not(:last-child) { border-bottom: 1px solid #f1f5f9; }
        .label { font-weight: 500; color: #64748b; }
        .value { font-weight: 600; color: #0f172a; text-align: right; }
        
        /* Dropdown selector styling for standalone execution */
        .select-input { width: 60%; padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px; font-weight: 600; color: #0f172a; outline: none; background: #fff; }
        
        .alert { padding: 12px; border-radius: 8px; font-size: 14px; text-align: center; font-weight: 500; margin-bottom: 20px; }
        .alert-in { background-color: #e0f2fe; color: #0369a1; }
        .camera-box { width: 100%; height: 280px; background: #000; border-radius: 8px; overflow: hidden; position: relative; margin-bottom: 15px; z-index: 1; }
        #camera { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); display: none; }
        #photoPreview { width: 100%; height: 100%; object-fit: cover; display: none; }
        .camera-placeholder { position: absolute; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 14px; padding: 20px; text-align: center; }
        .btn-group { display: flex; gap: 10px; margin-bottom: 20px; position: relative; z-index: 10; }
        button { cursor: pointer; border: none; border-radius: 6px; font-weight: 500; font-size: 14px; transition: background 0.2s; touch-action: manipulation; }
        .btn-secondary { background: #e2e8f0; color: #334155; padding: 12px 15px; flex: 1; }
        .btn-action { background: #2563eb; color: #fff; padding: 12px 15px; flex: 1; }
        .btn-action:disabled, .btn-secondary:disabled { background: #e2e8f0; color: #94a3b8; cursor: not-allowed; opacity: 0.6; }
        .status-box { background: #f1f5f9; padding: 12px; border-radius: 8px; font-size: 13px; color: #475569; margin-bottom: 20px; display: flex; align-items: center; justify-content: center; gap: 8px; text-align: center; line-height: 1.4; }
        .btn-submit { width: 100%; background: #059669; color: #fff; padding: 14px; font-size: 16px; font-weight: 600; border-radius: 8px; position: relative; z-index: 10; }
        .btn-submit:disabled { background: #cbd5e1; color: #94a3b8; cursor: not-allowed; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Outside Attendance</h2>
        <p>Field GPS & Photo Verification</p>
    </div>

    <!-- Info Section with Standard Select Dropdowns -->
    <div class="info-box">
        <div class="info-row">
            <span class="label">Employee</span>
            <select id="employee_select" class="select-input">
                <option value="">-- Choose Name --</option>
                <option value="Arjanan">Arjanan</option>
                <option value="Employee B">Employee B</option>
                <option value="Employee C">Employee C</option>
            </select>
        </div>
        
        <div class="info-row">
            <span class="label">Location</span>
            <select id="location_select" class="select-input">
                <option value="Salem">Salem Office</option>
                <option value="Field Site A">Field Site A</option>
                <option value="Field Site B">Field Site B</option>
            </select>
        </div>

        <div class="info-row">
            <span class="label">Date</span>
            <span id="current_date" class="value">--/--/----</span>
        </div>
    </div>

    <div class="alert alert-in"><strong>Attendance Mode</strong><br>Ready to capture photo and location parameters.</div>

    <div class="camera-box">
        <div id="placeholder" class="camera-placeholder">Camera status: Idle. Click 'Start Camera' below.</div>
        <video id="camera" autoplay playsinline muted></video>
        <img id="photoPreview" alt="Captured Frame">
    </div>
    <canvas id="canvas" width="640" height="480" style="display: none;"></canvas>

    <div class="btn-group">
        <button type="button" class="btn-secondary" id="startBtn">Start Camera</button>
        <button type="button" class="btn-action" id="captureBtn" disabled>Capture Snapshot</button>
    </div>

    <div id="gpsStatus" class="status-box">Waiting for hardware device GPS location...</div>

    <!-- Hidden layout parameters to collect hardware values -->
    <input type="hidden" id="lat"><input type="hidden" id="lng"><input type="hidden" id="acc">

    <button type="button" id="submitBtn" class="btn-submit" disabled>Submit Punch Entry</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var video = document.getElementById('camera');
    var preview = document.getElementById('photoPreview');
    var placeholder = document.getElementById('placeholder');
    var canvas = document.getElementById('canvas');
    var startBtn = document.getElementById('startBtn');
    var captureBtn = document.getElementById('captureBtn');
    var submitBtn = document.getElementById('submitBtn');

    var latInput = document.getElementById('lat');
    var lngInput = document.getElementById('lng');
    var accInput = document.getElementById('acc');
    var gpsStatus = document.getElementById('gpsStatus');
    var dateDisplay = document.getElementById('current_date');
    var empSelect = document.getElementById('employee_select');

    var streamInstance = null;
    var locationCaptured = false;
    var photoCaptured = false;
    var rawPhotoData = null;

    // Dynamically set today's local system date
    if (dateDisplay) {
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var yyyy = today.getFullYear();
        dateDisplay.textContent = dd + '-' + mm + '-' + yyyy;
    }

    if (empSelect) {
        empSelect.addEventListener('change', toggleSubmit);
    }

    function initGeolocation(highAccuracy) {
        if (highAccuracy === undefined) highAccuracy = true;
        if (!navigator.geolocation) {
            if (gpsStatus) gpsStatus.textContent = '❌ GPS not supported by browser.';
            return;
        }
        navigator.geolocation.getCurrentPosition(
            function(position) {
                if (latInput) latInput.value = position.coords.latitude;
                if (lngInput) lngInput.value = position.coords.longitude;
                if (accInput) accInput.value = position.coords.accuracy;
                locationCaptured = true;
                if (gpsStatus) {
                    gpsStatus.style.color = '#15803d';
                    gpsStatus.style.backgroundColor = '#dcfce7';
                    gpsStatus.textContent = '✅ GPS Active (Accuracy: ' + Math.round(position.coords.accuracy) + 'm)';
                }
                toggleSubmit();
            },
            function(error) {
                if (error.code === error.TIMEOUT && highAccuracy) {
                    initGeolocation(false);
                } else {
                    if (gpsStatus) {
                        gpsStatus.style.backgroundColor = '#fee2e2';
                        gpsStatus.style.color = '#ef4444';
                        gpsStatus.textContent = '❌ GPS Error: Ensure location services are active.';
                    }
                }
            },
            { enableHighAccuracy: highAccuracy, timeout: 10000, maximumAge: 0 }
        );
    }

    if (startBtn) {
        startBtn.addEventListener('click', function() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Camera blocked. Make sure this webpage link uses HTTPS:// or localhost.');
                return;
            }
            if (streamInstance) {
                streamInstance.getTracks().forEach(function(track) { track.stop(); });
            }
            navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false })
            .then(function(stream) {
                streamInstance = stream;
                if (video) { video.srcObject = stream; video.style.display = 'block'; }
                if (placeholder) placeholder.style.display = 'none';
                if (preview) preview.style.display = 'none';
                if (captureBtn) captureBtn.disabled = false;
                startBtn.textContent = 'Retake Photo';
                photoCaptured = false;
                toggleSubmit();
            }).catch(function(err) {
                alert('Camera Access Denied.');
            });
        });
    }

    if (captureBtn) {
        captureBtn.addEventListener('click', function() {
            if (!streamInstance) return;
            var context = canvas.getContext('2d');
context.clearRect(0, 0, canvas.width, canvas.height);
context.save();
context.translate(canvas.width, 0);
context.scale(-1, 1);
context.drawImage(video, 0, 0, canvas.width, canvas.height);
context.restore();rawPhotoData = canvas.toDataURL('image/jpeg', 0.85);
preview.src = rawPhotoData;video.style.display = 'none';
preview.style.display = 'block';photoCaptured = true;
streamInstance.getTracks().forEach(function(track) { track.stop(); });
streamInstance = null;toggleSubmit();
});

}
function toggleSubmit() 
{
    var baseValid = locationCaptured && photoCaptured;
    if (empSelect && empSelect.value === "") {baseValid = false;}
    if (submitBtn) submitBtn.disabled = !baseValid;}
    if (submitBtn) {submitBtn.addEventListener('click', function() {var summaryMessage ='Punch Log Local Verification:\n\n' +'Employee: ' + (empSelect ? empSelect.value : 'Unknown') + '\n' +'Location: ' + document.getElementById('location_select').value + '\n' +'Latitude: ' + latInput.value + '\n' +'Longitude: ' + lngInput.value + '\n\n' +'Photo Base64 String Captured Successfully!';
    alert(summaryMessage);console.log('Captured Base64 Photo Data:', rawPhotoData);
        });}
initGeolocation(true);});
