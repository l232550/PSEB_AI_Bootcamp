<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Add Car';
$pdo = db_connect();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $reg = trim($_POST['registration_number'] ?? '');
    $year = (int)($_POST['year'] ?? 0);
    $mileage = (int)($_POST['mileage'] ?? 0);
    $fuel = $_POST['fuel_type'] ?? 'Petrol';
    $trans = $_POST['transmission'] ?? 'Manual';
    $color = trim($_POST['color'] ?? '');
    $condition = $_POST['condition_type'] ?? 'Used';
    $price = (float)($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'available';

    if ($brand === '') $errors[] = 'Brand is required.';
    if ($model === '') $errors[] = 'Model is required.';
    if ($reg === '') $errors[] = 'Registration number is required.';
    if ($year < 1900 || $year > (int)date('Y') + 1) $errors[] = 'Valid year is required.';
    if ($price <= 0) $errors[] = 'Price must be greater than zero.';

    $imageFile = null;
    if (empty($errors)) {
        // Check duplicate reg
        $chk = $pdo->prepare('SELECT id FROM cars WHERE registration_number = ?');
        $chk->execute([$reg]);
        if ($chk->fetch()) {
            $errors[] = 'Registration number already exists.';
        }
    }

    if (empty($errors)) {
        $imgErr = null;
        $imageFile = upload_car_image($_FILES['image'] ?? [], $imgErr);
        if ($imageFile === false) {
            $errors[] = $imgErr;
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO cars (brand, model, registration_number, year, mileage, fuel_type, transmission, color, condition_type, price, description, image, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$brand, $model, $reg, $year, $mileage, $fuel, $trans, $color, $condition, $price, $description, $imageFile, $status]);
        set_flash('success', 'Car added successfully.');
        redirect('index.php');
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Add New Car</h5>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Brand *</label>
                <input type="text" name="brand" class="form-control" value="<?= e($_POST['brand'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Model *</label>
                <input type="text" name="model" class="form-control" value="<?= e($_POST['model'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Registration Number *</label>
                <input type="text" name="registration_number" class="form-control" value="<?= e($_POST['registration_number'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Year *</label>
                <input type="number" name="year" class="form-control" value="<?= e($_POST['year'] ?? date('Y')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Mileage</label>
                <input type="number" name="mileage" class="form-control" value="<?= e($_POST['mileage'] ?? 0) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Fuel Type</label>
                <select name="fuel_type" class="form-select">
                    <?php foreach (['Petrol','Diesel','Electric','Hybrid','CNG'] as $f): ?>
                        <option value="<?= $f ?>" <?= ($_POST['fuel_type'] ?? '') === $f ? 'selected' : '' ?>><?= $f ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Transmission</label>
                <select name="transmission" class="form-select">
                    <option value="Manual" <?= ($_POST['transmission'] ?? '') === 'Manual' ? 'selected' : '' ?>>Manual</option>
                    <option value="Automatic" <?= ($_POST['transmission'] ?? '') === 'Automatic' ? 'selected' : '' ?>>Automatic</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Color</label>
                <input type="text" name="color" class="form-control" value="<?= e($_POST['color'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Condition</label>
                <select name="condition_type" class="form-select">
                    <option value="New" <?= ($_POST['condition_type'] ?? '') === 'New' ? 'selected' : '' ?>>New</option>
                    <option value="Used" <?= ($_POST['condition_type'] ?? '') === 'Used' ? 'selected' : '' ?>>Used</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Price *</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= e($_POST['price'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="available" <?= ($_POST['status'] ?? '') === 'available' ? 'selected' : '' ?>>Available</option>
                    <option value="sold" <?= ($_POST['status'] ?? '') === 'sold' ? 'selected' : '' ?>>Sold</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= e($_POST['description'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Car Image</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <img id="imagePreview" src="" class="car-detail-img" style="display:none;max-height:120px;" alt="Preview">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Save Car</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>