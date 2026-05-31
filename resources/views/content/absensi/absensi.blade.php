@extends('layouts.contentNavbarLayout')

@section('title', 'Absensi Siswa')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    <div class="card mb-4">

      {{-- HEADER --}}
      <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0">Absensi Siswa</h5>

        <div class="d-flex gap-2 flex-wrap align-items-center">

          {{-- Export PDF --}}
          <a href="{{ route('absensi.export-pdf', ['periode' => 'mingguan']) }}"
             class="btn btn-outline-danger btn-sm" target="_blank">
            <i class="bx bx-file-pdf me-1"></i> PDF Mingguan
          </a>

          <a href="{{ route('absensi.export-pdf', ['periode' => 'bulanan']) }}"
             class="btn btn-danger btn-sm" target="_blank">
            <i class="bx bx-file-pdf me-1"></i> PDF Bulanan
          </a>

          {{-- Livewire modal (tersembunyi, hanya untuk modal edit) --}}
          <livewire:form-absensi />

        </div>
      </div>

      {{-- FILTER BAR --}}
      <div class="card-body border-bottom pb-3">
        <div class="d-flex gap-2 flex-wrap align-items-end">

          {{-- Filter Tanggal --}}
          <div>
            <label class="form-label mb-1 small text-muted">Tanggal</label>
            <input
              type="date"
              id="filter-tanggal"
              class="form-control form-control-sm"
              value="{{ date('Y-m-d') }}"
              style="width: 160px;">
          </div>

          {{-- Filter Status --}}
          <div>
            <label class="form-label mb-1 small text-muted">Status</label>
            <select id="filter-status" class="form-select form-select-sm" style="width: 140px;">
              <option value="">Semua Status</option>
              <option value="hadir">✅ Hadir</option>
              <option value="izin">⚠️ Izin</option>
              <option value="sakit">🏥 Sakit</option>
              <option value="alpha">❌ Alpha</option>
              <option value="belum">🕐 Belum Absen</option>
            </select>
          </div>

          {{-- Filter Unit Tefa --}}
          <div>
            <label class="form-label mb-1 small text-muted">Unit Tefa</label>
            <select id="filter-unit" class="form-select form-select-sm" style="width: 150px;">
              <option value="">Semua Unit</option>
              @foreach(\App\Models\Unit_tefa::all() as $unit)
                <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
              @endforeach
            </select>
          </div>

          {{-- Tombol Terapkan --}}
          <div>
            <button class="btn btn-primary btn-sm" onclick="$('#datatable').DataTable().ajax.reload()">
              <i class="bx bx-filter-alt me-1"></i> Terapkan
            </button>

            {{-- Reset --}}
            <button class="btn btn-outline-secondary btn-sm" onclick="resetFilter()">
              <i class="bx bx-reset me-1"></i> Reset
            </button>
          </div>

        </div>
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
  {!! $dataTable->scripts() !!}

  <script>
    // Auto reload saat tanggal berubah
    $('#filter-tanggal').on('change', function () {
      $('#datatable').DataTable().ajax.reload();
    });

    // Auto reload saat status berubah
    $('#filter-status').on('change', function () {
      $('#datatable').DataTable().ajax.reload();
    });

    // Auto reload saat unit berubah
    $('#filter-unit').on('change', function () {
      $('#datatable').DataTable().ajax.reload();
    });

    // Reset semua filter
    function resetFilter() {
      $('#filter-tanggal').val('{{ date("Y-m-d") }}');
      $('#filter-status').val('');
      $('#filter-unit').val('');
      $('#datatable').DataTable().ajax.reload();
    }
  </script>
@endpush