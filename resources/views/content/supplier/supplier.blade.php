@extends('layouts.contentNavbarLayout')

@section('title', 'Data Supplier')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    <div class="row g-6 mb-6">

      {{-- Total Supplier --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">

              <div class="content-left">
                <span class="text-heading">Supplier</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalSupplier }}</h4>
                  <p class="text-success mb-0">({{ $supplierPercent ?? '100%' }})</p>
                </div>

                <small class="mb-0">Total Supplier</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="bx bx-buildings icon-lg"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- Supplier Aktif --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">

              <div class="content-left">
                <span class="text-heading">Supplier Aktif</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $activeSupplier }}</h4>
                  <p class="text-success mb-0">(+{{ $activePercent ?? '0%' }})</p>
                </div>

                <small class="mb-0">Supplier aktif saat ini</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-success">
                  <i class="bx bx-check-shield icon-lg"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- Supplier Non Aktif --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">

              <div class="content-left">
                <span class="text-heading">Non Aktif</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $inactiveSupplier }}</h4>
                  <p class="text-muted mb-0">(0%)</p>
                </div>

                <small class="mb-0">Supplier tidak aktif</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-secondary">
                  <i class="bx bx-x-circle icon-lg"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- Supplier Baru --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">

              <div class="content-left">
                <span class="text-heading">Supplier Baru</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $newSupplier }}</h4>
                  <p class="text-danger mb-0">({{ $newPercent ?? '+0%' }})</p>
                </div>

                <small class="mb-0">Data supplier terbaru</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="bx bx-plus-circle icon-lg"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  {{-- BODY --}}

  {{-- HEADER --}}
  <div class="card mb-4">
    <div class="card-header border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">

      <div>
        <h5 class="mb-0">Search Filter</h5>
      </div>

      @livewire('form-supplier')
    </div>
    {{-- TABLE --}}
    <div class="col">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            {{ $dataTable->table(['class' => 'table table-hover w-100'], true) }}
          </div>
        </div>
      </div>
    </div>

  </div>
@endsection


@push('scripts')
  {!! $dataTable->scripts() !!}
  <script>
    document.addEventListener('refreshDatatable', function() {
      var table = window.LaravelDataTables['datatable'];
      if (table) {
        table.ajax.reload(null, false); // false = tetap di halaman yang sama
      }
    });
  </script>
@endpush
