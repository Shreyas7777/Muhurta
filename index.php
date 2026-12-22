<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MUHURTA — Jaipur Haute Horlogerie</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg-obsidian: #0B0B0C;
      --bg-card: #121215;
      --bg-elevated: #18181C;
      --ivory: #F4EFE6;
      --ivory-muted: #A9A296;
      --gold: #C5A059;
      --gold-dim: rgba(197, 160, 89, 0.25);
      --emerald: #0E3B2E;
      --serif: 'Cormorant Garamond', Georgia, serif;
      --sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      background: var(--bg-obsidian);
      color: var(--ivory);
      font-family: var(--sans);
      line-height: 1.6;
      overflow-x: hidden;
    }
    body.loading { overflow: hidden; }

    /* PRELOADER */
    #preloader {
      position: fixed;
      inset: 0;
      z-index: 9999;
      background: var(--bg-obsidian);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 24px;
      transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.8s;
    }
    #preloader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
    .loader-dial { width: 150px; height: 150px; }
    .loader-progress {
      stroke-dasharray: 408;
      stroke-dashoffset: 408;
      transform-origin: 75px 75px;
      transform: rotate(-90deg);
      animation: sweepBezel 1.9s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }
    .loader-hand-min { transform-origin: 75px 75px; animation: spinHand 1.9s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
    .loader-hand-hr { transform-origin: 75px 75px; animation: spinHandSlow 1.9s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
    @keyframes sweepBezel { to { stroke-dashoffset: 0; } }
    @keyframes spinHand { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    @keyframes spinHandSlow { from { transform: rotate(-45deg); } to { transform: rotate(45deg); } }
    .loader-brand { text-align: center; letter-spacing: 0.35em; font-family: var(--serif); font-size: 1.15rem; color: var(--gold); }
    .loader-sub { font-size: 0.65rem; letter-spacing: 0.3em; color: var(--ivory-muted); margin-top: 6px; text-transform: uppercase; }

    /* NAVIGATION */
    header {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 100;
      background: rgba(11, 11, 12, 0.85);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--gold-dim);
      padding: 18px 6%;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .logo { font-family: var(--serif); font-size: 1.45rem; letter-spacing: 0.28em; color: var(--ivory); text-decoration: none; }
    .logo span { color: var(--gold); }
    nav { display: flex; gap: 32px; align-items: center; }
    nav a { color: var(--ivory-muted); text-decoration: none; font-size: 0.78rem; letter-spacing: 0.16em; text-transform: uppercase; transition: color 0.3s; }
    nav a:hover { color: var(--gold); }
    .nav-actions { display: flex; align-items: center; gap: 16px; }
    .btn-ghost {
      background: transparent;
      border: 1px solid var(--gold-dim);
      color: var(--ivory);
      padding: 8px 14px;
      font-size: 0.72rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      cursor: pointer;
      transition: all 0.3s;
    }
    .btn-ghost:hover { border-color: var(--gold); color: var(--gold); }
    .btn-gold {
      background: var(--gold);
      border: 1px solid var(--gold);
      color: var(--bg-obsidian);
      padding: 12px 28px;
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      cursor: pointer;
      transition: all 0.3s;
    }
    .btn-gold:hover { background: transparent; color: var(--gold); }

    /* HERO */
    .hero { min-height: 100vh; padding: 130px 6% 80px; display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 60px; align-items: center; }
    .eyebrow { font-size: 0.72rem; letter-spacing: 0.28em; text-transform: uppercase; color: var(--gold); margin-bottom: 18px; }
    .hero h1 { font-family: var(--serif); font-size: clamp(2.8rem, 5vw, 4.6rem); font-weight: 400; line-height: 1.08; margin-bottom: 24px; }
    .hero h1 em { color: var(--gold); font-style: italic; }
    .hero p { color: var(--ivory-muted); max-width: 480px; font-size: 0.95rem; margin-bottom: 36px; }
    .hero-cta { display: flex; gap: 16px; flex-wrap: wrap; }

    .jharokha-frame {
      position: relative;
      max-width: 420px;
      margin: 0 auto;
      padding: 36px;
      border: 1px solid var(--gold-dim);
      border-radius: 210px 210px 0 0;
      background: radial-gradient(circle at 50% 35%, rgba(197, 160, 89, 0.08), transparent 70%);
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .jharokha-frame::after {
      content: '';
      position: absolute;
      inset: 10px;
      border: 1px solid rgba(197, 160, 89, 0.12);
      border-radius: 200px 200px 0 0;
      pointer-events: none;
    }
    .live-watch-svg { width: 280px; height: 280px; }
    .hero-caption { margin-top: 20px; font-size: 0.7rem; letter-spacing: 0.22em; color: var(--gold); text-transform: uppercase; }

    .jaali-divider { display: flex; align-items: center; justify-content: center; gap: 18px; padding: 20px 6%; opacity: 0.6; }
    .jaali-divider span { height: 1px; flex: 1; background: linear-gradient(90deg, transparent, var(--gold-dim), transparent); }
    .jaali-diamond { width: 8px; height: 8px; border: 1px solid var(--gold); transform: rotate(45deg); }

    /* COLLECTION */
    section { padding: 90px 6%; }
    .section-head { display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 24px; margin-bottom: 48px; }
    .section-head h2 { font-family: var(--serif); font-size: clamp(2rem, 3.5vw, 3rem); font-weight: 400; }
    .filters { display: flex; gap: 10px; flex-wrap: wrap; }
    .filter-btn {
      background: transparent;
      border: 1px solid var(--gold-dim);
      color: var(--ivory-muted);
      padding: 8px 18px;
      font-size: 0.72rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      cursor: pointer;
      transition: all 0.3s;
    }
    .filter-btn.active, .filter-btn:hover { border-color: var(--gold); color: var(--ivory); background: rgba(197, 160, 89, 0.1); }

    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 32px; }
    .card { background: var(--bg-card); border: 1px solid rgba(197, 160, 89, 0.14); transition: transform 0.35s, border-color 0.35s; display: flex; flex-direction: column; }
    .card:hover { transform: translateY(-6px); border-color: var(--gold); }
    .card-img-wrap { aspect-ratio: 1 / 1; overflow: hidden; background: #0F0F12; position: relative; }
    .card-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
    .card:hover .card-img-wrap img { transform: scale(1.04); }
    .card-badge {
      position: absolute;
      top: 14px;
      left: 14px;
      background: rgba(11, 11, 12, 0.8);
      border: 1px solid var(--gold-dim);
      color: var(--gold);
      font-size: 0.62rem;
      letter-spacing: 0.18em;
      padding: 4px 10px;
      text-transform: uppercase;
    }
    .card-body { padding: 22px; flex: 1; display: flex; flex-direction: column; }
    .card-title { font-family: var(--serif); font-size: 1.4rem; font-weight: 500; margin-bottom: 6px; }
    .card-meta { font-size: 0.78rem; color: var(--ivory-muted); margin-bottom: 16px; }
    .card-footer { margin-top: auto; display: flex; justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid rgba(255, 255, 255, 0.06); }
    .price { font-size: 0.95rem; color: var(--gold); font-weight: 500; }

    /* BESPOKE ATELIER */
    .atelier { background: var(--bg-card); border-top: 1px solid var(--gold-dim); border-bottom: 1px solid var(--gold-dim); }
    .atelier-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
    .atelier-preview { display: flex; justify-content: center; align-items: center; padding: 40px; border: 1px solid var(--gold-dim); background: var(--bg-obsidian); }
    .option-group { margin-bottom: 24px; }
    .option-label { font-size: 0.72rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--ivory-muted); margin-bottom: 10px; display: block; }
    .swatches { display: flex; gap: 12px; flex-wrap: wrap; }
    .swatch { padding: 8px 16px; border: 1px solid var(--gold-dim); background: transparent; color: var(--ivory); font-size: 0.76rem; cursor: pointer; }
    .swatch.active { border-color: var(--gold); background: rgba(197, 160, 89, 0.15); }
    .engrave-input { width: 100%; max-width: 280px; background: var(--bg-obsidian); border: 1px solid var(--gold-dim); color: var(--ivory); padding: 10px 14px; font-family: var(--serif); font-size: 1rem; letter-spacing: 0.15em; }

    /* DRAWER & MODALS */
    .overlay { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.72); backdrop-filter: blur(4px); z-index: 200; opacity: 0; visibility: hidden; transition: 0.3s; }
    .overlay.open { opacity: 1; visibility: visible; }
    .drawer { position: fixed; top: 0; right: -420px; width: min(400px, 100%); height: 100%; background: var(--bg-card); border-left: 1px solid var(--gold-dim); z-index: 210; padding: 28px; display: flex; flex-direction: column; transition: right 0.35s ease; }
    .drawer.open { right: 0; }
    .drawer-head { display: flex; justify-content: space-between; align-items: center; padding-bottom: 18px; border-bottom: 1px solid var(--gold-dim); }
    .drawer-items { flex: 1; overflow-y: auto; padding: 20px 0; }
    .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.06); }
    .modal {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -48%);
      width: min(520px, 92%);
      background: var(--bg-card);
      border: 1px solid var(--gold);
      padding: 36px;
      z-index: 220;
      opacity: 0;
      visibility: hidden;
      transition: 0.3s;
    }
    .modal.open { opacity: 1; visibility: visible; transform: translate(-50%, -50%); }
    .modal input, .modal select, .modal textarea {
      width: 100%;
      background: var(--bg-obsidian);
      border: 1px solid var(--gold-dim);
      color: var(--ivory);
      padding: 12px;
      margin-bottom: 14px;
      font-family: var(--sans);
    }

    /* TOAST */
    .toast {
      position: fixed;
      bottom: 24px;
      left: 50%;
      transform: translateX(-50%) translateY(20px);
      background: var(--emerald);
      border: 1px solid var(--gold);
      color: var(--ivory);
      padding: 14px 24px;
      font-size: 0.85rem;
      letter-spacing: 0.05em;
      z-index: 300;
      opacity: 0;
      visibility: hidden;
      transition: 0.35s;
    }
    .toast.show { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }

    footer { padding: 50px 6%; border-top: 1px solid var(--gold-dim); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px; font-size: 0.78rem; color: var(--ivory-muted); }

    @media (max-width: 860px) {
      .hero, .atelier-grid { grid-template-columns: 1fr; }
      nav { display: none; }
    }
  </style>
