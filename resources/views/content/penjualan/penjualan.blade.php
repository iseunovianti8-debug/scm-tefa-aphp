@extends('layouts.contentNavbarLayout')

@section('title', 'Data Penjualan')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    {{-- ============================================================
         SUMMARY CARDS
    ============================================================ --}}
    <div class="row g-3 mb-4">

      {{-- Total Order --}}
      <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="avatar flex-shrink-0">
              <span class="avatar-initial rounded-circle bg-label-primary">
                <i class="bx bx-cart-alt fs-4"></i>
              </span>
            </div>
            <div>
              <small class="text-muted d-block">Total Order</small>
              <h5 class="mb-0 fw-bold">{{ number_format($stats->total_order) }}</h5>
            </div>
          </div>
        </div>
      </div>

      {{-- Total Pendapatan --}}
      <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="avatar flex-shrink-0">
              <span class="avatar-initial rounded-circle bg-label-success">
                <i class="bx bx-money fs-4"></i>
              </span>
            </div>
            <div>
              <small class="text-muted d-block">Total Pendapatan</small>
              <h5 class="mb-0 fw-bold">Rp {{ number_format($stats->total_pendapatan ?? 0, 0, ',', '.') }}</h5>
            </div>
          </div>
        </div>
      </div>

      {{-- Item Terjual --}}
      <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="avatar flex-shrink-0">
              <span class="avatar-initial rounded-circle bg-label-info">
                <i class="bx bx-package fs-4"></i>
              </span>
            </div>
            <div>
              <small class="text-muted d-block">Item Terjual</small>
              <h5 class="mb-0 fw-bold">{{ number_format($totalItemTerjual) }}</h5>
            </div>
          </div>
        </div>
      </div>

      {{-- Order Selesai --}}
      <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="avatar flex-shrink-0">
              <span class="avatar-initial rounded-circle bg-label-success">
                <i class="bx bx-check-circle fs-4"></i>
              </span>
            </div>
            <div>
              <small class="text-muted d-block">Selesai</small>
              <h5 class="mb-0 fw-bold">{{ number_format($stats->jml_selesai) }}</h5>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- ============================================================
         STATUS BREAKDOWN PROGRESS BAR
    ============================================================ --}}
    <div class="row mb-4">
      <div class="col-12">
        <div class="card border-0 shadow-sm">
          <div class="card-body py-3">
            <div class="d-flex flex-wrap gap-3 align-items-center">
              <span class="text-muted small fw-semibold me-1">Breakdown Status:</span>

              <div class="d-flex align-items-center gap-1">
                <span class="badge bg-warning">Pending</span>
                <strong>{{ $stats->jml_pending }}</strong>
              </div>
              <div class="d-flex align-items-center gap-1">
                <span class="badge bg-primary">Dibayar</span>
                <strong>{{ $stats->jml_dibayar }}</strong>
              </div>
              <div class="d-flex align-items-center gap-1">
                <span class="badge bg-info">Dikirim</span>
                <strong>{{ $stats->jml_dikirim }}</strong>
              </div>
              <div class="d-flex align-items-center gap-1">
                <span class="badge bg-success">Selesai</span>
                <strong>{{ $stats->jml_selesai }}</strong>
              </div>

              @php $total = max($stats->total_order, 1); @endphp
              <div class="flex-grow-1 ms-2" style="min-width: 180px;">
                <div class="progress" style="height: 8px;">
                  <div class="progress-bar bg-warning" style="width:{{ round(($stats->jml_pending / $total) * 100, 1) }}%"
                    title="Pending: {{ $stats->jml_pending }}"></div>
                  <div class="progress-bar bg-primary"
                    style="width:{{ round(($stats->jml_dibayar / $total) * 100, 1) }}%"
                    title="Dibayar: {{ $stats->jml_dibayar }}">
                  </div>
                  <div class="progress-bar bg-info" style="width:{{ round(($stats->jml_dikirim / $total) * 100, 1) }}%"
                    title="Dikirim: {{ $stats->jml_dikirim }}"></div>
                  <div class="progress-bar bg-success"
                    style="width:{{ round(($stats->jml_selesai / $total) * 100, 1) }}%"
                    title="Selesai: {{ $stats->jml_selesai }}"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- ============================================================
         TABEL DATATABLE
    ============================================================ --}}
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
          <h5 class="mb-0 fw-semibold">Daftar Order</h5>

          {{-- FILTER TOMBOL STATUS --}}
          <div class="d-flex flex-wrap gap-2 align-items-center">

            {{-- Hidden input; nilainya dibaca oleh ajax DataTable --}}
            <input type="hidden" id="status-filter-active" value="{{ $statusFilter }}">

            @php
              $filterList = [
                  'semua' => ['label' => 'Semua', 'color' => 'secondary', 'count' => null],
                  'pending' => ['label' => 'Pending', 'color' => 'warning', 'count' => $stats->jml_pending],
                  'dibayar' => ['label' => 'Dibayar', 'color' => 'primary', 'count' => $stats->jml_dibayar],
                  'dikirim' => ['label' => 'Dikirim', 'color' => 'info', 'count' => $stats->jml_dikirim],
                  'selesai' => ['label' => 'Selesai', 'color' => 'success', 'count' => $stats->jml_selesai],
              ];
            @endphp

            @foreach ($filterList as $value => $cfg)
              @php
                $isActive = $statusFilter === $value;
                $btnClass = $isActive ? 'btn-' . $cfg['color'] : 'btn-outline-' . $cfg['color'];
              @endphp
              <button type="button" class="btn btn-sm btn-filter-status {{ $btnClass }}"
                data-status="{{ $value }}" data-color="{{ $cfg['color'] }}">
                {{ $cfg['label'] }}
                @if (!is_null($cfg['count']))
                  <span
                    class="badge {{ $isActive ? 'bg-white text-dark' : 'bg-' . $cfg['color'] . ' text-white' }} ms-1">
                    {{ $cfg['count'] }}
                  </span>
                @endif
              </button>
            @endforeach
          </div>
        </div>
      </div>
      <livewire:orders.detail />
      <div class="card-body pt-0">
        {{ $dataTable->table() }}
      </div>
    </div>

  </div>
