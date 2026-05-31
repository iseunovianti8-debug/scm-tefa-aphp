<div>

  {{-- BUTTON TRIGGER --}}
  <button class="btn btn-primary mb-3" wire:click="openCreate">
    <i class="bx bx-plus"></i> Tambah Distribusi
  </button>

  {{-- MODAL --}}
  <template x-teleport="body">

    <div wire:ignore.self
      @open-modal.window="
        if ($event.detail.id === 'modal-distribusi') {
          let el = document.getElementById('modal-distribusi');
          let modal = bootstrap.Modal.getOrCreateInstance(el);
          modal.show();
        }
      "
      @close-modal.window="
        let el = document.getElementById('modal-distribusi');
        let modal = bootstrap.Modal.getOrCreateInstance(el);
        modal.hide();
      "
      class="modal fade" id="modal-distribusi" tabindex="-1">

      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

          {{-- HEADER --}}
          <div class="modal-header">
            <h5 class="modal-title">
              {{ $mode === 'edit' ? 'Edit Distribusi' : 'Tambah Distribusi' }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          {{-- BODY --}}
          <div class="modal-body">
            <div class="row">

              {{-- PILIH PRODUK --}}
              <div class="col-md-6 mb-3">
                <label>Pilih Produk</label>
                <select class="form-select" wire:model.live="product_id">
                  <option value="">-- Pilih Produk --</option>
                  @foreach ($unitData->products ?? [] as $produk)
                    <option value="{{ $produk->id }}">{{ $produk->nama_produk }}</option>
                  @endforeach
                </select>
                @error('product_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- QTY --}}
              <div class="col-md-6 mb-3">
                <label>Jumlah</label>
                <input type="number" class="form-control" wire:model.live="qty" min="1" placeholder="Qty">
                @error('qty')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- TUJUAN --}}
              <div class="col-md-6 mb-3">
                <label>Tujuan</label>
                <input type="text" class="form-control" wire:model.live="tujuan" placeholder="Tujuan distribusi">
                @error('tujuan')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- TANGGAL --}}
              <div class="col-md-6 mb-3">
                <label>Tanggal Distribusi</label>
                <input type="date" class="form-control" wire:model.live="tanggal_distribusi">
                @error('tanggal_distribusi')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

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
