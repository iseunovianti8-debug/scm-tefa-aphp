@extends('layouts.contentNavbarLayout')

@section('title', 'Manajemen Pemasok (Source)')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    {{-- ===================== DASHBOARD CARD ===================== --}}
    <div class="row g-6 mb-6">

      {{-- ===================== TOTAL BAHAN ===================== --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">

              <div>
                <span class="text-heading">Total Bahan Baku</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalBahan }}</h4>
                </div>
                <small>Semua bahan yang terdaftar</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="bx bx-package"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- ===================== BAHAN MENIPIS ===================== --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">

              <div>
                <span class="text-heading">Stok Menipis</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $bahanMenipis }}</h4>
                </div>
                <small>Stok di bawah batas minimum</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-danger">
                  <i class="bx bx-error-circle"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- ===================== NILAI STOK ===================== --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">

              <div>
                <span class="text-heading">Nilai Stok</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">Rp {{ number_format($nilaiStok, 0, ',', '.') }}</h4>
                </div>
                <small>Total nilai semua stok bahan</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="bx bx-money"></i>
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      {{-- ===================== TOTAL STOK ===================== --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">

              <div>
                <span class="text-heading">Total Stok</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ number_format($stokTotal, 0, ',', '.') }}</h4>
                </div>
                <small>Jumlah semua stok bahan</small>
              </div>

              <div class="avatar">
                <span class="avatar-initial rounded bg-label-info">
                  <i class="bx bx-layer"></i>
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
          Manajemen Pemasok ({{ $unit->nama_unit ?? 'Unit' }})
        </h5>

        {{-- tombol tambah supplier --}}
        @livewire('form-pemasok', [
            'unit' => $unit->id,
        ])

      </div>

      {{-- TABLE --}}
      <div class="card-body">

        <div class="table-responsive">
          {{ $dataTable->table(['class' => 'table table-hover w-100'], true) }}
        </div>

      </div>

    </div>

  </div>
@endsection

@push('scripts')
  {{-- Override DataTables lama dari Vite --}}
  <script>
    if ($.fn.dataTable) {
      console.log('DT version:', $.fn.dataTable.version)
    }
  </script>

  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

  {!! $dataTable->scripts() !!}
@endpush
