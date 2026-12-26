<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Edit Car';
$pdo = db_connect();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM cars WHERE id = ?');
$stmt->execute([$id]);
$car = $stmt->fetch();
if (!$car) {
    set_flash('danger', 'Car not found.');
    redirect('index.php');
}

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

    if (empty($errors)) {
        $chk = $pdo->prepare('SELECT id FROM cars WHERE registration_number = ? AND id != ?');
        $chk->execute([$reg, $id]);
        if ($chk->fetch()) $errors[] = 'Registration number already exists.';
    }

    $newImage = null;
    if (empty($errors)) {
        $imgErr = null;
        $uploaded = upload_car_image($_FILES['image'] ?? [], $imgErr);
        if ($uploaded === false) {
            $errors[] = $imgErr;
        } elseif ($uploaded) {
            $newImage = $uploaded;
        }
    }

    if (empty($errors)) {
        $imageToSave = $newImage ?: $car['image'];
        $sql = "UPDATE cars SET brand=?, model=?, registration_number=?, year=?, mileage=?, fuel_type=?, transmission=?, color=?, condition_type=?, price=?, description=?, image=?, status=? WHERE id=?";
        $stmt2 = $pdo->prepare($sql);
        $stmt2->execute([$brand, $model, $reg, $year, $mileage, $fuel, $trans, $color, $condition, $price, $description, $imageToSave, $status, $id]);
        if ($newImage && $car['image']) {
            delete_car_image($car['image']);
        }
        set_flash('success', 'Car updated successfully.');
        redirect('index.php');
    }
    $car = array_merge($car, $_POST);
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Edit Car</h5>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Brand *</label>
                <input type="text" name="brand" class="form-control" value="<?= e($car['brand']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Model *</label>
                <input type="text" name="model" class="form-control" value="<?= e($car['model']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Registration Number *</label>
                <input type="text" name="registration_number" class="form-control" value="<?= e($car['registration_number']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Year *</label>
                <input type="number" name="year" class="form-control" value="<?= e($car['year']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Mileage</label>
                <input type="number" name="mileage" class="form-control" value="<?= e($car['mileage']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Fuel Type</label>
                <select name="fuel_type" class="form-select">
                    <?php foreach (['Petrol','Diesel','Electric','Hybrid','CNG'] as $f): ?>
                        <option value="<?= $f ?>" <?= $car['fuel_type'] === $f ? 'selected' : '' ?>><?= $f ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Transmission</label>
                <select name="transmission" class="form-select">
                    <option value="Manual" <?= $car['transmission'] === 'Manual' ? 'selected' : '' ?>>Manual</option>
                    <option value="Automatic" <?= $car['transmission'] === 'Automatic' ? 'selected' : '' ?>>Automatic</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Color</label>
                <input type="text" name="color" class="form-control" value="<?= e($car['color']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Condition</label>
                <select name="condition_type" class="form-select">
                    <option value="New" <?= $car['condition_type'] === 'New' ? 'selected' : '' ?>>New</option>
                    <option value="Used" <?= $car['condition_type'] === 'Used' ? 'selected' : '' ?>>Used</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Price *</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= e($car['price']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="available" <?= $car['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                    <option value="sold" <?= $car['status'] === 'sold' ? 'selected' : '' ?>>Sold</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= e($car['description']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Car Image (leave empty to keep current)</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <?php if (!empty($car['image'])): ?>
                    <img src="<?= UPLOAD_URL . e($car['image']) ?>" class="car-detail-img" style="max-height:120px;" alt="Current image">
                <?php endif; ?>
                <img id="imagePreview" src="" class="car-detail-img" style="display:none;max-height:120px;" alt="Preview">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update Car</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>