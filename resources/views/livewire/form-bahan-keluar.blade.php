<div>

  {{-- BUTTON TRIGGER --}}
  <button class="btn btn-primary mb-3" @click="$dispatch('open-modal', { id: 'modal-bahan-keluar' })">
    <i class="bx bx-plus"></i> Tambah Bahan Keluar
  </button>

  {{-- MODAL --}}
  <template x-teleport="body">

    <div wire:ignore.self
      @open-modal.window="
        if ($event.detail.id === 'modal-bahan-keluar') {
            let el = document.getElementById('modal-bahan-keluar');
            let modal = bootstrap.Modal.getOrCreateInstance(el);
            modal.show();
        }
      "
      @close-modal.window="
        let el = document.getElementById('modal-bahan-keluar');
        let modal = bootstrap.Modal.getOrCreateInstance(el);
        modal.hide();
      "
      class="modal fade" id="modal-bahan-keluar" tabindex="-1">

      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

          {{-- HEADER --}}
          <div class="modal-header">
            <h5 class="modal-title">
              {{ $mode === 'edit' ? 'Edit Bahan Keluar' : 'Tambah Bahan Keluar' }}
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
                    <option value="{{ $bahan->id }}">
                      {{ $bahan->nama_bahan }}
                    </option>
                  @endforeach

                </select>

                @error('bahan_baku_id')
                  <small class="text-danger text-danger">{{ $message }}</small>
                @enderror
              </div>

              <div class="col-md-6 mb-3">
                <label>Unit TeFa</label>
                <input type="text" class="form-control" value="{{ $selectedBahan?->unit_tefa->nama_unit ?? '-' }}"
                  readonly>
              </div>

              {{-- TANGGAL --}}
              <div class="col-md-6 mb-3">
                <label>Tanggal Keluar</label>
                <input type="date" class="form-control" wire:model.live="tanggal_keluar">
                @error('tanggal_keluar')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <div class="col-md-6 mb-3">
                <label>Stok</label>

                <input type="text" class="form-control" value="{{ $selectedBahan?->stok ?? '-' }}" readonly>
              </div>

              <div class="col-md-6 mb-3">
                <label>Kategori</label>

                <input type="text" class="form-control"
                  value="{{ $selectedBahan?->categories->nama_kategori ?? '-' }}" readonly>
              </div>

              {{-- QTY --}}
              <div class="col-md-6 mb-3">
                <label>Qty Keluar</label>
                <input type="number" class="form-control" wire:model.live="qty">
                @error('qty')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <div class="col-md-12 mb-3">
                <label>Keterangan</label>
                <textarea class="form-control" wire:model.live="keterangan" rows="3"></textarea>
                @error('keterangan')
                  <small class="text-danger">{{ $message }}</small>
                @enderror

              </div>
            </div>

            {{-- FOOTER --}}
            <div class="modal-footer">

              <button class="btn btn-secondary" data-bs-dismiss="modal">
                Batal
              </button>

              <button class="btn btn-primary" wire:click="save" wire:loading.attr="disabled">

                <span wire:loading.remove>
                  {{ $mode === 'edit' ? 'Update' : 'Simpan' }}
                </span>

                <span wire:loading>
                  Menyimpan...
                </span>

              </button>

            </div>

          </div>
        </div>

      </div>

  </template>

</div>
