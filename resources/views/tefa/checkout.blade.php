@extends('tefa.app')

@section('content')
  <section class="section">

    <div class="section-title">
      <h2>Checkout Order</h2>
      <p>Complete your order information below</p>
    </div>

    <div class="checkout-wrapper">

      <!-- LEFT -->
      <div class="checkout-form-card">

        <form action="{{ route('order.store') }}" method="POST">

          @csrf

          <div class="form-group">
            <label>Nama Pembeli</label>
            <input type="text" name="nama_pembeli" required>
          </div>

          <div class="form-group">
            <label>No HP</label>
            <input type="text" name="no_hp" required>
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="5" required></textarea>
          </div>

          <div class="form-group">
            <label>Payment Method</label>
            <select name="payment_method" required id="payment_method" onchange="toggleQris()">
              <option value="">-- Select Payment --</option>
              <option value="Transfer Bank">Transfer Bank</option>
              <option value="QRIS">QRIS</option>
              <option value="COD">COD</option>
              <option value="E-Wallet">E-Wallet</option>
            </select>
          </div>

          {{-- QRIS Section --}}
          @php
            $unitTefaId = $cart->first()?->product?->unit_tefa_id;
            $qrisMap = [
              1 => 'qris-bakery.jpeg',
              2 => 'qris-cafe.jpeg',
              3 => 'qris-frozen.jpeg',
            ];
            $qrisFile = $qrisMap[$unitTefaId] ?? null;
          @endphp

          @if($qrisFile)
            <div id="qris-section" style="display:none; margin-bottom:24px; text-align:center;">
              <p style="font-weight:600; margin-bottom:12px;">Scan QRIS untuk pembayaran:</p>
              <img src="{{ asset('images/' . $qrisFile) }}"
                alt="QRIS"
                style="max-width:220px; border-radius:12px; border:2px solid #eee; padding:8px;">
              <p style="font-size:13px; color:var(--secondary-color); margin-top:10px;">
                Setelah transfer, admin akan memverifikasi pembayaranmu.
              </p>
            </div>
          @endif

          <button type="submit" class="checkout-submit">Place Order</button>

        </form>

      </div>

      <!-- RIGHT -->
      <div class="checkout-summary-card">

        <h3>Order Summary</h3>

        @foreach ($cart as $item)
          <div class="summary-item">
            <img src="{{ asset('storage/' . $item->product->foto) }}">
            <div>
              <h4>{{ $item->product->nama_produk }}</h4>
              <p>Qty : {{ $item->qty }}</p>
              @if ($item->catatan)
                <p style="font-size:13px; color:var(--secondary-color);">
                  📝 {{ $item->catatan }}
                </p>
              @endif
            </div>
            <h5>Rp {{ number_format($item->qty * $item->product->harga, 0, ',', '.') }}</h5>
          </div>
        @endforeach

        <div class="summary-total">
          <span>Total</span>
          <h2>Rp {{ number_format($total, 0, ',', '.') }}</h2>
        </div>

      </div>

    </div>

  </section>

  <script>
    function toggleQris() {
      var method = document.getElementById('payment_method').value;
      var qrisSection = document.getElementById('qris-section');
      if (qrisSection) {
        qrisSection.style.display = (method === 'QRIS') ? 'block' : 'none';
      }
    }
  </script>
@endsection