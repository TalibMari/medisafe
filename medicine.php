<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT m.*, c.name AS category_name, b.name AS brand_name, b.manufacturer FROM medicines m LEFT JOIN categories c ON c.id = m.category_id LEFT JOIN brands b ON b.id = m.brand_id WHERE m.id = ?');
$stmt->execute([$id]);
$medicine = $stmt->fetch();
if (!$medicine) {
    http_response_code(404);
    die('Medicine not found');
}
$pageTitle = $medicine['name'] . ' - RxSafeCheck';
$availability = stockStatus($medicine['stock']);
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= e($medicine['image_url']) ?>')">
    <div class="container">
        <div class="col-lg-7 animate-rise">
            <span class="badge bg-light text-primary mb-3"><?= e($medicine['category_name']) ?></span>
            <h1 class="fw-bold"><?= e($medicine['name']) ?></h1>
            <p class="lead mb-0">Review dosage, side effects, availability, and interaction safety before adding to cart.</p>
        </div>
    </div>
</section>

<section class="section-band">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="product-visual">
                    <div class="product-image-wrap">
                        <img class="img-fluid rounded-3" src="<?= e($medicine['image_url']) ?>" alt="<?= e($medicine['name']) ?>">
                        <span class="badge text-bg-<?= e($availability['class']) ?> availability-badge"><?= e($availability['label']) ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <span class="badge text-bg-light"><?= e($medicine['category_name']) ?></span>
                <?php if ($medicine['prescription_required']): ?><span class="badge text-bg-warning">Prescription required</span><?php endif; ?>
                <h2 class="fw-bold mt-3"><?= e($medicine['name']) ?></h2>
                <p class="lead text-muted"><?= e($medicine['generic_name']) ?></p>
                <h3 class="text-primary"><?= money($medicine['price']) ?></h3>
                <p><?= e($medicine['description']) ?></p>
                <div class="product-meta my-3">
                    <div class="product-meta-item"><strong>Dosage</strong><br><?= e($medicine['dosage']) ?></div>
                    <div class="product-meta-item"><strong>Availability</strong><br><span class="badge text-bg-<?= e($availability['class']) ?>"><?= e($availability['label']) ?></span></div>
                    <div class="product-meta-item"><strong>Manufacturer</strong><br><?= e($medicine['manufacturer']) ?></div>
                    <div class="product-meta-item"><strong>Expiry</strong><br><?= e($medicine['expiry_date']) ?></div>
                </div>
                <div class="alert alert-info"><strong>Side effects:</strong> <?= e($medicine['side_effects']) ?></div>
                <?php if ($availability['can_buy']): ?>
                    <a class="btn btn-primary btn-lg" href="/cart.php?action=add&id=<?= (int)$medicine['id'] ?>"><i class="bi bi-cart-plus me-2"></i>Add to Cart</a>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg" disabled><i class="bi bi-cart-x me-2"></i>Out of Stock</button>
                <?php endif; ?>
                <a class="btn btn-outline-primary btn-lg" href="/checker.php?medicine[]=<?= (int)$medicine['id'] ?>">Check Interaction</a>
                <p class="text-muted mt-3 mb-0">Maximum cart quantity: <?= cartQuantityLimit($medicine['stock']) ?> units.</p>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
