@extends('layouts.contentNavbarLayout')

@section('title', 'Manajemen Produk (Product)')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">


    {{-- Stats --}}
    <div class="row g-6 mb-6">

      {{-- Total Product --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">
              <div class="content-left">
                <span class="text-heading">Total Product</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalProducts }}</h4>
                </div>
                <small class="mb-0">Semua produk</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="bx bx-box icon-lg"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Aktif --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">
              <div class="content-left">
                <span class="text-heading">Produk Aktif</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalAktif }}</h4>
                </div>
                <small class="mb-0">Status aktif</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-success">
                  <i class="bx bx-check-circle icon-lg"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Nonaktif --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">
              <div class="content-left">
                <span class="text-heading">Produk Nonaktif</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalNonaktif }}</h4>
                </div>
                <small class="mb-0">Status nonaktif</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-danger">
                  <i class="bx bx-x-circle icon-lg"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Total Stok --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">
              <div class="content-left">
                <span class="text-heading">Total Stok</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalStok }}</h4>
                </div>
                <small class="mb-0">Semua unit</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="bx bx-layer icon-lg"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- BODY --}}
    <div class="card mb-4">

      {{-- HEADER --}}
      <div class="card-header border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">

        <div>
          <h5 class="mb-0">Search Filter</h5>
        </div>

        @livewire('form-product')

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
  @endpush
