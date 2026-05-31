<div>

  {{-- BUTTON TRIGGER --}}
  <button class="btn btn-primary mb-3" wire:click="openCreate">
    <i class="bx bx-plus"></i> Tambah Product
  </button>

  {{-- MODAL --}}
  <template x-teleport="body">

    <div wire:ignore.self
      @open-modal.window="
                if ($event.detail.id === 'modal-product') {
                    let el = document.getElementById('modal-product');
                    let modal = bootstrap.Modal.getOrCreateInstance(el);
                    modal.show();
                }
            "
      @close-modal.window="
                let el = document.getElementById('modal-product');
                let modal = bootstrap.Modal.getOrCreateInstance(el);
                modal.hide();
            "
      class="modal fade" id="modal-product" tabindex="-1">

      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

          {{-- HEADER --}}
          <div class="modal-header">
            <h5 class="modal-title">
              {{ $mode === 'edit' ? 'Edit Product' : 'Tambah Product' }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          {{-- BODY --}}
          <div class="modal-body">
            <div class="row">

              {{-- NAMA PRODUK --}}
              <div class="col-md-6 mb-3">
                <label>Nama Produk</label>
                <input type="text" class="form-control" wire:model.live="nama_produk" placeholder="Nama produk">
                @error('nama_produk')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- UNIT TEFA --}}
              <div class="col-md-6 mb-3">
                <label>Unit TeFa</label>
                <select class="form-select" wire:model.live="unit_tefa_id">
                  <option value="">-- Pilih Unit TeFa --</option>
                  @foreach ($this->unitTefa as $unit)
                    <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                  @endforeach
                </select>
                @error('unit_tefa_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- KATEGORI --}}
              <div class="col-md-6 mb-3">
                <label>Kategori</label>
                <select class="form-select" wire:model.live="category_id">
                  <option value="">-- Pilih Kategori --</option>
                  @foreach ($this->kategori as $kat)
                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                  @endforeach
                </select>
                @error('category_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- HARGA --}}
              <div class="col-md-6 mb-3">
                <label>Harga</label>
                <input type="number" class="form-control" wire:model.live="harga" placeholder="Harga" min="0">
                @error('harga')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- STOK --}}
              <div class="col-md-6 mb-3">
                <label>Stok</label>
                <input type="number" class="form-control" wire:model.live="stok" placeholder="Stok" min="0">
                @error('stok')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- DESKRIPSI --}}
              <div class="col-md-12 mb-3">
                <label>Deskripsi</label>
                <textarea class="form-control" wire:model.live="deskripsi" rows="3" placeholder="Deskripsi produk"></textarea>
                @error('deskripsi')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              {{-- FOTO --}}
              <div class="col-md-6 mb-3">
                <label>Foto</label>
                <input type="file" class="form-control" wire:model="foto" accept="image/*">
                @error('foto')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
                @if ($foto)
                  <img src="{{ $foto->temporaryUrl() }}" class="mt-2 rounded" width="80" height="80"
                    style="object-fit:cover;">
                @elseif($fotoLama)
                  <img src="{{ asset('storage/' . $fotoLama) }}" class="mt-2 rounded" width="80" height="80"
                    style="object-fit:cover;">
                @endif
              </div>

              {{-- STATUS --}}
              <div class="col-md-6 mb-3">
                <label>Status</label>
                <select class="form-select" wire:model.live="status">
                  <option value="aktif">Aktif</option>
                  <option value="nonaktif">Nonaktif</option>
                </select>
                @error('status')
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
