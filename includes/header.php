<?php
require_once __DIR__ . '/../includes/functions.php';
if (!defined('RxSafeCheck_OUTPUT_REWRITE')) {
    define('RxSafeCheck_OUTPUT_REWRITE', true);
    ob_start(function ($html) {
        $base = baseUrl();
        if ($base === '') {
            return $html;
        }

        return preg_replace_callback(
            '#\b(href|src|action)=(["\'])/([^"\']*)#i',
            function ($match) use ($base) {
                $current = '/' . $match[3];
                if (str_starts_with($current, $base . '/') || str_starts_with($current, $base . '?')) {
                    return $match[0];
                }

                return $match[1] . '=' . $match[2] . $base . $current;
            },
            $html
        );
    });
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'RxSafeCheck') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(url('/assets/img/rxsafecheck-favicon.svg')) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= e(url('/assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="<?= e(url('/index.php')) ?>">
            <img src="<?= e(url('/assets/img/rxsafecheck-logo.svg')) ?>" alt="RxSafeCheck" width="34" height="34">
            <span>RxSafeCheck</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/index.php')) ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/shop.php')) ?>">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/checker.php')) ?>">Drug Checker</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/tracking.php')) ?>">Track Parcel</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/prescription-upload.php')) ?>">Prescription</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/orders.php')) ?>">Orders</a></li>
                <?php if (isAdmin()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/admin/dashboard.php')) ?>">Admin</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-outline-primary position-relative" href="<?= e(url('/cart.php')) ?>" aria-label="Cart">
                    <i class="bi bi-cart3"></i>
                    <?php if (cartCount() > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= cartCount() ?></span>
                    <?php endif; ?>
                </a>
                <?php if (isLoggedIn()): ?>
                    <span class="small text-muted d-none d-md-inline"><?= e(currentUser()['name']) ?></span>
                    <a class="btn btn-primary" href="<?= e(url('/logout.php')) ?>">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-primary" href="<?= e(url('/login.php')) ?>">Login</a>
                    <a class="btn btn-primary" href="<?= e(url('/register.php')) ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<div class="quick-search bg-white border-bottom">
    <div class="container py-3">
        <form class="row g-2 align-items-center" action="<?= e(url('/shop.php')) ?>" method="get">
            <div class="col-lg-7">
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input class="form-control" name="q" placeholder="Search medicine, brand, disease or symptom">
                    <button class="btn btn-primary">Search</button>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a class="quick-pill" href="<?= e(url('/shop.php?category=1')) ?>"><i class="bi bi-capsule"></i>Pain Relief</a>
                    <a class="quick-pill" href="<?= e(url('/checker.php')) ?>"><i class="bi bi-shield-exclamation"></i>Interaction Check</a>
                    <a class="quick-pill" href="<?= e(url('/tracking.php')) ?>"><i class="bi bi-truck"></i>Track Order</a>
                </div>
            </div>
        </form>
    </div>
</div>
<main>
