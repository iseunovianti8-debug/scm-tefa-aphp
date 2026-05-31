@extends('tefa.app')

@section('content')
  <!-- CONTACT HERO -->
  <section class="section" style="padding-top: 120px;">
    <div class="section-title">
      <h2>Contact Us</h2>
      <p>Hubungi kami untuk informasi lebih lanjut</p>
    </div>

    <div style="max-width: 900px; margin: auto; text-align: center; color: var(--secondary-color); line-height: 1.9;">
      <p>
        Jika Anda memiliki pertanyaan, saran, atau ingin bekerja sama dengan
        <strong>Teaching Factory SCM</strong>, silakan hubungi kami melalui form di bawah ini
        atau kontak yang tersedia.
      </p>
    </div>
  </section>

  <!-- CONTACT GRID -->
  <section class="section">

    <div class="checkout-wrapper">

      <!-- FORM -->
      <div class="checkout-form-card">

        <h3 style="margin-bottom: 25px;">Send Message</h3>

        <form>

          <div class="form-group">
            <label>Nama</label>
            <input type="text" placeholder="Masukkan nama kamu">
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" placeholder="Masukkan email kamu">
          </div>

          <div class="form-group">
            <label>Subject</label>
            <input type="text" placeholder="Judul pesan">
          </div>

          <div class="form-group">
            <label>Pesan</label>
            <textarea rows="5" placeholder="Tulis pesan kamu..."></textarea>
          </div>

          <button type="submit" class="checkout-submit">
            Kirim Pesan
          </button>

        </form>

      </div>

      <!-- INFO -->
      <div class="checkout-summary-card">

        <h3>Contact Info</h3>

        <div class="summary-item">
          <div>
            <h4>📍 Address</h4>
            <p>Teaching Factory School, Indonesia</p>
          </div>
        </div>

        <div class="summary-item">
          <div>
            <h4>📧 Email</h4>
            <p>tefa@school.sch.id</p>
          </div>
        </div>

        <div class="summary-item">
          <div>
            <h4>📞 Phone</h4>
            <p>0812-3456-7890</p>
          </div>
        </div>

        <div class="summary-item">
          <div>
            <h4>⏰ Working Hours</h4>
            <p>Senin - Jumat (08:00 - 16:00)</p>
          </div>
        </div>

      </div>

    </div>

  </section>
@endsection
