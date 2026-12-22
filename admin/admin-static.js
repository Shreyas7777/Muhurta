const ADMIN_USER = 'admin';
const ADMIN_PASS = 'root';

const defaultWatches = [
  { id: 1, name: "Maharaja Obsidian", ref: "Calibre I • 40mm", category: "limited", priceINR: 485000, img: "assets/obsidian-calibre.png", badge: "Limited 50", stock: 5 },
  { id: 2, name: "Jaipur Emerald", ref: "Automatic • 39mm", category: "dress", priceINR: 395000, img: "assets/emerald-jaipur.png", badge: "Signature", stock: 12 },
  { id: 3, name: "Hawa Mahal Ivory", ref: "Chronomètre • 38mm", category: "dress", priceINR: 360000, img: "assets/ivory-hawa.png", badge: "Rose Gold", stock: 10 },
  { id: 4, name: "Surya Moonphase", ref: "Calibre II • 41mm", category: "complication", priceINR: 620000, img: "assets/surya-moonphase.png", badge: "Complication", stock: 4 }
];

const statuses = ['Pending Concierge', 'Confirmed', 'In Craftsmanship', 'Dispatched', 'Delivered', 'Cancelled'];

function getOrders() {
  return JSON.parse(localStorage.getItem('muhurta_orders') || '[]');
}

function getAppts() {
  return JSON.parse(localStorage.getItem('muhurta_appointments') || '[]');
}

function getWatches() {
  const saved = localStorage.getItem('muhurta_watches');
  return saved ? JSON.parse(saved) : defaultWatches;
}

function flash(msg) {
  const el = document.getElementById('flashMsg');
  el.textContent = msg;
  el.style.display = 'block';
  setTimeout(() => {
    el.style.display = 'none';
  }, 3500);
}

function showDashboard() {
  document.getElementById('loginView').style.display = 'none';
  document.getElementById('dashboardView').style.display = 'block';
  renderAll();
}

function showLogin() {
  document.getElementById('dashboardView').style.display = 'none';
  document.getElementById('loginView').style.display = 'flex';
}

function renderAll() {
  const orders = getOrders();
  const appts = getAppts();
  const watches = getWatches();

  let revenue = 0;
  orders.forEach(o => {
    if ((o.status || 'Pending Concierge') !== 'Cancelled') {
      revenue += (o.items || []).reduce((sum, i) => sum + Number(i.priceINR) * (i.qty || 1), 0);
    }
  });

  document.getElementById('statRevenue').textContent = '₹' + revenue.toLocaleString('en-IN');
  document.getElementById('statOrders').textContent = orders.length;
  document.getElementById('statAppts').textContent = appts.length;
  document.getElementById('statWatches').textContent = watches.length;

  document.getElementById('tabBtnOrders').textContent = `Orders (${orders.length})`;
  document.getElementById('tabBtnAppts').textContent = `Appointments (${appts.length})`;
  document.getElementById('tabBtnCatalog').textContent = `Watch Catalog (${watches.length})`;

  const ordersEl = document.getElementById('ordersContainer');
  if (!orders.length) {
    ordersEl.innerHTML = '<p class="text-muted">No acquisition orders yet.</p>';
  } else {
    ordersEl.innerHTML = `
      <table>
        <thead>
          <tr>
            <th>Order</th>
            <th>Client</th>
            <th>Timepieces</th>
            <th>Total (INR)</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          ${orders.map((o, idx) => {
            const total = (o.items || []).reduce((s, i) => s + Number(i.priceINR) * (i.qty || 1), 0);
            const curStatus = o.status || 'Pending Concierge';
            return `
              <tr>
                <td>
                  <strong class="text-gold">#${o.id}</strong><br />
                  <span class="text-xs">${new Date(o.date).toLocaleString()}</span>
                </td>
                <td>
                  <strong>${o.name}</strong><br />
                  <span class="text-sub">${o.email}</span>
                </td>
                <td>
                  ${(o.items || []).map(i => `<div>&bull; ${i.name}${i.qty > 1 ? ` (x${i.qty})` : ''} (&#8377;${(Number(i.priceINR) * (i.qty || 1)).toLocaleString('en-IN')})</div>`).join('')}
                </td>
                <td class="text-gold-strong">&#8377;${total.toLocaleString('en-IN')}</td>
                <td>
                  <div class="inline-form">
                    <select onchange="updateOrderStatus(${idx}, this.value)">
                      ${statuses.map(st => `<option value="${st}" ${curStatus === st ? 'selected' : ''}>${st}</option>`).join('')}
                    </select>
                  </div>
                </td>
              </tr>
            `;
          }).join('')}
        </tbody>
      </table>
    `;
  }

  const apptsEl = document.getElementById('apptsContainer');
  if (!appts.length) {
    apptsEl.innerHTML = '<p class="text-muted">No salon appointments booked yet.</p>';
  } else {
    apptsEl.innerHTML = `
      <table>
        <thead>
          <tr>
            <th>Client</th>
            <th>Email</th>
            <th>Salon</th>
            <th>Preferred Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          ${appts.map((a, idx) => `
            <tr>
              <td><strong>${a.name}</strong></td>
              <td>${a.email}</td>
              <td class="text-gold">${a.salon}</td>
              <td>${a.date || 'Flexible'}</td>
              <td><button class="btn-ghost btn-danger" onclick="deleteAppt(${idx})">Remove</button></td>
            </tr>
          `).join('')}
        </tbody>
      </table>
    `;
  }

  document.getElementById('catalogContainer').innerHTML = `
    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>Name &amp; Ref</th>
          <th>Category</th>
          <th>Price (INR)</th>
          <th>Stock</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        ${watches.map((w, idx) => `
          <tr>
            <td><img src="../${w.img}" class="thumb" alt="" /></td>
            <td>
              <strong>${w.name}</strong><br />
              <span class="text-sub">${w.ref} &bull; ${w.badge}</span>
            </td>
            <td class="category-tag">${w.category}</td>
            <td class="text-gold">&#8377;${Number(w.priceINR).toLocaleString('en-IN')}</td>
            <td>
              <div class="inline-form">
                <input type="number" min="0" value="${w.stock ?? 5}" class="stock-input" onchange="updateStock(${idx}, this.value)" />
              </div>
            </td>
            <td><button class="btn-ghost btn-danger" onclick="deleteWatch(${idx})">Delete</button></td>
          </tr>
        `).join('')}
      </tbody>
    </table>
  `;
}

