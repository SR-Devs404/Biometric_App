@php
    use Carbon\Carbon;
@endphp

@extends('layouts/contentNavbarLayout')

@section('title', 'Outside Attendance')

@section('content')

<style>
    .modal-lg-custom {
        max-width: 1150px;
    }

    .status-badge {
        cursor: pointer;
    }

    .clickable-row {
        cursor: pointer;
    }

    .location-link {
        cursor: pointer;
        text-decoration: none;
    }

    .photo-preview {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    .punch-section {
        border: 1px solid #e7e7e7;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .punch-section-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .in-section {
        background: #f8fbff;
    }

    .out-section {
        background: #fffaf8;
    }

    .verification-section {
        border-radius: 10px;
        padding: 15px;
    }

    .table th,
    .table td {
        vertical-align: middle;
        white-space: nowrap;
    }

    .card-datatable {
        overflow-x: auto;
    }

    .swal2-popup {
        z-index: 9999999 !important;
    }
</style>


{{-- ========================================================= --}}
{{-- DASHBOARD COUNTS --}}
{{-- ========================================================= --}}

<div class="row g-4 mb-6">

    {{-- Total --}}
    <div class="col-sm-6 col-xl-3 mb-4">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div class="me-1">

                        <p class="text-heading mb-1">
                            Total
                        </p>

                        <h4 class="mb-1">
                            {{ $totalCount ?? 0 }}
                        </h4>

                    </div>

                    <div class="avatar">

                        <div class="avatar-initial bg-label-primary rounded">

                            <div class="mdi mdi-calendar-account mdi-36px"></div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Pending / Assigned --}}
    <div class="col-sm-6 col-xl-3 mb-4">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div class="me-1">

                        <p class="text-heading mb-1">
                            Pending
                        </p>

                        <h4 class="mb-1">
                            {{ $pendingCount ?? 0 }}
                        </h4>

                    </div>

                    <div class="avatar">

                        <div class="avatar-initial bg-label-warning rounded">

                            <div class="mdi mdi-clock-alert-outline mdi-36px"></div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Punched --}}
    <div class="col-sm-6 col-xl-3 mb-4">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div class="me-1">

                        <p class="text-heading mb-1">
                            Punched
                        </p>

                        <h4 class="mb-1">
                            {{ $punchedCount ?? 0 }}
                        </h4>

                    </div>

                    <div class="avatar">

                        <div class="avatar-initial bg-label-info rounded">

                            <div class="mdi mdi-map-marker-check mdi-36px"></div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Verified --}}
    <div class="col-sm-6 col-xl-3 mb-4">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div class="me-1">

                        <p class="text-heading mb-1">
                            Verified
                        </p>

                        <h4 class="mb-1">
                            {{ $verifiedCount ?? 0 }}
                        </h4>

                    </div>

                    <div class="avatar">

                        <div class="avatar-initial bg-label-success rounded">

                            <div class="mdi mdi-check-decagram mdi-36px"></div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<hr class="my-4">


{{-- ========================================================= --}}
{{-- MAIN TABLE --}}
{{-- ========================================================= --}}

