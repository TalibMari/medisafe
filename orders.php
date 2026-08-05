<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'Orders - RxSafeCheck';

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([currentUser()['id']]);
$orders = $stmt->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('https://images.unsplash.com/photo-1600959907703-125ba1374a12?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <div class="col-lg-7 animate-rise">
            <span class="badge bg-light text-primary mb-3">Order history</span>
            <h1 class="fw-bold">My Orders</h1>
            <p class="lead mb-0">Track your medicine parcels and review order status from pending to delivered.</p>
        </div>
    </div>
</section>
<section class="section-band">
    <div class="container">
        <h2 class="fw-bold mb-4">Order History</h2>
        <?php if (isset($_GET['created'])): ?><div class="alert alert-success">Order placed successfully.</div><?php endif; ?>
        <div class="table-responsive bg-white border rounded-3">
            <table class="table mb-0">
                <thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th><th>Tracking</th></tr></thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= (int)$order['id'] ?></td>
                        <td><?= e($order['created_at']) ?></td>
                        <td><?= money($order['total']) ?></td>
                        <td><span class="badge text-bg-info"><?= e($order['status']) ?></span></td>
                        <td><?= e($order['payment_method']) ?></td>
                        <td>
                            <form action="/tracking.php" method="post">
                                <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
                                <input type="hidden" name="email" value="<?= e(currentUser()['email']) ?>">
                                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-truck me-1"></i>Track</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$orders): ?><tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
