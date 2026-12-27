<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Purchase Details';
$pdo = db_connect();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, c.brand, c.model, c.registration_number, c.year, c.image
                       FROM purchases p JOIN cars c ON c.id = p.car_id WHERE p.id = ?");
$stmt->execute([$id]);
$purchase = $stmt->fetch();
if (!$purchase) {
    set_flash('danger', 'Purchase not found.');
    redirect('index.php');
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Purchase Details</h5>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4 text-center">
                <?php if ($purchase['image']): ?>
                    <img src="<?= UPLOAD_URL . e($purchase['image']) ?>" class="car-detail-img" alt="">
                <?php else: ?>
                    <div class="text-muted py-5"><i class="bi bi-image fs-1"></i></div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <h5><?= e($purchase['brand'] . ' ' . $purchase['model']) ?> (<?= e($purchase['year']) ?>)</h5>
                <p class="text-muted">Reg: <?= e($purchase['registration_number']) ?></p>
                <hr>
                <div class="row g-2">
                    <div class="col-6"><strong>Seller:</strong> <?= e($purchase['seller_name']) ?></div>
                    <div class="col-6"><strong>Phone:</strong> <?= e($purchase['seller_phone']) ?></div>
                    <div class="col-12"><strong>Address:</strong> <?= e($purchase['seller_address']) ?></div>
                    <div class="col-6"><strong>Purchase Price:</strong> <?= e(money_format_currency($purchase['purchase_price'])) ?></div>
                    <div class="col-6"><strong>Purchase Date:</strong> <?= e(date('M d, Y', strtotime($purchase['purchase_date']))) ?></div>
                    <div class="col-12"><strong>Notes:</strong> <?= nl2br(e($purchase['notes'])) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>