@extends('layouts/contentNavbarLayout')

@section('title', 'Outside Attendance Punch')

@section('content')

<style>
    body {
        background: #f5f5f9;
    }

    .punch-card {
        max-width: 650px;
        margin: 30px auto;
    }

    .camera-container {
        width: 100%;
        background: #000;
        border-radius: 12px;
        overflow: hidden;
        position: relative;
    }

    #camera {
        width: 100%;
        display: block;
        transform: scaleX(-1);
    }

    #photoPreview {
        width: 100%;
        display: none;
        border-radius: 12px;
    }

    .camera-placeholder {
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #aaa;
        flex-direction: column;
    }

    .location-status {
        font-size: 14px;
    }

    .info-row {
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }

    .info-label {
        font-weight: 600;
    }

    .punch-button {
        width: 100%;
        height: 55px;
        font-size: 18px;
        font-weight: 600;
    }

    #canvas {
        display: none;
    }
</style>

<div class="container-fluid">

    <div class="card punch-card">

        {{-- Header --}}
        <div class="card-header text-center">

            <h4 class="mb-1">

                <i class="mdi mdi-map-marker-account-outline"></i>

                Outside Attendance

            </h4>

            <small class="text-muted">

                Employee GPS & Photo Attendance

            </small>

        </div>


        <div class="card-body">

            {{-- Employee --}}
            <div class="mb-4">

                <div class="info-row">

                    <div class="info-label">
                        Employee
                    </div>

                    <div>
                        {{ $outsideAttendance->employee->name ?? '-' }}
                    </div>

                </div>


                <div class="info-row">

                    <div class="info-label">
                        Work Location
                    </div>

                    <div>
                        {{ $outsideAttendance->location_name }}
                    </div>

                </div>


                <div class="info-row">

                    <div class="info-label">
                        Address
                    </div>

                    <div>
                        {{ $outsideAttendance->address }}
                    </div>

                </div>


                <div class="info-row">

                    <div class="info-label">
                        Work Date
                    </div>

                    <div>
                        {{ $outsideAttendance->work_date->format('d-m-Y') }}
                    </div>

                </div>

            </div>


            {{-- Punch Type --}}

            @if(!$outsideAttendance->in_punched_at)

                <div class="alert alert-primary text-center">

                    <i class="mdi mdi-login mdi-24px"></i>

                    <strong>IN Punch</strong>

                    <br>

                    Please capture your photo and current location.

                </div>

                @php
                    $punchType = 'in';
                    $buttonText = 'Punch IN';
                    $buttonIcon = 'mdi-login';
                @endphp

            @elseif(!$outsideAttendance->out_punched_at)

                <div class="alert alert-warning text-center">

                    <i class="mdi mdi-logout mdi-24px"></i>

                    <strong>OUT Punch</strong>

                    <br>

                    Your IN punch is already recorded.
                    Please capture your photo and location for OUT.

                </div>

                @php
                    $punchType = 'out';
                    $buttonText = 'Punch OUT';
                    $buttonIcon = 'mdi-logout';
                @endphp

            @else

                <div class="alert alert-success text-center">

                    <i class="mdi mdi-check-circle mdi-36px"></i>

                    <h5 class="mt-2">
                        Attendance Completed
                    </h5>

                    <p class="mb-0">
                        Both IN and OUT punches have already been recorded.
                    </p>

                </div>

            @endif


            @if(
                !$outsideAttendance->in_punched_at ||
                !$outsideAttendance->out_punched_at
            )

                {{-- Camera --}}

                <div class="mb-4">

                    <label class="form-label fw-bold">

                        <i class="mdi mdi-camera-outline"></i>

                        Capture Photo

                    </label>

                    <div class="camera-container">

                        <video
                            id="camera"
                            autoplay
                            playsinline>
                        </video>

                        <img
                            id="photoPreview"
                            alt="Captured Photo">

                        <div
                            id="cameraPlaceholder"
                            class="camera-placeholder">

                            <i class="mdi mdi-camera-off mdi-48px"></i>

                            <span>
                                Camera not started
                            </span>

                        </div>

                    </div>

                    <canvas id="canvas"></canvas>

                    <div class="d-flex gap-2 mt-3">

                        <button
                            type="button"
                            class="btn btn-primary flex-fill"
                            id="startCamera">

                            <i class="mdi mdi-camera"></i>

                            Start Camera

                        </button>

                        <button
                            type="button"
                            class="btn btn-success flex-fill"
                            id="capturePhoto"
                            disabled>

                            <i class="mdi mdi-camera-iris"></i>

                            Capture Photo

                        </button>

                    </div>

                </div>


                {{-- GPS --}}

                <div class="mb-4">

                    <label class="form-label fw-bold">

                        <i class="mdi mdi-crosshairs-gps"></i>

                        Current Location

                    </label>

                    <div
                        id="locationStatus"
                        class="alert alert-warning location-status">

                        <i class="mdi mdi-map-marker-question"></i>

                        Waiting for GPS location...

                    </div>

                    <input
                        type="hidden"
                        id="latitude">

                    <input
                        type="hidden"
                        id="longitude">

                    <input
                        type="hidden"
                        id="accuracy">

                </div>


                {{-- Preview --}}

                <div
                    id="photoStatus"
                    class="alert alert-secondary"
                    style="display:none;">

                    <i class="mdi mdi-camera-check"></i>

                    Photo captured successfully.

                </div>


                {{-- Punch Button --}}

                <button
                    type="button"
                    id="punchButton"
                    class="btn btn-primary punch-button"
                    disabled>

                    <i class="mdi {{ $buttonIcon }}"></i>

                    {{ $buttonText }}

                </button>

            @endif

        </div>

    </div>