<div class="card" style="margin-top:-10px;">

    <div class="card-header d-flex justify-content-between align-items-center">

        <div></div>

        <div class="d-flex align-items-center">

            {{-- Search --}}
            <form method="GET"
                  action="{{ route('outsideAttendance') }}"
                  id="filterForm">

                <div class="me-3">

                    <input type="search"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="Search"
                           id="searchInput">

                </div>

            </form>


            {{-- Create --}}
            <button type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#outsideAttendanceModal">

                <i class="mdi mdi-plus"></i>

                Create Outside Attendance

            </button>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- TABLE --}}
    {{-- ========================================================= --}}

    <div class="card-datatable table-responsive"
         style="max-height:550px; overflow-y:hidden; overflow-x:auto;">

        <table class="table table-hover">

            <thead>

                <tr>

                    <th style="width:50px;"></th>

                    <th style="width:60px;text-align:center;">
                        S.No
                    </th>

                    <th style="min-width:180px;text-align:center;">
                        Employee
                    </th>

                    <th style="min-width:220px;text-align:center;">
                        Email
                    </th>

                    <th style="min-width:180px;text-align:center;">
                        Location
                    </th>

                    <th style="min-width:300px;text-align:center;">
                        Address
                    </th>

                    <th style="min-width:130px;text-align:center;">
                        Work Date
                    </th>

                    <th style="min-width:120px;text-align:center;">
                        Start
                    </th>

                    <th style="min-width:120px;text-align:center;">
                        End
                    </th>

                    <th style="min-width:160px;text-align:center;">
                        IN Punch
                    </th>

                    <th style="min-width:150px;text-align:center;">
                        IN Location
                    </th>

                    <th style="min-width:160px;text-align:center;">
                        OUT Punch
                    </th>

                    <th style="min-width:150px;text-align:center;">
                        OUT Location
                    </th>

                    <th style="min-width:130px;text-align:center;">
                        Status
                    </th>

                    <th style="min-width:150px;text-align:center;">
                        Created By
                    </th>

                    <th style="min-width:170px;text-align:center;">
                        Created At
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($outsideAttendances as $index => $outside)

                    <tr class="clickable-row"

                        data-id="{{ $outside->id }}"

                        data-employee="{{ $outside->employee->name ?? '' }}"

                        data-email="{{ $outside->email ?? '' }}"

                        data-location-name="{{ $outside->location_name ?? '' }}"

                        data-address="{{ $outside->address ?? '' }}"

                        data-work-date="{{ $outside->work_date ? Carbon::parse($outside->work_date)->format('d-m-Y') : '' }}"

                        data-start-time="{{ $outside->start_time ? Carbon::parse($outside->start_time)->format('h:i A') : '' }}"

                        data-end-time="{{ $outside->end_time ? Carbon::parse($outside->end_time)->format('h:i A') : '' }}"

                        data-reason="{{ $outside->reason ?? '' }}"

                        {{-- IN --}}
                        data-in-latitude="{{ $outside->in_latitude ?? '' }}"

                        data-in-longitude="{{ $outside->in_longitude ?? '' }}"

                        data-in-accuracy="{{ $outside->in_accuracy ?? '' }}"

                        data-in-photo="{{ $outside->in_photo ?? '' }}"

                        data-in-punched-at="{{ $outside->in_punched_at ? Carbon::parse($outside->in_punched_at)->format('d-m-Y h:i A') : '' }}"

                        {{-- OUT --}}
                        data-out-latitude="{{ $outside->out_latitude ?? '' }}"

                        data-out-longitude="{{ $outside->out_longitude ?? '' }}"

                        data-out-accuracy="{{ $outside->out_accuracy ?? '' }}"

                        data-out-photo="{{ $outside->out_photo ?? '' }}"

                        data-out-punched-at="{{ $outside->out_punched_at ? Carbon::parse($outside->out_punched_at)->format('d-m-Y h:i A') : '' }}"

                        data-location-verified="{{ $outside->location_verified ? 1 : 0 }}"

                        data-status="{{ $outside->status ?? 28 }}"

                    >

                        {{-- View --}}
                        <td>

                            <div class="circle-btn">

                                <i class="hover-link mdi mdi-eye view-details"
                                   style="cursor:pointer;"
                                   title="View Details"></i>

                            </div>

                        </td>


                        {{-- S.No --}}
                        <td style="text-align:center;">

                            {{ ($outsideAttendances->currentPage() - 1) * $outsideAttendances->perPage() + $index + 1 }}

                        </td>


                        {{-- Employee --}}
                        <td>

                            {{ $outside->employee->name ?? '-' }}

                        </td>


                        {{-- Email --}}
                        <td>

                            {{ $outside->email ?? '-' }}

                        </td>


                        {{-- Location --}}
                        <td>

                            {{ $outside->location_name ?? '-' }}

                        </td>


                        {{-- Address --}}
                        <td style="white-space:normal;min-width:300px;">

                            {{ $outside->address ?? '-' }}

                        </td>


                        {{-- Work Date --}}
                        <td style="text-align:center;">

                            @if($outside->work_date)

                                {{ Carbon::parse($outside->work_date)->format('d-m-Y') }}

                            @else

                                -

                            @endif

                        </td>


                        {{-- Start --}}
                        <td style="text-align:center;">

                            @if($outside->start_time)

                                {{ Carbon::parse($outside->start_time)->format('h:i A') }}

                            @else

                                -

                            @endif

                        </td>


                        {{-- End --}}
                        <td style="text-align:center;">

                            @if($outside->end_time)

                                {{ Carbon::parse($outside->end_time)->format('h:i A') }}

                            @else

                                -

                            @endif

                        </td>


                        {{-- IN Punch --}}
                        <td style="text-align:center;">

                            @if($outside->in_punched_at)

                                <span class="text-success">

                                    <i class="mdi mdi-login"></i>

                                    {{ Carbon::parse($outside->in_punched_at)->format('d-m-Y h:i A') }}

                                </span>

                            @else

                                <span class="text-muted">
                                    Not Punched
                                </span>

                            @endif

                        </td>


                        {{-- IN Location --}}
                        <td style="text-align:center;">

                            @if($outside->in_latitude && $outside->in_longitude)

                                <a href="https://www.google.com/maps?q={{ $outside->in_latitude }},{{ $outside->in_longitude }}"
                                   target="_blank"
                                   class="location-link text-primary">

                                    <i class="mdi mdi-map-marker"></i>

                                    IN Location

                                </a>

                            @else

                                <span class="text-muted">
                                    Not Available
                                </span>

                            @endif

                        </td>


                        {{-- OUT Punch --}}
                        <td style="text-align:center;">

                            @if($outside->out_punched_at)

                                <span class="text-danger">

                                    <i class="mdi mdi-logout"></i>

                                    {{ Carbon::parse($outside->out_punched_at)->format('d-m-Y h:i A') }}

                                </span>

                            @else

                                <span class="text-muted">
                                    Not Punched
                                </span>

                            @endif

                        </td>


                        {{-- OUT Location --}}
                        <td style="text-align:center;">

                            @if($outside->out_latitude && $outside->out_longitude)

                                <a href="https://www.google.com/maps?q={{ $outside->out_latitude }},{{ $outside->out_longitude }}"
                                   target="_blank"
                                   class="location-link text-primary">

                                    <i class="mdi mdi-map-marker"></i>

                                    OUT Location

                                </a>

                            @else

                                <span class="text-muted">
                                    Not Available
                                </span>

                            @endif

                        </td>


                        {{-- Status --}}
                        <td style="text-align:center;">

                            @php

                                $statusName = $outside->statusInfo->name ?? 'Assigned';

                                $status = (int) ($outside->status ?? 28);

                                $statusClass = 'bg-label-warning';

                                if ($status == 29) {
                                    $statusClass = 'bg-label-info';
                                } elseif ($status == 30) {
                                    $statusClass = 'bg-label-success';
                                } elseif ($status == 31) {
                                    $statusClass = 'bg-label-danger';
                                } elseif ($status == 32) {
                                    $statusClass = 'bg-label-primary';
                                }

                            @endphp

                            <span class="badge {{ $statusClass }} status-badge"
                                  onclick="openStatusModal('{{ $outside->id }}','{{ $status }}')">

                                {{ $statusName }}

                            </span>

                        </td>


                        {{-- Created By --}}
                        <td>

                            {{ $outside->createdByInfo->name ?? '-' }}

                        </td>


                        {{-- Created At --}}
                        <td>

                            @if($outside->created_at)

                                {{ Carbon::parse($outside->created_at)->format($settings->dateFormate ?? 'd-m-Y') }}

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="16"
                            class="text-center py-5">

                            <div class="text-muted">

                                <i class="mdi mdi-calendar-remove-outline mdi-36px"></i>

                                <br>

                                No Outside Attendance Records Found

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- ========================================================= --}}
    {{-- PAGINATION --}}
    {{-- ========================================================= --}}

    @if($outsideAttendances instanceof \Illuminate\Pagination\LengthAwarePaginator)

        @php

            $currentPage = $outsideAttendances->currentPage();

            $lastPage = $outsideAttendances->lastPage();

            $start = max(1, $currentPage - 4);

            $end = min($lastPage, $start + 9);

        @endphp

        <div class="card-footer d-flex justify-content-between align-items-center p-3 bg-light border-top">

            <div>

                Showing

                <strong>
                    {{ $outsideAttendances->firstItem() ?? 0 }}
                </strong>

                to

                <strong>
                    {{ $outsideAttendances->lastItem() ?? 0 }}
                </strong>

                of

                <strong>
                    {{ $outsideAttendances->total() }}
                </strong>

                entries

            </div>


            <nav aria-label="Page navigation">

                <ul class="pagination mb-0">

                    {{-- Previous --}}
                    <li class="page-item {{ $outsideAttendances->onFirstPage() ? 'disabled' : '' }}">

                        <a class="page-link"
                           href="{{ $outsideAttendances->previousPageUrl() }}"
                           aria-label="Previous">

                            &laquo;

                        </a>

                    </li>


                    {{-- Pages --}}
                    @for ($page = $start; $page <= $end; $page++)

                        <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">

                            <a class="page-link"
                               href="{{ $outsideAttendances->url($page) }}">

                                {{ $page }}

                            </a>

                        </li>

                    @endfor


                    {{-- Next --}}
                    <li class="page-item {{ $outsideAttendances->hasMorePages() ? '' : 'disabled' }}">

                        <a class="page-link"
                           href="{{ $outsideAttendances->nextPageUrl() }}"
                           aria-label="Next">

                            &raquo;

                        </a>

                    </li>

                </ul>

            </nav>

        </div>

    @endif

