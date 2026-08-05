<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Login - RxSafeCheck';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND is_blocked = 0');
    $stmt->execute([$_POST['email'] ?? '']);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        redirect(isAdmin() ? '/admin/dashboard.php' : '/index.php');
    }
    $error = 'Invalid email or password.';
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('https://images.unsplash.com/photo-1631549916768-4119b2e5f926?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <div class="col-lg-7 animate-rise">
            <span class="badge bg-light text-primary mb-3">Secure account access</span>
            <h1 class="fw-bold">Login</h1>
            <p class="lead mb-0">Access orders, prescriptions, parcel tracking, and saved safety checks.</p>
        </div>
    </div>
</section>
<section class="section-band">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="checker-panel p-4">
                    <h2 class="fw-bold mb-3">Welcome Back</h2>
                    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <form method="post">
                        <label class="form-label">Email</label>
                        <input class="form-control mb-3" type="email" name="email" required>
                        <label class="form-label">Password</label>
                        <input class="form-control mb-3" type="password" name="password" required>
                        <button class="btn btn-primary w-100">Login</button>
                    </form>
                    <p class="text-muted small mt-3 mb-0">Demo: admin@RxSafeCheck.test / admin123 or user@RxSafeCheck.test / user123</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
