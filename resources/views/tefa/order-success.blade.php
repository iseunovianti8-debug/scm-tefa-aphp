@extends('tefa.app')

@section('content')
  <section class="section">

    <div class="success-wrapper">

      <div class="success-card">

        <div class="success-icon">

          <i class='bx bx-check-circle'></i>

        </div>

        <h1>Order Successfully!</h1>

        <p>
          Thank you for your order.
        </p>

        <div class="invoice-box">

          <div class="invoice-item">

            <span>Invoice</span>

            <strong>
              {{ $order->invoice }}
            </strong>

          </div>

          <div class="invoice-item">

            <span>Customer</span>

            <strong>
              {{ $order->nama_pembeli }}
            </strong>

          </div>

          <div class="invoice-item">

            <span>Payment</span>

            <strong>
              {{ $order->payment_method }}
            </strong>

          </div>

          <div class="invoice-item">

            <span>Status</span>

            <strong class="status-badge">

              {{ $order->status }}

            </strong>

          </div>

        </div>

        <div class="order-items">

          <h3>Order Items</h3>

          @foreach ($order->orderItems as $item)
            <div class="order-item">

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

              <h5>
                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
              </h5>

            </div>
          @endforeach

        </div>

        <div class="success-total">

          <span>Total Payment</span>

          <h2>

            Rp
            {{ number_format($order->total, 0, ',', '.') }}

          </h2>

        </div>

        @if (!$order->payment)
          @livewire('payment-modal', ['orderId' => $order->id])
        @endif
      </div>

    </div>

  </section>
@endsection
