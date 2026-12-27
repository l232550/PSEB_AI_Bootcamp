<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Record Sale';
$pdo = db_connect();
$errors = [];

$cars = $pdo->query("SELECT id, brand, model, registration_number, price FROM cars WHERE status='available' ORDER BY brand, model")->fetchAll();
$customers = $pdo->query("SELECT id, name, phone FROM customers ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carId = (int)($_POST['car_id'] ?? 0);
    $customerId = (int)($_POST['customer_id'] ?? 0);
    $price = (float)($_POST['selling_price'] ?? 0);
    $date = $_POST['sale_date'] ?? '';
    $payment = $_POST['payment_status'] ?? 'pending';
    $notes = trim($_POST['notes'] ?? '');

    if ($carId <= 0) $errors[] = 'Please select a car.';
    if ($customerId <= 0) $errors[] = 'Please select a customer.';
    if ($price <= 0) $errors[] = 'Selling price must be greater than zero.';
    if ($date === '') $errors[] = 'Sale date is required.';

    if (empty($errors)) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO sales (car_id, customer_id, selling_price, sale_date, payment_status, notes) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$carId, $customerId, $price, $date, $payment, $notes]);

            // Mark car as sold
            $upd = $pdo->prepare("UPDATE cars SET status='sold' WHERE id = ?");
            $upd->execute([$carId]);

            $pdo->commit();
            set_flash('success', 'Sale recorded successfully.');
            redirect('index.php');
        } catch (Exception $ex) {
            $pdo->rollBack();
            $errors[] = 'Failed to record sale: ' . $ex->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Record Sale</h5>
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
                    <option value="">-- Select Available Car --</option>
                    <?php foreach ($cars as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (int)($_POST['car_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>>
                            <?= e($c['brand'] . ' ' . $c['model'] . ' (' . $c['registration_number'] . ')') ?> — <?= e(money_format_currency($c['price'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Customer *</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">-- Select Customer --</option>
                    <?php foreach ($customers as $cu): ?>
                        <option value="<?= $cu['id'] ?>" <?= (int)($_POST['customer_id'] ?? 0) === (int)$cu['id'] ? 'selected' : '' ?>>
                            <?= e($cu['name'] . ' (' . $cu['phone'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted"><a href="<?= BASE_URL ?>/pages/customers/add.php" target="_blank">Add new customer</a></small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Selling Price *</label>
                <input type="number" step="0.01" name="selling_price" class="form-control" value="<?= e($_POST['selling_price'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Sale Date *</label>
                <input type="date" name="sale_date" class="form-control" value="<?= e($_POST['sale_date'] ?? date('Y-m-d')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Payment Status</label>
                <select name="payment_status" class="form-select">
                    <option value="paid" <?= ($_POST['payment_status'] ?? '') === 'paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="pending" <?= ($_POST['payment_status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="partial" <?= ($_POST['payment_status'] ?? '') === 'partial' ? 'selected' : '' ?>>Partial</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2"><?= e($_POST['notes'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Save Sale</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>