</div>


{{-- ============================================================= --}}
{{-- CREATE OUTSIDE ATTENDANCE MODAL --}}
{{-- ============================================================= --}}

<div class="modal fade"
     id="outsideAttendanceModal"
     tabindex="-1"
     aria-labelledby="outsideAttendanceModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title"
                    id="outsideAttendanceModalLabel">

                    <i class="mdi mdi-map-marker-plus-outline"></i>

                    Outside Attendance Creation

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>

            </div>


            <div class="modal-body">

                <form id="outsideAttendanceForm">

                    @csrf


                    {{-- Employee --}}
                    <div class="row mb-4">

                        <div class="col-md-12">

                            <div class="input-group input-group-merge">

                                <span class="input-group-text">

                                    <i class="mdi mdi-account-outline"></i>

                                </span>

                                <select class="form-select"
                                        id="employeeTest_id"
                                        name="employeeTest_id"
                                        required>

                                    <option value="">
                                        Select Employee
                                    </option>

                                    @foreach($employees as $employeeTest)

                                        <option value="{{ $employeeTest->id }}">

                                            {{ $employeeTest->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                    </div>


                    {{-- Email --}}
                    <div class="row mb-4">

                        <div class="col-md-12">

                            <div class="input-group input-group-merge">

                                <span class="input-group-text">

                                    <i class="mdi mdi-email-outline"></i>

                                </span>

                                <input type="email"
                                       class="form-control"
                                       id="email"
                                       name="email"
                                       placeholder="Enter email address"
                                       required>

                            </div>

                            <small class="text-muted">

                                The same punch link will be used for both IN and OUT punching.

                            </small>

                        </div>

                    </div>


                    {{-- Location Name --}}
                    <div class="row mb-4">

                        <div class="col-md-12">

                            <div class="input-group input-group-merge">

                                <span class="input-group-text">

                                    <i class="mdi mdi-map-marker-outline"></i>

                                </span>

                                <input type="text"
                                       class="form-control"
                                       id="location_name"
                                       name="location_name"
                                       placeholder="Example: ABC Customer Site"
                                       required>

                            </div>

                        </div>

                    </div>


                    {{-- Address --}}
                    <div class="row mb-4">

                        <div class="col-md-12">

                            <div class="input-group input-group-merge">

                                <span class="input-group-text">

                                    <i class="mdi mdi-map-marker-radius-outline"></i>

                                </span>

                                <textarea class="form-control"
                                          id="address"
                                          name="address"
                                          rows="3"
                                          placeholder="Enter complete work location address"
                                          required></textarea>

                            </div>

                            <small class="text-danger">

                                <strong>Note:</strong>

                                Enter the expected work location. Employee GPS will be captured during IN and OUT punching.

                            </small>

                        </div>

                    </div>


                    {{-- Date / Time --}}
                    <div class="row mb-4">

                        <div class="col-md-4">

                            <div class="input-group input-group-merge">

                                <span class="input-group-text">

                                    <i class="mdi mdi-calendar-outline"></i>

                                </span>

                                <input type="date"
                                       class="form-control"
                                       id="work_date"
                                       name="work_date"
                                       required>

                            </div>

                        </div>


                        <div class="col-md-4">

                            <div class="input-group input-group-merge">

                                <span class="input-group-text">

                                    <i class="mdi mdi-clock-start"></i>

                                </span>

                                <input type="time"
                                       class="form-control"
                                       id="start_time"
                                       name="start_time">

                            </div>

                        </div>


                        <div class="col-md-4">

                            <div class="input-group input-group-merge">

                                <span class="input-group-text">

                                    <i class="mdi mdi-clock-end"></i>

                                </span>

                                <input type="time"
                                       class="form-control"
                                       id="end_time"
                                       name="end_time">

                            </div>

                        </div>

                    </div>


                    {{-- Reason --}}
                    <div class="row mb-4">

                        <div class="col-md-12">

                            <div class="input-group input-group-merge">

                                <span class="input-group-text">

                                    <i class="mdi mdi-text-box-outline"></i>

                                </span>

                                <textarea class="form-control"
                                          id="reason"
                                          name="reason"
                                          rows="3"
                                          placeholder="Example: Customer visit / Field work / Site inspection"></textarea>

                            </div>

                        </div>

                    </div>

                </form>

            </div>


            <div class="modal-footer">

                <button class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Close

                </button>

                <button type="submit"
                        class="btn btn-primary"
                        form="outsideAttendanceForm">

                    <i class="mdi mdi-email-send-outline"></i>

                    Assign & Send Punch Link

                </button>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- VIEW DETAILS MODAL --}}
{{-- ============================================================= --}}

