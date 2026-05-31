<div>
  {{-- Modal --}}
  <div wire:ignore.self class="modal fade" id="modalOrderDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">

        @if ($order)
          {{-- Header --}}
          <div class="modal-header">
            <div>
              <h5 class="modal-title mb-0">Detail Order #{{ $order->id }}</h5>
              <small class="text-muted">
                {{ $order->nama_pembeli ?? '-' }} &middot; {{ $order->created_at?->format('d M Y') }}
              </small>
            </div>
            <button type="button" class="btn-close" wire:click="closeModal" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            {{-- Alert --}}
            @if ($successMessage)
              <div class="alert alert-success d-flex align-items-center gap-2 py-2">
                <i class="bx bx-check-circle"></i> {{ $successMessage }}
              </div>
            @endif
            @if ($errorMessage)
              <div class="alert alert-danger d-flex align-items-center gap-2 py-2">
                <i class="bx bx-error-circle"></i> {{ $errorMessage }}
              </div>
            @endif

            {{-- Summary --}}
            <div class="row g-2 mb-3">
              <div class="col-4">
                <div class="bg-light rounded p-2 text-center">
                  <small class="text-muted d-block">Status Order</small>
                  <span
                    class="badge
                  {{ $order->status === 'dikirim' ? 'bg-primary' : '' }}
                  {{ $order->status === 'selesai' ? 'bg-success' : '' }}
                  {{ $order->status === 'pending' ? 'bg-warning' : '' }}
                  {{ !in_array($order->status, ['dikirim', 'selesai', 'pending']) ? 'bg-secondary' : '' }}
                ">{{ ucfirst($order->status) }}</span>
                </div>
              </div>
              <div class="col-4">
                <div class="bg-light rounded p-2 text-center">
                  <small class="text-muted d-block">Total</small>
                  <strong class="small">Rp{{ number_format($order->total ?? 0, 0, ',', '.') }}</strong>
                </div>
              </div>
              <div class="col-4">
                <div class="bg-light rounded p-2 text-center">
                  <small class="text-muted d-block">Metode Bayar</small>
                  <strong class="small">{{ $payment?->metode ?? '-' }}</strong>
                </div>
              </div>
            </div>

            {{-- Tabs --}}
            <ul class="nav nav-tabs mb-3">
              <li class="nav-item">
                <button class="nav-link {{ $activeTab === 'pembayaran' ? 'active' : '' }}"
                  wire:click="$set('activeTab', 'pembayaran')">
                  <i class="bx bx-credit-card me-1"></i> Pembayaran
                </button>
              </li>
              <li class="nav-item">
                <button class="nav-link {{ $activeTab === 'pengiriman' ? 'active' : '' }}"
                  wire:click="$set('activeTab', 'pengiriman')">
                  <i class="bx bx-package me-1"></i> Pengiriman
                </button>
              </li>
            </ul>

            {{-- Tab: Pembayaran --}}
            @if ($activeTab === 'pembayaran')
              @if ($payment)
                {{-- Bukti Bayar --}}
                @if ($payment->bukti_bayar)
                  <div class="mb-3">
                    <label class="form-label fw-semibold small">Bukti Pembayaran</label>
                    <a href="{{ asset('storage/' . $payment->bukti_bayar) }}" target="_blank">
                      <img src="{{ asset('storage/' . $payment->bukti_bayar) }}" alt="Bukti Bayar"
                        class="img-fluid rounded border" style="max-height: 180px; object-fit: cover; width: 100%;" />
                    </a>
                  </div>
                @endif

                {{-- Info --}}
                <div class="row mb-3">
                  <div class="col-6">
                    <small class="text-muted">Jumlah</small>
                    <p class="fw-semibold mb-0">Rp{{ number_format($payment->jumlah ?? 0, 0, ',', '.') }}</p>
                  </div>
                  <div class="col-6">
                    <small class="text-muted">Tanggal Bayar</small>
                    <p class="fw-semibold mb-0">
                      {{ $payment->tanggal_bayar ? \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d M Y') : '-' }}
                    </p>
                  </div>
                </div>

                {{-- Status Toggle --}}
                <div class="mb-1">
                  <label class="form-label fw-semibold small">Status Pembayaran</label>
                  <div class="d-flex gap-2">
                    <button type="button" wire:click="$set('payment_status', 'pending')"
                      class="btn btn-sm flex-fill {{ $payment_status === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">
                      Pending
                    </button>
                    <button type="button" wire:click="$set('payment_status', 'verified')"
                      class="btn btn-sm flex-fill {{ $payment_status === 'verified' ? 'btn-success' : 'btn-outline-success' }}">
                      Verified
                    </button>
                    <button type="button" wire:click="$set('payment_status', 'rejected')"
                      class="btn btn-sm flex-fill {{ $payment_status === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">
                      Rejected
                    </button>
                  </div>
                  @error('payment_status')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
                </div>
              @else
                <div class="text-center py-4 text-muted">
                  <i class="bx bx-credit-card fs-1 d-block mb-2 opacity-25"></i>
                  <p class="small">Belum ada data pembayaran</p>
                </div>
              @endif
            @endif

            {{-- Tab: Pengiriman --}}
            @if ($activeTab === 'pengiriman')
              <div class="row g-3">
                <div class="col-6">
                  <label class="form-label fw-semibold small">Tanggal Kirim <span class="text-danger">*</span></label>
                  <input type="date" wire:model="tanggal_kirim" class="form-control form-control-sm" />
                  @error('tanggal_kirim')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-6">
                  <label class="form-label fw-semibold small">No. Resi <span class="text-danger">*</span></label>
                  <input type="text" wire:model="resi" placeholder="Contoh: JNE001234567"
                    class="form-control form-control-sm" />
                  @error('resi')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Status Pengiriman <span
                      class="text-danger">*</span></label>
                  <select wire:model="pengiriman_status" class="form-select form-select-sm">
                    <option value="dibuat">Dibuat</option>
                    <option value="dikirim">Dikirim</option>
                    <option value="diterima">Sudah Datang</option>
                    <option value="dibatalkan">Dibatalkan</option>
                  </select>
                  @error('pengiriman_status')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="alert alert-info d-flex align-items-start gap-2 py-2 mt-3 mb-0">
                <i class="bx bx-info-circle mt-1 flex-shrink-0"></i>
                <small>Status order akan otomatis berubah sesuai status pengiriman:
                  <strong>Dikemas → Dibayar</strong>,
                  <strong>Dikirim → Dikirim</strong>,
                  <strong>Sudah Datang → Selesai</strong>.
                </small>
              </div>

              @if ($pengiriman)
                <div class="mt-2">
                  <small class="text-muted">Terakhir diperbarui:
                    {{ $pengiriman->updated_at?->format('d M Y, H:i') }}</small>
                </div>
              @endif
            @endif
          </div>

          {{-- Footer --}}
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="closeModal"
              data-bs-dismiss="modal">
              Batal
            </button>

            @if ($activeTab === 'pembayaran' && $payment)
              <button type="button" class="btn btn-primary btn-sm" wire:click="updatePaymentStatus"
                wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="updatePaymentStatus">Simpan Status</span>
                <span wire:loading wire:target="updatePaymentStatus">
                  <span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...
                </span>
              </button>
            @endif

            @if ($activeTab === 'pengiriman')
              <button type="button" class="btn btn-primary btn-sm" wire:click="savePengiriman"
                wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="savePengiriman">
                  {{ $pengiriman ? 'Update Pengiriman' : 'Simpan Pengiriman' }}
                </span>
                <span wire:loading wire:target="savePengiriman">
                  <span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...
                </span>
              </button>
            @endif
          </div>
        @else
          {{-- Loading --}}
          <div class="modal-body text-center py-5 text-muted">
            <div class="spinner-border mb-2" role="status"></div>
            <p class="small">Memuat data...</p>
          </div>
        @endif

      </div>
    </div>
  </div>

  {{-- JS: open/close modal via Bootstrap --}}
  <script>
    window.addEventListener('modal-open', () => {
      const el = document.getElementById('modalOrderDetail');
      if (el) bootstrap.Modal.getOrCreateInstance(el).show();
    });
    window.addEventListener('modal-close', () => {
      const el = document.getElementById('modalOrderDetail');
      if (el) bootstrap.Modal.getOrCreateInstance(el).hide();
    });
  </script>
</div>
