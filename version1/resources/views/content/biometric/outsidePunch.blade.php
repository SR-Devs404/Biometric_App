<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outside Attendance Punch</title>
    
    <!-- Clean, lightweight styling font -->
    <link href="https://googleapis.com" rel="stylesheet">
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            padding: 25px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        .header h2 {
            font-size: 22px;
            color: #1e293b;
            font-weight: 600;
        }

        .header p {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        .info-box {
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            padding: 8px 0;
        }

        .info-row:not(:last-child) {
            border-bottom: 1px solid #f1f5f9;
        }

        .label {
            font-weight: 500;
            color: #64748b;
        }

        .value {
            font-weight: 600;
            color: #0f172a;
            text-align: right;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            text-align: center;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .alert-in { background-color: #e0f2fe; color: #0369a1; }
        .alert-out { background-color: #fef3c7; color: #b45309; }
        .alert-success { background-color: #dcfce7; color: #15803d; }

        .camera-box {
            width: 100%;
            height: 280px;
            background: #000;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            margin-bottom: 15px;
        }

        #camera {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
            display: none;
        }

        #photoPreview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .camera-placeholder {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 14px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        button {
            cursor: pointer;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            transition: background 0.2s;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
            padding: 10px 15px;
            flex: 1;
        }

        .btn-secondary:hover { background: #cbd5e1; }

        .btn-action {
            background: #2563eb;
            color: #fff;
            padding: 10px 15px;
            flex: 1;
        }

        .btn-action:hover { background: #1d4ed8; }

        .status-box {
            background: #f1f5f9;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            color: #475569;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit {
            width: 100%;
            background: #059669;
            color: #fff;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-submit:disabled {
            background: #cbd5e1;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .btn-submit:not(:disabled):hover { background: #047857; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Outside Attendance</h2>
        <p>Field GPS & Photo Verification</p>
    </div>

    <!-- Info Section -->
    <div class="info-box">
        <div class="info-row">
            <span class="label">Employee</span>
            <span class="value">{{ $outsideAttendance->employee->name ?? 'Arjanan' }}</span>
        </div>
        <div class="info-row">
            <span class="label">Location</span>
            <span class="value">{{ $outsideAttendance->location_name ?? 'Salem' }}</span>
        </div>
        <div class="info-row">
            <span class="label">Address</span>
            <span class="value">{{ $outsideAttendance->address ?? 'Salem' }}</span>
        </div>
        <div class="info-row">
            <span class="label">Date</span>
            <span class="value">{{ isset($outsideAttendance->work_date) ? $outsideAttendance->work_date->format('d-m-Y') : date('d-m-Y') }}</span>
        </div>
    </div>

    <!-- Dynamic Status Banner -->
    @if(!($outsideAttendance->in_punched_at ?? false))
        <div class="alert alert-in"><strong>IN Punch Mode</strong><br>Ready to capture photo and location.</div>
        @php $punchType = 'in'; $btnText = 'Submit Punch IN'; @endphp
    @elseif(!($outsideAttendance->out_punched_at ?? false))
        <div class="alert alert-out"><strong>OUT Punch Mode</strong><br>IN stamp verified. Ready to capture OUT exit parameters.</div>
        @php $punchType = 'out'; $btnText = 'Submit Punch OUT'; @endphp
    @else
        <div class="alert alert-success"><strong>Attendance Completed</strong><br>Both check-in and check-out logs are safely recorded today.</div>
    @endif

    @if(!($outsideAttendance->in_punched_at ?? false) || !($outsideAttendance->out_punched_at ?? false))
        <!-- Camera Stream Interface Box -->
        <div class="camera-box">
            <div id="placeholder" class="camera-placeholder">Camera has not been initialized</div>
            <video id="camera" autoplay playsinline></video>
            <img id="photoPreview" alt="Captured Frame">
        </div>
        <canvas id="canvas" width="640" height="480" style="display: none;"></canvas>

        <div class="btn-group">
            <button type="button" class="btn-secondary" id="startBtn">Start Camera</button>
            <button type="button" class="btn-action" id="captureBtn" disabled>Capture Snapshot</button>
        </div>

        <!-- GPS Verification Status Badge -->
        <div id="gpsStatus" class="status-box">
            Waiting for device GPS location accuracy verification...
        </div>

        <!-- Hidden input forms parameters -->
        <input type="hidden" id="lat"><input type="hidden" id="lng"><input type="hidden" id="acc">

        <!-- Final Submission Button -->
        <button type="button" id="submitBtn" class="btn-submit" disabled>{{ $btnText }}</button>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('camera');
    const preview = document.getElementById('photoPreview');
    const placeholder = document.getElementById('placeholder');
    const canvas = document.getElementById('canvas');
    const startBtn = document.getElementById('startBtn');
    const captureBtn = document.getElementById('captureBtn');
    const submitBtn = document.getElementById('submitBtn');
    const gpsStatus = document.getElementById('gpsStatus');

    let streamObj = null;
    let hasGps = false;
    let hasPhoto = false;

    // Camera Hardware Access Engine
    startBtn.addEventListener('click', async function() {
        try {
            streamObj = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false });
            video.srcObject = streamObj;
            video.style.display = 'block';
            placeholder.style.display = 'none';
            preview.style.display = 'none';
            captureBtn.removeAttribute('disabled');
        } catch (err) {
            alert('Hardware Access Rejection: Please allow camera system parameters inside browser.');
        }
    });

    // Capture Static Frame Image
    captureBtn.addEventListener('click', function() {
        if (!streamObj) return;
        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        preview.src = canvas.toDataURL('image/jpeg');
        preview.style.display = 'block';
        video.style.display = 'none';
        
        hasPhoto = true;
        checkFormValidity();
    });

    // Native Browser Geolocation Engine
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                document.getElementById('lat').value = pos.coords.latitude;
                document.getElementById('lng').value = pos.coords.longitude;
                document.getElementById('acc').value = pos.coords.accuracy;
                
                gpsStatus.style.color = '#15803d';
                gpsStatus.style.backgroundColor = '#dcfce7';
                gpsStatus.textContent = 'GPS location successfully locked (' + pos.coords.latitude.toFixed(4) + ', ' + pos.coords.longitude.toFixed(4) + ')';hasGps = true;checkFormValidity();},
function(err) 
{gpsStatus.style.color = '#b91c1c';gpsStatus.style.backgroundColor = '#fee2e2';gpsStatus.textContent = 'GPS Capture Error: Access tracking permissions denied.';},
{ enableHighAccuracy: true, timeout: 10000 });}
function checkFormValidity() {if (hasGps && hasPhoto) {submitBtn.removeAttribute('disabled');}}
submitBtn.addEventListener('click', function() {submitBtn.setAttribute('disabled', 'true');submitBtn.textContent = 'Sending...';const dataPayload = {punch_type: '{{ $punchType ?? "in" }}',latitude: document.getElementById('lat').value,longitude: document.getElementById('lng').value,image: preview.src,_token: '{{ csrf_token() }}'};
fetch(window.location.href, {method: 'POST',headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },body: JSON.stringify(dataPayload)})
.then(res => res.json()).then(data => {if(data.success) {window.location.reload();} else {alert('Error: ' + (data.message || 'Verification rejected.'));submitBtn.removeAttribute('disabled');submitBtn.textContent = 'Retry Submission';}}).catch(err => {alert('Transmission error. Check network channels.');submitBtn.removeAttribute('disabled');});
});});