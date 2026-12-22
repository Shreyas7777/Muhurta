const isApiMode = document.body.dataset.mode === 'api';

function hidePreloader() {
  const pre = document.getElementById('preloader');
  if (pre && !pre.classList.contains('hidden')) {
    pre.classList.add('hidden');
    document.body.classList.remove('loading');
  }
}

window.addEventListener('load', () => setTimeout(hidePreloader, 1800));
setTimeout(hidePreloader, 2600);

function showToast(msg) {
  const toast = document.getElementById('toast');
  toast.textContent = msg;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 4000);
}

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

const specDetails = {
  "Maharaja Obsidian": {
    desc: "Engine-turned radial mandala guilloché dial in matte obsidian, housed in a hand-brushed 18k antique gold case with sapphire exhibition caseback.",
    specs: {
      Movement: "In-House Calibre I Automatic",
      "Power Reserve": "72 Hours",
      Case: "40mm • 18k Antique Gold",
      Crystal: "Domed Anti-Reflective Sapphire",
      Strap: "Hand-Stitched Espresso Alligator",
      "Water Resistance": "5 ATM (50m)"
    }
  },
  "Jaipur Emerald": {
    desc: "Inspired by royal Rajasthani Panna gemstones, featuring a deep emerald sunburst lacquer dial and faceted antique gold baton hands.",
    specs: {
      Movement: "Calibre I-A Self-Winding",
      "Power Reserve": "68 Hours",
      Case: "39mm • 18k Brushed Yellow Gold",
      Crystal: "Box Sapphire Crystal",
      Strap: "Matte Obsidian Alligator",
      "Water Resistance": "5 ATM (50m)"
    }
  },
  "Hawa Mahal Ivory": {
    desc: "Warm sandstone grand feu enamel dial evoking Jaipur's dawn light, paired with a slim 18k rose gold case and hand-burnished cognac calfskin.",
    specs: {
      Movement: "COSC Certified Chronomètre",
      "Power Reserve": "65 Hours",
      Case: "38mm • 18k Polished Rose Gold",
      Crystal: "Anti-Reflective Sapphire",
      Strap: "Cognac Full-Grain Leather",
      "Water Resistance": "3 ATM (30m)"
    }
  },
  "Surya Moonphase": {
    desc: "Celestial moonphase and pointer-date complication set against a midnight blue sunburst dial, honoring Jaipur's astronomical Jantar Mantar heritage.",
    specs: {
      Movement: "In-House Calibre II Moonphase",
      "Power Reserve": "72 Hours",
      Case: "41mm • 18k Antique Gold",
      Crystal: "Double-Domed Sapphire",
      Strap: "Midnight Navy Alligator",
      "Water Resistance": "5 ATM (50m)"
    }
  }
};

const defaultWatches = [
  { id: 1, name: "Maharaja Obsidian", ref: "Calibre I • 40mm", category: "limited", priceINR: 485000, img: "assets/obsidian-calibre.png", badge: "Limited 50", stock: 5 },
  { id: 2, name: "Jaipur Emerald", ref: "Automatic • 39mm", category: "dress", priceINR: 395000, img: "assets/emerald-jaipur.png", badge: "Signature", stock: 12 },
  { id: 3, name: "Hawa Mahal Ivory", ref: "Chronomètre • 38mm", category: "dress", priceINR: 360000, img: "assets/ivory-hawa.png", badge: "Rose Gold", stock: 10 },
  { id: 4, name: "Surya Moonphase", ref: "Calibre II • 41mm", category: "complication", priceINR: 620000, img: "assets/surya-moonphase.png", badge: "Complication", stock: 4 }
];

let watches = isApiMode ? [] : defaultWatches;
let currency = 'INR';
let activeQuickViewId = null;
let cart = JSON.parse(localStorage.getItem('muhurta_cart') || '[]').map(i => ({
  ...i,
  qty: i.qty ? Number(i.qty) : 1
}));

const overlay = document.getElementById('overlay');

function saveCart() {
  localStorage.setItem('muhurta_cart', JSON.stringify(cart));
}

