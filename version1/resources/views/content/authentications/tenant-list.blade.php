@extends('layouts/contentNavbarLayout')

@section('title', 'Tables - Tenant List')

@section('content')
<h4 class="py-3 mb-4"><span class="text-muted fw-light">Tables /</span> Tenant List</h4>

<!-- Hoverable Table rows -->
<div class="card">
  <h5 class="card-header">Hoverable rows</h5>
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead class="table-dark">
        <tr class="text-nowrap">
          <th>Tenant Name</th>
          <th>Url</th>
          <th>DataBase Name</th>
          <th>DataBase Host</th>
          <th>Option</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @foreach($tenants as $tenant)
        <tr>
          <td><i class="mdi mdi-office-building mdi-20px text-info me-3"></i><span class="fw-medium">{{ $tenant->name }}</span></td>
          <td>{{ $tenant->url }}</td>
          <td><span class="badge rounded-pill bg-label-primary me-1">{{ $tenant->database_name }}</span></td>
          <td><span class="badge rounded-pill bg-label-primary me-1">{{ $tenant->database_host }}</span></td>
          <td>
            <div class="dropdown">
              <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-dots-horizontal"></i>
              </button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="">
                  <i class="mdi mdi-pencil-outline me-1"></i> Edit
                </a>
                <a class="dropdown-item" href="">
                  <i class="mdi mdi-trash-can-outline me-1"></i> Delete
                </a>
              </div>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
<!--/ Hoverable Table rows -->

@endsection
