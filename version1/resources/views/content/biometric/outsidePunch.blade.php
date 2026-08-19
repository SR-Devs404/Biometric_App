@php
    use Carbon\Carbon;
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Outside Attendance Punch</title>

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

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

            box-shadow:
                0 4px 20px rgba(0, 0, 0, 0.05);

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

            gap: 10px;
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

            word-break: break-word;
        }

        .alert {
            padding: 12px;

            border-radius: 8px;

            font-size: 14px;

            text-align: center;

            font-weight: 500;

            margin-bottom: 20px;
        }

        .alert-in {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .alert-out {
            background-color: #fef3c7;
            color: #b45309;
        }

        /*
        |--------------------------------------------------------------------------
        | CAMERA
        |--------------------------------------------------------------------------
        */

        .camera-box {
            width: 100%;
            height: 280px;

            background: #000;

            border-radius: 8px;

            overflow: hidden;

            position: relative;

            margin-bottom: 15px;

            z-index: 1;
        }

        #camera {
            width: 100%;
            height: 100%;

            object-fit: cover;

            /*
            Mirror live selfie camera
            */
            transform: scaleX(-1);

            display: none;

            background: #000;
        }

        #photoPreview {
            width: 100%;
            height: 100%;

            object-fit: cover;

            display: none;

            background: #000;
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

            padding: 20px;

            text-align: center;

            background: #000;

            z-index: 2;
        }

        /*
        |--------------------------------------------------------------------------
        | BUTTONS
        |--------------------------------------------------------------------------
        */

        .btn-group {
            display: flex;

            gap: 10px;

            margin-bottom: 20px;

            position: relative;

            z-index: 10;
        }

        button {
            cursor: pointer;

            border: none;

            border-radius: 6px;

            font-weight: 500;

            font-size: 14px;

            transition: background 0.2s;

            touch-action: manipulation;

            -webkit-tap-highlight-color: transparent;
        }

        .btn-secondary {
            background: #e2e8f0;

            color: #334155;

            padding: 12px 15px;

            flex: 1;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .btn-action {
            background: #2563eb;

            color: #fff;

            padding: 12px 15px;

            flex: 1;
        }

        .btn-action:hover {
            background: #1d4ed8;
        }

        .btn-secondary:disabled,
        .btn-action:disabled {
            background: #cbd5e1;

            color: #94a3b8;

            cursor: not-allowed;
        }

        .btn-gps-retry {
            width: 100%;

            background: #475569;

            color: #fff;

            padding: 8px;

            font-size: 12px;

            border-radius: 6px;

            margin-bottom: 15px;

            font-weight: 600;
        }

        .btn-gps-retry:hover {
            background: #334155;
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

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

            text-align: center;

            line-height: 1.4;
        }

        /*
        |--------------------------------------------------------------------------
        | SUBMIT
        |--------------------------------------------------------------------------
        */

        .btn-submit {
            width: 100%;

            background: #059669;

            color: #fff;

            padding: 14px;

            font-size: 16px;

            font-weight: 600;

            border-radius: 8px;

            position: relative;

            z-index: 10;
        }

        .btn-submit:hover {
            background: #047857;
        }

        .btn-submit:disabled {
            background: #cbd5e1;

            color: #94a3b8;

            cursor: not-allowed;
        }

        /*
        |--------------------------------------------------------------------------
        | CAMERA ERROR BOX
        |--------------------------------------------------------------------------
        */

        #cameraError {
            display: none;

            background: #fee2e2;

            color: #b91c1c;

            padding: 10px;

            border-radius: 8px;

            font-size: 13px;

            text-align: center;

            margin-bottom: 15px;

            line-height: 1.5;
        }

        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 480px) {

            body {
                padding: 10px;
            }

            .container {
                padding: 18px;
            }

            .camera-box {
                height: 300px;
            }

            .info-row {
                font-size: 13px;
            }

            .btn-group {
                gap: 8px;
            }

            button {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- =========================================================
         HEADER
    ========================================================== -->

    <div class="header">

        <h2>Outside Attendance</h2>

        <p>
            Field GPS & Photo Verification
        </p>

    </div>


    <!-- =========================================================
         EMPLOYEE INFORMATION
    ========================================================== -->

    <div class="info-box">

        <div class="info-row">

            <span class="label">
                Employee
            </span>

            <span class="value">
                {{ $outsideAttendance->employee->name ?? 'N/A' }}
            </span>

        </div>


        <div class="info-row">

            <span class="label">
                Location
            </span>

            <span class="value">
                {{ $outsideAttendance->location_name ?? 'Salem Office' }}
            </span>

        </div>


        <div class="info-row">

            <span class="label">
                Address
            </span>

            <span class="value">
                {{ $outsideAttendance->address ?? 'N/A' }}
            </span>

        </div>


        <div class="info-row">

            <span class="label">
                Date
            </span>

            <span class="value">

                {{
                    isset($outsideAttendance->work_date)
                    ? Carbon::parse($outsideAttendance->work_date)->format('d-m-Y')
                    : date('d-m-Y')
                }}

            </span>

        </div>

    </div>


    <!-- =========================================================
         STATUS
    ========================================================== -->

    @php
        $currentStatus = (int) ($outsideAttendance->status ?? 28);
    @endphp


    @if($currentStatus === 28)

        <div class="alert alert-in">

            <strong>
                IN Punch Mode
            </strong>

            <br>

            Ready to capture photo and location parameters.

        </div>

        @php
            $btnText = 'Submit Punch IN';
        @endphp


    @elseif($currentStatus === 29)

        <div class="alert alert-out">

            <strong>
                OUT Punch Mode
            </strong>

            <br>

            IN stamp verified.
            Ready to capture OUT exit parameters.

        </div>

        @php
            $btnText = 'Submit Punch OUT';
        @endphp

    @endif


    <!-- =========================================================
         CAMERA
    ========================================================== -->

    <div class="camera-box">

        <div id="placeholder"
             class="camera-placeholder">

            Camera status:
            Idle.
            Click "Start Camera" below.

        </div>


        <video id="camera"
               autoplay
               playsinline
               muted>
        </video>


        <img id="photoPreview"
             alt="Captured Frame">

    </div>


    <!-- =========================================================
         CAMERA ERROR
    ========================================================== -->

    <div id="cameraError"></div>


    <!-- =========================================================
         CANVAS
    ========================================================== -->

    <canvas id="canvas"
            width="640"
            height="480"
            style="display:none;">
    </canvas>


    <!-- =========================================================
         CAMERA BUTTONS
    ========================================================== -->

    <div class="btn-group">

        <button type="button"
                class="btn-secondary"
                id="startBtn">

            Start Camera

        </button>


        <button type="button"
                class="btn-action"
                id="captureBtn">

            Capture Snapshot

        </button>

    </div>


    <!-- =========================================================
         GPS STATUS
    ========================================================== -->

    <div id="gpsStatus"
         class="status-box">

        🔄 Initiating automatic mobile location request...

    </div>


    <!-- =========================================================
         GPS RETRY
    ========================================================== -->

    <button type="button"
            class="btn-gps-retry"
            id="retryGpsBtn">

        🎯 Wake Up GPS / Request Permission

    </button>


    <!-- =========================================================
         GPS HIDDEN INPUTS
    ========================================================== -->

    <input type="hidden"
           id="lat">

    <input type="hidden"
           id="lng">

    <input type="hidden"
           id="acc">


    <!-- =========================================================
         SUBMIT
    ========================================================== -->

    <button type="button"
            id="submitBtn"
            class="btn-submit"
            disabled>

        {{ $btnText ?? 'Submit Punch' }}

    </button>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    var video = document.getElementById('camera');

    var preview = document.getElementById('photoPreview');

    var placeholder = document.getElementById('placeholder');

    var canvas = document.getElementById('canvas');

    var startBtn = document.getElementById('startBtn');

    var captureBtn = document.getElementById('captureBtn');

    var submitBtn = document.getElementById('submitBtn');

    var retryGpsBtn = document.getElementById('retryGpsBtn');

    var cameraError = document.getElementById('cameraError');

    var latInput = document.getElementById('lat');

    var lngInput = document.getElementById('lng');

    var accInput = document.getElementById('acc');

    var gpsStatus = document.getElementById('gpsStatus');


    /*
    |--------------------------------------------------------------------------
    | VARIABLES
    |--------------------------------------------------------------------------
    */

    var streamInstance = null;

    var locationCaptured = false;

    var photoCaptured = false;

    var rawPhotoData = null;


    /*
    |--------------------------------------------------------------------------
    | SHOW CAMERA ERROR
    |--------------------------------------------------------------------------
    */

    function showCameraError(message) {

        if (!cameraError) {
            return;
        }

        cameraError.style.display = 'block';

        cameraError.innerHTML = message;

    }


    /*
    |--------------------------------------------------------------------------
    | HIDE CAMERA ERROR
    |--------------------------------------------------------------------------
    */

    function hideCameraError() {

        if (!cameraError) {
            return;
        }

        cameraError.style.display = 'none';

        cameraError.innerHTML = '';

    }


    /*
    |--------------------------------------------------------------------------
    | STOP CAMERA
    |--------------------------------------------------------------------------
    */

    function stopCamera() {

        if (streamInstance) {

            streamInstance
                .getTracks()
                .forEach(function (track) {

                    track.stop();

                });

            streamInstance = null;
        }

        if (video) {

            video.srcObject = null;

            video.style.display = 'none';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | TOGGLE SUBMIT
    |--------------------------------------------------------------------------
    */

    function toggleSubmit() {

        if (!submitBtn) {
            return;
        }

        submitBtn.disabled =
            !(locationCaptured && photoCaptured);

    }


    /*
    |--------------------------------------------------------------------------
    | GPS
    |--------------------------------------------------------------------------
    */

    function initGeolocation(highAccuracy) {

        if (highAccuracy === undefined) {
            highAccuracy = true;
        }


        if (!navigator.geolocation) {

            if (gpsStatus) {

                gpsStatus.textContent =
                    '❌ GPS Hardware access missing or blocked.';

            }

            return;
        }


        if (gpsStatus) {

            gpsStatus.style.backgroundColor =
                '#f1f5f9';

            gpsStatus.style.color =
                '#475569';

            gpsStatus.textContent =
                highAccuracy
                    ? '🔄 Standing by for Satellite GPS lock...'
                    : '🔄 Falling back to cellular network location...';

        }


        navigator.geolocation.getCurrentPosition(

            function (position) {

                if (latInput) {

                    latInput.value =
                        position.coords.latitude;

                }


                if (lngInput) {

                    lngInput.value =
                        position.coords.longitude;

                }


                if (accInput) {

                    accInput.value =
                        position.coords.accuracy;

                }


                locationCaptured = true;


                if (gpsStatus) {

                    gpsStatus.style.color =
                        '#15803d';

                    gpsStatus.style.backgroundColor =
                        '#dcfce7';

                    gpsStatus.textContent =
                        '✅ GPS Verified (Accuracy: '
                        + Math.round(position.coords.accuracy)
                        + 'm)';

                }


                toggleSubmit();

            },


            function (error) {

                console.warn(
                    'GPS error code:',
                    error.code
                );


                if (
                    error.code === error.TIMEOUT &&
                    highAccuracy
                ) {

                    initGeolocation(false);

                    return;
                }


                if (gpsStatus) {

                    gpsStatus.style.backgroundColor =
                        '#fee2e2';

                    gpsStatus.style.color =
                        '#ef4444';


                    if (
                        error.code ===
                        error.PERMISSION_DENIED
                    ) {

                        gpsStatus.innerHTML =
                            '❌ <strong>Location Denied!</strong><br>' +
                            'Please allow Location permission for this website.';

                    } else {

                        gpsStatus.textContent =
                            '❌ GPS Lookup Failed. Please click the button below to retry.';

                    }

                }

            },

            {

                enableHighAccuracy: highAccuracy,

                timeout: 7000,

                maximumAge: 0

            }

        );

    }


    /*
    |--------------------------------------------------------------------------
    | GPS RETRY BUTTON
    |--------------------------------------------------------------------------
    */

    if (retryGpsBtn) {

        retryGpsBtn.addEventListener(
            'click',
            function () {

                initGeolocation(true);

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | START CAMERA
    |--------------------------------------------------------------------------
    */

    if (startBtn) {

        startBtn.addEventListener(
            'click',
            async function () {

                console.log(
                    'Start Camera button clicked'
                );


                hideCameraError();


                /*
                |--------------------------------------------------------------------------
                | CHECK SECURE CONTEXT
                |--------------------------------------------------------------------------
                */

                if (!window.isSecureContext) {

                    showCameraError(
                        '❌ Camera requires a secure HTTPS connection.<br>' +
                        'Please open this page using HTTPS.'
                    );

                    alert(
                        'Camera requires HTTPS.\n\n' +
                        'Please open this page using HTTPS.'
                    );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | CHECK MEDIA DEVICES
                |--------------------------------------------------------------------------
                */

                if (!navigator.mediaDevices) {

                    showCameraError(
                        '❌ Camera API is not available in this browser.'
                    );

                    alert(
                        'Camera API is not available.\n\n' +
                        'Please use the latest Chrome browser.'
                    );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | CHECK GET USER MEDIA
                |--------------------------------------------------------------------------
                */

                if (
                    !navigator.mediaDevices.getUserMedia
                ) {

                    showCameraError(
                        '❌ This browser does not support camera access.'
                    );

                    alert(
                        'Camera access is not supported by this browser.'
                    );

                    return;
                }


                try {

                    /*
                    |--------------------------------------------------------------------------
                    | STOP PREVIOUS STREAM
                    |--------------------------------------------------------------------------
                    */

                    stopCamera();


                    startBtn.disabled = true;

                    startBtn.textContent =
                        'Starting Camera...';


                    /*
                    |--------------------------------------------------------------------------
                    | REQUEST CAMERA
                    |--------------------------------------------------------------------------
                    */

                    var stream =
                        await navigator.mediaDevices.getUserMedia({

                            video: {

                                facingMode: {
                                    ideal: 'user'
                                },

                                width: {
                                    ideal: 640
                                },

                                height: {
                                    ideal: 480
                                }

                            },

                            audio: false

                        });


                    console.log(
                        'Camera stream started',
                        stream
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | SAVE STREAM
                    |--------------------------------------------------------------------------
                    */

                    streamInstance = stream;


                    /*
                    |--------------------------------------------------------------------------
                    | SET VIDEO STREAM
                    |--------------------------------------------------------------------------
                    */

                    video.srcObject = stream;


                    /*
                    |--------------------------------------------------------------------------
                    | START VIDEO
                    |--------------------------------------------------------------------------
                    */

                    try {

                        await video.play();

                    } catch (playError) {

                        console.warn(
                            'Video play error:',
                            playError
                        );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | DISPLAY VIDEO
                    |--------------------------------------------------------------------------
                    */

                    video.style.display =
                        'block';

                    placeholder.style.display =
                        'none';

                    preview.style.display =
                        'none';


                    /*
                    |--------------------------------------------------------------------------
                    | BUTTON STATE
                    |--------------------------------------------------------------------------
                    */

                    startBtn.textContent =
                        'Retake Photo';

                    startBtn.disabled =
                        false;


                    photoCaptured =
                        false;

                    rawPhotoData =
                        null;


                    toggleSubmit();

                }

                catch (err) {

                    console.error(
                        'Camera Error:',
                        err
                    );

                    console.error(
                        'Camera Error Name:',
                        err.name
                    );

                    console.error(
                        'Camera Error Message:',
                        err.message
                    );


                    startBtn.disabled =
                        false;

                    startBtn.textContent =
                        'Start Camera';


                    var message =
                        'Unable to start camera.<br><br>';


                    /*
                    |--------------------------------------------------------------------------
                    | ERROR TYPES
                    |--------------------------------------------------------------------------
                    */

                    switch (err.name) {

                        case 'NotAllowedError':

                            message +=
                                '❌ Camera permission was denied.<br>' +
                                'Please allow Camera permission for this website and try again.';

                            break;


                        case 'PermissionDeniedError':

                            message +=
                                '❌ Camera permission was denied.<br>' +
                                'Please allow Camera permission in browser settings.';

                            break;


                        case 'NotFoundError':

                            message +=
                                '❌ No camera was found on this device.';

                            break;


                        case 'DevicesNotFoundError':

                            message +=
                                '❌ No camera device was found.';

                            break;


                        case 'NotReadableError':

                            message +=
                                '❌ Camera is already being used by another application.<br>' +
                                'Close other camera applications and try again.';

                            break;


                        case 'TrackStartError':

                            message +=
                                '❌ Camera could not be started.<br>' +
                                'Another application may be using the camera.';

                            break;


                        case 'SecurityError':

                            message +=
                                '❌ Camera access was blocked for security reasons.<br>' +
                                'Make sure this page is opened using HTTPS.';

                            break;


                        case 'AbortError':

                            message +=
                                '❌ Camera startup was interrupted.<br>' +
                                'Please try again.';

                            break;


                        case 'OverconstrainedError':

                            message +=
                                '❌ The requested camera configuration is not supported.<br>' +
                                'Try again using the device camera.';

                            break;


                        case 'TypeError':

                            message +=
                                '❌ Camera configuration is invalid or the browser blocked camera access.';

                            break;


                        default:

                            message +=
                                '❌ ' +
                                (err.name || 'Unknown Error') +
                                '<br>' +
                                (err.message || 'Unknown camera error.');

                            break;

                    }


                    showCameraError(message);


                    alert(
                        'Camera Error\n\n' +
                        (err.name || 'Unknown Error') +
                        '\n' +
                        (err.message || '')
                    );

                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CAPTURE SNAPSHOT
    |--------------------------------------------------------------------------
    */

    if (captureBtn) {

        captureBtn.addEventListener(
            'click',
            function () {

                /*
                |--------------------------------------------------------------------------
                | CHECK STREAM
                |--------------------------------------------------------------------------
                */

                if (
                    !streamInstance ||
                    !video ||
                    video.readyState < 2
                ) {

                    alert(
                        'Please click "Start Camera" first and wait for the camera preview.'
                    );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | GET CANVAS CONTEXT
                |--------------------------------------------------------------------------
                */

                var context =
                    canvas.getContext('2d');


                if (!context) {

                    alert(
                        'Unable to initialize image capture.'
                    );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | CLEAR CANVAS
                |--------------------------------------------------------------------------
                */

                context.clearRect(
                    0,
                    0,
                    canvas.width,
                    canvas.height
                );


                /*
                |--------------------------------------------------------------------------
                | MIRROR IMAGE
                |--------------------------------------------------------------------------
                */

                context.save();

                context.translate(
                    canvas.width,
                    0
                );

                context.scale(
                    -1,
                    1
                );


                /*
                |--------------------------------------------------------------------------
                | DRAW VIDEO FRAME
                |--------------------------------------------------------------------------
                */

                context.drawImage(
                    video,
                    0,
                    0,
                    canvas.width,
                    canvas.height
                );


                context.restore();


                /*
                |--------------------------------------------------------------------------
                | CONVERT TO IMAGE
                |--------------------------------------------------------------------------
                */

                rawPhotoData =
                    canvas.toDataURL(
                        'image/jpeg',
                        0.85
                    );


                /*
                |--------------------------------------------------------------------------
                | SHOW PREVIEW
                |--------------------------------------------------------------------------
                */

                if (preview) {

                    preview.src =
                        rawPhotoData;

                    preview.style.display =
                        'block';

                }


                /*
                |--------------------------------------------------------------------------
                | HIDE VIDEO
                |--------------------------------------------------------------------------
                */

                video.style.display =
                    'none';


                /*
                |--------------------------------------------------------------------------
                | MARK PHOTO CAPTURED
                |--------------------------------------------------------------------------
                */

                photoCaptured =
                    true;


                /*
                |--------------------------------------------------------------------------
                | STOP CAMERA
                |--------------------------------------------------------------------------
                */

                stopCamera();


                /*
                |--------------------------------------------------------------------------
                | BUTTON
                |--------------------------------------------------------------------------
                */

                startBtn.textContent =
                    'Retake Photo';


                toggleSubmit();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | SUBMIT ATTENDANCE
    |--------------------------------------------------------------------------
    */

    if (submitBtn) {

        submitBtn.addEventListener(
            'click',
            function () {

                /*
                |--------------------------------------------------------------------------
                | VALIDATE GPS
                |--------------------------------------------------------------------------
                */

                if (!locationCaptured) {

                    alert(
                        'Please wait for GPS location verification.'
                    );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | VALIDATE PHOTO
                |--------------------------------------------------------------------------
                */

                if (!photoCaptured || !rawPhotoData) {

                    alert(
                        'Please capture your photo first.'
                    );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | DISABLE BUTTON
                |--------------------------------------------------------------------------
                */

                submitBtn.disabled =
                    true;

                submitBtn.textContent =
                    'Processing Payload...';


                /*
                |--------------------------------------------------------------------------
                | PAYLOAD
                |--------------------------------------------------------------------------
                */

                var payload = {

                    latitude:
                        latInput.value,

                    longitude:
                        lngInput.value,

                    accuracy:
                        accInput.value,

                    image:
                        rawPhotoData

                };


                console.log(
                    'Submitting attendance payload'
                );


                /*
                |--------------------------------------------------------------------------
                | POST
                |--------------------------------------------------------------------------
                */

                fetch(
                    window.location.pathname,
                    {

                        method: 'POST',

                        headers: {

                            'Content-Type':
                                'application/json',

                            'X-CSRF-TOKEN':
                                document
                                    .querySelector(
                                        'meta[name="csrf-token"]'
                                    )
                                    .getAttribute('content'),

                            'Accept':
                                'application/json'

                        },

                        body:
                            JSON.stringify(payload)

                    }
                )


                /*
                |--------------------------------------------------------------------------
                | RESPONSE
                |--------------------------------------------------------------------------
                */

                .then(function (res) {

                    if (!res.ok) {

                        throw new Error(
                            'HTTP Error: ' +
                            res.status
                        );

                    }

                    return res.json();

                })


                /*
                |--------------------------------------------------------------------------
                | SUCCESS
                |--------------------------------------------------------------------------
                */

                .then(function (data) {

                    console.log(
                        'Server response:',
                        data
                    );


                    if (data.success) {

                        alert(
                            'Attendance successfully recorded!'
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | STOP CAMERA
                        |--------------------------------------------------------------------------
                        */

                        stopCamera();


                        /*
                        |--------------------------------------------------------------------------
                        | RELOAD
                        |--------------------------------------------------------------------------
                        */

                        window.location.reload();

                    }

                    else {

                        alert(
                            'Error: ' +
                            (
                                data.message ||
                                'Unable to record attendance.'
                            )
                        );


                        submitBtn.disabled =
                            false;

                        submitBtn.textContent =
                            'Retry Submit';

                    }

                })


                /*
                |--------------------------------------------------------------------------
                | ERROR
                |--------------------------------------------------------------------------
                */

                .catch(function (err) {

                    console.error(
                        'Submit Error:',
                        err
                    );


                    alert(
                        'Network data packet delivery failed.\n\n' +
                        err.message
                    );


                    submitBtn.disabled =
                        false;

                    submitBtn.textContent =
                        'Retry Submit';

                });

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | INITIAL GPS REQUEST
    |--------------------------------------------------------------------------
    */

    initGeolocation(true);


    /*
    |--------------------------------------------------------------------------
    | PAGE CLEANUP
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'beforeunload',
        function () {

            stopCamera();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | LOG CAMERA CAPABILITY
    |--------------------------------------------------------------------------
    */

    console.log(
        'Secure Context:',
        window.isSecureContext
    );

    console.log(
        'Media Devices:',
        !!navigator.mediaDevices
    );

    console.log(
        'getUserMedia:',
        !!(
            navigator.mediaDevices &&
            navigator.mediaDevices.getUserMedia
        )
    );

});
</script>

</body>
</html>