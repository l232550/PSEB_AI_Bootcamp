<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Sale Details';
$pdo = db_connect();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT s.*, c.brand, c.model, c.registration_number, c.year, c.image, cu.name AS customer_name, cu.phone AS customer_phone, cu.email AS customer_email
                       FROM sales s
                       JOIN cars c ON c.id = s.car_id
                       JOIN customers cu ON cu.id = s.customer_id
                       WHERE s.id = ?");
$stmt->execute([$id]);
$sale = $stmt->fetch();
if (!$sale) {
    set_flash('danger', 'Sale not found.');
    redirect('index.php');
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Sale Details</h5>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4 text-center">
                <?php if ($sale['image']): ?>
                    <img src="<?= UPLOAD_URL . e($sale['image']) ?>" class="car-detail-img" alt="">
                <?php else: ?>
                    <div class="text-muted py-5"><i class="bi bi-image fs-1"></i></div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <h5><?= e($sale['brand'] . ' ' . $sale['model']) ?> (<?= e($sale['year']) ?>)</h5>
                <p class="text-muted">Reg: <?= e($sale['registration_number']) ?></p>
                <hr>
                <div class="row g-2">
                    <div class="col-6"><strong>Customer:</strong> <?= e($sale['customer_name']) ?></div>
                    <div class="col-6"><strong>Phone:</strong> <?= e($sale['customer_phone']) ?></div>
                    <div class="col-12"><strong>Email:</strong> <?= e($sale['customer_email']) ?></div>
                    <div class="col-6"><strong>Selling Price:</strong> <?= e(money_format_currency($sale['selling_price'])) ?></div>
                    <div class="col-6"><strong>Sale Date:</strong> <?= e(date('M d, Y', strtotime($sale['sale_date']))) ?></div>
                    <div class="col-6"><strong>Payment Status:</strong> <?= e(ucfirst($sale['payment_status'])) ?></div>
                    <div class="col-12"><strong>Notes:</strong> <?= nl2br(e($sale['notes'])) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>