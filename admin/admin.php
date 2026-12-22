<?php
session_start();
require_once '../db.php';

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'root');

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

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($user === ADMIN_USER && hash_equals(ADMIN_PASS, $pass)) {
        $_SESSION['muhurta_admin'] = true;
        header('Location: admin.php');
        exit;
    }

    $error = 'Invalid credentials.';
}

$isLoggedIn = !empty($_SESSION['muhurta_admin']);

if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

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

    if ($action === 'delete_appointment') {
        $aptId = (int)($_POST['appointment_id'] ?? 0);
        if ($aptId > 0) {
            $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
            $stmt->execute([$aptId]);
            $flash = "Appointment #$aptId removed.";
        }
    }

    if ($action === 'add_watch') {
        $name = trim($_POST['name'] ?? '');
        $ref = trim($_POST['ref_code'] ?? '');
        $category = $_POST['category'] ?? 'dress';
        $price = (int)($_POST['price_inr'] ?? 0);
        $badge = trim($_POST['badge'] ?? 'Signature');
        $stock = (int)($_POST['stock'] ?? 5);
        $imagePath = trim($_POST['image_path'] ?? '');

        if (!empty($_FILES['watch_image']['name']) && $_FILES['watch_image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['watch_image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                $assetsDir = dirname(__DIR__) . '/assets';
                if (!is_dir($assetsDir)) {
                    mkdir($assetsDir, 0755, true);
                }
                $safeName = preg_replace('/[^a-z0-9\-]/i', '-', strtolower($name)) . '-' . time() . '.' . $ext;
                $target = $assetsDir . '/' . $safeName;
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

    if ($action === 'update_stock') {
        $watchId = (int)($_POST['watch_id'] ?? 0);
        $stock = max(0, (int)($_POST['stock'] ?? 0));
        if ($watchId > 0) {
            $stmt = $pdo->prepare("UPDATE watches SET stock = ? WHERE id = ?");
            $stmt->execute([$stock, $watchId]);
            $flash = "Stock updated.";
        }
    }

    if ($action === 'delete_watch') {
        $watchId = (int)($_POST['watch_id'] ?? 0);
        if ($watchId > 0) {
            $stmt = $pdo->prepare("DELETE FROM watches WHERE id = ?");
            $stmt->execute([$watchId]);
            $flash = "Timepiece removed from archive.";
        }
    }
}

if ($isLoggedIn) {
    $watches = $pdo->query("SELECT * FROM watches ORDER BY id DESC")->fetchAll();
    $orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
    $appointments = $pdo->query("SELECT * FROM appointments ORDER BY created_at DESC")->fetchAll();

    $orderItemsMap = [];
    foreach ($pdo->query("SELECT * FROM order_items")->fetchAll() as $it) {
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
  <link rel="stylesheet" href="admin.css" />
</head>
<body>

<?php if (!$isLoggedIn): ?>
  <div class="login-wrap">
    <div class="login-box">
      <h1>MUHURTA</h1>
      <p>Concierge Admin Portal</p>
      <?php if ($error): ?>
        <div class="alert err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST">
        <input type="hidden" name="action" value="login" />
        <div class="field-group">
          <label>Username</label>
          <input type="text" name="username" required autofocus />
        </div>
        <div class="field-group-lg">
          <label>Password</label>
          <input type="password" name="password" required />
        </div>
        <button type="submit" class="btn btn-full">Enter Salon Console</button>
      </form>
    </div>
  </div>

<?php else: ?>
  <header>
    <div class="brand">MU<span>HURTA</span> &bull; CONCIERGE</div>
    <div class="top-actions">
      <a href="../index.php" class="btn-ghost" target="_blank">View Storefront</a>
      <a href="admin.php?logout=1" class="btn-ghost btn-danger">Sign Out</a>
    </div>
  </header>

  <main>
    <?php if ($flash): ?>
      <div class="alert"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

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

    <div class="tabs">
      <button class="tab-btn active" data-tab="orders">Orders (<?= count($orders) ?>)</button>
      <button class="tab-btn" data-tab="appointments">Appointments (<?= count($appointments) ?>)</button>
      <button class="tab-btn" data-tab="catalog">Watch Catalog (<?= count($watches) ?>)</button>
    </div>

    <div id="tab-orders" class="tab-panel active">
      <div class="panel">
        <h2>Acquisition Orders</h2>
        <?php if (empty($orders)): ?>
          <p class="text-muted">No acquisition orders yet.</p>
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
                    <strong class="text-gold">#<?= $o['id'] ?></strong><br />
                    <span class="text-xs"><?= htmlspecialchars($o['created_at']) ?></span>
                  </td>
                  <td>
                    <strong><?= htmlspecialchars($o['customer_name']) ?></strong><br />
                    <span class="text-sub"><?= htmlspecialchars($o['customer_email']) ?> &bull; <?= htmlspecialchars($o['customer_phone']) ?></span><br />
                    <span class="text-xs"><?= nl2br(htmlspecialchars($o['shipping_address'])) ?></span>
                  </td>
                  <td>
                    <?php foreach (($orderItemsMap[$o['id']] ?? []) as $it): ?>
                      <div>&bull; <?= htmlspecialchars($it['item_name']) ?> (&#8377;<?= number_format($it['price_inr']) ?>)</div>
                    <?php endforeach; ?>
                  </td>
                  <td class="text-gold-strong">&#8377;<?= number_format($o['total_inr']) ?></td>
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

    <div id="tab-appointments" class="tab-panel">
      <div class="panel">
        <h2>Private Salon Appointments</h2>
        <?php if (empty($appointments)): ?>
          <p class="text-muted">No salon appointments booked yet.</p>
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
                  <td class="text-gold"><?= htmlspecialchars($a['salon_location']) ?></td>
                  <td><?= htmlspecialchars($a['preferred_date'] ?: 'Flexible') ?></td>
                  <td class="text-sub"><?= htmlspecialchars($a['created_at']) ?></td>
                  <td>
                    <form method="POST" data-confirm="Remove this appointment?">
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
              <th>Name &amp; Ref</th>
              <th>Category</th>
              <th>Price (INR)</th>
              <th>Stock</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($watches as $w): ?>
              <tr>
                <td><img src="../<?= htmlspecialchars($w['image_path']) ?>" class="thumb" alt="" /></td>
                <td>
                  <strong><?= htmlspecialchars($w['name']) ?></strong><br />
                  <span class="text-sub"><?= htmlspecialchars($w['ref_code']) ?> &bull; <?= htmlspecialchars($w['badge']) ?></span>
                </td>
                <td class="category-tag"><?= htmlspecialchars($w['category']) ?></td>
                <td class="text-gold">&#8377;<?= number_format($w['price_inr']) ?></td>
                <td>
                  <form method="POST" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />
                    <input type="hidden" name="action" value="update_stock" />
                    <input type="hidden" name="watch_id" value="<?= $w['id'] ?>" />
                    <input type="number" name="stock" value="<?= (int)$w['stock'] ?>" min="0" class="stock-input" />
                    <button type="submit" class="btn-ghost">Update</button>
                  </form>
                </td>
                <td>
                  <form method="POST" data-confirm="Delete this timepiece from the storefront?">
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

  <script src="admin.js"></script>
<?php endif; ?>

</body>
</html>