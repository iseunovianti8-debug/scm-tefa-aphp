<div>
    {{-- Modal Edit Absensi --}}
    <div class="modal fade" id="modal-absensi" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Isi Absensi — {{ $nama_siswa }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" class="form-control" wire:model="tanggal" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" wire:model="status">
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpha">Alpha</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jam Masuk</label>
                            <input type="time" class="form-control" wire:model="jam_masuk">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jam Keluar</label>
                            <input type="time" class="form-control" wire:model="jam_keluar">
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" wire:click="save" wire:loading.attr="disabled">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm me-1"></span>
                        Simpan
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('close-modal', () => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('modal-absensi'));
                if (modal) modal.hide();
            });

            Livewire.on('open-modal', (data) => {
                const el = document.getElementById(data[0]?.id ?? data.id);
                if (el) new bootstrap.Modal(el).show();
            });

            Livewire.on('refreshDatatable', () => {
                if (window.LaravelDataTables && window.LaravelDataTables['datatable']) {
                    window.LaravelDataTables['datatable'].ajax.reload(null, false);
                }
            });
        });
    </script>
</div>