function formatPrice(inr) {
  if (currency === 'INR') return '₹' + Number(inr).toLocaleString('en-IN');
  return '$' + Math.round(Number(inr) / 84).toLocaleString('en-US');
}

async function loadWatches() {
  if (!isApiMode) {
    renderGrid('all');
    return;
  }

  try {
    const res = await fetch('api.php?action=watches');
    const json = await res.json();
    if (json.success) {
      watches = json.data;
      renderGrid('all');
    }
  } catch (err) {
    document.getElementById('watchGrid').innerHTML =
      '<p class="empty-bag">Could not connect to database. Make sure XAMPP Apache & MySQL are running.</p>';
  }
}

function renderGrid(filter = 'all') {
  const grid = document.getElementById('watchGrid');
  const items = filter === 'all' ? watches : watches.filter(w => w.category === filter);
  grid.innerHTML = items.map(w => `
    <article class="card">
      <div class="card-img-wrap" onclick="openQuickView(${w.id})">
        <span class="card-badge">${w.badge}</span>
        <img src="${w.img}" alt="${w.name}" />
        <span class="quick-view-pill">Quick View</span>
      </div>
      <div class="card-body">
        <h3 class="card-title" onclick="openQuickView(${w.id})">${w.name}</h3>
        <div class="card-meta">${w.ref}</div>
        <div class="card-footer">
          <span class="price">${formatPrice(w.priceINR)}</span>
          <div class="card-actions">
            <button class="btn-ghost" onclick="openQuickView(${w.id})">Specs</button>
            <button class="btn-ghost" onclick="addWatchById(${w.id})">Acquire</button>
          </div>
        </div>
      </div>
    </article>
  `).join('');
}

function openQuickView(id) {
  const w = watches.find(item => Number(item.id) === Number(id));
  if (!w) return;
  activeQuickViewId = w.id;

  const meta = specDetails[w.name] || {
    desc: "Hand-finished Jaipur horology timepiece crafted with an in-house mechanical movement and anti-reflective sapphire crystal.",
    specs: {
      Reference: w.ref,
      Category: w.category.toUpperCase(),
      Availability: `${w.stock ?? 5} in Archive`,
      Warranty: "5 Years International"
    }
  };

  const specsHTML = Object.entries(meta.specs).map(([k, v]) => `
    <div>
      <span class="qv-spec-label">${k}</span>
      <span class="qv-spec-val">${v}</span>
    </div>
  `).join('');

  document.getElementById('quickViewContent').innerHTML = `
    <div class="qv-img-box">
      <img src="${w.img}" alt="${w.name}" />
    </div>
    <div>
      <span class="qv-badge">${w.badge}</span>
      <h3 class="qv-title">${w.name}</h3>
      <div class="qv-ref">${w.ref}</div>
      <p class="qv-desc">${meta.desc}</p>
      <div class="qv-specs">${specsHTML}</div>
      <div class="qv-footer">
        <span class="qv-price">${formatPrice(w.priceINR)}</span>
        <button class="btn-gold" onclick="addWatchById(${w.id})">Acquire Timepiece</button>
      </div>
    </div>
  `;

  closeAll();
  overlay.classList.add('open');
  document.getElementById('quickViewModal').classList.add('open');
}

function addWatchById(id) {
  const w = watches.find(item => Number(item.id) === Number(id));
  if (w) addToCart(w.name, w.priceINR);
}

function addToCart(name, priceINR) {
  const existing = cart.find(item => item.name === name);
  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({ name, priceINR: Number(priceINR), qty: 1 });
  }
  saveCart();
  renderCart();
  openCart();
}

function updateQty(idx, delta) {
  if (!cart[idx]) return;
  cart[idx].qty += delta;
  if (cart[idx].qty <= 0) {
    cart.splice(idx, 1);
  }
  saveCart();
  renderCart();
}

function removeFromCart(idx) {
  cart.splice(idx, 1);
  saveCart();
  renderCart();
}

