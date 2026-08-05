<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'Prescription Upload - RxSafeCheck';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['prescription']) || $_FILES['prescription']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please choose a valid image or PDF.';
    } else {
        $allowed = ['image/jpeg', 'image/png', 'application/pdf'];
        if (!in_array($_FILES['prescription']['type'], $allowed, true)) {
            $error = 'Only JPG, PNG, and PDF files are allowed.';
        } else {
            $uploadDir = __DIR__ . '/uploads/prescriptions';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $extension = pathinfo($_FILES['prescription']['name'], PATHINFO_EXTENSION);
            $fileName = 'prescription_' . currentUser()['id'] . '_' . time() . '.' . $extension;
            $target = $uploadDir . '/' . $fileName;
            move_uploaded_file($_FILES['prescription']['tmp_name'], $target);
            $relativePath = '/uploads/prescriptions/' . $fileName;
            $stmt = $pdo->prepare('INSERT INTO prescriptions (user_id, file_path) VALUES (?, ?)');
            $stmt->execute([currentUser()['id'], $relativePath]);
            $message = 'Prescription uploaded. Admin approval is pending.';
        }
    }
}

$stmt = $pdo->prepare('SELECT * FROM prescriptions WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([currentUser()['id']]);
$prescriptions = $stmt->fetchAll();
$medicineStmt = $pdo->query('SELECT id, name, generic_name, stock, prescription_required FROM medicines ORDER BY name');
$ocrMedicines = $medicineStmt->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <div class="col-lg-7 animate-rise">
            <span class="badge bg-light text-primary mb-3">Prescription approval</span>
            <h1 class="fw-bold">Upload Prescription</h1>
            <p class="lead mb-0">Securely upload prescription images or PDFs for restricted medicines.</p>
        </div>
    </div>
</section>
<section class="section-band">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="checker-panel p-4">
                    <h2 class="fw-bold mb-3">Prescription File</h2>
                    <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
                    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <form method="post" enctype="multipart/form-data">
                        <input class="form-control mb-3" id="prescriptionFile" type="file" name="prescription" accept=".jpg,.jpeg,.png,.pdf" required>
                        <button class="btn btn-primary w-100">Upload</button>
                    </form>
                    <hr>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary" id="scanPrescriptionBtn" type="button">
                            <i class="bi bi-eye me-2"></i>Read Image & Find Medicines
                        </button>
                        <div class="progress d-none" id="ocrProgressWrap" role="progressbar" aria-label="OCR progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" id="ocrProgress" style="width: 10%">Scanning</div>
                        </div>
                        <p class="text-muted small mb-0">OCR works best on clear JPG or PNG prescription images. After scanning, detected medicines can be added to cart automatically.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="checker-panel p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <h3 class="fw-bold">AI Prescription Reader</h3>
                            <p class="text-muted mb-0">Detected medicine names from the prescription image will appear here.</p>
                        </div>
                        <span class="badge text-bg-info">OCR</span>
                    </div>
                    <div class="ocr-result-box mt-3" id="ocrTextBox">No image scanned yet.</div>
                    <form class="mt-3 d-none" id="detectedMedicineForm" method="post" action="/prescription-add-to-cart.php">
                        <h5 class="fw-bold">Detected Products</h5>
                        <div class="row g-2" id="detectedMedicineList"></div>
                        <button class="btn btn-primary mt-3"><i class="bi bi-cart-plus me-2"></i>Add Detected Medicines to Cart</button>
                    </form>
                    <div class="alert alert-warning mt-3 mb-0">
                        Always verify OCR results before checkout. Prescription medicines still require admin approval and doctor/pharmacist consultation.
                    </div>
                </div>
                <div class="table-responsive bg-white border rounded-3">
                    <table class="table mb-0">
                        <thead><tr><th>File</th><th>Status</th><th>Date</th></tr></thead>
                        <tbody>
                        <?php foreach ($prescriptions as $prescription): ?>
                            <tr>
                                <td><a href="<?= e($prescription['file_path']) ?>" target="_blank">View prescription</a></td>
                                <td><span class="badge text-bg-warning"><?= e($prescription['status']) ?></span></td>
                                <td><?= e($prescription['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$prescriptions): ?><tr><td colspan="3" class="text-center text-muted py-4">No uploads yet.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
<script>
    window.RxSafeCheckPrescriptionMedicines = <?= json_encode($ocrMedicines, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