<div class="modal fade"
     id="outsideAttendanceViewModal"
     tabindex="-1"
     aria-labelledby="outsideAttendanceViewModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-xl">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title"
                    id="outsideAttendanceViewModalLabel">

                    <i class="mdi mdi-information-outline"></i>

                    Outside Attendance Details

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

            </div>


            <div class="modal-body">

                {{-- Assignment --}}
                <div class="row">

                    <div class="col-md-6 mb-4">

                        <label class="form-label">
                            Employee
                        </label>

                        <input type="text"
                               class="form-control"
                               id="view_employee"
                               readonly>

                    </div>


                    <div class="col-md-6 mb-4">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="text"
                               class="form-control"
                               id="view_email"
                               readonly>

                    </div>


                    <div class="col-md-6 mb-4">

                        <label class="form-label">
                            Location
                        </label>

                        <input type="text"
                               class="form-control"
                               id="view_location_name"
                               readonly>

                    </div>


                    <div class="col-md-6 mb-4">

                        <label class="form-label">
                            Work Date
                        </label>

                        <input type="text"
                               class="form-control"
                               id="view_work_date"
                               readonly>

                    </div>


                    <div class="col-md-12 mb-4">

                        <label class="form-label">
                            Assigned Address
                        </label>

                        <textarea class="form-control"
                                  id="view_address"
                                  rows="3"
                                  readonly></textarea>

                    </div>


                    <div class="col-md-4 mb-4">

                        <label class="form-label">
                            Start Time
                        </label>

                        <input type="text"
                               class="form-control"
                               id="view_start_time"
                               readonly>

                    </div>


                    <div class="col-md-4 mb-4">

                        <label class="form-label">
                            End Time
                        </label>

                        <input type="text"
                               class="form-control"
                               id="view_end_time"
                               readonly>

                    </div>


                    <div class="col-md-4 mb-4">

                        <label class="form-label">
                            Status
                        </label>

                        <input type="text"
                               class="form-control"
                               id="view_status"
                               readonly>

                    </div>


                    <div class="col-md-12 mb-4">

                        <label class="form-label">
                            Reason
                        </label>

                        <textarea class="form-control"
                                  id="view_reason"
                                  rows="2"
                                  readonly></textarea>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- IN PUNCH --}}
                {{-- ================================================= --}}

                <div class="punch-section in-section">

                    <div class="punch-section-title">

                        <i class="mdi mdi-login text-success"></i>

                        IN Punch Details

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                IN Punch Time
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="view_in_punched_at"
                                   readonly>

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Latitude
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="view_in_latitude"
                                   readonly>

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Longitude
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="view_in_longitude"
                                   readonly>

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                GPS Accuracy
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="view_in_accuracy"
                                   readonly>

                        </div>


                        <div class="col-md-8 mb-3"
                             id="viewInLocationContainer">

                        </div>


                        <div class="col-md-12 mb-3"
                             id="viewInPhotoContainer">

                        </div>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- OUT PUNCH --}}
                {{-- ================================================= --}}

                <div class="punch-section out-section">

                    <div class="punch-section-title">

                        <i class="mdi mdi-logout text-danger"></i>

                        OUT Punch Details

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                OUT Punch Time
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="view_out_punched_at"
                                   readonly>

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Latitude
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="view_out_latitude"
                                   readonly>

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Longitude
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="view_out_longitude"
                                   readonly>

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                GPS Accuracy
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="view_out_accuracy"
                                   readonly>

                        </div>


                        <div class="col-md-8 mb-3"
                             id="viewOutLocationContainer">

                        </div>


                        <div class="col-md-12 mb-3"
                             id="viewOutPhotoContainer">

                        </div>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- VERIFICATION --}}
                {{-- ================================================= --}}

                <div id="verificationContainer"></div>

            </div>


            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Close

                </button>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- STATUS MODAL --}}
{{-- ============================================================= --}}