@endsection

@push('scripts')
  {{ $dataTable->scripts() }}

  <script>
    document.addEventListener('refreshDatatable', function() {
      var table = window.LaravelDataTables['orders-table'];
      if (table) {
        table.ajax.reload(null, false); // false = tetap di halaman yang sama
      }
    });

    // Inject status_filter ke setiap request ajax DataTable
    // Pakai event init.dt supaya pasti DataTable sudah siap
    $('#orders-table').on('init.dt', function() {
      var table = window.LaravelDataTables['orders-table'];
      if (table) {
        table.on('preXhr.dt', function(e, settings, data) {
          data.status_filter = $('#status-filter-active').val();
        });
      }
    });

    document.querySelectorAll('.btn-filter-status').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var clickedStatus = this.dataset.status;
        var clickedColor = this.dataset.color;

        // Update hidden input yang dibaca oleh ajax DataTable
        document.getElementById('status-filter-active').value = clickedStatus;

        // Update tampilan semua tombol
        document.querySelectorAll('.btn-filter-status').forEach(function(b) {
          var c = b.dataset.color;

          // Reset semua class warna
          b.classList.remove(
            'btn-secondary', 'btn-warning', 'btn-primary', 'btn-info', 'btn-success',
            'btn-outline-secondary', 'btn-outline-warning', 'btn-outline-primary',
            'btn-outline-info', 'btn-outline-success'
          );

          if (b === btn) {
            // Tombol yang diklik → solid
            b.classList.add('btn-' + c);

            // Badge di dalamnya jadi putih
            var badge = b.querySelector('.badge');
            if (badge) {
              badge.classList.remove('bg-' + c, 'text-white');
              badge.classList.add('bg-white', 'text-dark');
            }
          } else {
            // Tombol lain → outline
            b.classList.add('btn-outline-' + c);

            // Badge di dalamnya balik ke warna aslinya
            var badge = b.querySelector('.badge');
            if (badge) {
              badge.classList.remove('bg-white', 'text-dark');
              badge.classList.add('bg-' + c, 'text-white');
            }
          }
        });

        // Reload DataTable; ajax akan kirim `status_filter` ke server
        var table = window.LaravelDataTables['orders-table'];
        if (table) {
          table.ajax.reload();
        }
      });
    });
  </script>
@endpush
