<?php
session_start();
require_once 'db.php';

//  ADMIN CREDENTIALS 
// Default username
define('ADMIN_USER', 'admin');
// Default password: muhurta2026
define('ADMIN_PASS_HASH', password_hash('muhurta2026', PASSWORD_DEFAULT));

// CSRF Token Setup
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
function verify_csrf() {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Invalid CSRF token.');
    }
}

$flash = '';
$error = '';

// LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// LOGIN 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($user === ADMIN_USER && ($pass === 'muhurta2026' || password_verify($pass, ADMIN_PASS_HASH))) {
        $_SESSION['muhurta_admin'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Invalid credentials.';
    }
}

$isLoggedIn = !empty($_SESSION['muhurta_admin']);

// AUTHENTICATED ACTIONS 
if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    // 1. Update Order Status
    if ($action === 'update_order_status') {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $status = trim($_POST['status'] ?? 'Pending Concierge');
        $allowed = ['Pending Concierge', 'Confirmed', 'In Craftsmanship', 'Dispatched', 'Delivered', 'Cancelled'];
        if ($orderId > 0 && in_array($status, $allowed, true)) {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $orderId]);
            $flash = "Order #$orderId updated to \"$status\".";
        }
    }

    // 2. Delete Appointment
    if ($action === 'delete_appointment') {
        $aptId = (int)($_POST['appointment_id'] ?? 0);
        if ($aptId > 0) {
            $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
            $stmt->execute([$aptId]);
            $flash = "Appointment #$aptId removed.";
        }
    }

    // 3. Add New Watch (with Image Upload)
    if ($action === 'add_watch') {
        $name = trim($_POST['name'] ?? '');
        $ref = trim($_POST['ref_code'] ?? '');
        $category = $_POST['category'] ?? 'dress';
        $price = (int)($_POST['price_inr'] ?? 0);
        $badge = trim($_POST['badge'] ?? 'Signature');
        $stock = (int)($_POST['stock'] ?? 5);
        $imagePath = trim($_POST['image_path'] ?? '');

        // Handle optional file upload into assets/
        if (!empty($_FILES['watch_image']['name']) && $_FILES['watch_image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['watch_image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                if (!is_dir(__DIR__ . '/assets')) {
                    mkdir(__DIR__ . '/assets', 0755, true);
                }
                $safeName = preg_replace('/[^a-z0-9\-]/i', '-', strtolower($name)) . '-' . time() . '.' . $ext;
                $target = __DIR__ . '/assets/' . $safeName;
                if (move_uploaded_file($_FILES['watch_image']['tmp_name'], $target)) {
                    $imagePath = 'assets/' . $safeName;
                }
            } else {
                $error = 'Only PNG, JPG, or WEBP images are allowed.';
            }
        }

        if (!$error && $name && $ref && $price > 0 && $imagePath) {
            $stmt = $pdo->prepare("INSERT INTO watches (name, ref_code, category, price_inr, image_path, badge, stock) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $ref, $category, $price, $imagePath, $badge, $stock]);
            $flash = "Timepiece \"$name\" added to archive.";
        } elseif (!$error) {
            $error = 'Please fill all watch fields and provide or upload an image.';
        }
    }

    // 4. Update Watch Stock
    if ($action === 'update_stock') {
        $watchId = (int)($_POST['watch_id'] ?? 0);
        $stock = max(0, (int)($_POST['stock'] ?? 0));
        if ($watchId > 0) {
            $stmt = $pdo->prepare("UPDATE watches SET stock = ? WHERE id = ?");
            $stmt->execute([$stock, $watchId]);
            $flash = "Stock updated.";
        }
    }

    // 5. Delete Watch
    if ($action === 'delete_watch') {
        $watchId = (int)($_POST['watch_id'] ?? 0);
        if ($watchId > 0) {
            $stmt = $pdo->prepare("DELETE FROM watches WHERE id = ?");
            $stmt->execute([$watchId]);
            $flash = "Timepiece removed from archive.";
        }
    }
}

