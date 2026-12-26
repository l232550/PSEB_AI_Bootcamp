<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Purchase Report';
$pdo = db_connect();

$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$where = [];
$params = [];
if ($from !== '') { $where[] = 'p.purchase_date >= ?'; $params[] = $from; }
if ($to !== '') { $where[] = 'p.purchase_date <= ?'; $params[] = $to; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT p.*, c.brand, c.model, c.registration_number
        FROM purchases p JOIN cars c ON c.id = p.car_id
        $whereSql
        ORDER BY p.purchase_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$purchases = $stmt->fetchAll();

$totalCost = 0;
foreach ($purchases as $p) $totalCost += (float)$p['purchase_price'];

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Purchase Report</h5>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">From Date</label>
                <input type="date" name="from" class="form-control" value="<?= e($from) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">To Date</label>
                <input type="date" name="to" class="form-control" value="<?= e($to) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">Generate</button>
            </div>
            <div class="col-md-2">
                <a href="purchases.php" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-info">
    <strong>Total Purchases:</strong> <?= count($purchases) ?> &nbsp; | &nbsp; <strong>Total Cost:</strong> <?= e(money_format_currency($totalCost)) ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr><th>Date</th><th>Car</th><th>Seller</th><th>Purchase Price</th></tr>
            </thead>
            <tbody>
            <?php if (empty($purchases)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No purchases found for the selected period.</td></tr>
            <?php else: foreach ($purchases as $p): ?>
                <tr>
                    <td><?= e(date('M d, Y', strtotime($p['purchase_date']))) ?></td>
                    <td><?= e($p['brand'] . ' ' . $p['model']) ?></td>
                    <td><?= e($p['seller_name']) ?></td>
                    <td><?= e(money_format_currency($p['purchase_price'])) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>