<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Cart - RxSafeCheck';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);
if ($action === 'add' && $id > 0) {
    $stockStmt = $pdo->prepare('SELECT stock FROM medicines WHERE id = ?');
    $stockStmt->execute([$id]);
    $stock = (int)$stockStmt->fetchColumn();
    $limit = cartQuantityLimit($stock);
    if ($limit > 0) {
        $_SESSION['cart'][$id] = min($limit, ($_SESSION['cart'][$id] ?? 0) + 1);
    }
    redirect('/cart.php');
}
if ($action === 'remove' && $id > 0) {
    unset($_SESSION['cart'][$id]);
    redirect('/cart.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['qty'] ?? [] as $medicineId => $qty) {
        $stockStmt = $pdo->prepare('SELECT stock FROM medicines WHERE id = ?');
        $stockStmt->execute([(int)$medicineId]);
        $limit = cartQuantityLimit((int)$stockStmt->fetchColumn());
        $qty = min($limit, max(0, (int)$qty));
        if ($qty === 0) {
            unset($_SESSION['cart'][$medicineId]);
        } else {
            $_SESSION['cart'][$medicineId] = $qty;
        }
    }
    redirect('/cart.php');
}

$items = [];
$total = 0;
$safetyReport = ['medicine_side_effects' => [], 'interactions' => [], 'highest_severity' => null];
if ($_SESSION['cart']) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $items = $stmt->fetchAll();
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
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('https://images.unsplash.com/photo-1587854680352-936b22b91030?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <div class="col-lg-7 animate-rise">
            <span class="badge bg-light text-primary mb-3">Secure checkout preparation</span>
            <h1 class="fw-bold">Shopping Cart</h1>
            <p class="lead mb-0">Review product availability, quantity limits, and drug interaction warnings before checkout.</p>
        </div>
    </div>
</section>
<section class="section-band">
    <div class="container">
        <h2 class="fw-bold mb-4">Cart Review</h2>
        <?php if (!$items): ?>
            <div class="alert alert-info">Your cart is empty. <a href="/shop.php">Browse medicines</a>.</div>
        <?php else: ?>
            <div class="patient-safety-box mb-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
                    <div>
                        <span class="badge text-bg-danger mb-2"><i class="bi bi-heart-pulse me-1"></i>Patient Safety Check</span>
                        <h3 class="fw-bold mb-2">Medicine safety review before checkout</h3>
                        <p class="mb-0">Use these medicines only with the consultation of a doctor or pharmacist, especially if you are pregnant, elderly, buying for a child, or already using other medicines.</p>
                    </div>
                    <a class="btn btn-light align-self-start" href="/checker.php"><i class="bi bi-shield-exclamation me-2"></i>Open Full Checker</a>
                </div>

                <?php if ($safetyReport['interactions']): ?>
                    <div class="row g-3 mt-3">
                        <?php foreach ($safetyReport['interactions'] as $interaction): ?>
                            <div class="col-lg-6">
                                <div class="safety-result safety-<?= strtolower(e($interaction['severity'])) ?>">
                                    <div class="d-flex justify-content-between gap-2">
                                        <strong><?= e($interaction['medicine_a']) ?> + <?= e($interaction['medicine_b']) ?></strong>
                                        <span class="badge text-bg-<?= severityClass($interaction['severity']) ?>"><?= e($interaction['severity']) ?></span>
                                    </div>
                                    <p class="mb-1 mt-2"><strong>Warning:</strong> <?= e($interaction['warning']) ?></p>
                                    <p class="mb-1"><strong>Side effects:</strong> <?= e($interaction['side_effects']) ?></p>
                                    <p class="mb-1"><strong>Doctor advice:</strong> <?= e($interaction['recommendation']) ?></p>
                                    <p class="mb-0"><strong>Alternative:</strong> <?= e($interaction['alternatives']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success mt-3 mb-0">No drug-drug interaction found in the local RxSafeCheck database for the medicines currently in your cart.</div>
                <?php endif; ?>

                <div class="mt-3">
                    <h5 class="fw-bold">Known side effects of cart medicines</h5>
                    <div class="row g-2">
                        <?php foreach ($safetyReport['medicine_side_effects'] as $medicineWarning): ?>
                            <div class="col-md-6">
                                <div class="side-effect-pill">
                                    <strong><?= e($medicineWarning['name']) ?>:</strong>
                                    <?= e($medicineWarning['side_effects'] ?: 'No side effects recorded.') ?>
                                    <?php if ($medicineWarning['prescription_required']): ?>
                                        <span class="badge text-bg-warning ms-1">Prescription required</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <form method="post">
                <div class="table-responsive bg-white border rounded-3">
                    <table class="table mb-0">
                        <thead><tr><th>Medicine</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($items as $item): ?>
                            <?php $availability = stockStatus($item['stock']); ?>
                            <tr>
                                <td>
                                    <strong><?= e($item['name']) ?></strong><br>
                                    <span class="badge text-bg-<?= e($availability['class']) ?>"><?= e($availability['label']) ?></span>
                                    <span class="text-muted small">Max 5 per order</span>
                                </td>
                                <td><?= money($item['price']) ?></td>
                                <td style="width: 150px;"><input class="form-control" type="number" min="0" max="<?= cartQuantityLimit($item['stock']) ?>" name="qty[<?= (int)$item['id'] ?>]" value="<?= (int)$_SESSION['cart'][$item['id']] ?>"></td>
                                <td><?= money($item['price'] * $_SESSION['cart'][$item['id']]) ?></td>
                                <td><a class="btn btn-sm btn-outline-danger" href="/cart.php?action=remove&id=<?= (int)$item['id'] ?>"><i class="bi bi-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <h3>Total: <?= money($total) ?></h3>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary">Update Cart</button>
                        <a class="btn btn-primary" href="/checkout.php">Checkout</a>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