// FETCH DASHBOARD DATA
if ($isLoggedIn) {
    $watches = $pdo->query("SELECT * FROM watches ORDER BY id DESC")->fetchAll();
    $orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
    $appointments = $pdo->query("SELECT * FROM appointments ORDER BY created_at DESC")->fetchAll();

    // Map order items by order_id
    $orderItemsMap = [];
    $allItems = $pdo->query("SELECT * FROM order_items")->fetchAll();
    foreach ($allItems as $it) {
        $orderItemsMap[$it['order_id']][] = $it;
    }

    $totalRevenue = 0;
    foreach ($orders as $o) {
        if ($o['status'] !== 'Cancelled') {
            $totalRevenue += (int)$o['total_inr'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MUHURTA — Sovereign Concierge Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg: #0B0B0C;
      --card: #121215;
      --elevated: #19191E;
      --ivory: #F4EFE6;
      --muted: #A9A296;
      --gold: #C5A059;
      --gold-dim: rgba(197, 160, 89, 0.25);
      --emerald: #0E3B2E;
      --danger: #9E3B3B;
      --serif: 'Cormorant Garamond', Georgia, serif;
      --sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: var(--bg); color: var(--ivory); font-family: var(--sans); line-height: 1.5; }

    /* LOGIN SCREEN */
    .login-wrap {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }
    .login-box {
      width: min(400px, 100%);
      background: var(--card);
      border: 1px solid var(--gold-dim);
      padding: 40px 32px;
    }
    .login-box h1 { font-family: var(--serif); font-size: 1.9rem; letter-spacing: 0.22em; color: var(--gold); text-align: center; margin-bottom: 6px; }
    .login-box p { text-align: center; font-size: 0.72rem; letter-spacing: 0.2em; color: var(--muted); text-transform: uppercase; margin-bottom: 28px; }

    /* TOPBAR */
    header {
      background: var(--card);
      border-bottom: 1px solid var(--gold-dim);
      padding: 16px 5%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
    }
    .brand { font-family: var(--serif); font-size: 1.35rem; letter-spacing: 0.25em; }
    .brand span { color: var(--gold); }
    .top-actions { display: flex; gap: 12px; align-items: center; }

    main { max-width: 1280px; margin: 0 auto; padding: 36px 5% 80px; }

    /* ALERTS */
    .alert { padding: 12px 18px; margin-bottom: 24px; font-size: 0.85rem; border: 1px solid var(--gold); background: var(--emerald); }
    .alert.err { border-color: var(--danger); background: rgba(158, 59, 59, 0.2); color: #f5b5b5; }

    /* STATS */
    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 20px; margin-bottom: 36px; }
    .stat-card { background: var(--card); border: 1px solid var(--gold-dim); padding: 22px; }
    .stat-label { font-size: 0.68rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--muted); }
    .stat-val { font-family: var(--serif); font-size: 2rem; color: var(--gold); margin-top: 6px; }

    /* TABS */
    .tabs { display: flex; gap: 10px; margin-bottom: 28px; flex-wrap: wrap; }
    .tab-btn {
      background: transparent;
      border: 1px solid var(--gold-dim);
      color: var(--muted);
      padding: 10px 20px;
      font-size: 0.75rem;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      cursor: pointer;
    }
    .tab-btn.active, .tab-btn:hover { border-color: var(--gold); color: var(--ivory); background: rgba(197,160,89,0.12); }
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }

    /* PANELS & TABLES */
    .panel { background: var(--card); border: 1px solid var(--gold-dim); padding: 24px; margin-bottom: 28px; overflow-x: auto; }
    .panel h2 { font-family: var(--serif); font-size: 1.6rem; font-weight: 400; margin-bottom: 18px; color: var(--ivory); }

    table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
    th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid rgba(255,255,255,0.06); vertical-align: top; }
    th { font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--gold); font-weight: 500; }

    /* FORMS & BUTTONS */
    input, select {
      width: 100%;
      background: var(--bg);
      border: 1px solid var(--gold-dim);
      color: var(--ivory);
      padding: 10px 12px;
      font-family: var(--sans);
      font-size: 0.85rem;
    }
    .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 16px; }
    label { display: block; font-size: 0.68rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--muted); margin-bottom: 6px; }
    .btn {
      background: var(--gold);
      border: 1px solid var(--gold);
      color: var(--bg);
      padding: 10px 20px;
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }
    .btn:hover { background: transparent; color: var(--gold); }
    .btn-ghost {
      background: transparent;
      border: 1px solid var(--gold-dim);
      color: var(--ivory);
      padding: 7px 12px;
      font-size: 0.68rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-ghost:hover { border-color: var(--gold); color: var(--gold); }
    .btn-danger { border-color: var(--danger); color: #f09595; }
    .btn-danger:hover { background: var(--danger); color: var(--ivory); }

    .thumb { width: 52px; height: 52px; object-fit: cover; border: 1px solid var(--gold-dim); }
    .inline-form { display: flex; gap: 8px; align-items: center; }
    .inline-form select, .inline-form input { width: auto; padding: 6px 8px; font-size: 0.78rem; }
  </style>
</head>
<body>

<?php if (!$isLoggedIn): ?>
  <div class="login-wrap">
    <div class="login-box">
      <h1>MUHURTA</h1>
      <p>Concierge Admin Portal</p>
      <?php if ($error): ?><div class="alert err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="POST">
        <input type="hidden" name="action" value="login" />
        <div style="margin-bottom:14px;">
          <label>Username</label>
          <input type="text" name="username" required autofocus />
        </div>
        <div style="margin-bottom:22px;">
          <label>Password</label>
          <input type="password" name="password" required />
        </div>
        <button type="submit" class="btn" style="width:100%;">Enter Salon Console</button>
      </form>
    </div>
  </div>

<?php else: ?>
  <header>
    <div class="brand">MU<span>HURTA</span> &bull; CONCIERGE</div>
    <div class="top-actions">
      <a href="index.php" class="btn-ghost" target="_blank">View Storefront</a>
      <a href="admin.php?logout=1" class="btn-ghost btn-danger">Sign Out</a>
    </div>
  </header>

  <main>
    <?php if ($flash): ?><div class="alert"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert err"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <!-- KPI STATS -->
    <div class="stats">
      <div class="stat-card">
        <div class="stat-label">Total Acquisition Value</div>
        <div class="stat-val">&#8377;<?= number_format($totalRevenue) ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Acquisition Orders</div>
        <div class="stat-val"><?= count($orders) ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Salon Appointments</div>
        <div class="stat-val"><?= count($appointments) ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Archive Timepieces</div>
        <div class="stat-val"><?= count($watches) ?></div>
      </div>
    </div>

    <!-- TABS -->
    <div class="tabs">
      <button class="tab-btn active" onclick="switchTab('orders', this)">Orders (<?= count($orders) ?>)</button>
      <button class="tab-btn" onclick="switchTab('appointments', this)">Appointments (<?= count($appointments) ?>)</button>
      <button class="tab-btn" onclick="switchTab('catalog', this)">Watch Catalog (<?= count($watches) ?>)</button>
    </div>

    <!-- TAB 1: ORDERS -->
    <div id="tab-orders" class="tab-panel active">
      <div class="panel">
        <h2>Acquisition Orders</h2>
        <?php if (empty($orders)): ?>
          <p style="color:var(--muted);">No acquisition orders yet.</p>
        <?php else: ?>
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
              <?php foreach ($orders as $o): ?>
                <tr>
                  <td>
                    <strong style="color:var(--gold);">#<?= $o['id'] ?></strong><br/>
                    <span style="font-size:0.75rem; color:var(--muted);"><?= htmlspecialchars($o['created_at']) ?></span>
                  </td>
                  <td>
                    <strong><?= htmlspecialchars($o['customer_name']) ?></strong><br/>
                    <span style="font-size:0.78rem; color:var(--muted);"><?= htmlspecialchars($o['customer_email']) ?> &bull; <?= htmlspecialchars($o['customer_phone']) ?></span><br/>
                    <span style="font-size:0.76rem; color:var(--muted);"><?= nl2br(htmlspecialchars($o['shipping_address'])) ?></span>
                  </td>
                  <td>
                    <?php foreach (($orderItemsMap[$o['id']] ?? []) as $it): ?>
                      <div>&bull; <?= htmlspecialchars($it['item_name']) ?> (&#8377;<?= number_format($it['price_inr']) ?>)</div>
                    <?php endforeach; ?>
                  </td>
                  <td style="color:var(--gold); font-weight:500;">&#8377;<?= number_format($o['total_inr']) ?></td>
                  <td>
                    <form method="POST" class="inline-form">
                      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
                      <input type="hidden" name="action" value="update_order_status" />
                      <input type="hidden" name="order_id" value="<?= $o['id'] ?>" />
                      <select name="status">
                        <?php foreach (['Pending Concierge', 'Confirmed', 'In Craftsmanship', 'Dispatched', 'Delivered', 'Cancelled'] as $st): ?>
                          <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="btn-ghost">Save</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <!-- TAB 2: APPOINTMENTS -->
    <div id="tab-appointments" class="tab-panel">
      <div class="panel">
        <h2>Private Salon Appointments</h2>
        <?php if (empty($appointments)): ?>
          <p style="color:var(--muted);">No salon appointments booked yet.</p>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Client</th>
                <th>Email</th>
                <th>Salon</th>
                <th>Preferred Date</th>
                <th>Booked On</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($appointments as $a): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($a['full_name']) ?></strong></td>
                  <td><?= htmlspecialchars($a['email']) ?></td>
                  <td style="color:var(--gold);"><?= htmlspecialchars($a['salon_location']) ?></td>
                  <td><?= htmlspecialchars($a['preferred_date'] ?: 'Flexible') ?></td>
                  <td style="font-size:0.78rem; color:var(--muted);"><?= htmlspecialchars($a['created_at']) ?></td>
                  <td>
                    <form method="POST" onsubmit="return confirm('Remove this appointment?');">
                      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
                      <input type="hidden" name="action" value="delete_appointment" />
                      <input type="hidden" name="appointment_id" value="<?= $a['id'] ?>" />
                      <button type="submit" class="btn-ghost btn-danger">Remove</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <!-- TAB 3: WATCH CATALOG -->
    <div id="tab-catalog" class="tab-panel">
      <div class="panel">
        <h2>Add New Timepiece</h2>
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
          <input type="hidden" name="action" value="add_watch" />
          <div class="form-grid">
            <div>
              <label>Timepiece Name</label>
              <input type="text" name="name" placeholder="e.g., Udaipur Sapphire" required />
            </div>
            <div>
              <label>Reference / Specs</label>
              <input type="text" name="ref_code" placeholder="e.g., Calibre III • 40mm" required />
            </div>
            <div>
              <label>Category</label>
              <select name="category">
                <option value="dress">Dress</option>
                <option value="complication">Complication</option>
                <option value="limited">Limited</option>
              </select>
            </div>
            <div>
              <label>Price (INR)</label>
              <input type="number" name="price_inr" placeholder="450000" required />
            </div>
            <div>
              <label>Badge Label</label>
              <input type="text" name="badge" placeholder="e.g., Limited 25" value="Signature" required />
            </div>
            <div>
              <label>Initial Stock</label>
              <input type="number" name="stock" value="5" min="0" required />
            </div>
            <div>
              <label>Upload Watch Image (PNG/JPG)</label>
              <input type="file" name="watch_image" accept=".png,.jpg,.jpeg,.webp" />
            </div>
            <div>
              <label>Or Existing Image Path</label>
              <input type="text" name="image_path" placeholder="assets/obsidian-calibre.png" />
            </div>
          </div>
          <button type="submit" class="btn">Add to Archive</button>
        </form>
      </div>

      <div class="panel">
        <h2>Current Archive</h2>
        <table>
          <thead>
            <tr>
              <th>Image</th>
              <th>Name & Ref</th>
              <th>Category</th>
              <th>Price (INR)</th>
              <th>Stock</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($watches as $w): ?>
              <tr>
                <td><img src="<?= htmlspecialchars($w['image_path']) ?>" class="thumb" alt="" /></td>
                <td>
                  <strong><?= htmlspecialchars($w['name']) ?></strong><br/>
                  <span style="font-size:0.78rem; color:var(--muted);"><?= htmlspecialchars($w['ref_code']) ?> &bull; <?= htmlspecialchars($w['badge']) ?></span>
                </td>
                <td style="text-transform:uppercase; font-size:0.75rem;"><?= htmlspecialchars($w['category']) ?></td>
                <td style="color:var(--gold);">&#8377;<?= number_format($w['price_inr']) ?></td>
                <td>
                  <form method="POST" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
                    <input type="hidden" name="action" value="update_stock" />
                    <input type="hidden" name="watch_id" value="<?= $w['id'] ?>" />
                    <input type="number" name="stock" value="<?= (int)$w['stock'] ?>" min="0" style="width:70px;" />
                    <button type="submit" class="btn-ghost">Update</button>
                  </form>
                </td>
                <td>
                  <form method="POST" onsubmit="return confirm('Delete this timepiece from the storefront?');">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
                    <input type="hidden" name="action" value="delete_watch" />
                    <input type="hidden" name="watch_id" value="<?= $w['id'] ?>" />
                    <button type="submit" class="btn-ghost btn-danger">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script>
    function switchTab(name, btn) {
      document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.getElementById('tab-' + name).classList.add('active');
      btn.classList.add('active');
    }
  </script>
<?php endif; ?>

</body>
</html>