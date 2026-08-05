<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/prescription-upload.php');
}

$medicineIds = array_unique(array_map('intval', $_POST['medicine_ids'] ?? []));
if (!$medicineIds) {
    redirect('/prescription-upload.php?cart=none');
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$placeholders = implode(',', array_fill(0, count($medicineIds), '?'));
$stmt = $pdo->prepare("SELECT id, stock FROM medicines WHERE id IN ($placeholders)");
$stmt->execute($medicineIds);
$medicines = $stmt->fetchAll();

$added = 0;
foreach ($medicines as $medicine) {
    $limit = cartQuantityLimit($medicine['stock']);
    if ($limit <= 0) {
        continue;
    }

    $currentQty = (int)($_SESSION['cart'][$medicine['id']] ?? 0);
    if ($currentQty < $limit) {
        $_SESSION['cart'][$medicine['id']] = min($limit, $currentQty + 1);
        $added++;
    }
}

redirect('/cart.php?prescription_added=' . $added);
