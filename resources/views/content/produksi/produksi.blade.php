@extends('layouts.contentNavbarLayout')

@section('title', 'Inventory Management')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    {{-- ===================== DASHBOARD CARD ===================== --}}
    <div class="row g-6 mb-6">

      {{-- ===================== TOTAL PRODUKSI ===================== --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">

              <div>
                <span class="text-heading">Total Produksi</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalProduksi }}</h4>
                </div>

                <small>Total transaksi produksi</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="bx bx-cog"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- ===================== TOTAL QTY PRODUKSI ===================== --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">

              <div>
                <span class="text-heading">Qty Produksi</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalQtyProduksi }}</h4>
                </div>

                <small>Total barang yang diproduksi</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-success">
                  <i class="bx bx-package"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- ===================== PRODUKSI HARI INI ===================== --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">

              <div>
                <span class="text-heading">Produksi Hari Ini</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $produksiHariIni }}</h4>
                </div>

                <small>Transaksi hari ini</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="bx bx-calendar"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- ===================== TOTAL BAHAN DIGUNAKAN ===================== --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">

              <div>
                <span class="text-heading">Bahan Terpakai</span>

                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalBahanTerpakai }}</h4>
                </div>

                <small>Total bahan di produksi</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-info">
                  <i class="bx bx-recycle"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- ===================== TABLE SECTION ===================== --}}
    <div class="card mb-4">

      {{-- HEADER --}}
      <div class="card-header border-bottom d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
          Produksi ({{ $unit->nama_unit ?? 'Unit' }})
        </h5>

        {{-- tombol tambah supplier --}}
        @livewire('form-produksi', [
            'unit' => $unit->id,
        ])

      </div>
      {{-- Produksi --}}
      <div class="card-body">
        <div class="table-responsive">
          {{-- ✅ Ganti ini --}}
          {{ $dataTable->table(['class' => 'table table-hover w-100'], true) }}
        </div>
      </div>
    </div>

    <div class="card mb-4">

      {{-- HEADER --}}
      <div class="card-header border-bottom d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
          Distribusi ({{ $unit->nama_unit ?? 'Unit' }})
        </h5>

        {{-- tombol tambah supplier --}}
        @livewire('form-distribusi', [
            'unit' => $unit->id,
        ])

      </div>
      {{-- Distribusi --}}
      <div class="card-body">
        <div class="table-responsive">
          {{-- ✅ Ganti ini --}}
          {!! $distribusiHtml !!}
        </div>
      </div>
    </div>

  @endsection

  @push('scripts')
    {!! $dataTable->scripts() !!}
    {!! $distribusiScripts !!}
  @endpush
