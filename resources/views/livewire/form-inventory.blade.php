<div>
  <button class="btn btn-primary mb-3" @click="$dispatch('open-modal', { id: 'modal-bahan' })">
    <i class="bx bx-plus"></i> Tambah Bahan Masuk
  </button>

  <template x-teleport="body">
    <div wire:ignore.self
      @open-modal.window="
        if ($event.detail.id === 'modal-bahan') {
          let modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-bahan'));
          modal.show();
        }
      "
      @close-modal.window="
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-bahan')).hide();
      "
      class="modal fade" id="modal-bahan" tabindex="-1">

      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

          {{-- HEADER --}}
          <div class="modal-header">
            <h5 class="modal-title">
              {{ $mode === 'edit' ? 'Edit Bahan Masuk' : 'Tambah Bahan Masuk' }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          {{-- BODY --}}
          <div class="modal-body">
            <div class="row">

              {{-- PILIH BAHAN --}}
              <div class="col-md-6 mb-3">
                <label>Pilih Bahan (Unit TeFa)</label>
                <select class="form-select" wire:model.live="bahan_baku_id">
                  <option value="">-- Pilih Bahan --</option>
                  @foreach ($this->bahanBaku as $bahan)
                    <option value="{{ $bahan->id }}">{{ $bahan->nama_bahan }}</option>
                  @endforeach
                </select>
                @error('bahan_baku_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <div class="col-md-6 mb-3">
                <label>Supplier</label>
                <select class="form-select" wire:model.live="supplier_id">
                  <option value="">-- Pilih Supplier --</option>
                  @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                  @endforeach
                </select>
                @error('supplier_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- UNIT TEFA (readonly) --}}
              <div class="col-md-6 mb-3">
                <label>Unit TeFa</label>
                <input type="text" class="form-control" value="{{ $selectedBahan?->unit_tefa->nama_unit ?? '-' }}"
                  readonly>
              </div>

              {{-- TANGGAL MASUK --}}
              <div class="col-md-6 mb-3">
                <label>Tanggal Masuk</label>
                <input type="date" class="form-control" wire:model.live="tanggal_masuk">
                @error('tanggal_masuk')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- STOK SAAT INI (readonly) --}}
              <div class="col-md-6 mb-3">
                <label>Stok Saat Ini</label>
                <input type="text" class="form-control" value="{{ $selectedBahan?->stok ?? '-' }}" readonly>
              </div>

              {{-- QTY --}}
              <div class="col-md-6 mb-3">
                <label>Qty Masuk</label>
                <input type="number" class="form-control" wire:model.live="qty" min="1">
                @error('qty')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- HARGA BELI --}}
              <div class="col-md-6 mb-3">
                <label>Harga Beli (per satuan)</label>
                <input type="number" class="form-control" wire:model.live="harga_beli" min="0">
                @error('harga_beli')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- TOTAL (readonly, auto-hitung) --}}
              <div class="col-md-6 mb-3">
                <label>Total</label>
                <input type="text" class="form-control"
                  value="{{ $total ? 'Rp ' . number_format($total, 0, ',', '.') : '-' }}" readonly>
              </div>

              {{-- INVOICE SUPPLIER --}}
              <div class="col-md-6 mb-3">
                <label>No. Invoice Supplier</label>
                <input type="text" class="form-control" wire:model.live="invoice_supplier" placeholder="Opsional">
                @error('invoice_supplier')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- CATATAN --}}
              <div class="col-md-12 mb-3">
                <label>Catatan</label>
                <textarea class="form-control" wire:model.live="catatan" rows="2" placeholder="Opsional"></textarea>
                @error('catatan')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

            </div>
          </div>

          {{-- FOOTER --}}
          {{-- FOOTER --}}
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

            @if ($mode === 'edit' && $status === 'pending')
              <button class="btn btn-success" wire:click="updateStatus({{ $bahanMasukId }}, 'datang')"
                wire:loading.attr="disabled"
                onclick="return confirm('Konfirmasi bahan sudah datang? Stok akan bertambah.')">
                <span wire:loading.remove wire:target="updateStatus">
                  <i class="bx bx-check"></i> Konfirmasi Datang
                </span>
                <span wire:loading wire:target="updateStatus">Menyimpan...</span>
              </button>
            @endif

            <button class="btn btn-primary" wire:click="save" wire:loading.attr="disabled">
              <span wire:loading.remove>{{ $mode === 'edit' ? 'Update' : 'Simpan' }}</span>
              <span wire:loading>Menyimpan...</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </template>
</div>
