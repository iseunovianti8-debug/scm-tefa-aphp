@extends('tefa.app')

@section('content')
  <section class="section">

    <div class="section-title">
      <h2>Our Products</h2>
      <p>High quality products from Teaching Factory APHP</p>
    </div>

    {{-- Filter Unit Tefa --}}
    <div style="display:flex; justify-content:center; gap:12px; margin-bottom:40px; flex-wrap:wrap;">
      <a href="{{ route('tefa-aphp.product') }}"
        style="
          padding: 10px 24px;
          border-radius: 30px;
          border: 2px solid var(--primary-color);
          font-weight: 600;
          text-decoration: none;
          font-size: 14px;
          {{ !request('unit') ? 'background:var(--primary-color); color:#fff;' : 'background:transparent; color:var(--primary-color);' }}
        ">
        Semua
      </a>
      @foreach($unitTefas as $unit)
        <a href="{{ route('tefa-aphp.product', ['unit' => $unit->id]) }}"
          style="
            padding: 10px 24px;
            border-radius: 30px;
            border: 2px solid var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            font-size: 14px;
            {{ request('unit') == $unit->id ? 'background:var(--primary-color); color:#fff;' : 'background:transparent; color:var(--primary-color);' }}
          ">
          {{ $unit->nama_unit }}
        </a>
      @endforeach
    </div>

    <div class="product-grid">
      @forelse ($products as $product)
        <div class="product-card">
          <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama_produk }}">
          <div class="product-content">
            <h3>{{ $product->nama_produk }}</h3>
            <p style="color:var(--secondary-color); margin-bottom:15px; line-height:1.7;">
              {{ Str::limit($product->deskripsi, 80) }}
            </p>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
              <span class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
              <span style="color:var(--secondary-color); font-size:14px;">Stock: {{ $product->stok }}</span>
            </div>
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
              @csrf
              <button type="submit">Buy Product</button>
            </form>
          </div>
        </div>
      @empty
        <p style="text-align:center; grid-column:1/-1;">Tidak ada produk.</p>
      @endforelse
    </div>

  </section>
@endsection