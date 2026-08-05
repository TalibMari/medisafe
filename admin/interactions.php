<?php
require_once __DIR__ . '/_guard.php';
$pageTitle = 'Interaction Management - RxSafeCheck';
$medicines = $pdo->query('SELECT id, name FROM medicines ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO drug_interactions (medicine_a_id, medicine_b_id, severity, warning, side_effects, recommendation, alternatives) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $_POST['medicine_a_id'],
        $_POST['medicine_b_id'],
        $_POST['severity'],
        $_POST['warning'],
        $_POST['side_effects'],
        $_POST['recommendation'],
        $_POST['alternatives'],
    ]);
    redirect('/admin/interactions.php');
}

if (($_GET['delete'] ?? '') !== '') {
    $stmt = $pdo->prepare('DELETE FROM drug_interactions WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    redirect('/admin/interactions.php');
}

$interactions = $pdo->query('SELECT di.*, ma.name AS medicine_a, mb.name AS medicine_b FROM drug_interactions di JOIN medicines ma ON ma.id = di.medicine_a_id JOIN medicines mb ON mb.id = di.medicine_b_id ORDER BY di.severity, ma.name')->fetchAll();
require_once __DIR__ . '/_layout_start.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Drug Interactions</h1>
    <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addInteraction"><i class="bi bi-plus-lg me-2"></i>Add Interaction</button>
</div>
<div class="collapse mb-4" id="addInteraction">
    <form class="checker-panel p-4" method="post">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Medicine A</label>
                <select class="form-select" name="medicine_a_id" required>
                    <?php foreach ($medicines as $medicine): ?><option value="<?= (int)$medicine['id'] ?>"><?= e($medicine['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Medicine B</label>
                <select class="form-select" name="medicine_b_id" required>
                    <?php foreach ($medicines as $medicine): ?><option value="<?= (int)$medicine['id'] ?>"><?= e($medicine['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Severity</label>
                <select class="form-select" name="severity">
                    <option>Severe</option>
                    <option>Moderate</option>
                    <option>Mild</option>
                    <option>Safe</option>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">Warning</label><input class="form-control" name="warning" required></div>
            <div class="col-md-4"><label class="form-label">Side Effects</label><textarea class="form-control" name="side_effects"></textarea></div>
            <div class="col-md-4"><label class="form-label">Recommendation</label><textarea class="form-control" name="recommendation"></textarea></div>
            <div class="col-md-4"><label class="form-label">Alternatives</label><textarea class="form-control" name="alternatives"></textarea></div>
            <div class="col-12"><button class="btn btn-primary">Save Interaction</button></div>
        </div>
    </form>
</div>
<div class="table-responsive bg-white border rounded-3">
    <table class="table mb-0">
        <thead><tr><th>Medicine A</th><th>Medicine B</th><th>Severity</th><th>Warning</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($interactions as $interaction): ?>
            <tr>
                <td><?= e($interaction['medicine_a']) ?></td>
                <td><?= e($interaction['medicine_b']) ?></td>
                <td><span class="badge text-bg-<?= severityClass($interaction['severity']) ?>"><?= e($interaction['severity']) ?></span></td>
                <td><?= e($interaction['warning']) ?></td>
                <td><a class="btn btn-sm btn-outline-danger" href="/admin/interactions.php?delete=<?= (int)$interaction['id'] ?>" onclick="return confirm('Delete interaction?')">Delete</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/_layout_end.php'; ?>
