@extends('layouts.contentNavbarLayout')

@section('title', 'Laporan Keuangan - ' . $data['unitTefa']->nama_unit)

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    {{-- Header + Tombol Generate --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
      <h5 class="mb-0">
        Laporan Keuangan — <span class="text-primary">{{ $data['unitTefa']->nama_unit }}</span>
      </h5>
      <button class="btn btn-warning btn-sm" onclick="generateLaporan({{ $data['unitTefa']->id }})">
        <i class="bx bx-refresh me-1"></i> Generate Laporan
      </button>
    </div>

    {{-- Statistik --}}
    <div class="row g-6 mb-6">

      {{-- Pemasukan --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">
              <div class="content-left">
                <span class="text-heading">Pemasukan</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">
                    Rp {{ number_format($data['pemasukan'], 0, ',', '.') }}
                  </h4>
                </div>
                <small class="mb-0">Total pemasukan</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-success">
                  <i class="bx bx-wallet icon-lg"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Pengeluaran --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">
              <div class="content-left">
                <span class="text-heading">Pengeluaran</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">
                    Rp {{ number_format($data['pengeluaran'], 0, ',', '.') }}
                  </h4>
                </div>
                <small class="mb-0">Total pengeluaran</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-danger">
                  <i class="bx bx-credit-card icon-lg"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Laba --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">
              <div class="content-left">
                <span class="text-heading">Laba</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">
                    Rp {{ number_format($data['laba'], 0, ',', '.') }}
                  </h4>
                </div>
                <small class="mb-0">Keuntungan saat ini</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="bx bx-trending-up icon-lg"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Rugi --}}
      <div class="col-sm-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">
              <div class="content-left">
                <span class="text-heading">Rugi</span>
                <div class="d-flex align-items-center my-1">
                  <h4 class="mb-0 me-2">
                    Rp {{ number_format($data['rugi'], 0, ',', '.') }}
                  </h4>
                </div>
                <small class="mb-0">Kerugian saat ini</small>
              </div>
              <div class="avatar">
                <span class="avatar-initial rounded bg-label-warning">
                  <i class="bx bx-trending-down icon-lg"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    {{-- Tabel --}}
    <div class="card mb-4">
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

  </div>
@endsection

@push('scripts')
  {!! $dataTable->scripts() !!}
  <script>
    function generateLaporan(unitId) {
      if (!confirm('Generate ulang laporan untuk unit ini?')) return;

      fetch('{{ route("laporan.generate") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({
            unit_tefa_id: unitId
          })
        })
        .then(res => res.json())
        .then(data => {
          alert(data.message);
          if (data.success) location.reload();
        })
        .catch(err => {
          alert('Terjadi kesalahan, coba lagi.');
          console.error(err);
        });
    }
  </script>
@endpush