<div>

  {{-- BUTTON TRIGGER --}}
  <button class="btn btn-primary mb-3" wire:click="openCreate">
    <i class="bx bx-plus"></i> Tambah Produksi
  </button>

  {{-- MODAL --}}
  <template x-teleport="body">

    <div wire:ignore.self
      @open-modal.window="
        if ($event.detail.id === 'modal-bahan-masuk') {
            let el = document.getElementById('modal-bahan-masuk');
            let modal = bootstrap.Modal.getOrCreateInstance(el);
            modal.show();
        }
      "
      @close-modal.window="
        let el = document.getElementById('modal-bahan-masuk');
        let modal = bootstrap.Modal.getOrCreateInstance(el);
        modal.hide();
      "
      class="modal fade" id="modal-bahan-masuk" tabindex="-1">

      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

          {{-- HEADER --}}
          <div class="modal-header">
            <h5 class="modal-title">
              {{ $mode === 'edit' ? 'Edit Produksi' : 'Tambah Produksi' }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          {{-- BODY --}}
          <div class="modal-body">
            <div class="row">

              {{-- PILIH PRODUCT --}}
              <div class="col-md-6 mb-3">
                <label>Pilih Product</label>
                <select class="form-select" wire:model.live="product_id">
                  <option value="">-- Pilih Product --</option>
                  @foreach ($this->products as $product)
                    <option value="{{ $product->id }}">
                      {{ $product->nama_produk }}
                    </option>
                  @endforeach
                </select>
                @error('product_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- UNIT TEFA --}}
              <div class="col-md-6 mb-3">
                <label>Unit TeFa</label>
                <input type="text" class="form-control"
                  value="{{ $selectedProduct?->unit_tefa->nama_unit ?? ($unitData->nama_unit ?? '-') }}" readonly>
              </div>


              {{-- TANGGAL PRODUKSI --}}
              <div class="col-md-6 mb-3">
                <label>Tanggal Produksi</label>
                <input type="date" class="form-control" wire:model.live="tanggal_produksi">
                @error('tanggal_produksi')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- QTY PRODUKSI --}}
              <div class="col-md-6 mb-3">
                <label>Qty Produksi</label>
                <input type="number" class="form-control" wire:model.live="qty_produksi" placeholder="Qty"
                  min="1">
                @error('qty_produksi')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

            </div>

            {{-- DYNAMIC ROWS BAHAN BAKU --}}
            <hr>
            <label class="fw-bold mb-2">Detail Bahan Baku</label>

            @foreach ($this->details as $i => $detail)
              <div class="row g-2 mb-2 align-items-start">

                <div class="col-7">
                  <select wire:model="details.{{ $i }}.bahan_baku_id" class="form-select form-select-sm">
                    <option value="">-- Pilih Bahan Baku --</option>
                    @foreach ($this->bahanBaku as $bahan)
                      <option value="{{ $bahan->id }}">
                        {{ $bahan->nama_bahan }} ({{ $bahan->satuan }})
                      </option>
                    @endforeach
                  </select>
                  @error("details.$i.bahan_baku_id")
                    <small class="text-danger">{{ $message }}</small>
                  @enderror
                </div>

                <div class="col-3">
                  <input type="number" wire:model="details.{{ $i }}.qty"
                    class="form-control form-control-sm" placeholder="Qty" min="1">
                  @error("details.$i.qty")
                    <small class="text-danger">{{ $message }}</small>
                  @enderror
                </div>

                <div class="col-2">
                  @if (count($this->details) > 1)
                    <button type="button" wire:click="removeDetail({{ $i }})"
                      class="btn btn-sm btn-danger">
                      <i class="bx bx-trash"></i>
                    </button>
                  @endif
                </div>

              </div>
            @endforeach

            <button type="button" wire:click="addDetail" class="btn btn-sm btn-outline-primary mt-1">
              <i class="bx bx-plus"></i> Tambah Bahan
            </button>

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
