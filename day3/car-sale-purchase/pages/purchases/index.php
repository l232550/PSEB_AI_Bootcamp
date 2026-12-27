<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Purchases';
$pdo = db_connect();

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');

$where = [];
$params = [];
if ($from !== '') { $where[] = 'p.purchase_date >= ?'; $params[] = $from; }
if ($to !== '') { $where[] = 'p.purchase_date <= ?'; $params[] = $to; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM purchases p $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pg = paginate($total, $perPage, $page);

$sql = "SELECT p.*, c.brand, c.model, c.registration_number
        FROM purchases p JOIN cars c ON c.id = p.car_id
        $whereSql
        ORDER BY p.purchase_date DESC, p.id DESC
        LIMIT {$pg['perPage']} OFFSET {$pg['offset']}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$purchases = $stmt->fetchAll();

$queryForPagination = $_GET;
unset($queryForPagination['page']);

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Purchase Records</h5>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Record Purchase</a>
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
                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="index.php" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr><th>Date</th><th>Car</th><th>Reg No.</th><th>Seller</th><th>Purchase Price</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($purchases)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No purchase records found.</td></tr>
            <?php else: foreach ($purchases as $p): ?>
                <tr>
                    <td><?= e(date('M d, Y', strtotime($p['purchase_date']))) ?></td>
                    <td><?= e($p['brand'] . ' ' . $p['model']) ?></td>
                    <td><?= e($p['registration_number']) ?></td>
                    <td><?= e($p['seller_name']) ?></td>
                    <td><?= e(money_format_currency($p['purchase_price'])) ?></td>
                    <td class="text-end">
                        <a href="view.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?= render_pagination($pg['totalPages'], $pg['currentPage'], 'index.php', $queryForPagination) ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>