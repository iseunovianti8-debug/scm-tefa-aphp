@extends('layouts.contentNavbarLayout')

@section('title', 'Data Categories')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    <div class="row g-6 mb-6">
      {{-- Total Produk --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">

              <div class="content-left">
                <span class="text-heading">Tipe Produk</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalProduk }}</h4>
                </div>

                <small class="mb-0">Kategori produk</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-info">
                  <i class="bx bx-box icon-lg"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- Total Bahan --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">

              <div class="content-left">
                <span class="text-heading">Tipe Bahan</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalBahan }}</h4>
                </div>

                <small class="mb-0">Kategori bahan</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-dark">
                  <i class="bx bx-package icon-lg"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- Kategori per Unit TeFa --}}
      @foreach ($kategoriPerTefa as $item)
        <div class="col-sm-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <div class="d-flex align-items-start justify-content-between">

                <div class="content-left">
                  <span class="text-heading">{{ $item->unit_tefa }}</span>

                  <div class="d-flex align-items-center my-1">
                    <h4 class="mb-0 me-2">{{ $item->total }}</h4>
                  </div>

                  <small class="mb-0">Total kategori</small>
                </div>

                <div class="avatar">
                  <span class="avatar-initial rounded bg-label-primary">
                    <i class="bx bx-store icon-lg"></i>
                  </span>
                </div>

              </div>
            </div>
          </div>
        </div>
      @endforeach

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

      @livewire('form-kategori')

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
