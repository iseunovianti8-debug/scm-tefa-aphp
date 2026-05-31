<div>

  {{-- BUTTON TRIGGER --}}
  <button class="btn btn-primary mb-3" @click="$dispatch('open-modal', { id: 'modal-bahan' })">
    <i class="bx bx-plus"></i> Tambah Bahan
  </button>

  {{-- MODAL --}}
  <template x-teleport="body">

    <div wire:ignore.self {{-- OPEN MODAL --}}
      @open-modal.window="
        if ($event.detail.id === 'modal-bahan') {
            let el = document.getElementById('modal-bahan');
            let modal = bootstrap.Modal.getOrCreateInstance(el);
            modal.show();
        }
      "
      {{-- CLOSE MODAL --}}
      @close-modal.window="
        let el = document.getElementById('modal-bahan');
        let modal = bootstrap.Modal.getOrCreateInstance(el);
        modal.hide();
      "
      class="modal fade" id="modal-bahan" tabindex="-1">

      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

          {{-- HEADER --}}
          <div class="modal-header">
            <h5 class="modal-title">
              {{ $mode === 'edit' ? 'Edit Bahan Baku' : 'Tambah Bahan Baku' }}
            </h5>

            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          {{-- BODY --}}
          <div class="modal-body">
            <div class="row">

              {{-- Nama --}}
              <div class="col-md-6 mb-3">
                <label>Nama Bahan</label>
                <input type="text" class="form-control" wire:model.live="nama_bahan">
                @error('nama_bahan')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- Kode Bahan --}}
              <div class="col-md-6 mb-3">
                <label>Kode Bahan <small class="text-muted">(opsional)</small></label>
                <input type="text" class="form-control" wire:model.live="kode_bahan">
                @error('kode_bahan')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- Unit --}}
              <div class="col-md-6 mb-3">
                <label>Unit TeFa</label>
                <input type="text" class="form-control" value="{{ $unitData?->nama_unit }}" readonly>
                <input type="hidden" wire:model="unit_tefa_id">
              </div>

              {{-- Kategori --}}
              <div class="col-md-6 mb-3">
                <label>Kategori</label>
                <select class="form-select" wire:model.live="category_id">
                  <option value="">Pilih Kategori</option>
                  @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                  @endforeach
                </select>
                @error('category_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- ✅ Satuan — dropdown --}}
              <div class="col-md-6 mb-3">
                <label>Satuan</label>
                <select class="form-select" wire:model.live="satuan">
                  <option value="">Pilih Satuan</option>
                  @foreach ($satuanOptions as $opt)
                    <option value="{{ $opt }}">{{ $opt }}</option>
                  @endforeach
                </select>
                @error('satuan')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- ✅ Stok — support desimal --}}
              <div class="col-md-6 mb-3">
                <label>Stok Awal</label>
                <input type="number" class="form-control" wire:model.live="stok" min="0" step="0.01">
                @error('stok')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- ✅ Stok Minimum — support desimal --}}
              <div class="col-md-6 mb-3">
                <label>Stok Minimum</label>
                <input type="number" class="form-control" wire:model.live="stok_minimum" min="0" step="0.01">
                @error('stok_minimum')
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