<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Register - RxSafeCheck';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (strlen($_POST['password'] ?? '') < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([
                $_POST['name'],
                $_POST['email'],
                password_hash($_POST['password'], PASSWORD_DEFAULT),
                $_POST['phone'] ?? null,
                $_POST['address'] ?? null,
            ]);
            redirect('/login.php');
        } catch (PDOException $e) {
            $error = 'This email is already registered.';
        }
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <div class="col-lg-7 animate-rise">
            <span class="badge bg-light text-primary mb-3">Create patient profile</span>
            <h1 class="fw-bold">Register</h1>
            <p class="lead mb-0">Create your pharmacy account to order medicines and manage prescriptions safely.</p>
        </div>
    </div>
</section>
<section class="section-band">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="checker-panel p-4">
                    <h2 class="fw-bold mb-3">Create Account</h2>
                    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <form method="post">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
                            <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
                            <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone"></div>
                            <div class="col-md-6"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
                            <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address" rows="3"></textarea></div>
                            <div class="col-12"><button class="btn btn-primary w-100">Register</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
