<?php
require_once __DIR__ . '/_guard.php';
$pageTitle = 'Prescription Management - RxSafeCheck';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE prescriptions SET status = ?, notes = ? WHERE id = ?');
    $stmt->execute([$_POST['status'], $_POST['notes'], $_POST['prescription_id']]);
    redirect('/admin/prescriptions.php');
}

$prescriptions = $pdo->query('SELECT p.*, u.name AS customer, u.email FROM prescriptions p JOIN users u ON u.id = p.user_id ORDER BY p.created_at DESC')->fetchAll();
require_once __DIR__ . '/_layout_start.php';
?>
<h1 class="fw-bold mb-4">Prescriptions</h1>
<div class="table-responsive bg-white border rounded-3">
    <table class="table mb-0">
        <thead><tr><th>User</th><th>File</th><th>Status</th><th>Notes</th><th>Update</th></tr></thead>
        <tbody>
        <?php foreach ($prescriptions as $prescription): ?>
            <tr>
                <td><?= e($prescription['customer']) ?><br><span class="text-muted small"><?= e($prescription['email']) ?></span></td>
                <td><a href="<?= e($prescription['file_path']) ?>" target="_blank">Open file</a></td>
                <td><span class="badge text-bg-warning"><?= e($prescription['status']) ?></span></td>
                <td><?= e($prescription['notes']) ?></td>
                <td>
                    <form method="post" class="d-flex gap-2">
                        <input type="hidden" name="prescription_id" value="<?= (int)$prescription['id'] ?>">
                        <select class="form-select form-select-sm" name="status">
                            <?php foreach (['Pending', 'Approved', 'Rejected'] as $status): ?>
                                <option <?= $prescription['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input class="form-control form-control-sm" name="notes" value="<?= e($prescription['notes']) ?>" placeholder="Notes">
                        <button class="btn btn-sm btn-primary">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$prescriptions): ?><tr><td colspan="5" class="text-center text-muted py-4">No prescriptions uploaded.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/_layout_end.php'; ?>
