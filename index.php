<?php
require_once __DIR__ . '/config/database.php';
$pageTitle = 'RxSafeCheck - Online Pharmacy & Drug Checker';

$featured = $pdo->query('SELECT m.*, c.name AS category_name FROM medicines m LEFT JOIN categories c ON c.id = m.category_id ORDER BY m.created_at DESC LIMIT 4')->fetchAll();
$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section id="homeSlider" class="carousel slide carousel-fade hero" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1600&q=80')">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-7 animate-rise">
                            <span class="badge bg-light text-primary mb-3">Smart pharmacy care</span>
                            <h1 class="fw-bold mb-3">RxSafeCheck online pharmacy and drug interaction checker</h1>
                            <p class="lead mb-4">Order medicines, upload prescriptions, and check unsafe medicine combinations before checkout.</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="/shop.php" class="btn btn-light btn-lg"><i class="bi bi-bag-check me-2"></i>Shop Medicines</a>
                                <a href="/checker.php" class="btn btn-outline-light btn-lg"><i class="bi bi-shield-exclamation me-2"></i>Check Interactions</a>
                            </div>
                        </div>
                        <div class="col-lg-4 offset-lg-1 d-none d-lg-block animate-rise animate-delay-1">
                            <div class="vstack gap-3">
                                <div class="hero-stat"><strong>24/7</strong><br>Medicine ordering</div>
                                <div class="hero-stat"><strong>4 levels</strong><br>Severe, moderate, mild, safe</div>
                                <div class="hero-stat"><strong>Fast</strong><br>Prescription approval flow</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1600&q=80')">
                <div class="container">
                    <div class="col-lg-7 animate-rise">
                        <span class="badge bg-light text-success mb-3">Prescription medicines</span>
                        <h1 class="fw-bold mb-3">Upload prescriptions and get approval before delivery</h1>
                        <p class="lead mb-4">Restricted medicines stay controlled with admin review, order status, and prescription history.</p>
                        <a href="/prescription-upload.php" class="btn btn-light btn-lg"><i class="bi bi-file-earmark-medical me-2"></i>Upload Prescription</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1550572017-edd951aa8f72?auto=format&fit=crop&w=1600&q=80')">
                <div class="container">
                    <div class="col-lg-7 animate-rise">
                        <span class="badge bg-light text-primary mb-3">Parcel tracking</span>
                        <h1 class="fw-bold mb-3">Track your medicine order from pending to delivered</h1>
                        <p class="lead mb-4">Customers can enter an order number and view the current parcel stage instantly.</p>
                        <a href="/tracking.php" class="btn btn-light btn-lg"><i class="bi bi-truck me-2"></i>Track Parcel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</section>

<section class="section-band bg-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-xl-3 animate-rise">
                <div class="service-tile">
                    <span class="service-icon"><i class="bi bi-capsule"></i></span>
                    <h5 class="mt-3">Online Medicine Shop</h5>
                    <p class="text-muted mb-0">Browse, filter, compare stock, and add medicine to cart quickly.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 animate-rise animate-delay-1">
                <div class="service-tile">
                    <span class="service-icon"><i class="bi bi-shield-check"></i></span>
                    <h5 class="mt-3">Drug Safety Check</h5>
                    <p class="text-muted mb-0">Compare combinations before purchase with severity warnings.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 animate-rise animate-delay-2">
                <div class="service-tile">
                    <span class="service-icon"><i class="bi bi-robot"></i></span>
                    <h5 class="mt-3">AI Symptom Helper</h5>
                    <p class="text-muted mb-0">Get quick OTC guidance for common symptoms like fever or allergy.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-3 animate-rise animate-delay-2">
                <div class="service-tile">
                    <span class="service-icon"><i class="bi bi-truck"></i></span>
                    <h5 class="mt-3">Parcel Tracking</h5>
                    <p class="text-muted mb-0">Track pending, confirmed, shipped, delivered, or cancelled orders.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="video-band">
    <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=1600&q=80">
        <source src="https://videos.pexels.com/video-files/7515939/7515939-uhd_2560_1440_25fps.mp4" type="video/mp4">
    </video>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 animate-rise">
                <span class="badge bg-light text-primary mb-3">Professional pharmacy workflow</span>
                <h2 class="display-5 fw-bold">Order smarter with live safety checks before checkout</h2>
                <p class="lead mb-4">RxSafeCheck combines medicine browsing, prescription control, interaction warnings, AI symptom guidance, and parcel tracking in one pharmacy experience.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="/shop.php" class="btn btn-light btn-lg"><i class="bi bi-bag-plus me-2"></i>Start Shopping</a>
                    <a href="/tracking.php" class="btn btn-outline-light btn-lg"><i class="bi bi-truck me-2"></i>Track Parcel</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-band bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold">Medicine Categories</h2>
                <p class="text-muted mb-0">Browse by treatment area and common pharmacy needs.</p>
            </div>
            <a href="/shop.php" class="btn btn-outline-primary">View Shop</a>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $category): ?>
                <div class="col-md-6 col-lg-3">
                    <a class="dashboard-card p-4 d-block text-decoration-none text-dark" href="/shop.php?category=<?= (int)$category['id'] ?>">
                        <i class="bi bi-capsule fs-2 text-primary"></i>
                        <h5 class="mt-3"><?= e($category['name']) ?></h5>
                        <p class="text-muted mb-0"><?= e($category['description']) ?></p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-band">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold">Featured Medicines</h2>
                <p class="text-muted mb-0">Popular medicines with stock and prescription status.</p>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $medicine): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="medicine-card">
                        <img src="<?= e($medicine['image_url']) ?>" alt="<?= e($medicine['name']) ?>">
                        <div class="p-3">
                            <span class="badge text-bg-light"><?= e($medicine['category_name']) ?></span>
                            <h5 class="mt-2"><?= e($medicine['name']) ?></h5>
                            <p class="text-muted small"><?= e($medicine['generic_name']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <strong><?= money($medicine['price']) ?></strong>
                                <a class="btn btn-sm btn-primary" href="/medicine.php?id=<?= (int)$medicine['id'] ?>">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-band bg-white">
    <div class="container">
        <div class="checker-panel p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2 class="fw-bold">Smart Drug Interaction Checker</h2>
                    <p class="text-muted mb-0">Compare multiple medicines and get clear severity levels, warnings, side effects, recommendations, and alternatives.</p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="/checker.php" class="btn btn-primary btn-lg"><i class="bi bi-search-heart me-2"></i>Open Checker</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
