<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Car Details';
$pdo = db_connect();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM cars WHERE id = ?');
$stmt->execute([$id]);
$car = $stmt->fetch();
if (!$car) {
    set_flash('danger', 'Car not found.');
    redirect('index.php');
}

// Purchase info if any
$purchaseStmt = $pdo->prepare('SELECT * FROM purchases WHERE car_id = ? ORDER BY purchase_date DESC LIMIT 1');
$purchaseStmt->execute([$id]);
$purchase = $purchaseStmt->fetch();

// Sale info if any
$saleStmt = $pdo->prepare('SELECT s.*, cu.name AS customer_name FROM sales s JOIN customers cu ON cu.id = s.customer_id WHERE s.car_id = ? ORDER BY s.sale_date DESC LIMIT 1');
$saleStmt->execute([$id]);
$sale = $saleStmt->fetch();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Car Details</h5>
    <div>
        <a href="edit.php?id=<?= $car['id'] ?>" class="btn btn-outline-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <?php if ($car['image']): ?>
                    <img src="<?= UPLOAD_URL . e($car['image']) ?>" class="car-detail-img mb-3" alt="">
                <?php else: ?>
                    <div class="text-muted py-5"><i class="bi bi-image fs-1"></i><p>No image</p></div>
                <?php endif; ?>
                <h5 class="mb-1"><?= e($car['brand'] . ' ' . $car['model']) ?></h5>
                <p class="text-muted mb-2"><?= e($car['registration_number']) ?></p>
                <?php if ($car['status'] === 'available'): ?>
                    <span class="badge bg-success">Available</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Sold</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Specifications</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6"><strong>Year:</strong> <?= e($car['year']) ?></div>
                    <div class="col-6"><strong>Mileage:</strong> <?= e(number_format($car['mileage'])) ?> km</div>
                    <div class="col-6"><strong>Fuel Type:</strong> <?= e($car['fuel_type']) ?></div>
                    <div class="col-6"><strong>Transmission:</strong> <?= e($car['transmission']) ?></div>
                    <div class="col-6"><strong>Color:</strong> <?= e($car['color']) ?></div>
                    <div class="col-6"><strong>Condition:</strong> <?= e($car['condition_type']) ?></div>
                    <div class="col-12"><strong>Price:</strong> <?= e(money_format_currency($car['price'])) ?></div>
                    <div class="col-12"><strong>Description:</strong><br><?= nl2br(e($car['description'])) ?></div>
                </div>
            </div>
        </div>

        <?php if ($purchase): ?>
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Purchase Info</div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6"><strong>Seller:</strong> <?= e($purchase['seller_name']) ?></div>
                        <div class="col-6"><strong>Purchase Price:</strong> <?= e(money_format_currency($purchase['purchase_price'])) ?></div>
                        <div class="col-6"><strong>Date:</strong> <?= e(date('M d, Y', strtotime($purchase['purchase_date']))) ?></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($sale): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Sale Info</div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6"><strong>Customer:</strong> <?= e($sale['customer_name']) ?></div>
                        <div class="col-6"><strong>Selling Price:</strong> <?= e(money_format_currency($sale['selling_price'])) ?></div>
                        <div class="col-6"><strong>Date:</strong> <?= e(date('M d, Y', strtotime($sale['sale_date']))) ?></div>
                        <div class="col-6"><strong>Payment:</strong> <?= e(ucfirst($sale['payment_status'])) ?></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>