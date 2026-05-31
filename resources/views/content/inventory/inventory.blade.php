@extends('layouts.contentNavbarLayout')

@section('title', 'Inventory Management')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    {{-- ===================== DASHBOARD CARD ===================== --}}
    <div class="row g-6 mb-6">

      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <span class="text-heading">Total Bahan Masuk</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalBahanMasuk }}</h4>
                </div>
                <small>Total transaksi bahan masuk</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="bx bx-trending-up"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <span class="text-heading">Total Qty Masuk</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $qtyBahanMasukTotal ?? 0 }}</h4>
                </div>
                <small>Akumulasi qty bahan masuk</small>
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

      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <span class="text-heading">Bahan Datang</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $bahanDatang ?? 0 }}</h4>
                </div>
                <small class="text-muted">
                  {{ ($bahanDatang ?? 0) > 0 ? 'Sudah diterima' : 'Belum ada transaksi' }}
                </small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-success">
                  <i class="bx bx-check-circle"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <span class="text-heading">Bahan Pending</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $bahanPending }}</h4>
                </div>
                <small>Menunggu kedatangan</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="bx bx-time-five"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <span class="text-heading">Total Stok</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $stokTotal }}</h4>
                </div>
                <small>Total stok bahan baku</small>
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

      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <span class="text-heading">Total Bahan Keluar</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $totalBarangKeluar ?? 0 }}</h4>
                </div>
                <small>Total transaksi bahan keluar</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-danger">
                  <i class="bx bx-trending-down"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <span class="text-heading">Total Qty Keluar</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $qtyBarangKeluarTotal ?? 0 }}</h4>
                </div>
                <small>Akumulasi qty bahan keluar</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-secondary">
                  <i class="bx bx-export"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <span class="text-heading">Stok Net</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">{{ $stokNet ?? 0 }}</h4>
                </div>
                <small>Stok tersisa (masuk - keluar)</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-info">
                  <i class="bx bx-math"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- ===================== TABEL BAHAN MASUK ===================== --}}
    <div class="card mb-4">
      <div class="card-header border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
          Inventory Management ({{ $unit->nama_unit ?? 'Unit' }}) — Bahan Masuk
        </h5>
        @livewire('form-inventory', ['unit' => $unit->id])
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="inventory-table" class="table table-hover w-100">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Bahan</th>
                <th>No. Invoice</th>
                <th>Supplier</th>
                <th>Kategori</th>
                <th>Qty</th>
                <th>Tanggal Masuk</th>
                <th>Dibuat oleh</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>

    <div>&nbsp;</div>

    {{-- ===================== TABEL BAHAN KELUAR ===================== --}}
    <div class="card mb-4">
      <div class="card-header border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
          Inventory Management ({{ $unit->nama_unit ?? 'Unit' }}) — Bahan Keluar
        </h5>
        @livewire('form-bahan-keluar', ['unit' => $unit->id])
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="bahan-keluar-table" class="table table-hover w-100">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Bahan</th>
                <th>Kategori</th>
                <th>Qty</th>
                <th>Tanggal Keluar</th>
                <th>Keterangan</th>
                <th>Aksi</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>

  </div>
@endsection

@push('scripts')
<script>
  window.addEventListener('load', function () {
    if (typeof jQuery === 'undefined') return;

    var $ = jQuery;

    var tableMasuk = $('#inventory-table').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: window.location.href,
        data: function (d) { d.datatable_type = 'masuk'; }
      },
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'nama_bahan', name: 'nama_bahan' },
        { data: 'invoice_supplier', name: 'invoice_supplier' },
        { data: 'nama_supplier', name: 'nama_supplier' },
        { data: 'nama_kategori', name: 'nama_kategori' },
        { data: 'qty', name: 'qty' },
        { data: 'tanggal_masuk', name: 'tanggal_masuk' },
        { data: 'dibuat', name: 'dibuat' },
        { data: 'status', name: 'status' },
        { data: 'action', name: 'action', orderable: false, searchable: false },
      ],
      language: { searchPlaceholder: 'Search data...' },
      scrollX: true,
    });

    var tableKeluar = $('#bahan-keluar-table').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: window.location.href,
        data: function (d) { d.datatable_type = 'keluar'; }
      },
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'nama_bahan', name: 'nama_bahan' },
        { data: 'nama_kategori', name: 'nama_kategori' },
        { data: 'qty', name: 'qty' },
        { data: 'tanggal_keluar', name: 'tanggal_keluar' },
        { data: 'keterangan', name: 'keterangan' },
        { data: 'action', name: 'action', orderable: false, searchable: false },
      ],
      language: { searchPlaceholder: 'Search data...' },
      scrollX: true,
    });

    window.LaravelDataTables = window.LaravelDataTables || {};
    window.LaravelDataTables['inventory-table'] = tableMasuk;
    window.LaravelDataTables['bahan-keluar-table'] = tableKeluar;

    document.addEventListener('refreshDatatable', function () {
      tableMasuk.ajax.reload(null, false);
      tableKeluar.ajax.reload(null, false);
    });
  });
</script>
@endpush