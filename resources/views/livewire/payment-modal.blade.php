<div>
  {{-- BUTTON TRIGGER --}}
  <button wire:click="openModal({{ $orderId ?? 0 }})" class="back-home">
    Lanjut ke Payment
  </button>

  {{-- ===== MODAL PAYMENT ===== --}}
  @if ($show)
    <div class="modal">
      <div class="overlay" wire:click="closeModal"></div>
      <div class="modal-box">

        <h2 style="margin-bottom:1.2rem;">Konfirmasi Pembayaran</h2>

        <div class="info-box">
          <div class="info-row">
            <span class="info-label">Metode Pembayaran</span>
            <span class="info-value">{{ $metode }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Total Bayar</span>
            <span class="info-value info-value--primary">
              Rp {{ number_format($jumlah, 0, ',', '.') }}
            </span>
          </div>
        </div>

        <div class="form">
          <label>Upload Bukti Transfer</label>
          <div class="drop-zone">
            <input type="file" wire:model="bukti_bayar" accept="image/*" class="drop-zone__input">
            <div class="drop-zone__idle">
              <span class="drop-zone__icon">&#8679;</span>
              <p class="drop-zone__text">Klik atau drag & drop gambar</p>
              <p class="drop-zone__hint">PNG, JPG, WEBP — maks. 2MB</p>
            </div>
          </div>

          @error('bukti_bayar')
            <span class="form-error">{{ $message }}</span>
          @enderror

          <div wire:loading wire:target="bukti_bayar" class="upload-loading">
            Mengupload gambar...
          </div>

          @if ($bukti_bayar)
            <div class="preview-wrap">
              <img src="{{ $bukti_bayar->temporaryUrl() }}" class="preview-img">
              <span class="preview-badge">&#10003; Gambar dipilih</span>
            </div>
          @endif
        </div>

        <div class="modal-actions">
          <button wire:click="submit" wire:loading.attr="disabled" class="btn btn-primary" style="flex:1">
            <span wire:loading.remove wire:target="submit">Konfirmasi Pembayaran</span>
            <span wire:loading wire:target="submit">Menyimpan...</span>
          </button>
          <button wire:click="closeModal" class="btn btn-secondary">Batal</button>
        </div>

      </div>
    </div>
  @endif

  {{-- ===== MODAL SUKSES ===== --}}
  @if ($showSuccess)
    <div class="modal">
      <div class="overlay" wire:click="closeSuccess"></div>
      <div class="modal-box success-box">

        {{-- Icon centang animasi --}}
        <div class="success-icon-wrap">
          <svg class="success-circle" viewBox="0 0 52 52">
            <circle class="success-circle__bg" cx="26" cy="26" r="25" fill="none" />
            <circle class="success-circle__ring" cx="26" cy="26" r="25" fill="none" />
            <path class="success-circle__check" fill="none" d="M14 27 l8 8 l16-16" />
          </svg>
        </div>

        <h2 class="success-title">Pembayaran Berhasil!</h2>
        <p class="success-desc">
          Bukti transfer kamu sudah kami terima.<br>
          Pesanan akan diproses setelah pembayaran dikonfirmasi.
        </p>

        <div class="success-info">
          <div class="info-row">
            <span class="info-label">Metode</span>
            <span class="info-value">{{ $metode }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Total</span>
            <span class="info-value info-value--primary">
              Rp {{ number_format($jumlah, 0, ',', '.') }}
            </span>
          </div>
          <div class="info-row">
            <span class="info-label">Status</span>
            <span class="badge-pending">Menunggu Konfirmasi</span>
          </div>
        </div>

        <button wire:click="closeSuccess" class="btn btn-primary" style="width:100%; margin-top:1.5rem;">
          Oke, Tutup
        </button>

      </div>
    </div>
  @endif

</div>
