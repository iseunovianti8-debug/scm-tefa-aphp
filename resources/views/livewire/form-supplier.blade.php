<div>

  {{-- BUTTON TRIGGER --}}

  <button class="btn btn-primary" @click="$dispatch('open-modal', {id: 'modal-supplier'})">
    + Tambah Supplier
  </button>


  {{-- MODAL --}}
  <template x-teleport="body">
    <div wire:ignore.self
      @open-modal.window="
            if ($event.detail.id === 'modal-supplier') {
                let el = document.getElementById('modal-supplier');
                let modal = bootstrap.Modal.getOrCreateInstance(el);
                modal.show();
            }
        "
      @close-modal.window="
            let el = document.getElementById('modal-supplier');
            let modal = bootstrap.Modal.getOrCreateInstance(el);
            modal.hide();
        "
      class="modal fade" id="modal-supplier" tabindex="-1">

      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

          {{-- HEADER --}}
          <div class="modal-header">
            <h5 class="modal-title">
              {{ $mode === 'edit' ? 'Edit Supplier' : 'Tambah Supplier' }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          {{-- BODY --}}
          <div class="modal-body">

            <input type="text" class="form-control mb-2 @error('nama_supplier') is-invalid @enderror" wire:model.live="nama_supplier" placeholder="Nama Supplier">
            @error('nama_supplier')
              <small class="text-danger d-block mb-2">{{ $message }}</small>
            @enderror

            <textarea class="form-control mb-2" wire:model.live="alamat" placeholder="Alamat"></textarea>

            <input type="text" class="form-control mb-2 @error('no_hp') is-invalid @enderror" wire:model.live="no_hp" placeholder="No HP">
            @error('no_hp')
              <small class="text-danger d-block mb-2">{{ $message }}</small>
            @enderror

            <input type="text" class="form-control mb-2 @error('email') is-invalid @enderror" wire:model.live="email" placeholder="Email">
            @error('email')
              <small class="text-danger d-block mb-2">{{ $message }}</small>
            @enderror

            <select class="form-select mb-2 @error('status') is-invalid @enderror" wire:model.live="status">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
            {{-- ✅ FIX: tambah @error untuk status agar error validasi terlihat --}}
            @error('status')
              <small class="text-danger d-block mb-2">{{ $message }}</small>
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