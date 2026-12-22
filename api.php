<?php
header('Content-Type: application/json');
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

// GET: Fetch all watches from MySQL
if ($method === 'GET' && ($_GET['action'] ?? '') === 'watches') {
    $stmt = $pdo->query("SELECT id, name, ref_code AS ref, category, price_inr AS priceINR, image_path AS img, badge, stock FROM watches ORDER BY id ASC");
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

// POST: Handle Checkout & Private Salon Appointments
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';

    if ($action === 'checkout') {
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $address = trim($input['address'] ?? '');
        $currency = $input['currency'] ?? 'INR';
        $items = $input['items'] ?? [];

        if (!$name || !$email || !$phone || !$address || empty($items)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please complete all fields and add at least one timepiece.']);
            exit;
        }

        $totalINR = 0;
        foreach ($items as $item) {
            $totalINR += (int)($item['priceINR'] ?? 0);
        }

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, shipping_address, currency, total_inr) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $address, $currency, $totalINR]);
            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, item_name, price_inr) VALUES (?, ?, ?)");
            foreach ($items as $item) {
                $itemStmt->execute([$orderId, $item['name'], (int)$item['priceINR']]);
            }

            $pdo->commit();
            echo json_encode(['success' => true, 'order_id' => $orderId, 'message' => "Acquisition #$orderId confirmed. Our Jaipur concierge will reach out shortly."]);
        } catch (Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Could not save order.']);
        }
        exit;
    }

    if ($action === 'appointment') {
        $fullName = trim($input['full_name'] ?? '');
        $email = trim($input['email'] ?? '');
        $salon = trim($input['salon_location'] ?? 'Jaipur Flagship Salon');
        $preferredDate = !empty($input['preferred_date']) ? $input['preferred_date'] : null;

        if (!$fullName || !$email) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Name and email are required.']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO appointments (full_name, email, salon_location, preferred_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$fullName, $email, $salon, $preferredDate]);

        echo json_encode(['success' => true, 'message' => 'Your Private Salon appointment has been reserved.']);
        exit;
    }
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Invalid request.']);