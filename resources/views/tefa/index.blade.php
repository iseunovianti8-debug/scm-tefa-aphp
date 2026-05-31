@extends('tefa.app')

@section('title', 'Home')

@section('content')

  <!-- HERO -->
  <section class="hero">

    <div class="hero-text">

      <h1>
        Modern
        <span>Teaching Factory</span>
        Marketplace
      </h1>

      <p>
        Website Supply Chain Management modern untuk Teaching Factory sekolah
        dengan sistem inventory, distribusi, buyer marketplace, dan manajemen
        produksi terintegrasi.
      </p>

      <div class="hero-buttons">
        <a href="#" class="btn-primary">
          Explore Product
        </a>

        <a href="#" class="btn-secondary">
          Learn More
        </a>
      </div>

    </div>

    <div class="hero-image">

      <div class="glass-card">
        <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=1200&auto=format&fit=crop">
      </div>

    </div>

  </section>

  <!-- CATEGORY -->
  <section class="section">

    <div class="section-title">
      <h2>Our Category</h2>
      <p>Choose your favorite Teaching Factory product</p>
    </div>

    <div class="category-grid">

      @foreach ($categories as $item)
        <div class="category-card">

          <div class="category-icon">📦</div>

          <h3>
            {{ $item->categories->nama_kategori ?? '-' }}
          </h3>

          <p>
            Product category from Teaching Factory
          </p>

        </div>
      @endforeach

    </div>

  </section>

  <!-- PRODUCTS -->
  <section class="section">

    <div class="section-title">
      <h2>Best Seller Product</h2>
      <p>Most favorite products from Teaching Factory</p>
    </div>

    <div class="product-grid">

      @foreach ($bestProducts as $product)
        <div class="product-card">

          <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama_produk }}">

          <div class="product-content">

            <h3>
              {{ $product->nama_produk }}
            </h3>

            <p
              style="
                            color: var(--secondary-color);
                            margin-bottom: 15px;
                            line-height: 1.7;
                        ">
              {{ Str::limit($product->deskripsi, 80) }}
            </p>

            <div
              style="
                            display:flex;
                            justify-content:space-between;
                            align-items:center;
                            margin-bottom:20px;
                        ">

              <span class="price">
                Rp {{ number_format($product->harga, 0, ',', '.') }}
              </span>

              <span
                style="
                                color: var(--secondary-color);
                                font-size: 14px;
                            ">
                Stock : {{ $product->stok }}
              </span>
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">

              @csrf

              <button type="submit">

                Buy Product

              </button>

            </form>

          </div>
        </div>
      @endforeach

    </div>

  </section>

  <!-- STATS -->
  <section class="section">

    <div class="stats-grid">
      <div class="stats-card">
        <h2>{{ $totalOrders }}+</h2>
        <p>Orders</p>
      </div>
      <div class="stats-card">
        <h2>{{ $totalBuyers }}+</h2>
        <p>Buyer</p>
      </div>
      <div class="stats-card">
        <h2>{{ $totalProducts }}+</h2>
        <p>Products</p>
      </div>
      <div class="stats-card">
        <h2>{{ $totalSuppliers }}+</h2>
        <p>Supplier</p>
      </div>
    </div>

  </section>

@endsection
