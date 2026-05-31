@extends('tefa.app')

@section('content')
  <!-- HERO ABOUT -->
  <section class="section" style="padding-top: 120px;">
    <div class="section-title">
      <h2>About Us</h2>
      <p>Mengenal lebih dekat Teaching Factory SCM</p>
    </div>

    <div style="max-width: 900px; margin: auto; text-align: center; line-height: 1.9; color: var(--secondary-color);">
      <p>
        <strong>Teaching Factory SCM</strong> adalah sistem manajemen supply chain modern yang dikembangkan
        untuk mendukung proses pembelajaran berbasis industri di lingkungan sekolah.
      </p>

      <p style="margin-top: 20px;">
        Sistem ini mengintegrasikan proses produksi, distribusi, penjualan, dan inventory agar siswa
        dapat memahami alur bisnis nyata secara langsung dan terstruktur.
      </p>

      <p style="margin-top: 20px;">
        Dengan teknologi berbasis web dan mobile, Teaching Factory SCM memberikan pengalaman
        simulasi industri yang lebih realistis, efisien, dan terukur.
      </p>
    </div>
  </section>

  <!-- VISI MISI -->
  <section class="section">
    <div class="category-grid">

      <div class="category-card">
        <div class="category-icon">
          <i class='bx bx-bullseye'></i>
        </div>
        <h3>Visi</h3>
        <p>
          Menjadi sistem pembelajaran berbasis industri yang modern, efektif, dan adaptif
          terhadap perkembangan teknologi.
        </p>
      </div>

      <div class="category-card">
        <div class="category-icon">
          <i class='bx bx-rocket'></i>
        </div>
        <h3>Misi</h3>
        <p>
          Menghubungkan proses pembelajaran dengan dunia industri melalui sistem digital
          yang terintegrasi dan mudah digunakan.
        </p>
      </div>

      <div class="category-card">
        <div class="category-icon">
          <i class='bx bx-cube'></i>
        </div>
        <h3>Tujuan</h3>
        <p>
          Membekali siswa dengan pengalaman nyata dalam pengelolaan supply chain modern.
        </p>
      </div>

    </div>
  </section>

  <!-- TEAM / INFO -->
  <section class="section">

    <div class="section-title">
      <h2>Our System</h2>
      <p>Komponen utama dalam Teaching Factory SCM</p>
    </div>

    <div class="stats-grid">

      <div class="stats-card">
        <h2>📦</h2>
        <p>Inventory Management</p>
      </div>

      <div class="stats-card">
        <h2>🏭</h2>
        <p>Production System</p>
      </div>

      <div class="stats-card">
        <h2>🚚</h2>
        <p>Distribution Flow</p>
      </div>

      <div class="stats-card">
        <h2>💰</h2>
        <p>Sales & Finance</p>
      </div>

    </div>

  </section>
@endsection
