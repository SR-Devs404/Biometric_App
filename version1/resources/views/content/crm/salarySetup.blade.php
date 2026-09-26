@extends('layouts/contentNavbarLayout')

@section('title', 'Settings')
@section('content')
<div class="col-xl-10 justify-content-center align-items-center">
    <div class="card mb-4">

        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">
                <i class="mdi mdi-cash-cog-outline me-2"></i>
                Salary Setup
            </h5>

            <small class="text-muted">
                Payroll Configuration
            </small>
        </div>

        <div class="card-body">

            <form id="salary-setup-form">
                @csrf

                {{-- Basic Salary --}}
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label">
                        Basic Salary (%)
                    </label>

                    <div class="col-sm-6">
                        <div class="input-group input-group-merge">

                            <span class="input-group-text">
                                <i class="mdi mdi-percent"></i>
                            </span>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                class="form-control"
                                name="basic_salary_percentage"
                                value="{{ $salarySetting->basic_salary_percentage ?? 50 }}"
                                placeholder="50"
                                required
                            >

                            <span class="input-group-text">%</span>

                        </div>
                    </div>
                </div>


                {{-- DA --}}
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label">
                        DA (%)
                    </label>

                    <div class="col-sm-6">
                        <div class="input-group input-group-merge">

                            <span class="input-group-text">
                                <i class="mdi mdi-percent"></i>
                            </span>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                class="form-control"
                                name="da_percentage"
                                value="{{ $salarySetting->da_percentage ?? 40 }}"
                                placeholder="40"
                                required
                            >

                            <span class="input-group-text">%</span>

                        </div>
                    </div>
                </div>


                {{--  PF wage ceiling--}}
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label">
                        PF wage ceiling
                    </label>

                    <div class="col-sm-6">
                        <div class="input-group input-group-merge">

                            <span class="input-group-text">
                                <i class="mdi mdi-currency-inr"></i>
                            </span>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                class="form-control"
                                name="pf_wageceiling"
                                value="{{ $salarySetting->pf_wageceiling ?? 0 }}"
                                placeholder="15000"
                                required
                            >

                        </div>
                    </div>
                </div>
                 {{--  PF Caps--}}
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label">
                        PF Caps Amount
                    </label>

                    <div class="col-sm-6">
                        <div class="input-group input-group-merge">

                            <span class="input-group-text">
                                <i class="mdi mdi-currency-inr"></i>
                            </span>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                class="form-control"
                                name="pf_caps"
                                value="{{ $salarySetting->pf_caps ?? 0 }}"
                                placeholder="15000"
                                required
                            >

                        </div>
                    </div>
                </div>div>
                 {{-- ESI wage ceiling --}}
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label">
                       ESI wage ceiling
                    </label>

                    <div class="col-sm-6">
                        <div class="input-group input-group-merge">

                            <span class="input-group-text">
                                <i class="mdi mdi-currency-inr"></i>
                            </span>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                class="form-control"
                                name="esi_wageceiling"
                                value="{{ $salarySetting->esi_wageceiling ?? 0 }}"
                                placeholder="15000"
                                required
                            >

                        </div>
                    </div>
                </div>


                {{-- EPF --}}
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label">
                        EPF (%)
                    </label>

                    <div class="col-sm-6">
                        <div class="input-group input-group-merge">

                            <span class="input-group-text">
                                <i class="mdi mdi-shield-account-outline"></i>
                            </span>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                class="form-control"
                                name="epf_percentage"
                                value="{{ $salarySetting->epf_percentage ?? 12 }}"
                                placeholder="12"
                                required
                            >

                            <span class="input-group-text">%</span>

                        </div>
                    </div>
                </div>


                {{-- ESI --}}
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label">
                        ESI (%)
                    </label>

                    <div class="col-sm-6">
                        <div class="input-group input-group-merge">

                            <span class="input-group-text">
                                <i class="mdi mdi-medical-bag"></i>
                            </span>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                class="form-control"
                                name="esi_percentage"
                                value="{{ $salarySetting->esi_percentage ?? 0.75 }}"
                                placeholder="0.75"
                                required
                            >

                            <span class="input-group-text">%</span>

                        </div>
                    </div>
                </div>


                {{-- Submit --}}
                <div class="row justify-content-end">
                    <div class="col-sm-9">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            <i class="mdi mdi-content-save me-1"></i>
                            Save Salary Setup
                        </button>

                    </div>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Alert container -->
@include('content.alert.alert')

@endsection
@section('page-script')
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
$(document).ready(function () {
    $('#salary-setup-form').on('submit', function (e) {
        e.preventDefault();      
      
        confirmAndSubmit('#salary-setup-form', "{{ route('salary-setup-update') }}"); 
    });
});
</script>  
@endsection