<div class="modal fade"
     id="statusModal"
     tabindex="-1"
     aria-labelledby="statusModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title"
                    id="statusModalLabel">

                    Status Update

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

            </div>


            <div class="modal-body">

                <form id="status-form">

                    @csrf

                    <input type="hidden"
                           name="outside_attendance_id"
                           id="status-id"
                           value="0">


                    <div class="mb-4">

                        <label class="form-label">

                            Status

                        </label>

                        <select id="outside-status"
                                name="status"
                                class="form-select">

                            @if(isset($statusList) && count($statusList))

                                @foreach($statusList as $status)

                                    @php
                                        $statusId = $status->id ?? $status->status_id ?? null;
                                        $statusName = $status->name ?? $status->status_name ?? 'Status';
                                    @endphp

                                    @if(in_array((int)$statusId, [28,29,30,31,32]))

                                        <option value="{{ $statusId }}">

                                            {{ $statusName }}

                                        </option>

                                    @endif

                                @endforeach

                            @else

                                <option value="28">
                                    Assigned
                                </option>

                                <option value="29">
                                    IN Punched
                                </option>

                                <option value="30">
                                    Verified
                                </option>

                                <option value="31">
                                    Rejected
                                </option>

                                <option value="32">
                                    OUT Punched
                                </option>

                            @endif

                        </select>

                    </div>

                </form>

            </div>


            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Close

                </button>

                <button type="submit"
                        class="btn btn-primary"
                        form="status-form">

                    Update

                </button>

            </div>

        </div>

    </div>