function updateOrderStatus(idx, status) {
  const orders = getOrders();
  orders[idx].status = status;
  localStorage.setItem('muhurta_orders', JSON.stringify(orders));
  flash(`Order #${orders[idx].id} updated to "${status}".`);
  renderAll();
}

function deleteAppt(idx) {
  if (!confirm('Remove this appointment?')) return;
  const appts = getAppts();
  appts.splice(idx, 1);
  localStorage.setItem('muhurta_appointments', JSON.stringify(appts));
  flash('Appointment removed.');
  renderAll();
}

function updateStock(idx, val) {
  const watches = getWatches();
  watches[idx].stock = Math.max(0, Number(val));
  localStorage.setItem('muhurta_watches', JSON.stringify(watches));
  flash('Stock updated.');
}

function deleteWatch(idx) {
  if (!confirm('Delete this timepiece from the archive?')) return;
  const watches = getWatches();
  watches.splice(idx, 1);
  localStorage.setItem('muhurta_watches', JSON.stringify(watches));
  flash('Timepiece removed from archive.');
  renderAll();
}

document.getElementById('loginForm').addEventListener('submit', (e) => {
  e.preventDefault();
  const user = document.getElementById('loginUser').value.trim();
  const pass = document.getElementById('loginPass').value;

  if (user === ADMIN_USER && pass === ADMIN_PASS) {
    sessionStorage.setItem('muhurta_admin_logged_in', '1');
    document.getElementById('loginError').style.display = 'none';
    showDashboard();
  } else {
    document.getElementById('loginError').style.display = 'block';
  }
});

document.getElementById('logoutBtn').addEventListener('click', () => {
  sessionStorage.removeItem('muhurta_admin_logged_in');
  showLogin();
});

document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
    btn.classList.add('active');
  });
});

document.getElementById('addWatchForm').addEventListener('submit', (e) => {
  e.preventDefault();
  const watches = getWatches();
  const newWatch = {
    id: Date.now(),
    name: document.getElementById('wName').value.trim(),
    ref: document.getElementById('wRef').value.trim(),
    category: document.getElementById('wCategory').value,
    priceINR: Number(document.getElementById('wPrice').value),
    badge: document.getElementById('wBadge').value.trim(),
    stock: Number(document.getElementById('wStock').value),
    img: document.getElementById('wImg').value.trim()
  };
  watches.unshift(newWatch);
  localStorage.setItem('muhurta_watches', JSON.stringify(watches));
  e.target.reset();
  flash(`Timepiece "${newWatch.name}" added to archive.`);
  renderAll();
});

if (sessionStorage.getItem('muhurta_admin_logged_in') === '1') {
  showDashboard();
}
