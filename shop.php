<?php
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Shop Medicines - RxSafeCheck';

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$brands = $pdo->query('SELECT * FROM brands ORDER BY name')->fetchAll();

$where = [];
$params = [];
if (!empty($_GET['q'])) {
    $where[] = '(m.name LIKE ? OR m.generic_name LIKE ? OR m.disease LIKE ?)';
    $search = '%' . $_GET['q'] . '%';
    array_push($params, $search, $search, $search);
}
if (!empty($_GET['category'])) {
    $where[] = 'm.category_id = ?';
    $params[] = $_GET['category'];
}
if (!empty($_GET['brand'])) {
    $where[] = 'm.brand_id = ?';
    $params[] = $_GET['brand'];
}

$sql = 'SELECT m.*, c.name AS category_name, b.name AS brand_name FROM medicines m LEFT JOIN categories c ON c.id = m.category_id LEFT JOIN brands b ON b.id = m.brand_id';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY m.name';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$medicines = $stmt->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('https://images.unsplash.com/photo-1471864190281-a93a3070b6de?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 animate-rise">
                <span class="badge bg-light text-primary mb-3">Online pharmacy store</span>
                <h1 class="fw-bold">Shop Medicines</h1>
                <p class="lead mb-0">Search trusted medicines, review availability, and keep every cart quantity within patient-safe limits.</p>
            </div>
            <div class="col-lg-4 offset-lg-1 d-none d-lg-block">
                <div class="glass-card p-4">
                    <strong>Quantity policy</strong>
                    <p class="mb-0">Maximum 5 units per medicine, subject to live stock availability.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-band">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
            <div>
                <h2 class="fw-bold">Browse Products</h2>
                <p class="text-muted mb-0">Search by medicine, brand, category, or disease.</p>
            </div>
            <form class="row g-2" method="get">
                <div class="col-sm-4"><input class="form-control" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search"></div>
                <div class="col-sm-3">
                    <select class="form-select" name="category">
                        <option value="">Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int)$category['id'] ?>" <?= (($_GET['category'] ?? '') == $category['id']) ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-3">
                    <select class="form-select" name="brand">
                        <option value="">Brand</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= (int)$brand['id'] ?>" <?= (($_GET['brand'] ?? '') == $brand['id']) ? 'selected' : '' ?>><?= e($brand['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-2"><button class="btn btn-primary w-100">Filter</button></div>
            </form>
        </div>

        <div class="row g-4">
            <?php foreach ($medicines as $medicine): ?>
                <?php $availability = stockStatus($medicine['stock']); ?>
                <div class="col-md-6 col-lg-4">
                    <div class="medicine-card">
                        <div class="product-image-wrap">
                            <img src="<?= e($medicine['image_url']) ?>" alt="<?= e($medicine['name']) ?>">
                            <span class="badge text-bg-<?= e($availability['class']) ?> availability-badge"><?= e($availability['label']) ?></span>
                        </div>
                        <div class="p-3">
                            <div class="d-flex justify-content-between gap-2">
                                <span class="badge text-bg-light"><?= e($medicine['category_name']) ?></span>
                                <?php if ($medicine['prescription_required']): ?><span class="badge text-bg-warning">Prescription</span><?php endif; ?>
                            </div>
                            <h5 class="mt-2"><?= e($medicine['name']) ?></h5>
                            <p class="text-muted small mb-2"><?= e($medicine['brand_name']) ?> - <?= e($medicine['disease']) ?></p>
                            <p class="small"><?= e(substr($medicine['description'], 0, 95)) ?>...</p>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge text-bg-light"><i class="bi bi-box-seam me-1"></i>Stock <?= (int)$medicine['stock'] ?></span>
                                <span class="badge text-bg-light"><i class="bi bi-cart-check me-1"></i>Max 5</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <strong><?= money($medicine['price']) ?></strong>
                                <div class="btn-group">
                                    <a class="btn btn-outline-primary btn-sm" href="/medicine.php?id=<?= (int)$medicine['id'] ?>">View</a>
                                    <?php if ($availability['can_buy']): ?>
                                        <a class="btn btn-primary btn-sm" href="/cart.php?action=add&id=<?= (int)$medicine['id'] ?>">Add</a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary btn-sm" disabled>Unavailable</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