</div>


@include('content.alert.alert')

@endsection


@section('page-script')

<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>

<script>

$(document).ready(function () {

    /*
    |--------------------------------------------------------------------------
    | Search Debounce
    |--------------------------------------------------------------------------
    */

    let debounceTimer;

    $('#searchInput').on('input', function () {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {

            $('#filterForm').submit();

        }, 1000);

    });


    /*
    |--------------------------------------------------------------------------
    | Prevent Enter Submit
    |--------------------------------------------------------------------------
    */

    $('#outsideAttendanceForm').on('keydown', function (e) {

        if (e.key === "Enter") {

            e.preventDefault();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | CREATE OUTSIDE ATTENDANCE
    |--------------------------------------------------------------------------
    */

    $('#outsideAttendanceForm').on('submit', function (e) {

        e.preventDefault();

        const form = this;

        $('#outsideAttendanceModal').modal('hide');


        Swal.fire({

            title: 'Are you sure?',

            text: 'Outside attendance will be assigned and the same punch link will be sent for IN and OUT punching.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#3085d6',

            cancelButtonColor: '#d33',

            confirmButtonText: 'Yes, send punch link!',

            reverseButtons: true

        }).then((result) => {

            if (!result.isConfirmed) {

                $('#outsideAttendanceModal').modal('show');

                return;

            }


            const formData = $(form).serialize();

            showLoader();


            $.ajax({

                url: "{{ route('store') }}",

                type: 'POST',

                data: formData,

                success: function (response) {

                    hideLoader();


                    if (response.success) {

                        showAlert(
                            response.message,
                            'alert-success',
                            'mdi mdi-check-circle-outline'
                        );


                        setTimeout(function () {

                            location.reload();

                        }, 2000);

                    } else {

                        showAlert(
                            response.message || 'Unable to create outside attendance.',
                            'alert-danger',
                            'mdi mdi-alert-outline'
                        );

                    }

                },

                error: function (xhr) {

                    hideLoader();


                    let message =
                        xhr.responseJSON?.message ||
                        'An unexpected error occurred.';


                    showAlert(
                        message,
                        'alert-danger',
                        'mdi mdi-alert-outline'
                    );

                }

            });

        });

    });


    /*
    |--------------------------------------------------------------------------
    | VIEW DETAILS
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.view-details').forEach(function (item) {

        item.addEventListener('click', function (event) {

            event.stopPropagation();


            let row = this.closest('tr');


            /*
            |--------------------------------------------------------------------------
            | Assignment
            |--------------------------------------------------------------------------
            */

            let employee =
                row.getAttribute('data-employee');

            let email =
                row.getAttribute('data-email');

            let locationName =
                row.getAttribute('data-location-name');

            let address =
                row.getAttribute('data-address');

            let workDate =
                row.getAttribute('data-work-date');

            let startTime =
                row.getAttribute('data-start-time');

            let endTime =
                row.getAttribute('data-end-time');

            let reason =
                row.getAttribute('data-reason');

            let status =
                row.getAttribute('data-status');


            /*
            |--------------------------------------------------------------------------
            | IN
            |--------------------------------------------------------------------------
            */

            let inLatitude =
                row.getAttribute('data-in-latitude');

            let inLongitude =
                row.getAttribute('data-in-longitude');

            let inAccuracy =
                row.getAttribute('data-in-accuracy');

            let inPhoto =
                row.getAttribute('data-in-photo');

            let inPunchedAt =
                row.getAttribute('data-in-punched-at');


            /*
            |--------------------------------------------------------------------------
            | OUT
            |--------------------------------------------------------------------------
            */

            let outLatitude =
                row.getAttribute('data-out-latitude');

            let outLongitude =
                row.getAttribute('data-out-longitude');

            let outAccuracy =
                row.getAttribute('data-out-accuracy');

            let outPhoto =
                row.getAttribute('data-out-photo');

            let outPunchedAt =
                row.getAttribute('data-out-punched-at');


            let verified =
                row.getAttribute('data-location-verified');


            /*
            |--------------------------------------------------------------------------
            | Set Assignment Values
            |--------------------------------------------------------------------------
            */

            $('#view_employee').val(employee || '-');

            $('#view_email').val(email || '-');

            $('#view_location_name').val(locationName || '-');

            $('#view_address').val(address || '-');

            $('#view_work_date').val(workDate || '-');

            $('#view_start_time').val(startTime || '-');

            $('#view_end_time').val(endTime || '-');

            $('#view_reason').val(reason || '-');


            /*
            |--------------------------------------------------------------------------
            | Status Name
            |--------------------------------------------------------------------------
            */

            let statusName = 'Assigned';

            if (parseInt(status) === 29) {
                statusName = 'IN Punched';
            }

            if (parseInt(status) === 30) {
                statusName = 'Verified';
            }

            if (parseInt(status) === 31) {
                statusName = 'Rejected';
            }

            if (parseInt(status) === 32) {
                statusName = 'OUT Punched';
            }

            $('#view_status').val(statusName);


            /*
            |--------------------------------------------------------------------------
            | IN Values
            |--------------------------------------------------------------------------
            */

            $('#view_in_punched_at').val(
                inPunchedAt || 'Not Punched'
            );

            $('#view_in_latitude').val(
                inLatitude || '-'
            );

            $('#view_in_longitude').val(
                inLongitude || '-'
            );

            $('#view_in_accuracy').val(
                inAccuracy
                    ? inAccuracy + ' meters'
                    : '-'
            );


            /*
            |--------------------------------------------------------------------------
            | IN LOCATION
            |--------------------------------------------------------------------------
            */

            if (inLatitude && inLongitude) {

                let inMapUrl =
                    'https://www.google.com/maps?q=' +
                    encodeURIComponent(
                        inLatitude + ',' + inLongitude
                    );


                $('#viewInLocationContainer').html(`

                    <div class="alert alert-info mb-0">

                        <i class="mdi mdi-map-marker-check"></i>

                        IN GPS location captured.

                        <a href="${inMapUrl}"
                           target="_blank"
                           class="btn btn-sm btn-primary ms-2">

                            <i class="mdi mdi-map"></i>

                            Open IN Location

                        </a>

                    </div>

                `);

            } else {

                $('#viewInLocationContainer').html(`

                    <div class="alert alert-warning mb-0">

                        <i class="mdi mdi-map-marker-off"></i>

                        IN GPS location not available.

                    </div>

                `);

            }


            /*
            |--------------------------------------------------------------------------
            | IN PHOTO
            |--------------------------------------------------------------------------
            */

            if (inPhoto) {

                let inPhotoUrl =
                    "{{ asset('storage') }}/" + inPhoto;


                $('#viewInPhotoContainer').html(`

                    <div>

                        <label class="form-label">

                            IN Punch Photo

                        </label>

                        <br>

                        <img src="${inPhotoUrl}"
                             class="photo-preview"
                             alt="IN Punch Photo">

                    </div>

                `);

            } else {

                $('#viewInPhotoContainer').html(`

                    <div class="alert alert-secondary">

                        IN punch photo not available.

                    </div>

                `);

            }


            /*
            |--------------------------------------------------------------------------
            | OUT Values
            |--------------------------------------------------------------------------
            */

            $('#view_out_punched_at').val(
                outPunchedAt || 'Not Punched'
            );

            $('#view_out_latitude').val(
                outLatitude || '-'
            );

            $('#view_out_longitude').val(
                outLongitude || '-'
            );

            $('#view_out_accuracy').val(
                outAccuracy
                    ? outAccuracy + ' meters'
                    : '-'
            );


            /*
            |--------------------------------------------------------------------------
            | OUT LOCATION
            |--------------------------------------------------------------------------
            */

            if (outLatitude && outLongitude) {

                let outMapUrl =
                    'https://www.google.com/maps?q=' +
                    encodeURIComponent(
                        outLatitude + ',' + outLongitude
                    );


                $('#viewOutLocationContainer').html(`

                    <div class="alert alert-info mb-0">

                        <i class="mdi mdi-map-marker-check"></i>

                        OUT GPS location captured.

                        <a href="${outMapUrl}"
                           target="_blank"
                           class="btn btn-sm btn-primary ms-2">

                            <i class="mdi mdi-map"></i>

                            Open OUT Location

                        </a>

                    </div>

                `);

            } else {

                $('#viewOutLocationContainer').html(`

                    <div class="alert alert-warning mb-0">

                        <i class="mdi mdi-map-marker-off"></i>

                        OUT GPS location not available.

                    </div>

                `);

            }


            /*
            |--------------------------------------------------------------------------
            | OUT PHOTO
            |--------------------------------------------------------------------------
            */

            if (outPhoto) {

                let outPhotoUrl =
                    "{{ asset('storage') }}/" + outPhoto;


                $('#viewOutPhotoContainer').html(`

                    <div>

                        <label class="form-label">

                            OUT Punch Photo

                        </label>

                        <br>

                        <img src="${outPhotoUrl}"
                             class="photo-preview"
                             alt="OUT Punch Photo">

                    </div>

                `);

            } else {

                $('#viewOutPhotoContainer').html(`

                    <div class="alert alert-secondary">

                        OUT punch photo not available.

                    </div>

                `);

            }


            /*
            |--------------------------------------------------------------------------
            | VERIFICATION
            |--------------------------------------------------------------------------
            */

            let id =
                row.getAttribute('data-id');


            if (parseInt(verified) === 1) {

                $('#verificationContainer').html(`

                    <div class="verification-section alert alert-success">

                        <i class="mdi mdi-check-decagram"></i>

                        <strong>Location Verified</strong>

                    </div>

                `);

            } else if (inLatitude && inLongitude) {

                $('#verificationContainer').html(`

                    <div class="verification-section alert alert-warning">

                        <i class="mdi mdi-map-marker-question"></i>

                        <strong>Location Not Verified</strong>

                        <br>

                        Employee GPS location is available.

                        <div class="mt-3">

                            <button type="button"
                                    class="btn btn-success btn-sm"
                                    onclick="verifyLocation(${id})">

                                <i class="mdi mdi-check"></i>

                                Verify Location

                            </button>

                        </div>

                    </div>

                `);

            } else {

                $('#verificationContainer').html(`

                    <div class="verification-section alert alert-secondary">

                        Location verification will be available after employee punches.

                    </div>

                `);

            }


            /*
            |--------------------------------------------------------------------------
            | Show Modal
            |--------------------------------------------------------------------------
            */

            let modal = new bootstrap.Modal(
                document.getElementById(
                    'outsideAttendanceViewModal'
                )
            );

            modal.show();

        });

    });

});


