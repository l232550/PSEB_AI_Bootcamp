<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Record Purchase';
$pdo = db_connect();
$errors = [];

// Available cars (not already purchased? we allow multiple purchases for simplicity, but focus on available cars without purchase)
$cars = $pdo->query("SELECT id, brand, model, registration_number, price FROM cars WHERE status='available' ORDER BY brand, model")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carId = (int)($_POST['car_id'] ?? 0);
    $sellerName = trim($_POST['seller_name'] ?? '');
    $sellerPhone = trim($_POST['seller_phone'] ?? '');
    $sellerAddress = trim($_POST['seller_address'] ?? '');
    $price = (float)($_POST['purchase_price'] ?? 0);
    $date = $_POST['purchase_date'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if ($carId <= 0) $errors[] = 'Please select a car.';
    if ($sellerName === '') $errors[] = 'Seller name is required.';
    if ($price <= 0) $errors[] = 'Purchase price must be greater than zero.';
    if ($date === '') $errors[] = 'Purchase date is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO purchases (car_id, seller_name, seller_phone, seller_address, purchase_price, purchase_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$carId, $sellerName, $sellerPhone, $sellerAddress, $price, $date, $notes]);
        set_flash('success', 'Purchase recorded successfully.');
        redirect('index.php');
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Record Purchase</h5>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Car *</label>
                <select name="car_id" class="form-select" required>
                    <option value="">-- Select Car --</option>
                    <?php foreach ($cars as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (int)($_POST['car_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>>
                            <?= e($c['brand'] . ' ' . $c['model'] . ' (' . $c['registration_number'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Only available cars are listed.</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Purchase Date *</label>
                <input type="date" name="purchase_date" class="form-control" value="<?= e($_POST['purchase_date'] ?? date('Y-m-d')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Seller Name *</label>
                <input type="text" name="seller_name" class="form-control" value="<?= e($_POST['seller_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Seller Phone</label>
                <input type="text" name="seller_phone" class="form-control" value="<?= e($_POST['seller_phone'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Seller Address</label>
                <textarea name="seller_address" class="form-control" rows="2"><?= e($_POST['seller_address'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Purchase Price *</label>
                <input type="number" step="0.01" name="purchase_price" class="form-control" value="<?= e($_POST['purchase_price'] ?? '') ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2"><?= e($_POST['notes'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Save Purchase</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>