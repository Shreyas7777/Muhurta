<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MUHURTA — Jaipur Haute Horlogerie</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="loading" data-mode="api">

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

  <div class="jaali-divider">
    <span></span>
    <div class="jaali-diamond"></div>
    <span></span>
  </div>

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
      <p class="empty-bag">Loading archive from database...</p>
    </div>
  </section>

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
        <h2 class="atelier-heading">Commission Your Dial</h2>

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

  <div class="overlay" id="overlay"></div>

  <div class="modal qv-modal" id="quickViewModal">
    <div class="modal-close-row">
      <button class="btn-ghost" onclick="closeAll()">Close</button>
    </div>
    <div class="qv-grid" id="quickViewContent"></div>
  </div>

  <aside class="drawer" id="cartDrawer">
    <div class="drawer-head">
      <h3>Acquisition Bag</h3>
      <button class="btn-ghost" id="closeCart">Close</button>
    </div>
    <div class="drawer-items" id="cartItems"></div>
    <div class="drawer-footer">
      <div class="drawer-total-row">
        <span>Total</span>
        <strong id="cartTotal"></strong>
      </div>
      <button class="btn-gold btn-full" id="openCheckoutBtn">Proceed to Acquisition</button>
    </div>
  </aside>

  <div class="modal" id="checkoutModal">
    <div class="modal-head">
      <h3>Complete Acquisition</h3>
      <button class="btn-ghost" onclick="closeAll()">Close</button>
    </div>
    <form id="checkoutForm">
      <input type="text" id="chkName" placeholder="Full Name" required />
      <input type="email" id="chkEmail" placeholder="Email Address" required />
      <input type="tel" id="chkPhone" placeholder="Phone Number" required />
      <textarea id="chkAddress" rows="3" placeholder="Delivery Address & City" required></textarea>
      <button type="submit" class="btn-gold btn-full">Confirm Order</button>
    </form>
  </div>

  <div class="modal" id="conciergeModal">
    <div class="modal-head">
      <h3>Private Salon Appointment</h3>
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
      <button type="submit" class="btn-gold btn-full">Confirm Private Viewing</button>
    </form>
  </div>

  <div class="toast" id="toast"></div>

  <script src="script.js"></script>
</body>
</html>