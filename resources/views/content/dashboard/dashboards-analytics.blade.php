@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Analytics')

@section('vendor-style')
  @vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
@endsection

@section('vendor-script')
  @vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
@endsection

@section('page-script')
  @vite('resources/assets/js/dashboards-analytics.js')
@endsection

@section('content')

  <div class="container-xxl flex-grow-1 container-p-y">

    <div class="row g-6">

      {{-- FILTER UNIT --}}
      <div class="col-12">
        <div class="card">
          <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

              <div>
                <h5 class="mb-1">Filter Unit Teaching Factory</h5>
                <small class="text-muted">
                  Pilih unit untuk melihat statistik dashboard
                </small>
              </div>

              <form method="GET" style="min-width: 300px;">
                <select name="unit" class="form-select" onchange="this.form.submit()">
                  @foreach ($units as $u)
                    <option value="{{ $u->id }}" {{ $unit->id == $u->id ? 'selected' : '' }}>
                      {{ $u->nama_unit }}
                    </option>
                  @endforeach
                </select>
              </form>

            </div>

          </div>
        </div>
      </div>

      {{-- TOTAL PRODUK --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
          <div class="card-body">

            <div class="d-flex align-items-center justify-content-between">

              <div>
                <span class="text-heading">Total Produk</span>

                <div class="mt-2">
                  <h3 id="totalProduk" class="mb-0">
                    {{ $totalProduk }}
                  </h3>
                </div>

                <small class="text-muted">
                  Jumlah produk tersedia
                </small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="bx bx-package icon-lg"></i>
                </span>
              </div>

            </div>

          </div>
        </div>
      </div>

      {{-- STOK BAHAN --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
          <div class="card-body">

            <div class="d-flex align-items-center justify-content-between">

              <div>
                <span class="text-heading">Stok Bahan</span>

                <div class="mt-2">
                  <h3 id="totalBahan" class="mb-0">
                    {{ $totalStokBahan }}
                  </h3>
                </div>

                <small class="text-muted">
                  Total stok bahan baku
                </small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-success">
                  <i class="bx bx-box icon-lg"></i>
                </span>
              </div>

            </div>

          </div>
        </div>
      </div>

      {{-- TOTAL ORDER --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
          <div class="card-body">

            <div class="d-flex align-items-center justify-content-between">

              <div>
                <span class="text-heading">Total Order</span>

                <div class="mt-2">
                  <h3 id="totalOrder" class="mb-0">
                    {{ $totalOrder }}
                  </h3>
                </div>

                <small class="text-muted">
                  Jumlah pesanan masuk
                </small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="bx bx-cart icon-lg"></i>
                </span>
              </div>

            </div>

          </div>
        </div>
      </div>

      {{-- TOTAL PENJUALAN --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
          <div class="card-body">

            <div class="d-flex align-items-center justify-content-between">

              <div>
                <span class="text-heading">Total Penjualan</span>

                <div class="mt-2">
                  <h3 id="totalPenjualan" class="mb-0">
                    Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                  </h3>
                </div>

                <small class="text-muted">
                  Total omzet penjualan
                </small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-danger">
                  <i class="bx bx-wallet icon-lg"></i>
                </span>
              </div>

            </div>

          </div>
        </div>
      </div>

    </div>

    {{-- CHART --}}
    <div class="row g-6 mt-1">

      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-body">

            <h5 class="mb-4">Produk vs Bahan</h5>

            <div id="chartProductBahan"></div>

          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-body">

            <h5 class="mb-4">Order vs Penjualan</h5>

            <div id="chartOrderPenjualan"></div>

          </div>
        </div>
      </div>

    </div>

  </div>
@endsection