/*
|--------------------------------------------------------------------------
| OPEN STATUS MODAL
|--------------------------------------------------------------------------
*/

function openStatusModal(id, status)
{
    document.getElementById('status-id').value = id;

    $('#outside-status')
        .val(status)
        .trigger('change');


    let modal = new bootstrap.Modal(
        document.getElementById('statusModal')
    );

    modal.show();
}


/*
|--------------------------------------------------------------------------
| VERIFY LOCATION
|--------------------------------------------------------------------------
*/

function verifyLocation(id)
{
    $('#outsideAttendanceViewModal').modal('hide');


    Swal.fire({

        title: 'Verify Location?',

        text: 'Please confirm that the employee GPS location is correct.',

        icon: 'question',

        showCancelButton: true,

        confirmButtonColor: '#28a745',

        cancelButtonColor: '#d33',

        confirmButtonText: 'Yes, Verify',

        reverseButtons: true

    }).then(function (result) {

        if (!result.isConfirmed) {

            return;

        }


        showLoader();


        $.ajax({

            url: "{{ route('verify') }}",

            type: 'POST',

            data: {

                _token: "{{ csrf_token() }}",

                outside_attendance_id: id

            },

            success: function (response) {

                hideLoader();


                if (response.success) {

                    showAlert(
                        response.message,
                        'alert-success',
                        'mdi mdi-check-circle-outline'
                    );


                    setTimeout(function () {

                        location.reload();

                    }, 2000);

                } else {

                    showAlert(
                        response.message ||
                        'Unable to verify location.',
                        'alert-danger',
                        'mdi mdi-alert-outline'
                    );

                }

            },

            error: function (xhr) {

                hideLoader();


                const message =
                    xhr.responseJSON?.message ||
                    'Unable to verify location.';


                showAlert(
                    message,
                    'alert-danger',
                    'mdi mdi-alert-outline'
                );

            }

        });

    });
}


