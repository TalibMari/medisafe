<?php
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Track Parcel - RxSafeCheck';
$order = null;
$items = [];
$error = '';
$statuses = ['Pending', 'Confirmed', 'Shipped', 'Delivered'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $email = trim($_POST['email'] ?? '');

    $stmt = $pdo->prepare(
        'SELECT o.*, u.name AS customer, u.email
         FROM orders o
         JOIN users u ON u.id = o.user_id
         WHERE o.id = ? AND u.email = ?'
    );
    $stmt->execute([$orderId, $email]);
    $order = $stmt->fetch();

    if ($order) {
        $itemStmt = $pdo->prepare(
            'SELECT oi.*, m.name
             FROM order_items oi
             JOIN medicines m ON m.id = oi.medicine_id
             WHERE oi.order_id = ?'
        );
        $itemStmt->execute([$order['id']]);
        $items = $itemStmt->fetchAll();
    } else {
        $error = 'No parcel found for this order number and email.';
    }
}

function trackingStepIsActive($orderStatus, $step)
{
    if ($orderStatus === 'Cancelled') {
        return false;
    }

    $order = ['Pending' => 1, 'Confirmed' => 2, 'Shipped' => 3, 'Delivered' => 4];
    return ($order[$orderStatus] ?? 0) >= ($order[$step] ?? 0);
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <div class="col-lg-7 animate-rise">
            <span class="badge bg-light text-primary mb-3">Parcel visibility</span>
            <h1 class="fw-bold">Track Parcel</h1>
            <p class="lead mb-0">Follow your pharmacy order from confirmation to delivery with a clear timeline.</p>
        </div>
    </div>
</section>
<section class="section-band">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="checker-panel p-4 p-lg-5">
                    <span class="badge text-bg-primary mb-3">Parcel tracking</span>
                    <h1 class="fw-bold">Track Your Medicine Order</h1>
                    <p class="text-muted">Enter the order number and account email used at checkout.</p>
                    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <form method="post">
                        <label class="form-label">Order Number</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text">#</span>
                            <input class="form-control" type="number" name="order_id" value="<?= e($_POST['order_id'] ?? '') ?>" required>
                        </div>
                        <label class="form-label">Email Address</label>
                        <input class="form-control mb-4" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
                        <button class="btn btn-primary btn-lg w-100"><i class="bi bi-search me-2"></i>Track Parcel</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-7">
                <?php if (!$order): ?>
                    <div class="checker-panel p-4 p-lg-5">
                        <h3 class="fw-bold">Delivery Timeline</h3>
                        <p class="text-muted">Your parcel moves through confirmation, pharmacy packing, shipping, and delivery.</p>
                        <?php foreach ($statuses as $status): ?>
                            <div class="tracking-step">
                                <span class="tracking-dot"><i class="bi bi-circle"></i></span>
                                <h5><?= e($status) ?></h5>
                                <p class="text-muted mb-0"><?= $status === 'Pending' ? 'Order received by RxSafeCheck.' : ($status === 'Confirmed' ? 'Pharmacy verifies order and prescription if needed.' : ($status === 'Shipped' ? 'Parcel is with delivery team.' : 'Order delivered to customer.')) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="checker-panel p-4 p-lg-5">
                        <div class="d-flex justify-content-between flex-wrap gap-3 mb-4">
                            <div>
                                <h3 class="fw-bold mb-1">Order #<?= (int)$order['id'] ?></h3>
                                <p class="text-muted mb-0"><?= e($order['customer']) ?> · <?= e($order['email']) ?></p>
                            </div>
                            <div class="text-lg-end">
                                <span class="badge text-bg-<?= $order['status'] === 'Cancelled' ? 'danger' : 'success' ?> fs-6"><?= e($order['status']) ?></span>
                                <p class="mb-0 mt-2 fw-bold"><?= money($order['total']) ?></p>
                            </div>
                        </div>

                        <?php if ($order['status'] === 'Cancelled'): ?>
                            <div class="alert alert-danger">This order has been cancelled. Contact support for more details.</div>
                        <?php endif; ?>

                        <?php foreach ($statuses as $status): ?>
                            <div class="tracking-step <?= trackingStepIsActive($order['status'], $status) ? 'active' : '' ?>">
                                <span class="tracking-dot"><i class="bi bi-check-lg"></i></span>
                                <h5><?= e($status) ?></h5>
                                <p class="text-muted mb-0">
                                    <?= $status === 'Pending' ? 'Order received on ' . e($order['created_at']) . '.' : '' ?>
                                    <?= $status === 'Confirmed' ? 'Admin confirms stock and prescription approval.' : '' ?>
                                    <?= $status === 'Shipped' ? 'Delivery team is carrying your medicine parcel.' : '' ?>
                                    <?= $status === 'Delivered' ? 'Parcel has reached the customer.' : '' ?>
                                </p>
                            </div>
                        <?php endforeach; ?>

                        <hr>
                        <h5 class="fw-bold">Parcel Items</h5>
                        <?php foreach ($items as $item): ?>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span><?= e($item['name']) ?> x <?= (int)$item['quantity'] ?></span>
                                <strong><?= money($item['price'] * $item['quantity']) ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
