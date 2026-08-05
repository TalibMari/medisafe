<?php
require_once __DIR__ . '/_guard.php';
$pageTitle = 'Admin Dashboard - RxSafeCheck';
$stats = [
    'users' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
    'medicines' => $pdo->query('SELECT COUNT(*) FROM medicines')->fetchColumn(),
    'orders' => $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'revenue' => $pdo->query('SELECT COALESCE(SUM(total), 0) FROM orders')->fetchColumn(),
];
$recentOrders = $pdo->query('SELECT o.*, u.name AS customer FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT 6')->fetchAll();
require_once __DIR__ . '/_layout_start.php';
?>
<h1 class="fw-bold mb-4">Dashboard</h1>
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3"><div class="dashboard-card p-4"><span class="text-muted">Users</span><h2><?= (int)$stats['users'] ?></h2></div></div>
    <div class="col-md-6 col-xl-3"><div class="dashboard-card p-4"><span class="text-muted">Medicines</span><h2><?= (int)$stats['medicines'] ?></h2></div></div>
    <div class="col-md-6 col-xl-3"><div class="dashboard-card p-4"><span class="text-muted">Orders</span><h2><?= (int)$stats['orders'] ?></h2></div></div>
    <div class="col-md-6 col-xl-3"><div class="dashboard-card p-4"><span class="text-muted">Revenue</span><h2><?= money($stats['revenue']) ?></h2></div></div>
</div>
<div class="table-responsive bg-white border rounded-3">
    <table class="table mb-0">
        <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($recentOrders as $order): ?>
            <tr>
                <td>#<?= (int)$order['id'] ?></td>
                <td><?= e($order['customer']) ?></td>
                <td><?= money($order['total']) ?></td>
                <td><span class="badge text-bg-info"><?= e($order['status']) ?></span></td>
                <td><?= e($order['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/_layout_end.php'; ?>
