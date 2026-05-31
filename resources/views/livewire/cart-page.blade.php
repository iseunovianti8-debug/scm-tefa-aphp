<div>

  @if ($show)

    <div class="cart-modal">

      <div class="cart-overlay" wire:click="closeCart"></div>

      <div class="cart-content">

        <!-- HEADER -->
        <div class="cart-header">

          <h2>Shopping Cart</h2>

          <button wire:click="closeCart">

            <i class='bx bx-x'></i>

          </button>

        </div>

        <!-- ITEM -->
        @forelse ($this->cart as $item)
          <div class="cart-item">

            <img src="{{ asset('storage/' . $item->product->foto) }}">

            <div class="cart-info">

              <div>

                <h3>
                  {{ $item->product->nama_produk }}
                </h3>

                <div class="cart-price">

                  Rp
                  {{ number_format($item->product->harga, 0, ',', '.') }}

                </div>

              </div>

              <div class="qty-box">
                <button wire:click="decreaseQty({{ $item->id }})">-</button>
                <span>{{ $item->qty }}</span>
                <button wire:click="increaseQty({{ $item->id }})">+</button>
              </div>

              {{-- CATATAN --}}
              <input type="text" placeholder="Catatan (opsional)" value="{{ $item->catatan }}"
                wire:change="updateCatatan({{ $item->id }}, $event.target.value)"
                style="
        margin-top:10px;
        width:100%;
        padding:8px 12px;
        border-radius:10px;
        border:1px solid var(--border-color);
        background:transparent;
        color:var(--text-color);
        font-size:13px;
    ">

            </div>

            <div class="cart-right">

              <h4>

                Rp

                {{ number_format($item->qty * $item->product->harga, 0, ',', '.') }}

              </h4>

              <button class="remove-btn" wire:click="remove({{ $item->id }})">
                Remove
              </button>

            </div>

          </div>

        @empty

          <div class="empty-cart">

            <i class='bx bx-cart'></i>

            <p>Cart masih kosong</p>

          </div>
        @endforelse

        <!-- FOOTER -->
        @if ($this->cart->count())
          <div class="cart-footer">

            <div class="cart-total">

              <h3>Total</h3>

              <h2>

                Rp
                {{ number_format($this->grandTotal, 0, ',', '.') }}

              </h2>

            </div>

            <a href="{{ route('checkout') }}" class="checkout-btn">

              Checkout Now

            </a>

          </div>
        @endif

      </div>

    </div>

  @endif

</div>
