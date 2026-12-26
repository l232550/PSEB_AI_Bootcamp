<?php
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Dashboard';
$pdo = db_connect();

$totalCars = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$availableCars = $pdo->query("SELECT COUNT(*) FROM cars WHERE status='available'")->fetchColumn();
$soldCars = $pdo->query("SELECT COUNT(*) FROM cars WHERE status='sold'")->fetchColumn();
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

$recentSales = $pdo->query("
    SELECT s.id, s.selling_price, s.sale_date, s.payment_status,
           c.brand, c.model, cu.name AS customer_name
    FROM sales s
    JOIN cars c ON c.id = s.car_id
    JOIN customers cu ON cu.id = s.customer_id
    ORDER BY s.sale_date DESC, s.id DESC
    LIMIT 5
")->fetchAll();

$recentPurchases = $pdo->query("
    SELECT p.id, p.purchase_price, p.purchase_date, p.seller_name,
           c.brand, c.model
    FROM purchases p
    JOIN cars c ON c.id = p.car_id
    ORDER BY p.purchase_date DESC, p.id DESC
    LIMIT 5
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card bg-primary text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Total Cars</div>
                    <div class="fs-3 fw-bold"><?= $totalCars ?></div>
                </div>
                <i class="bi bi-car-front icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card bg-success text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Available</div>
                    <div class="fs-3 fw-bold"><?= $availableCars ?></div>
                </div>
                <i class="bi bi-check-circle icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card bg-warning text-dark p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Sold Cars</div>
                    <div class="fs-3 fw-bold"><?= $soldCars ?></div>
                </div>
                <i class="bi bi-tag icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card bg-info text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Customers</div>
                    <div class="fs-3 fw-bold"><?= $totalCustomers ?></div>
                </div>
                <i class="bi bi-people icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Recent Sales</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Car</th><th>Customer</th><th>Price</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php if (empty($recentSales)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">No sales yet.</td></tr>
                    <?php else: foreach ($recentSales as $s): ?>
                        <tr>
                            <td><?= e($s['brand'] . ' ' . $s['model']) ?></td>
                            <td><?= e($s['customer_name']) ?></td>
                            <td><?= e(money_format_currency($s['selling_price'])) ?></td>
                            <td><?= e(date('M d, Y', strtotime($s['sale_date']))) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Recent Purchases</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Car</th><th>Seller</th><th>Price</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php if (empty($recentPurchases)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">No purchases yet.</td></tr>
                    <?php else: foreach ($recentPurchases as $p): ?>
                        <tr>
                            <td><?= e($p['brand'] . ' ' . $p['model']) ?></td>
                            <td><?= e($p['seller_name']) ?></td>
                            <td><?= e(money_format_currency($p['purchase_price'])) ?></td>
                            <td><?= e(date('M d, Y', strtotime($p['purchase_date']))) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>