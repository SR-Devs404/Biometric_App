@extends('layouts/contentNavbarLayout')

@section('title', 'Common Attendance')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card mt-5">

            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-camera-marker-outline"></i>
                    Mark Attendance
                </h5>
            </div>

            <div class="card-body">

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('commonAttendance.start') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label">Select Employee</label>

                        <select class="form-select" name="employee_id" required>
                            <option value="">-- Select Employee --</option>

                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="mdi mdi-arrow-right-circle"></i>
                        Continue to Capture
                    </button>
                </form>

            </div>

        </div>

    </div>
</div>

@endsection