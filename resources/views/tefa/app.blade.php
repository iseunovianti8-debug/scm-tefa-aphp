<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>SCM Teaching Factory</title>

  <!-- GOOGLE FONT -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- BOXICONS -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

  <style>
    /* =========================================================
       ROOT THEME
    ========================================================= */

    :root {

      --primary: #696cff;
      --primary-light: #8b8dff;

      --dark-bg: #0f172a;
      --dark-card: rgba(255, 255, 255, 0.05);
      --dark-text: #ffffff;
      --dark-secondary: #94a3b8;

      --light-bg: #f8fafc;
      --light-card: rgba(255, 255, 255, 0.8);
      --light-text: #111827;
      --light-secondary: #64748b;

      --border-color: rgba(255, 255, 255, 0.08);

      --shadow:
        0 10px 40px rgba(0, 0, 0, 0.15);

      --radius: 24px;

      --transition: all .3s ease;
    }

    /* =========================================================
       THEME
    ========================================================= */

    [data-theme="dark"] {
      --bg-color: var(--dark-bg);
      --card-color: var(--dark-card);
      --text-color: var(--dark-text);
      --secondary-color: var(--dark-secondary);
    }

    [data-theme="light"] {
      --bg-color: var(--light-bg);
      --card-color: var(--light-card);
      --text-color: var(--light-text);
      --secondary-color: var(--light-secondary);
      --border-color: rgba(0, 0, 0, 0.08);
    }

    /* =========================================================
       RESET
    ========================================================= */

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      background:
        radial-gradient(circle at top left,
          rgba(105, 108, 255, 0.25),
          transparent 25%),
        radial-gradient(circle at bottom right,
          rgba(105, 108, 255, 0.15),
          transparent 30%),
        var(--bg-color);

      color: var(--text-color);

      overflow-x: hidden;

      transition: var(--transition);

      font-size: 15px;

    }

    a {
      text-decoration: none;
    }

    img {
      width: 100%;
      display: block;
    }

    /* =========================================================
       NAVBAR
    ========================================================= */

    .navbar {
      width: 100%;
      padding: 20px 7%;

      display: flex;
      justify-content: space-between;
      align-items: center;

      position: sticky;
      top: 0;
      z-index: 999;

      backdrop-filter: blur(20px);

      background: rgba(255, 255, 255, 0.03);

      border-bottom: 1px solid var(--border-color);
    }

    .logo {
      font-size: 28px;
      font-weight: 700;
      color: var(--primary);
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 35px;
    }

    .nav-links a {
      color: var(--text-color);
      transition: .3s;
      font-weight: 500;
    }

    .nav-links a:hover {
      color: var(--primary);
    }

    .theme-toggle {
      width: 45px;
      height: 45px;

      border-radius: 50%;

      border: none;

      cursor: pointer;

      background: var(--card-color);

      color: var(--text-color);

      font-size: 20px;

      backdrop-filter: blur(20px);

      border: 1px solid var(--border-color);
    }

    /* =========================================================
       HERO
    ========================================================= */

    .hero {
      min-height: 100vh;

      padding: 0 7%;

      display: flex;
      align-items: center;
      justify-content: space-between;

      gap: 60px;
      flex-wrap: wrap;
    }

    .hero-text {
      flex: 1;
      min-width: 300px;
    }

    .hero-text h1 {
      font-size: clamp(38px, 5vw, 58px);
      line-height: 1.15;
      margin-bottom: 20px;
      font-weight: 700;
    }

    .hero-text span {
      color: var(--primary);
    }

    .hero-text p {
      font-size: 15px;
      line-height: 1.9;
      color: var(--secondary-color);
      margin-bottom: 35px;
      max-width: 560px;
    }

    .hero-buttons {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .btn-primary {
      background: linear-gradient(45deg,
          var(--primary),
          var(--primary-light));

      color: white;

      padding: 15px 32px;

      border-radius: 14px;

      font-weight: 600;

      transition: .3s;

      box-shadow:
        0 10px 30px rgba(105, 108, 255, 0.4);
    }

    .btn-primary:hover {
      transform: translateY(-5px);
    }

    .btn-secondary {
      padding: 15px 32px;

      border-radius: 14px;

      border: 1px solid var(--border-color);

      color: var(--text-color);

      backdrop-filter: blur(20px);

      background: var(--card-color);

      transition: .3s;
    }

    .btn-secondary:hover {
      transform: translateY(-5px);
    }

    /* =========================================================
       HERO IMAGE
    ========================================================= */

    .hero-image {
      flex: 1;
      min-width: 300px;

      display: flex;
      justify-content: center;

      position: relative;
    }

    .glass-card {
      width: 450px;

      background: var(--card-color);

      backdrop-filter: blur(25px);

      border: 1px solid var(--border-color);

      border-radius: var(--radius);

      overflow: hidden;

      box-shadow: var(--shadow);

      animation: floating 4s ease-in-out infinite;
    }

    .glass-card img {
      height: 500px;
      object-fit: cover;
    }

    @keyframes floating {

      0%,
      100% {
        transform: translateY(0px);
      }

      50% {
        transform: translateY(-15px);
      }
    }

    /* =========================================================
       SECTION
    ========================================================= */

    .section {
      padding: 100px 7%;
    }

    .section-title {
      text-align: center;
      margin-bottom: 60px;
    }

    .section-title h2 {
      font-size: clamp(28px, 4vw, 42px);
      margin-bottom: 12px;
    }

    .section-title p {
      color: var(--secondary-color);
    }

    /* =========================================================
       CATEGORY
    ========================================================= */

    .category-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 30px;
    }

    .category-card {
      padding: 40px;

      border-radius: var(--radius);

      background: var(--card-color);

      backdrop-filter: blur(25px);

      border: 1px solid var(--border-color);

      transition: .3s;

      text-align: center;
    }

    .category-card:hover {
      transform: translateY(-10px);

      box-shadow:
        0 20px 40px rgba(105, 108, 255, 0.25);
    }

    .category-icon {
      font-size: 60px;
      margin-bottom: 20px;
    }

    .category-card h3 {
      margin-bottom: 15px;
    }

    .category-card p {
      color: var(--secondary-color);
      line-height: 1.8;
    }

    /* =========================================================
       PRODUCTS
    ========================================================= */

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .product-card {
      overflow: hidden;

      border-radius: var(--radius);

      background: var(--card-color);

      backdrop-filter: blur(25px);

      border: 1px solid var(--border-color);

      transition: .3s;
    }

    .product-card:hover {
      transform: translateY(-10px);

      box-shadow:
        0 20px 40px rgba(105, 108, 255, 0.25);
    }

    .product-card img {
      height: 250px;
      object-fit: cover;
    }

    .product-content {
      padding: 25px;
    }

    .product-content h3 {
      font-size: 18px;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .price {
      font-size: 20px;
      font-weight: 700;
      color: var(--primary);
    }

    .product-content button {
      width: 100%;

      border: none;

      padding: 14px;

      border-radius: 12px;

      background: linear-gradient(45deg,
          var(--primary),
          var(--primary-light));

      color: white;

      font-weight: 600;

      cursor: pointer;
    }

    /* =========================================================
       STATS
    ========================================================= */

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }

    .stats-card {
      padding: 40px;

      border-radius: var(--radius);

      background: var(--card-color);

      backdrop-filter: blur(20px);

      border: 1px solid var(--border-color);

      text-align: center;
    }

    .stats-card h2 {
      font-size: clamp(30px, 4vw, 42px);
      color: var(--primary);
    }

    .stats-card p {
      color: var(--secondary-color);
    }

    /* =========================================================
       FOOTER
    ========================================================= */

    footer {
      padding: 80px 7%;

      border-top: 1px solid var(--border-color);

      margin-top: 50px;
    }

    .footer-content {
      display: flex;
      justify-content: space-between;
      gap: 40px;
      flex-wrap: wrap;
    }

    .footer-box {
      flex: 1;
      min-width: 250px;
    }

    .footer-box h3 {
      margin-bottom: 20px;
    }

    .footer-box p {
      line-height: 1.8;
      color: var(--secondary-color);
    }

    .footer-bottom {
      margin-top: 50px;
      text-align: center;
      color: var(--secondary-color);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media(max-width:992px) {

      .hero {
        padding-top: 100px;
        flex-direction: column;
        text-align: center;
      }

      .hero-text h1 {
        font-size: 50px;
      }

      .hero-buttons {
        justify-content: center;
      }

      .glass-card {
        width: 100%;
        max-width: 450px;
      }
    }

    @media(max-width:768px) {

      .navbar {
        flex-direction: column;
        gap: 20px;
      }

      .nav-links {
        flex-wrap: wrap;
        justify-content: center;
      }

      .hero-text h1 {
        font-size: 42px;
      }

      .section-title h2 {
        font-size: 36px;
      }
    }

    /* =========================
   CART MODAL
========================= */

    .cart-modal {

      position: fixed;

      inset: 0;

      width: 100%;
      height: 100vh;

      z-index: 9999;
    }

    .cart-overlay {

      position: absolute;

      inset: 0;

      background: rgba(0, 0, 0, .45);

      backdrop-filter: blur(6px);
    }

    .cart-content {

      position: absolute;

      top: 0;
      right: 0;

      width: 430px;
      max-width: 100%;

      height: 100vh;

      background: var(--bg-color);

      padding: 28px;

      overflow-y: auto;

      box-shadow:
        -10px 0 40px rgba(0, 0, 0, .2);

      border-left:
        1px solid var(--border-color);

      animation: cartSlide .3s ease;
    }

    /* =========================
   HEADER
========================= */

    .cart-header {

      display: flex;

      align-items: center;
      justify-content: space-between;

      margin-bottom: 30px;

      padding-bottom: 20px;

      border-bottom:
        1px solid var(--border-color);
    }

    .cart-header h2 {

      font-size: 24px;

      font-weight: 700;
    }

    .cart-header button {

      width: 42px;
      height: 42px;

      border: none;

      border-radius: 12px;

      background: var(--card-color);

      color: var(--text-color);

      cursor: pointer;

      font-size: 20px;

      transition: .3s;
    }

    .cart-header button:hover {

      transform: rotate(90deg);

      background: var(--primary);

      color: white;
    }

    /* =========================
   CART ITEM
========================= */

    .cart-item {

      display: flex;

      gap: 18px;

      padding: 18px;

      border-radius: 22px;

      background: var(--card-color);

      border:
        1px solid var(--border-color);

      margin-bottom: 20px;

      transition: .3s;
    }

    .cart-item:hover {

      transform: translateY(-3px);
    }

    .cart-item img {

      width: 95px;
      height: 95px;

      object-fit: cover;

      border-radius: 18px;
    }

    /* =========================
   INFO
========================= */

    .cart-info {

      flex: 1;

      display: flex;

      flex-direction: column;

      justify-content: space-between;
    }

    .cart-info h3 {

      font-size: 16px;

      font-weight: 600;

      margin-bottom: 8px;
    }

    .cart-price {

      color: var(--primary);

      font-weight: 700;

      margin-bottom: 14px;
    }

    /* =========================
   QTY
========================= */

    .qty-box {

      display: flex;

      align-items: center;

      gap: 12px;
    }

    .qty-box button {

      width: 34px;
      height: 34px;

      border: none;

      border-radius: 10px;

      background: var(--primary);

      color: white;

      cursor: pointer;

      font-size: 18px;

      transition: .3s;
    }

    .qty-box button:hover {

      transform: scale(1.08);
    }

    .qty-box span {

      font-weight: 600;

      min-width: 20px;

      text-align: center;
    }

    /* =========================
   RIGHT
========================= */

    .cart-right {

      display: flex;

      flex-direction: column;

      justify-content: space-between;

      align-items: flex-end;
    }

    .cart-right h4 {

      color: var(--primary);

      font-size: 16px;
    }

    .remove-btn {

      border: none;

      background: transparent;

      color: #ef4444;

      cursor: pointer;

      font-size: 13px;

      font-weight: 600;
    }

    /* =========================
   FOOTER
========================= */

    .cart-footer {

      margin-top: 35px;

      padding-top: 25px;

      border-top:
        1px solid var(--border-color);
    }

    .cart-total {

      display: flex;

      justify-content: space-between;

      align-items: center;

      margin-bottom: 20px;
    }

    .cart-total h3 {

      font-size: 18px;
    }

    .cart-total h2 {

      color: var(--primary);

      font-size: 24px;
    }

    .checkout-btn {

      width: 100%;

      border: none;

      padding: 16px;

      border-radius: 16px;

      background:
        linear-gradient(45deg,
          var(--primary),
          var(--primary-light));

      color: white;

      font-size: 15px;

      font-weight: 600;

      cursor: pointer;

      transition: .3s;
    }

    .checkout-btn:hover {

      transform: translateY(-3px);

      box-shadow:
        0 15px 30px rgba(105, 108, 255, .3);
    }

    /* =========================
   EMPTY
========================= */

    .empty-cart {

      height: 70vh;

      display: flex;

      flex-direction: column;

      align-items: center;
      justify-content: center;

      text-align: center;
    }

    .empty-cart i {

      font-size: 90px;

      color: var(--secondary-color);

      margin-bottom: 20px;
    }

    .empty-cart p {

      color: var(--secondary-color);
    }

    /* =========================
   ANIMATION
========================= */

    @keyframes cartSlide {

      from {

        transform: translateX(100%);
      }

      to {

        transform: translateX(0);
      }
    }

    /* =========================
   CHECKOUT
========================= */

    .checkout-wrapper {

      display: grid;

      grid-template-columns:
        1.2fr .8fr;

      gap: 30px;

      align-items: start;
    }

    /* =========================
   CARD
========================= */

    .checkout-form-card,
    .checkout-summary-card {

      background: var(--card-color);

      border:
        1px solid var(--border-color);

      border-radius: 28px;

      padding: 35px;

      backdrop-filter: blur(20px);
    }

    /* =========================
   FORM
========================= */

    .form-group {

      margin-bottom: 24px;
    }

    .form-group label {

      display: block;

      margin-bottom: 10px;

      font-weight: 600;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {

      width: 100%;

      padding: 16px 18px;

      border-radius: 16px;

      border:
        1px solid var(--border-color);

      background: transparent;

      color: var(--text-color);

      outline: none;

      font-size: 15px;
    }

    .form-group textarea {

      resize: none;
    }

    /* =========================
   BUTTON
========================= */

    .checkout-submit {

      width: 100%;

      border: none;

      padding: 18px;

      border-radius: 18px;

      background:
        linear-gradient(45deg,
          var(--primary),
          var(--primary-light));

      color: white;

      font-size: 16px;

      font-weight: 600;

      cursor: pointer;

      transition: .3s;
    }

    .checkout-submit:hover {

      transform: translateY(-4px);

      box-shadow:
        0 20px 35px rgba(105, 108, 255, .3);
    }

    /* =========================
   SUMMARY
========================= */

    .checkout-summary-card h3 {

      margin-bottom: 30px;

      font-size: 24px;
    }

    .summary-item {

      display: flex;

      align-items: center;

      gap: 15px;

      margin-bottom: 20px;

      padding-bottom: 20px;

      border-bottom:
        1px solid var(--border-color);
    }

    .summary-item img {

      width: 80px;
      height: 80px;

      object-fit: cover;

      border-radius: 16px;
    }

    .summary-item h4 {

      font-size: 15px;

      margin-bottom: 6px;
    }

    .summary-item p {

      color: var(--secondary-color);

      font-size: 14px;
    }

    .summary-item h5 {

      margin-left: auto;

      color: var(--primary);

      font-size: 15px;
    }

    .summary-total {

      display: flex;

      justify-content: space-between;

      align-items: center;

      margin-top: 30px;

      padding-top: 25px;

      border-top:
        2px dashed var(--border-color);
    }

    .summary-total h2 {

      color: var(--primary);
    }

    /* =========================
   RESPONSIVE
========================= */

    @media(max-width:992px) {

      .checkout-wrapper {

        grid-template-columns: 1fr;
      }
    }

    /* =========================
   SUCCESS
========================= */

    .success-wrapper {

      display: flex;

      justify-content: center;
    }

    .success-card {

      width: 100%;

      max-width: 850px;

      background: var(--card-color);

      border:
        1px solid var(--border-color);

      border-radius: 30px;

      padding: 50px;

      backdrop-filter: blur(20px);

      text-align: center;
    }

    .success-icon {

      font-size: 90px;

      color: #22c55e;

      margin-bottom: 20px;
    }

    .success-card h1 {

      margin-bottom: 10px;
    }

    .success-card p {

      color: var(--secondary-color);

      margin-bottom: 35px;
    }

    /* =========================
   INVOICE
========================= */

    .invoice-box {

      display: grid;

      grid-template-columns:
        repeat(auto-fit, minmax(200px, 1fr));

      gap: 20px;

      margin-bottom: 40px;
    }

    .invoice-item {

      background: rgba(255, 255, 255, .03);

      border:
        1px solid var(--border-color);

      border-radius: 20px;

      padding: 20px;
    }

    .invoice-item span {

      display: block;

      color: var(--secondary-color);

      margin-bottom: 10px;

      font-size: 14px;
    }

    .status-badge {

      color: #f59e0b;
    }

    /* =========================
   ORDER ITEM
========================= */

    .order-items {

      text-align: left;

      margin-bottom: 35px;
    }

    .order-items h3 {

      margin-bottom: 25px;
    }

    .order-item {

      display: flex;

      align-items: center;

      gap: 15px;

      padding: 18px;

      border:
        1px solid var(--border-color);

      border-radius: 20px;

      margin-bottom: 18px;
    }

    .order-item img {

      width: 80px;
      height: 80px;

      object-fit: cover;

      border-radius: 16px;
    }

    .order-item h5 {

      margin-left: auto;

      color: var(--primary);
    }

    /* =========================
   TOTAL
========================= */

    .success-total {

      display: flex;

      justify-content: space-between;

      align-items: center;

      margin-top: 35px;

      padding-top: 25px;

      border-top:
        2px dashed var(--border-color);
    }

    .success-total h2 {

      color: var(--primary);
    }

    /* =========================
   BUTTON
========================= */

    .back-home {

      display: inline-block;

      margin-top: 35px;

      padding: 16px 30px;

      border-radius: 18px;

      background:
        linear-gradient(45deg,
          var(--primary),
          var(--primary-light));

      color: white;

      font-weight: 600;

      transition: .3s;
    }

    .back-home:hover {

      transform: translateY(-4px);
    }

    .modal {

      position: fixed;
      inset: 0;
      z-index: 9999;
    }

    .overlay {

      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, .5);
      backdrop-filter: blur(4px);
    }

    .modal-box {

      position: absolute;
      top: 50%;
      left: 50%;

      transform: translate(-50%, -50%);

      width: 400px;

      background: var(--bg-color);

      padding: 25px;

      border-radius: 20px;

      box-shadow: 0 20px 50px rgba(0, 0, 0, .3);
    }

    .form label {

      display: block;
      margin-top: 10px;
      margin-bottom: 5px;
    }

    .form input,
    .form select {

      width: 100%;
      padding: 10px;
      border-radius: 10px;
    }

    /* ===== INFO BOX ===== */
    .info-box {
      background: var(--surface-color, #f3f4f6);
      border-radius: 10px;
      padding: 12px 15px;
      margin-bottom: 1.2rem;
    }

    .info-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 4px 0;
    }

    .info-row+.info-row {
      margin-top: 6px;
    }

    .info-label {
      font-size: 0.88rem;
      color: var(--text-muted, #6b7280);
    }

    .info-value {
      font-size: 0.88rem;
      font-weight: 600;
    }

    .info-value--primary {
      color: #696cff;
    }

    /* ===== DROP ZONE ===== */
    .drop-zone {
      position: relative;
      border: 1.5px dashed #c5c7d0;
      border-radius: 10px;
      padding: 1.5rem 1rem;
      text-align: center;
      cursor: pointer;
      transition: background 0.2s, border-color 0.2s;
      background: var(--surface-color, #f9fafb);
    }

    .drop-zone:hover {
      border-color: #696cff;
      background: #f0f0ff;
    }

    .drop-zone__input {
      position: absolute;
      inset: 0;
      opacity: 0;
      cursor: pointer;
      width: 100%;
      height: 100%;
    }

    .drop-zone__icon {
      font-size: 2rem;
      color: #696cff;
      display: block;
      margin-bottom: 6px;
    }

    .drop-zone__text {
      margin: 0;
      font-size: 0.88rem;
      font-weight: 500;
    }

    .drop-zone__hint {
      margin: 4px 0 0;
      font-size: 0.78rem;
      color: var(--text-muted, #9ca3af);
    }

    /* ===== FORM STATES ===== */
    .form-error {
      display: block;
      margin-top: 6px;
      font-size: 0.78rem;
      color: #ef4444;
    }

    .upload-loading {
      margin-top: 8px;
      font-size: 0.82rem;
      color: #696cff;
    }

    /* ===== PREVIEW ===== */
    .preview-wrap {
      position: relative;
      margin-top: 12px;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid #e5e7eb;
    }

    .preview-img {
      width: 100%;
      max-height: 180px;
      object-fit: cover;
      display: block;
    }

    .preview-badge {
      position: absolute;
      top: 8px;
      right: 8px;
      background: rgba(0, 0, 0, 0.55);
      color: #fff;
      font-size: 0.75rem;
      padding: 3px 10px;
      border-radius: 999px;
    }

    /* ===== ACTIONS ===== */
    .modal-actions {
      display: flex;
      gap: 10px;
      margin-top: 1.5rem;
    }

    .btn {
      padding: 10px 16px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 0.9rem;
      font-weight: 500;
      transition: opacity 0.2s;
    }

    .btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .btn-primary {
      background: #696cff;
      color: white;
    }

    .btn-primary:hover:not(:disabled) {
      opacity: 0.88;
    }

    .btn-secondary {
      background: var(--surface-color, #e5e7eb);
      color: var(--text-color, #374151);
    }

    /* ===== MODAL SUKSES ===== */
    .success-box {
      text-align: center;
    }

    .success-icon-wrap {
      display: flex;
      justify-content: center;
      margin-bottom: 1.2rem;
    }

    .success-circle {
      width: 72px;
      height: 72px;
    }

    .success-circle__bg {
      stroke: #e9e9ff;
      stroke-width: 2;
    }

    .success-circle__ring {
      stroke: #696cff;
      stroke-width: 2.5;
      stroke-dasharray: 157;
      stroke-dashoffset: 157;
      stroke-linecap: round;
      animation: draw-ring 0.6s ease forwards;
    }

    .success-circle__check {
      stroke: #696cff;
      stroke-width: 2.5;
      stroke-linecap: round;
      stroke-linejoin: round;
      stroke-dasharray: 36;
      stroke-dashoffset: 36;
      animation: draw-check 0.4s ease 0.5s forwards;
    }

    @keyframes draw-ring {
      to {
        stroke-dashoffset: 0;
      }
    }

    @keyframes draw-check {
      to {
        stroke-dashoffset: 0;
      }
    }

    .success-title {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .success-desc {
      font-size: 0.88rem;
      color: var(--text-muted, #6b7280);
      line-height: 1.6;
      margin-bottom: 1.2rem;
    }

    .success-info {
      background: var(--surface-color, #f3f4f6);
      border-radius: 10px;
      padding: 12px 15px;
      text-align: left;
    }

    .badge-pending {
      font-size: 0.75rem;
      font-weight: 500;
      background: #fff7ed;
      color: #c2410c;
      padding: 3px 10px;
      border-radius: 999px;
    }

    .dropdown-menu {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: white;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      min-width: 150px;
      z-index: 999;
    }

    .dropdown-menu a {
      display: block;
      padding: 10px 16px;
      color: #333;
      text-decoration: none;
    }

    .dropdown-menu a:hover {
      background: #f5f5f5;
    }

    .dropdown:hover .dropdown-menu {
      display: block;
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar">

    <div class="logo">TeFa APHP</div>
    <div class="nav-links">

      <a href="{{ route('tefa-aphp') }}">Home</a>

      <!-- Products Dropdown -->
      <div class="dropdown" style="position:relative;">
        <a href="#" class="dropdown-toggle">Products</a>
        <div class="dropdown-menu">
          @foreach ($unitTefas ?? \App\Models\Unit_tefa::all() as $unit)
            <a href="{{ route('tefa-aphp.product') }}?unit={{ $unit->id }}">
              {{ $unit->nama_unit }}
            </a>
          @endforeach
        </div>
      </div>

      <a href="{{ route('tefa-aphp.about') }}">About</a>
      <a href="{{ route('tefa-aphp.contact') }}">Contact</a>

      <!-- CART -->
      <div style="position:relative;">
        @livewire('cart-button')
      </div>

      <!-- THEME -->
      <button class="theme-toggle" id="themeToggle">
        <i class='bx bx-moon'></i>
      </button>

    </div>

  </nav>
  @yield('content')
  <!-- FOOTER -->
  <footer>

    <div class="footer-content">

      <div class="footer-box">
        <h3>TeFa SCM</h3>

        <p>
          Modern Supply Chain Management system for Teaching Factory School.
        </p>
      </div>

      <div class="footer-box">
        <h3>Contact</h3>

        <p>Email : tefa@school.sch.id</p>
        <p>Phone : 0812-3456-7890</p>
      </div>

      <div class="footer-box">
        <h3>Address</h3>

        <p>
          Teaching Factory School<br>
          Indonesia
        </p>
      </div>

    </div>

    <div class="footer-bottom">
      © 2026 Teaching Factory SCM
    </div>

  </footer>

  <!-- JS -->
  <script>
    const toggle = document.getElementById('themeToggle');

    toggle.addEventListener('click', () => {

      const html = document.documentElement;

      if (html.getAttribute('data-theme') === 'light') {

        html.setAttribute('data-theme', 'dark');

        toggle.innerHTML = `<i class='bx bx-moon'></i>`;

      } else {

        html.setAttribute('data-theme', 'light');

        toggle.innerHTML = `<i class='bx bx-sun'></i>`;
      }

    });
  </script>
  <!-- MODAL CART -->
  @livewire('cart-page')
  @livewireScripts
</body>


</html>
