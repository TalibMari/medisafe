<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'Checkout - RxSafeCheck';

if (empty($_SESSION['cart'])) {
    redirect('/cart.php');
}

$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id IN ($placeholders)");
$stmt->execute($ids);
$items = $stmt->fetchAll();
$total = 0;
$safetyReport = getCartSafetyReport($pdo, $ids);
$availableItems = [];
foreach ($items as $item) {
    $_SESSION['cart'][$item['id']] = min(cartQuantityLimit($item['stock']), (int)$_SESSION['cart'][$item['id']]);
    if ($_SESSION['cart'][$item['id']] <= 0) {
        unset($_SESSION['cart'][$item['id']]);
        continue;
    }
    $availableItems[] = $item;
    $total += $item['price'] * $_SESSION['cart'][$item['id']];
}
$items = $availableItems;
if (!$items) {
    redirect('/cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (hasRiskyInteraction($safetyReport) && empty($_POST['safety_acknowledged'])) {
        $checkoutError = 'Please acknowledge the medicine safety warning before placing your order.';
    } else {
    $pdo->beginTransaction();
    $orderStmt = $pdo->prepare('INSERT INTO orders (user_id, total, payment_method, address) VALUES (?, ?, ?, ?)');
    $orderStmt->execute([currentUser()['id'], $total, $_POST['payment_method'], $_POST['address']]);
    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, medicine_id, quantity, price) VALUES (?, ?, ?, ?)');
    foreach ($items as $item) {
        $itemStmt->execute([$orderId, $item['id'], $_SESSION['cart'][$item['id']], $item['price']]);
    }
    $paymentStmt = $pdo->prepare('INSERT INTO payments (order_id, amount, status) VALUES (?, ?, ?)');
    $paymentStmt->execute([$orderId, $total, $_POST['payment_method'] === 'Online' ? 'Pending' : 'Pending']);
    $pdo->commit();

    $_SESSION['cart'] = [];
    redirect('/orders.php?created=1');
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('https://images.unsplash.com/photo-1550572017-edd951aa8f72?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <div class="col-lg-7 animate-rise">
            <span class="badge bg-light text-primary mb-3">Final safety review</span>
            <h1 class="fw-bold">Checkout</h1>
            <p class="lead mb-0">Confirm delivery details after checking medicine availability and interaction warnings.</p>
        </div>
    </div>
</section>
<section class="section-band">
    <div class="container">
        <h2 class="fw-bold mb-4">Complete Your Order</h2>
        <div class="row g-4">
            <div class="col-lg-7">
                <?php if (!empty($checkoutError)): ?><div class="alert alert-danger"><?= e($checkoutError) ?></div><?php endif; ?>
                <?php if ($safetyReport['interactions']): ?>
                    <div class="patient-safety-box mb-4">
                        <span class="badge text-bg-danger mb-2"><i class="bi bi-heart-pulse me-1"></i>Safety Warning</span>
                        <h3 class="fw-bold">Drug interaction found in your cart</h3>
                        <p>Use these medicines only with the consultation of a doctor or pharmacist. Do not ignore severe or moderate warnings.</p>
                        <div class="vstack gap-2">
                            <?php foreach ($safetyReport['interactions'] as $interaction): ?>
                                <div class="safety-result safety-<?= strtolower(e($interaction['severity'])) ?>">
                                    <div class="d-flex justify-content-between gap-2">
                                        <strong><?= e($interaction['medicine_a']) ?> + <?= e($interaction['medicine_b']) ?></strong>
                                        <span class="badge text-bg-<?= severityClass($interaction['severity']) ?>"><?= e($interaction['severity']) ?></span>
                                    </div>
                                    <p class="mb-1 mt-2"><strong>Warning:</strong> <?= e($interaction['warning']) ?></p>
                                    <p class="mb-0"><strong>Recommendation:</strong> <?= e($interaction['recommendation']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <form class="checker-panel p-4" method="post">
                    <label class="form-label">Delivery Address</label>
                    <textarea class="form-control mb-3" name="address" rows="4" required></textarea>
                    <label class="form-label">Payment Method</label>
                    <select class="form-select mb-4" name="payment_method">
                        <option value="COD">Cash on Delivery</option>
                        <option value="Online">Online Payment</option>
                    </select>
                    <?php if (hasRiskyInteraction($safetyReport)): ?>
                        <label class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="safety_acknowledged" value="1" required>
                            <span class="form-check-label">I understand these medicines may have side effects or interactions and I will consult a doctor/pharmacist before using them.</span>
                        </label>
                    <?php endif; ?>
                    <button class="btn btn-primary btn-lg w-100">Place Order</button>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="checker-panel p-4">
                    <h4 class="fw-bold">Order Summary</h4>
                    <?php foreach ($items as $item): ?>
                        <?php $availability = stockStatus($item['stock']); ?>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>
                                <?= e($item['name']) ?> x <?= (int)$_SESSION['cart'][$item['id']] ?><br>
                                <span class="badge text-bg-<?= e($availability['class']) ?>"><?= e($availability['label']) ?></span>
                            </span>
                            <strong><?= money($item['price'] * $_SESSION['cart'][$item['id']]) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <h3 class="mt-3">Total: <?= money($total) ?></h3>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