/*
|--------------------------------------------------------------------------
| STATUS FORM
|--------------------------------------------------------------------------
*/

$(document).ready(function () {

    $('#status-form').on('submit', function (e) {

        e.preventDefault();


        $('#statusModal').modal('hide');


        confirmAndSubmit(
            '#status-form',
            "{{ route('status-update') }}"
        );

    });

});


/*
|--------------------------------------------------------------------------
| LOADER
|--------------------------------------------------------------------------
*/

function showLoader()
{
    $('#loadingOverlay').fadeIn();
}


function hideLoader()
{
    $('#loadingOverlay').fadeOut();
}


/*
|--------------------------------------------------------------------------
| ALERT
|--------------------------------------------------------------------------
*/

function showAlert(message, alertType, iconClass)
{
    $('#alertMessage').text(message);


    $('#alertContainer')
        .removeClass(
            'alert-success alert-danger alert-warning'
        )
        .addClass(alertType)
        .show();


    $('#alertContainer .icon-left i')
        .attr('class', iconClass);


    $('.progress-bar').css(
        'width',
        '100%'
    );


    setTimeout(function () {

        $('.progress-bar').css(
            'width',
            '0%'
        );

    }, 50);


    setTimeout(function () {

        $('#alertContainer').fadeOut();

    }, 3000);
}

</script>

@endsection