</head>
<body class="loading">

  <!-- WATCH DIAL PRELOADER -->
  <div id="preloader">
    <svg class="loader-dial" viewBox="0 0 150 150">
      <circle cx="75" cy="75" r="65" fill="none" stroke="rgba(197,160,89,0.15)" stroke-width="1.5" />
      <circle class="loader-progress" cx="75" cy="75" r="65" fill="none" stroke="#C5A059" stroke-width="2" />
      <circle cx="75" cy="75" r="52" fill="none" stroke="rgba(197,160,89,0.18)" stroke-dasharray="2 6" />
      <line class="loader-hand-hr" x1="75" y1="75" x2="75" y2="44" stroke="#F4EFE6" stroke-width="2" stroke-linecap="round" />
      <line class="loader-hand-min" x1="75" y1="75" x2="75" y2="28" stroke="#C5A059" stroke-width="1.5" stroke-linecap="round" />
      <circle cx="75" cy="75" r="3.5" fill="#C5A059" />
    </svg>
    <div class="loader-brand">
      MUHURTA
      <div class="loader-sub">Jaipur &bull; Calibre I</div>
    </div>
  </div>

  <!-- HEADER -->
  <header>
    <a href="#" class="logo">MU<span>HURTA</span></a>
    <nav>
      <a href="#collection">Collection</a>
      <a href="#atelier">Bespoke Atelier</a>
      <a href="#" onclick="openConcierge(); return false;">Private Salon</a>
    </nav>
    <div class="nav-actions">
      <button class="btn-ghost" id="currencyToggle">INR &#8377;</button>
      <button class="btn-ghost" id="bagBtn">Bag (0)</button>
    </div>
  </header>

  <!-- HERO -->
  <section class="hero">
    <div>
      <div class="eyebrow">Jaipur Haute Horlogerie &bull; Est. 1924</div>
      <h1>Time, Cast in <em>Sovereign</em> Stillness.</h1>
      <p>
        Inspired by the quiet geometry of Rajputana architecture and minimalist mechanical purity.
        Hand-finished in Jaipur with in-house automatic calibres.
      </p>
      <div class="hero-cta">
        <a href="#collection"><button class="btn-gold">Explore Timepieces</button></a>
        <button class="btn-ghost" onclick="openConcierge()">Book Private Viewing</button>
      </div>
    </div>

    <div class="jharokha-frame">
      <svg class="live-watch-svg" viewBox="0 0 240 240">
        <circle cx="120" cy="120" r="108" fill="#0F0F12" stroke="#C5A059" stroke-width="3" />
        <circle cx="120" cy="120" r="98" fill="none" stroke="rgba(197,160,89,0.25)" stroke-width="1" />
        <circle cx="120" cy="120" r="70" fill="none" stroke="rgba(197,160,89,0.12)" stroke-dasharray="3 5" />
        <text x="120" y="76" text-anchor="middle" fill="#C5A059" font-family="Cormorant Garamond, serif" font-size="11" letter-spacing="3">MUHURTA</text>
        <text x="120" y="172" text-anchor="middle" fill="#A9A296" font-size="7" letter-spacing="2">JAIPUR</text>
        <line id="hrHand" x1="120" y1="120" x2="120" y2="68" stroke="#F4EFE6" stroke-width="3" stroke-linecap="round" />
        <line id="minHand" x1="120" y1="120" x2="120" y2="44" stroke="#F4EFE6" stroke-width="2" stroke-linecap="round" />
        <line id="secHand" x1="120" y1="128" x2="120" y2="36" stroke="#C5A059" stroke-width="1" stroke-linecap="round" />
        <circle cx="120" cy="120" r="4" fill="#C5A059" />
      </svg>
      <div class="hero-caption">Live Mechanical Preview &bull; Calibre I</div>
    </div>
  </section>

  <div class="jaali-divider"><span></span><div class="jaali-diamond"></div><span></span></div>

  <!-- COLLECTION -->
  <section id="collection">
    <div class="section-head">
      <div>
        <div class="eyebrow">The Royal Archive</div>
        <h2>Signature Timepieces</h2>
      </div>
      <div class="filters">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="dress">Dress</button>
        <button class="filter-btn" data-filter="complication">Complication</button>
        <button class="filter-btn" data-filter="limited">Limited</button>
      </div>
    </div>
    <div class="grid" id="watchGrid">
      <p style="color:var(--ivory-muted);">Loading archive from database...</p>
    </div>
  </section>

  <!-- BESPOKE ATELIER -->
  <section id="atelier" class="atelier">
    <div class="atelier-grid">
      <div class="atelier-preview">
        <svg width="260" height="260" viewBox="0 0 240 240">
          <circle id="customBezel" cx="120" cy="120" r="106" fill="#0F0F12" stroke="#C5A059" stroke-width="6" />
          <circle id="customDial" cx="120" cy="120" r="98" fill="#0E3B2E" />
          <text x="120" y="78" text-anchor="middle" fill="#C5A059" font-family="Cormorant Garamond, serif" font-size="11" letter-spacing="3">MUHURTA</text>
          <text id="customEngraving" x="120" y="166" text-anchor="middle" fill="rgba(244,239,230,0.75)" font-family="Cormorant Garamond, serif" font-size="10" letter-spacing="2">ROYAL EDITION</text>
          <line x1="120" y1="120" x2="120" y2="66" stroke="#F4EFE6" stroke-width="2.5" stroke-linecap="round" />
          <line x1="120" y1="120" x2="162" y2="96" stroke="#C5A059" stroke-width="2" stroke-linecap="round" />
          <circle cx="120" cy="120" r="4" fill="#C5A059" />
        </svg>
      </div>

      <div>
        <div class="eyebrow">Bespoke Atelier</div>
        <h2 style="font-family: var(--serif); font-size: 2.5rem; font-weight: 400; margin-bottom: 24px;">Commission Your Dial</h2>

        <div class="option-group">
          <span class="option-label">Dial Enamel</span>
          <div class="swatches" id="dialSwatches">
            <button class="swatch active" data-color="#0E3B2E" data-name="Emerald">Royal Emerald</button>
            <button class="swatch" data-color="#0B0B0C" data-name="Obsidian">Obsidian</button>
            <button class="swatch" data-color="#132238" data-name="Sapphire">Midnight Sapphire</button>
            <button class="swatch" data-color="#E8DFCE" data-name="Ivory">Sandstone Ivory</button>
          </div>
        </div>

        <div class="option-group">
          <span class="option-label">Case Metal</span>
          <div class="swatches" id="caseSwatches">
            <button class="swatch active" data-case="#C5A059" data-name="Antique Gold">18k Antique Gold</button>
            <button class="swatch" data-case="#D4A383" data-name="Rose Gold">18k Rose Gold</button>
            <button class="swatch" data-case="#C0C5CE" data-name="Platinum">Brushed Platinum</button>
          </div>
        </div>

        <div class="option-group">
          <span class="option-label">Dial Inscription (Max 14 Chars)</span>
          <input type="text" maxlength="14" id="engraveInput" class="engrave-input" value="ROYAL EDITION" />
        </div>

        <button class="btn-gold" id="addBespokeBtn">Add Bespoke Commission</button>
      </div>
    </div>
  </section>

  <footer>
    <div>&copy; 2026 MUHURTA HOROLOGY &bull; JAIPUR</div>
    <div>PRIVATE SALONS: JAIPUR &bull; MUMBAI &bull; NEW DELHI</div>
  </footer>

  <!-- OVERLAY, CART DRAWER & MODALS -->
  <div class="overlay" id="overlay"></div>

  <aside class="drawer" id="cartDrawer">
    <div class="drawer-head">
      <h3 style="font-family: var(--serif); font-size: 1.5rem; font-weight: 400;">Acquisition Bag</h3>
      <button class="btn-ghost" id="closeCart">Close</button>
    </div>
    <div class="drawer-items" id="cartItems"></div>
    <div style="border-top: 1px solid var(--gold-dim); padding-top: 16px;">
      <div style="display:flex; justify-content:space-between; margin-bottom:16px;">
        <span>Total</span>
        <strong id="cartTotal" style="color:var(--gold);"></strong>
      </div>
      <button class="btn-gold" style="width:100%;" id="openCheckoutBtn">Proceed to Acquisition</button>
    </div>
  </aside>

  <!-- CHECKOUT MODAL (SAVES TO MYSQL) -->
  <div class="modal" id="checkoutModal">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <h3 style="font-family: var(--serif); font-size: 1.7rem; font-weight: 400;">Complete Acquisition</h3>
      <button class="btn-ghost" onclick="closeAll()">Close</button>
    </div>
    <form id="checkoutForm">
      <input type="text" id="chkName" placeholder="Full Name" required />
      <input type="email" id="chkEmail" placeholder="Email Address" required />
      <input type="tel" id="chkPhone" placeholder="Phone Number" required />
      <textarea id="chkAddress" rows="3" placeholder="Delivery Address & City" required></textarea>
      <button type="submit" class="btn-gold" style="width:100%;">Confirm Order</button>
    </form>
  </div>

  <!-- CONCIERGE APPOINTMENT MODAL (SAVES TO MYSQL) -->
  <div class="modal" id="conciergeModal">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <h3 style="font-family: var(--serif); font-size: 1.7rem; font-weight: 400;">Private Salon Appointment</h3>
      <button class="btn-ghost" onclick="closeAll()">Close</button>
    </div>
    <form id="appointmentForm">
      <input type="text" id="aptName" placeholder="Full Name" required />
      <input type="email" id="aptEmail" placeholder="Email Address" required />
      <input type="date" id="aptDate" />
      <select id="aptSalon">
        <option>Jaipur Flagship Salon</option>
        <option>Mumbai Private Suite</option>
        <option>New Delhi Salon</option>
      </select>
      <button type="submit" class="btn-gold" style="width:100%;">Confirm Private Viewing</button>
    </form>
  </div>

  <div class="toast" id="toast"></div>

  <script>
    // Preloader
    function hidePreloader() {
      const pre = document.getElementById('preloader');
      if (pre && !pre.classList.contains('hidden')) {
        pre.classList.add('hidden');
        document.body.classList.remove('loading');
      }
    }
    window.addEventListener('load', () => setTimeout(hidePreloader, 1800));
    setTimeout(hidePreloader, 2600);

    // Toast Notification
    function showToast(msg) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.classList.add('show');
      setTimeout(() => t.classList.remove('show'), 4000);
    }

    // Live Hero Watch Clock
    function updateClock() {
      const now = new Date();
      const s = now.getSeconds() * 6;
      const m = now.getMinutes() * 6 + now.getSeconds() * 0.1;
      const h = (now.getHours() % 12) * 30 + now.getMinutes() * 0.5;
      document.getElementById('secHand').setAttribute('transform', `rotate(${s} 120 120)`);
      document.getElementById('minHand').setAttribute('transform', `rotate(${m} 120 120)`);
      document.getElementById('hrHand').setAttribute('transform', `rotate(${h} 120 120)`);
    }
    setInterval(updateClock, 1000);
    updateClock();

    // State
    let watches = [];
    let currency = 'INR';
    let cart = [];

    function formatPrice(inr) {
      if (currency === 'INR') return '₹' + Number(inr).toLocaleString('en-IN');
      return '$' + Math.round(Number(inr) / 84).toLocaleString('en-US');
    }

    // Fetch Watches from MySQL via api.php
    async function loadWatches() {
      try {
        const res = await fetch('api.php?action=watches');
        const json = await res.json();
        if (json.success) {
          watches = json.data;
          renderGrid('all');
        }
      } catch (err) {
        document.getElementById('watchGrid').innerHTML =
          '<p style="color:#e57373;">Could not connect to database. Make sure XAMPP Apache & MySQL are running.</p>';
      }
    }

    function renderGrid(filter = 'all') {
      const grid = document.getElementById('watchGrid');
      const items = filter === 'all' ? watches : watches.filter(w => w.category === filter);
      grid.innerHTML = items.map(w => `
        <article class="card">
          <div class="card-img-wrap">
            <span class="card-badge">${w.badge}</span>
            <img src="${w.img}" alt="${w.name}" />
          </div>
          <div class="card-body">
            <h3 class="card-title">${w.name}</h3>
            <div class="card-meta">${w.ref}</div>
            <div class="card-footer">
              <span class="price">${formatPrice(w.priceINR)}</span>
              <button class="btn-ghost" onclick="addToCart('${w.name.replace(/'/g, "\\'")}', ${w.priceINR})">Acquire</button>
            </div>
          </div>
        </article>
      `).join('');
    }

    // Filters
    document.querySelectorAll('.filter-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        renderGrid(btn.dataset.filter);
      });
    });

    // Currency Toggle
    document.getElementById('currencyToggle').addEventListener('click', (e) => {
      currency = currency === 'INR' ? 'USD' : 'INR';
      e.target.textContent = currency === 'INR' ? 'INR ₹' : 'USD $';
      renderGrid(document.querySelector('.filter-btn.active').dataset.filter);
      renderCart();
    });

    // Bespoke Atelier
    document.querySelectorAll('#dialSwatches .swatch').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('#dialSwatches .swatch').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('customDial').setAttribute('fill', btn.dataset.color);
      });
    });
    document.querySelectorAll('#caseSwatches .swatch').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('#caseSwatches .swatch').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('customBezel').setAttribute('stroke', btn.dataset.case);
      });
    });
    document.getElementById('engraveInput').addEventListener('input', (e) => {
      document.getElementById('customEngraving').textContent = e.target.value.toUpperCase() || 'ROYAL EDITION';
    });
    document.getElementById('addBespokeBtn').addEventListener('click', () => {
      const dial = document.querySelector('#dialSwatches .swatch.active').dataset.name;
      const metal = document.querySelector('#caseSwatches .swatch.active').dataset.name;
      const label = document.getElementById('engraveInput').value.trim() || 'ROYAL EDITION';
      addToCart(`Bespoke (${dial} / ${metal} / "${label}")`, 750000);
    });

    // Cart & Modals
    function addToCart(name, priceINR) {
      cart.push({ name, priceINR });
      renderCart();
      openCart();
    }
    function renderCart() {
      document.getElementById('bagBtn').textContent = `Bag (${cart.length})`;
      const list = document.getElementById('cartItems');
      if (!cart.length) {
        list.innerHTML = '<p style="color:var(--ivory-muted); font-size:0.85rem;">Your acquisition bag is empty.</p>';
        document.getElementById('cartTotal').textContent = formatPrice(0);
        return;
      }
      list.innerHTML = cart.map((item, idx) => `
        <div class="cart-item">
          <div>
            <div style="font-family:var(--serif); font-size:1.1rem;">${item.name}</div>
            <div style="font-size:0.8rem; color:var(--gold);">${formatPrice(item.priceINR)}</div>
          </div>
          <button class="btn-ghost" onclick="cart.splice(${idx},1); renderCart();">Remove</button>
        </div>
      `).join('');
      const total = cart.reduce((sum, i) => sum + Number(i.priceINR), 0);
      document.getElementById('cartTotal').textContent = formatPrice(total);
    }

    const overlay = document.getElementById('overlay');
    function openCart() { closeAll(); overlay.classList.add('open'); document.getElementById('cartDrawer').classList.add('open'); }
    function openConcierge() { closeAll(); overlay.classList.add('open'); document.getElementById('conciergeModal').classList.add('open'); }
    function openCheckout() {
      if (!cart.length) { showToast('Add a timepiece to your bag first.'); return; }
      closeAll();
      overlay.classList.add('open');
      document.getElementById('checkoutModal').classList.add('open');
    }
    function closeAll() {
      overlay.classList.remove('open');
      document.getElementById('cartDrawer').classList.remove('open');
      document.getElementById('conciergeModal').classList.remove('open');
      document.getElementById('checkoutModal').classList.remove('open');
    }

    document.getElementById('bagBtn').addEventListener('click', openCart);
    document.getElementById('closeCart').addEventListener('click', closeAll);
    document.getElementById('openCheckoutBtn').addEventListener('click', openCheckout);
    overlay.addEventListener('click', closeAll);

    // Submit Checkout Order to MySQL
    document.getElementById('checkoutForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = {
        action: 'checkout',
        name: document.getElementById('chkName').value,
        email: document.getElementById('chkEmail').value,
        phone: document.getElementById('chkPhone').value,
        address: document.getElementById('chkAddress').value,
        currency,
        items: cart
      };
      const res = await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const json = await res.json();
      showToast(json.message);
      if (json.success) {
        cart = [];
        renderCart();
        e.target.reset();
        closeAll();
      }
    });

    // Submit Private Salon Appointment to MySQL
    document.getElementById('appointmentForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = {
        action: 'appointment',
        full_name: document.getElementById('aptName').value,
        email: document.getElementById('aptEmail').value,
        preferred_date: document.getElementById('aptDate').value,
        salon_location: document.getElementById('aptSalon').value
      };
      const res = await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const json = await res.json();
      showToast(json.message);
      if (json.success) {
        e.target.reset();
        closeAll();
      }
    });

    loadWatches();
    renderCart();
  </script>
</body>
</html>