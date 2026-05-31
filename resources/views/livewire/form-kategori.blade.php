<div>

  {{-- BUTTON TRIGGER --}}
  <button class="btn btn-primary" @click="$dispatch('open-modal', {id: 'modal-kategori'})">

    + Tambah Kategori
  </button>

  {{-- MODAL --}}
  <template x-teleport="body">

    <div wire:ignore.self
      @open-modal.window="
            if ($event.detail.id === 'modal-kategori') {
                let el = document.getElementById('modal-kategori');
                let modal = bootstrap.Modal.getOrCreateInstance(el);
                modal.show();
            }
        "
      @close-modal.window="
            let el = document.getElementById('modal-kategori');
            let modal = bootstrap.Modal.getOrCreateInstance(el);
            modal.hide();
        "
      class="modal fade" id="modal-kategori" tabindex="-1">

      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

          {{-- HEADER --}}
          <div class="modal-header">

            <h5 class="modal-title">
              {{ $mode === 'edit' ? 'Edit Kategori' : 'Tambah Kategori' }}
            </h5>

            <button type="button" class="btn-close" data-bs-dismiss="modal">
            </button>

          </div>

          {{-- BODY --}}
          <div class="modal-body">

            {{-- UNIT TEFA --}}
            <select class="form-select mb-3" wire:model.live="unit_tefa_id">

              <option value="">-- Pilih Unit TeFa --</option>

              @foreach ($unitTefa as $item)
                <option value="{{ $item->id }}">
                  {{ $item->nama_unit }}
                </option>
              @endforeach

            </select>

            @error('unit_tefa_id')
              <small class="text-danger d-block mb-2">
                {{ $message }}
              </small>
            @enderror

            {{-- NAMA KATEGORI --}}
            <input type="text" class="form-control mb-3" wire:model.live="nama_kategori" placeholder="Nama Kategori">

            @error('nama_kategori')
              <small class="text-danger d-block mb-2">
                {{ $message }}
              </small>
            @enderror

            {{-- TIPE --}}
            <select class="form-select mb-3" wire:model.live="tipe">

              <option value="produk">Produk</option>
              <option value="bahan">Bahan</option>

            </select>

            @error('tipe')
              <small class="text-danger d-block mb-2">
                {{ $message }}
              </small>
            @enderror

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
