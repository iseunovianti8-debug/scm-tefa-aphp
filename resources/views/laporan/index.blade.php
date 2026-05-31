@extends('layouts.contentNavbarLayout')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Keuangan</h4>
            <p class="text-muted mb-0">Rekap pemasukan & pengeluaran per unit tefa</p>
        </div>
        <div class="d-flex gap-2">
            {{-- Tombol Export PDF --}}
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalExportPdf">
                <i class="bx bx-file-pdf me-1"></i> Export PDF
            </button>
            {{-- Tombol Generate --}}
            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalGenerate">
                <i class="bx bx-refresh me-1"></i> Generate Laporan
            </button>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible mb-4" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Unit Tefa</label>
                    <select name="unit_tefa_id" class="form-select">
                        <option value="">Semua Unit</option>
                        @foreach($unitTefas as $unit)
                            <option value="{{ $unit->id }}" {{ $unitTefaId == $unit->id ? 'selected' : '' }}>
                                {{ $unit->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        @foreach(range(1, 12) as $b)
                            <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $b)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        @foreach(range(date('Y'), date('Y') - 4) as $t)
                            <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bx bx-filter-alt me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="avatar flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-success">
                            <i class="bx bx-trending-up fs-4"></i>
                        </span>
                    </div>
                    <div>
                        <p class="mb-0 text-muted small">Total Pemasukan</p>
                        <h5 class="mb-0 fw-bold">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="avatar flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-danger">
                            <i class="bx bx-trending-down fs-4"></i>
                        </span>
                    </div>
                    <div>
                        <p class="mb-0 text-muted small">Total Pengeluaran</p>
                        <h5 class="mb-0 fw-bold">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="avatar flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-primary">
                            <i class="bx bx-dollar fs-4"></i>
                        </span>
                    </div>
                    <div>
                        <p class="mb-0 text-muted small">Laba</p>
                        <h5 class="mb-0 fw-bold text-success">Rp {{ number_format($laba, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="avatar flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-warning">
                            <i class="bx bx-error fs-4"></i>
                        </span>
                    </div>
                    <div>
                        <p class="mb-0 text-muted small">Rugi</p>
                        <h5 class="mb-0 fw-bold text-danger">Rp {{ number_format($rugi, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Per Unit Tefa --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Ringkasan Per Unit Tefa</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Unit Tefa</th>
                            <th>Total Pemasukan</th>
                            <th>Total Pengeluaran</th>
                            <th>Laba / Rugi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ringkasanPerUnit as $item)
                        @php
                            $selisih = $item->total_pemasukan - $item->total_pengeluaran;
                        @endphp
                        <tr>
                            <td>{{ $item->unit_tefa->nama_unit ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total_pemasukan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->total_pengeluaran, 0, ',', '.') }}</td>
                            <td>
                                @if($selisih >= 0)
                                    <span class="text-success fw-bold">Laba Rp {{ number_format($selisih, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-danger fw-bold">Rugi Rp {{ number_format(abs($selisih), 0, ',', '.') }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada data. Klik "Generate Laporan" terlebih dahulu.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Detail Transaksi --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Detail Transaksi</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Unit Tefa</th>
                            <th>Tipe</th>
                            <th>Keterangan</th>
                            <th>Detail Produk / Bahan</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                            <td>{{ $item->unit_tefa->nama_unit ?? '-' }}</td>
                            <td>
                                @if($item->tipe == 'pemasukan')
                                    <span class="badge bg-label-success">Pemasukan</span>
                                @else
                                    <span class="badge bg-label-danger">Pengeluaran</span>
                                @endif
                            </td>
                            <td>{{ $item->keterangan }}</td>
                            <td>
                                @if(!empty($item->detail_items) && $item->detail_items->count())
                                    @if($item->tipe === 'pemasukan')
                                        {{-- Detail produk terjual --}}
                                        <ul class="list-unstyled mb-0 small">
                                            @foreach($item->detail_items as $detail)
                                                <li>
                                                    <i class="bx bx-package text-success me-1"></i>
                                                    <span class="fw-semibold">{{ $detail->nama_produk }}</span>
                                                    &times; {{ $detail->qty }}
                                                    <span class="text-muted">(Rp {{ number_format($detail->harga, 0, ',', '.') }}/item)</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        {{-- Detail bahan digunakan --}}
                                        <ul class="list-unstyled mb-0 small">
                                            @foreach($item->detail_items as $detail)
                                                <li>
                                                    <i class="bx bx-box text-danger me-1"></i>
                                                    <span class="fw-semibold">{{ $detail->nama_bahan }}</span>
                                                    {{ $detail->qty }} {{ $detail->satuan ?? '' }}
                                                    <span class="text-muted">(Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}/satuan)</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="fw-bold">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data. Klik "Generate Laporan" terlebih dahulu.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Modal Generate --}}
<div class="modal fade" id="modalGenerate" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('laporan.generate') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Generate Laporan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3">Pilih unit tefa yang ingin digenerate laporannya. Data lama akan diganti dengan data terbaru.</p>
                    <div class="mb-3">
                        <label class="form-label">Unit Tefa</label>
                        <select name="unit_tefa_id" class="form-select" required>
                            <option value="">-- Pilih Unit Tefa --</option>
                            @foreach($unitTefas as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Generate</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal Export PDF --}}
<div class="modal fade" id="modalExportPdf" tabindex="-1">
    <div class="modal-dialog">
        <form method="GET" action="{{ route('laporan.exportPdf') }}" id="formExportPdf">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bx bx-file-pdf me-1 text-danger"></i> Export Laporan PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    {{-- Pilih Periode --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Periode Laporan</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="periode" id="periodeMingguan" value="mingguan" checked>
                                <label class="form-check-label" for="periodeMingguan">Mingguan</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="periode" id="periodeBulanan" value="bulanan">
                                <label class="form-check-label" for="periodeBulanan">Bulanan</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="periode" id="periodeTahunan" value="tahunan">
                                <label class="form-check-label" for="periodeTahunan">Tahunan</label>
                            </div>
                        </div>
                    </div>

                    {{-- Unit Tefa --}}
                    <div class="mb-3">
                        <label class="form-label">Unit Tefa</label>
                        <select name="unit_tefa_id" class="form-select">
                            <option value="">Semua Unit</option>
                            @foreach($unitTefas as $unit)
                                <option value="{{ $unit->id }}" {{ $unitTefaId == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tahun --}}
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <select name="tahun" class="form-select">
                            @foreach(range(date('Y'), date('Y') - 4) as $t)
                                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Bulan (sembunyikan jika tahunan) --}}
                    <div class="mb-3" id="wrapperBulan">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" class="form-select">
                            @foreach(range(1, 12) as $b)
                                <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $b)->format('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Minggu (hanya tampil jika mingguan) --}}
                    <div class="mb-3" id="wrapperMinggu">
                        <label class="form-label">Minggu ke-</label>
                        <select name="minggu" class="form-select">
                            <option value="1">Minggu 1 (tgl 1–7)</option>
                            <option value="2">Minggu 2 (tgl 8–14)</option>
                            <option value="3">Minggu 3 (tgl 15–21)</option>
                            <option value="4">Minggu 4 (tgl 22–28)</option>
                            <option value="5">Minggu 5 (tgl 29–akhir bulan)</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bx bx-download me-1"></i> Download PDF
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Toggle tampilan field Bulan & Minggu sesuai periode
    const radios = document.querySelectorAll('input[name="periode"]');
    const wrapperBulan  = document.getElementById('wrapperBulan');
    const wrapperMinggu = document.getElementById('wrapperMinggu');

    function updatePeriodeVisibility() {
        const val = document.querySelector('input[name="periode"]:checked').value;
        wrapperBulan.style.display  = (val === 'tahunan') ? 'none' : '';
        wrapperMinggu.style.display = (val === 'mingguan') ? '' : 'none';
    }

    radios.forEach(r => r.addEventListener('change', updatePeriodeVisibility));
    updatePeriodeVisibility(); // init
</script>
@endpush

@endsection