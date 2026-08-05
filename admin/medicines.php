<?php
require_once __DIR__ . '/_guard.php';
$pageTitle = 'Manage Medicines - RxSafeCheck';
$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$brands = $pdo->query('SELECT * FROM brands ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO medicines (category_id, brand_id, name, generic_name, disease, description, dosage, side_effects, price, stock, expiry_date, image_url, prescription_required) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $_POST['category_id'] ?: null,
        $_POST['brand_id'] ?: null,
        $_POST['name'],
        $_POST['generic_name'],
        $_POST['disease'],
        $_POST['description'],
        $_POST['dosage'],
        $_POST['side_effects'],
        $_POST['price'],
        $_POST['stock'],
        $_POST['expiry_date'],
        $_POST['image_url'],
        isset($_POST['prescription_required']) ? 1 : 0,
    ]);
    redirect('/admin/medicines.php');
}

if (($_GET['delete'] ?? '') !== '') {
    $stmt = $pdo->prepare('DELETE FROM medicines WHERE id = ?');
    $stmt->execute([(int)$_GET['delete']]);
    redirect('/admin/medicines.php');
}

$medicines = $pdo->query('SELECT m.*, c.name AS category_name, b.name AS brand_name FROM medicines m LEFT JOIN categories c ON c.id = m.category_id LEFT JOIN brands b ON b.id = m.brand_id ORDER BY m.name')->fetchAll();
require_once __DIR__ . '/_layout_start.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">Medicines</h1>
    <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addMedicine"><i class="bi bi-plus-lg me-2"></i>Add Medicine</button>
</div>
<div class="collapse mb-4" id="addMedicine">
    <form class="checker-panel p-4" method="post">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
            <div class="col-md-4"><label class="form-label">Generic</label><input class="form-control" name="generic_name"></div>
            <div class="col-md-4"><label class="form-label">Disease</label><input class="form-control" name="disease"></div>
            <div class="col-md-3"><label class="form-label">Category</label><select class="form-select" name="category_id"><option value="">None</option><?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>"><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><label class="form-label">Brand</label><select class="form-select" name="brand_id"><option value="">None</option><?php foreach ($brands as $brand): ?><option value="<?= (int)$brand['id'] ?>"><?= e($brand['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><label class="form-label">Price</label><input class="form-control" type="number" step="0.01" name="price" required></div>
            <div class="col-md-2"><label class="form-label">Stock</label><input class="form-control" type="number" name="stock" required></div>
            <div class="col-md-2"><label class="form-label">Expiry</label><input class="form-control" type="date" name="expiry_date"></div>
            <div class="col-md-6"><label class="form-label">Dosage</label><input class="form-control" name="dosage"></div>
            <div class="col-md-6"><label class="form-label">Image URL</label><input class="form-control" name="image_url"></div>
            <div class="col-md-6"><label class="form-label">Description</label><textarea class="form-control" name="description"></textarea></div>
            <div class="col-md-6"><label class="form-label">Side Effects</label><textarea class="form-control" name="side_effects"></textarea></div>
            <div class="col-12"><label class="form-check"><input class="form-check-input" type="checkbox" name="prescription_required"> Prescription required</label></div>
            <div class="col-12"><button class="btn btn-primary">Save Medicine</button></div>
        </div>
    </form>
</div>
<div class="table-responsive bg-white border rounded-3">
    <table class="table mb-0">
        <thead><tr><th>Name</th><th>Category</th><th>Brand</th><th>Price</th><th>Stock</th><th>Prescription</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($medicines as $medicine): ?>
            <tr>
                <td><?= e($medicine['name']) ?></td>
                <td><?= e($medicine['category_name']) ?></td>
                <td><?= e($medicine['brand_name']) ?></td>
                <td><?= money($medicine['price']) ?></td>
                <td><?= (int)$medicine['stock'] ?></td>
                <td><?= $medicine['prescription_required'] ? 'Yes' : 'No' ?></td>
                <td><a class="btn btn-sm btn-outline-danger" href="/admin/medicines.php?delete=<?= (int)$medicine['id'] ?>" onclick="return confirm('Delete medicine?')">Delete</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/_layout_end.php'; ?>
