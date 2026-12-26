<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Sales Report';
$pdo = db_connect();

$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$where = [];
$params = [];
if ($from !== '') { $where[] = 's.sale_date >= ?'; $params[] = $from; }
if ($to !== '') { $where[] = 's.sale_date <= ?'; $params[] = $to; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT s.*, c.brand, c.model, c.registration_number, cu.name AS customer_name
        FROM sales s JOIN cars c ON c.id = s.car_id JOIN customers cu ON cu.id = s.customer_id
        $whereSql
        ORDER BY s.sale_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sales = $stmt->fetchAll();

$totalRevenue = 0;
foreach ($sales as $s) $totalRevenue += (float)$s['selling_price'];

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Sales Report</h5>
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
                <a href="sales.php" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-info">
    <strong>Total Sales:</strong> <?= count($sales) ?> &nbsp; | &nbsp; <strong>Total Revenue:</strong> <?= e(money_format_currency($totalRevenue)) ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr><th>Date</th><th>Car</th><th>Customer</th><th>Selling Price</th><th>Payment</th></tr>
            </thead>
            <tbody>
            <?php if (empty($sales)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No sales found for the selected period.</td></tr>
            <?php else: foreach ($sales as $s): ?>
                <tr>
                    <td><?= e(date('M d, Y', strtotime($s['sale_date']))) ?></td>
                    <td><?= e($s['brand'] . ' ' . $s['model']) ?></td>
                    <td><?= e($s['customer_name']) ?></td>
                    <td><?= e(money_format_currency($s['selling_price'])) ?></td>
                    <td><?= e(ucfirst($s['payment_status'])) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>