function renderCart() {
  const totalCount = cart.reduce((sum, i) => sum + i.qty, 0);
  document.getElementById('bagBtn').textContent = `Bag (${totalCount})`;
  const list = document.getElementById('cartItems');

  if (!cart.length) {
    list.innerHTML = '<p class="empty-bag">Your acquisition bag is empty.</p>';
    document.getElementById('cartTotal').textContent = formatPrice(0);
    return;
  }

  list.innerHTML = cart.map((item, idx) => `
    <div class="cart-item">
      <div>
        <div class="cart-item-title">${item.name}</div>
        <div class="cart-item-price">${formatPrice(item.priceINR * item.qty)}</div>
        <div class="qty-controls">
          <button class="qty-btn" onclick="updateQty(${idx}, -1)" aria-label="Decrease quantity">&minus;</button>
          <span class="qty-val">${item.qty}</span>
          <button class="qty-btn" onclick="updateQty(${idx}, 1)" aria-label="Increase quantity">+</button>
        </div>
      </div>
      <button class="btn-ghost" onclick="removeFromCart(${idx})">Remove</button>
    </div>
  `).join('');

  const total = cart.reduce((sum, i) => sum + Number(i.priceINR) * i.qty, 0);
  document.getElementById('cartTotal').textContent = formatPrice(total);
}

function openCart() {
  closeAll();
  overlay.classList.add('open');
  document.getElementById('cartDrawer').classList.add('open');
}

function openConcierge() {
  closeAll();
  overlay.classList.add('open');
  document.getElementById('conciergeModal').classList.add('open');
}

function openCheckout() {
  if (!cart.length) {
    showToast('Add a timepiece to your bag first.');
    return;
  }
  closeAll();
  overlay.classList.add('open');
  document.getElementById('checkoutModal').classList.add('open');
}

function closeAll() {
  overlay.classList.remove('open');
  document.getElementById('cartDrawer').classList.remove('open');
  document.getElementById('conciergeModal').classList.remove('open');
  document.getElementById('checkoutModal').classList.remove('open');
  document.getElementById('quickViewModal').classList.remove('open');
}

document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    renderGrid(btn.dataset.filter);
  });
});

document.getElementById('currencyToggle').addEventListener('click', (e) => {
  currency = currency === 'INR' ? 'USD' : 'INR';
  e.target.textContent = currency === 'INR' ? 'INR ₹' : 'USD $';
  renderGrid(document.querySelector('.filter-btn.active').dataset.filter);
  renderCart();
  if (activeQuickViewId && document.getElementById('quickViewModal').classList.contains('open')) {
    openQuickView(activeQuickViewId);
  }
});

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

document.getElementById('bagBtn').addEventListener('click', openCart);
document.getElementById('closeCart').addEventListener('click', closeAll);
document.getElementById('openCheckoutBtn').addEventListener('click', openCheckout);
overlay.addEventListener('click', closeAll);
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeAll();
});

document.getElementById('checkoutForm').addEventListener('submit', async (e) => {
  e.preventDefault();

  if (isApiMode) {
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
      saveCart();
      renderCart();
      e.target.reset();
      closeAll();
    }
    return;
  }

  const orders = JSON.parse(localStorage.getItem('muhurta_orders') || '[]');
  const orderId = 1001 + orders.length;
  orders.push({
    id: orderId,
    name: document.getElementById('chkName').value,
    email: document.getElementById('chkEmail').value,
    items: cart,
    date: new Date().toISOString()
  });
  localStorage.setItem('muhurta_orders', JSON.stringify(orders));
  cart = [];
  saveCart();
  renderCart();
  e.target.reset();
  closeAll();
  showToast(`Acquisition #${orderId} confirmed. Our Jaipur concierge will reach out shortly.`);
});

document.getElementById('appointmentForm').addEventListener('submit', async (e) => {
  e.preventDefault();

  if (isApiMode) {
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
    return;
  }

  const appts = JSON.parse(localStorage.getItem('muhurta_appointments') || '[]');
  appts.push({
    name: document.getElementById('aptName').value,
    email: document.getElementById('aptEmail').value,
    salon: document.getElementById('aptSalon').value,
    date: document.getElementById('aptDate').value
  });
  localStorage.setItem('muhurta_appointments', JSON.stringify(appts));
  e.target.reset();
  closeAll();
  showToast('Your Private Salon appointment has been reserved.');
});

loadWatches();
renderCart();