</div>


@include('content.alert.alert')

@endsection


@section('page-script')

<script>

$(document).ready(function () {

    let stream = null;

    let capturedPhoto = null;

    let gpsReady = false;

    let photoReady = false;


    const video = document.getElementById('camera');

    const canvas = document.getElementById('canvas');

    const preview = document.getElementById('photoPreview');

    const startCameraButton = $('#startCamera');

    const captureButton = $('#capturePhoto');

    const punchButton = $('#punchButton');


    /*
    |--------------------------------------------------------------------------
    | START CAMERA
    |--------------------------------------------------------------------------
    */

    startCameraButton.on('click', async function () {

        try {

            stream = await navigator.mediaDevices.getUserMedia({

                video: {
                    facingMode: 'user'
                },

                audio: false

            });


            video.srcObject = stream;

            $('#cameraPlaceholder').hide();

            captureButton.prop('disabled', false);

            startCameraButton
                .html('<i class="mdi mdi-camera"></i> Camera Started')
                .removeClass('btn-primary')
                .addClass('btn-success');


        } catch (error) {

            console.error(error);

            Swal.fire({

                icon: 'error',

                title: 'Camera Permission Required',

                text: 'Please allow camera permission to capture your attendance photo.'

            });

        }

    });


    /*
    |--------------------------------------------------------------------------
    | CAPTURE PHOTO
    |--------------------------------------------------------------------------
    */

    captureButton.on('click', function () {

        if (!stream) {

            return;

        }


        const width = video.videoWidth;

        const height = video.videoHeight;


        canvas.width = width;

        canvas.height = height;


        const context = canvas.getContext('2d');


        /*
        |--------------------------------------------------------------------------
        | Mirror correction
        |--------------------------------------------------------------------------
        */

        context.save();

        context.scale(-1, 1);

        context.drawImage(
            video,
            -width,
            0,
            width,
            height
        );

        context.restore();


        capturedPhoto = canvas.toDataURL(
            'image/jpeg',
            0.85
        );


        preview.src = capturedPhoto;

        preview.style.display = 'block';

        video.style.display = 'none';


        photoReady = true;


        $('#photoStatus')
            .removeClass('alert-secondary')
            .addClass('alert-success')
            .html(
                '<i class="mdi mdi-camera-check"></i> ' +
                'Photo captured successfully.'
            )
            .show();


        checkPunchReady();

    });


    /*
    |--------------------------------------------------------------------------
    | GET GPS LOCATION
    |--------------------------------------------------------------------------
    */

    if (navigator.geolocation) {

        navigator.geolocation.getCurrentPosition(

            function (position) {

                const latitude =
                    position.coords.latitude;

                const longitude =
                    position.coords.longitude;

                const accuracy =
                    position.coords.accuracy;


                $('#latitude').val(latitude);

                $('#longitude').val(longitude);

                $('#accuracy').val(accuracy);


                gpsReady = true;


                $('#locationStatus')
                    .removeClass('alert-warning')
                    .addClass('alert-success')
                    .html(

                        '<i class="mdi mdi-map-marker-check"></i> ' +

                        '<strong>Location captured</strong><br>' +

                        'Latitude: ' +
                        latitude.toFixed(7) +

                        '<br>Longitude: ' +
                        longitude.toFixed(7) +

                        '<br>Accuracy: ' +
                        accuracy.toFixed(2) +
                        ' meters'

                    );


                checkPunchReady();

            },

            function (error) {

                console.error(error);


                $('#locationStatus')
                    .removeClass('alert-warning')
                    .addClass('alert-danger')
                    .html(

                        '<i class="mdi mdi-map-marker-off"></i> ' +

                        '<strong>Unable to get location.</strong><br>' +

                        'Please enable GPS/location permission and try again.'

                    );

            },

            {

                enableHighAccuracy: true,

                timeout: 15000,

                maximumAge: 0

            }

        );

    } else {

        $('#locationStatus')
            .removeClass('alert-warning')
            .addClass('alert-danger')
            .text(
                'GPS is not supported by this browser.'
            );

    }


    /*
    |--------------------------------------------------------------------------
    | CHECK PUNCH READY
    |--------------------------------------------------------------------------
    */

    function checkPunchReady() {

        if (
            gpsReady &&
            photoReady
        ) {

            punchButton.prop(
                'disabled',
                false
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | PUNCH
    |--------------------------------------------------------------------------
    */

    punchButton.on('click', function () {

        if (!gpsReady || !photoReady) {

            Swal.fire({

                icon: 'warning',

                title: 'Incomplete',

                text: 'Please capture your photo and GPS location before punching.'

            });

            return;

        }


        const punchType = "{{ $punchType ?? '' }}";

        const punchText =
            punchType === 'in'
                ? 'IN'
                : 'OUT';


        Swal.fire({

            title: 'Confirm ' + punchText + ' Punch',

            text:
                'Your photo and current GPS location will be recorded.',

            icon: 'question',

            showCancelButton: true,

            confirmButtonText:
                'Yes, Punch ' + punchText,

            cancelButtonText: 'Cancel',

            reverseButtons: true

        }).then(function (result) {

            if (!result.isConfirmed) {

                return;

            }


            showLoader();


            $.ajax({

                url:
                    "{{ route('submit-punch', ['token' => $outsideAttendance->punch_token]) }}",

                type: 'POST',

                data: {

                    _token:
                        "{{ csrf_token() }}",

                    punch_type:
                        punchType,

                    latitude:
                        $('#latitude').val(),

                    longitude:
                        $('#longitude').val(),

                    accuracy:
                        $('#accuracy').val(),

                    photo:
                        capturedPhoto

                },


                success: function (response) {

                    hideLoader();


                    if (response.success) {

                        Swal.fire({

                            icon: 'success',

                            title:
                                punchText +
                                ' Punch Successful',

                            text:
                                response.message,

                            confirmButtonText:
                                'OK'

                        }).then(function () {

                            location.reload();

                        });

                    } else {

                        Swal.fire({

                            icon: 'error',

                            title: 'Unable to Punch',

                            text:
                                response.message

                        });

                    }

                },


                error: function (xhr) {

                    hideLoader();


                    const message =
                        xhr.responseJSON?.message ||
                        'Unable to submit attendance punch.';


                    Swal.fire({

                        icon: 'error',

                        title: 'Punch Failed',

                        text: message

                    });

                }

            });

        });

    });


    /*
    |--------------------------------------------------------------------------
    | STOP CAMERA
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'beforeunload',
        function () {

            if (stream) {

                stream
                    .getTracks()
                    .forEach(
                        track => track.stop()
                    );

            }

        }
    );

});


/*
|--------------------------------------------------------------------------
| LOADER
|--------------------------------------------------------------------------
*/

function showLoader() {

    if ($('#loadingOverlay').length) {

        $('#loadingOverlay').fadeIn();

    }

}


function hideLoader() {

    if ($('#loadingOverlay').length) {

        $('#loadingOverlay').fadeOut();

    }

}

</script>

@endsection