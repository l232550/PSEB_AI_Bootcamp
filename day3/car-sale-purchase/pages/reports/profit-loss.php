<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Profit / Loss Report';
$pdo = db_connect();

$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$where = [];
$params = [];
if ($from !== '') { $where[] = 's.sale_date >= ?'; $params[] = $from; }
if ($to !== '') { $where[] = 's.sale_date <= ?'; $params[] = $to; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Sales with matching purchase price (latest purchase for that car)
$sql = "SELECT s.id, s.selling_price, s.sale_date, c.brand, c.model, c.registration_number,
               (SELECT p.purchase_price FROM purchases p WHERE p.car_id = s.car_id ORDER BY p.purchase_date DESC LIMIT 1) AS purchase_price
        FROM sales s
        JOIN cars c ON c.id = s.car_id
        $whereSql
        ORDER BY s.sale_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$totalProfit = 0;
$totalRevenue = 0;
$totalCost = 0;
foreach ($rows as $r) {
    $sell = (float)$r['selling_price'];
    $buy = (float)($r['purchase_price'] ?? 0);
    $profit = $sell - $buy;
    $r['profit'] = $profit;
    $totalProfit += $profit;
    $totalRevenue += $sell;
    $totalCost += $buy;
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Profit / Loss Report</h5>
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
                <a href="profit-loss.php" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted">Total Revenue</div>
            <div class="fs-4 fw-bold"><?= e(money_format_currency($totalRevenue)) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="small text-muted">Total Cost</div>
            <div class="fs-4 fw-bold"><?= e(money_format_currency($totalCost)) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 <?= $totalProfit >= 0 ? 'border-start border-success border-4' : 'border-start border-danger border-4' ?>">
            <div class="small text-muted">Net Profit / Loss</div>
            <div class="fs-4 fw-bold <?= $totalProfit >= 0 ? 'text-success' : 'text-danger' ?>">
                <?= e(money_format_currency($totalProfit)) ?>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr><th>Date</th><th>Car</th><th>Selling Price</th><th>Purchase Cost</th><th>Profit / Loss</th></tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No sales found for the selected period.</td></tr>
            <?php else: foreach ($rows as $r): ?>
                <tr>
                    <td><?= e(date('M d, Y', strtotime($r['sale_date']))) ?></td>
                    <td><?= e($r['brand'] . ' ' . $r['model']) ?></td>
                    <td><?= e(money_format_currency($r['selling_price'])) ?></td>
                    <td><?= e($r['purchase_price'] !== null ? money_format_currency($r['purchase_price']) : '—') ?></td>
                    <td class="<?= $r['profit'] >= 0 ? 'text-success' : 'text-danger' ?> fw-semibold">
                        <?= e(money_format_currency($r['profit'])) ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>