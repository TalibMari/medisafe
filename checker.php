<?php
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Drug Interaction Checker - RxSafeCheck';
$medicines = $pdo->query('SELECT id, name, generic_name FROM medicines ORDER BY name')->fetchAll();
$selected = array_values(array_filter($_POST['medicine'] ?? $_GET['medicine'] ?? []));
$results = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && count($selected) >= 2) {
    for ($i = 0; $i < count($selected); $i++) {
        for ($j = $i + 1; $j < count($selected); $j++) {
            $a = (int)$selected[$i];
            $b = (int)$selected[$j];
            $stmt = $pdo->prepare(
                'SELECT di.*, ma.name AS medicine_a, mb.name AS medicine_b
                 FROM drug_interactions di
                 JOIN medicines ma ON ma.id = di.medicine_a_id
                 JOIN medicines mb ON mb.id = di.medicine_b_id
                 WHERE (di.medicine_a_id = ? AND di.medicine_b_id = ?) OR (di.medicine_a_id = ? AND di.medicine_b_id = ?)'
            );
            $stmt->execute([$a, $b, $b, $a]);
            $interaction = $stmt->fetch();
            if ($interaction) {
                $results[] = $interaction;
            } else {
                $nameStmt = $pdo->prepare('SELECT name FROM medicines WHERE id IN (?, ?) ORDER BY FIELD(id, ?, ?)');
                $nameStmt->execute([$a, $b, $a, $b]);
                $names = $nameStmt->fetchAll();
                $results[] = [
                    'medicine_a' => $names[0]['name'] ?? 'Medicine A',
                    'medicine_b' => $names[1]['name'] ?? 'Medicine B',
                    'severity' => 'Safe',
                    'warning' => 'No interaction found in the local database',
                    'side_effects' => 'No combined side effects recorded',
                    'recommendation' => 'Use medicines as directed and consult a pharmacist for personal advice.',
                    'alternatives' => 'Not required.',
                ];
            }
        }
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <div class="col-lg-7 animate-rise">
            <span class="badge bg-light text-danger mb-3">Patient safety engine</span>
            <h1 class="fw-bold">Drug Interaction Checker</h1>
            <p class="lead mb-0">Compare medicines before purchase and show severe, moderate, mild, or safe combinations.</p>
        </div>
    </div>
</section>
<section class="section-band">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <h2 class="fw-bold">Check Medicine Combination</h2>
                <p class="text-muted">Select two or more medicines. RxSafeCheck compares every pair and shows warning level, side effects, recommendations, and alternatives.</p>
                <form class="checker-panel p-4" method="post">
                    <?php for ($i = 0; $i < 4; $i++): ?>
                        <label class="form-label mt-2">Medicine <?= $i + 1 ?></label>
                        <select class="form-select" name="medicine[]" data-medicine-select>
                            <option value="">Select medicine</option>
                            <?php foreach ($medicines as $medicine): ?>
                                <option value="<?= (int)$medicine['id'] ?>" <?= (($selected[$i] ?? '') == $medicine['id']) ? 'selected' : '' ?>>
                                    <?= e($medicine['name']) ?> <?= $medicine['generic_name'] ? '(' . e($medicine['generic_name']) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endfor; ?>
                    <button class="btn btn-primary w-100 mt-4"><i class="bi bi-shield-exclamation me-2"></i>Check Interactions</button>
                </form>
            </div>
            <div class="col-lg-7">
                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && count($selected) < 2): ?>
                    <div class="alert alert-warning">Please select at least two medicines.</div>
                <?php endif; ?>

                <?php if (!$results): ?>
                    <div class="checker-panel p-4 h-100 d-flex align-items-center">
                        <div>
                            <h4 class="fw-bold">Results will appear here</h4>
                            <p class="text-muted mb-0">Severity levels use red for severe, orange for moderate, gray for mild, and green for safe combinations.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="vstack gap-3">
                        <?php foreach ($results as $result): ?>
                            <?php $class = severityClass($result['severity']); ?>
                            <div class="alert alert-<?= $class ?> severity-strip mb-0">
                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                    <h4 class="alert-heading mb-1"><?= e($result['severity']) ?> Interaction</h4>
                                    <span class="fw-semibold"><?= e($result['medicine_a']) ?> + <?= e($result['medicine_b']) ?></span>
                                </div>
                                <p><strong>Warning:</strong> <?= e($result['warning']) ?></p>
                                <p><strong>Side effects:</strong> <?= e($result['side_effects']) ?></p>
                                <p><strong>Recommendation:</strong> <?= e($result['recommendation']) ?></p>
                                <p class="mb-0"><strong>Alternatives:</strong> <?= e($result['alternatives']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
