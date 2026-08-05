<?php
require_once __DIR__ . '/_guard.php';
$pageTitle = 'Manage Orders - RxSafeCheck';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
    redirect('/admin/orders.php');
}

$orders = $pdo->query('SELECT o.*, u.name AS customer, u.email FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC')->fetchAll();
require_once __DIR__ . '/_layout_start.php';
?>
<h1 class="fw-bold mb-4">Orders</h1>
<div class="table-responsive bg-white border rounded-3">
    <table class="table mb-0">
        <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th><th>Update</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?= (int)$order['id'] ?></td>
                <td><?= e($order['customer']) ?><br><span class="text-muted small"><?= e($order['email']) ?></span></td>
                <td><?= money($order['total']) ?></td>
                <td><span class="badge text-bg-info"><?= e($order['status']) ?></span></td>
                <td><?= e($order['payment_method']) ?></td>
                <td>
                    <form class="d-flex gap-2" method="post">
                        <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
                        <select class="form-select form-select-sm" name="status">
                            <?php foreach (['Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled'] as $status): ?>
                                <option <?= $order['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-sm btn-primary">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$orders): ?><tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/_layout_end.php'; ?>
