<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Sales';
$pdo = db_connect();

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$status = $_GET['payment_status'] ?? '';

$where = [];
$params = [];
if ($from !== '') { $where[] = 's.sale_date >= ?'; $params[] = $from; }
if ($to !== '') { $where[] = 's.sale_date <= ?'; $params[] = $to; }
if ($status !== '') { $where[] = 's.payment_status = ?'; $params[] = $status; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM sales s $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pg = paginate($total, $perPage, $page);

$sql = "SELECT s.*, c.brand, c.model, c.registration_number, cu.name AS customer_name
        FROM sales s
        JOIN cars c ON c.id = s.car_id
        JOIN customers cu ON cu.id = s.customer_id
        $whereSql
        ORDER BY s.sale_date DESC, s.id DESC
        LIMIT {$pg['perPage']} OFFSET {$pg['offset']}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sales = $stmt->fetchAll();

$queryForPagination = $_GET;
unset($queryForPagination['page']);

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Sales Records</h5>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Record Sale</a>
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
                <label class="form-label small">Payment</label>
                <select name="payment_status" class="form-select">
                    <option value="">All</option>
                    <option value="paid" <?= $status === 'paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="partial" <?= $status === 'partial' ? 'selected' : '' ?>>Partial</option>
                </select>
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
            <tr><th>Date</th><th>Car</th><th>Customer</th><th>Selling Price</th><th>Payment</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($sales)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No sales records found.</td></tr>
            <?php else: foreach ($sales as $s): ?>
                <tr>
                    <td><?= e(date('M d, Y', strtotime($s['sale_date']))) ?></td>
                    <td><?= e($s['brand'] . ' ' . $s['model']) ?></td>
                    <td><?= e($s['customer_name']) ?></td>
                    <td><?= e(money_format_currency($s['selling_price'])) ?></td>
                    <td>
                        <?php
                        $colors = ['paid' => 'success', 'pending' => 'warning', 'partial' => 'info'];
                        $bg = $colors[$s['payment_status']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $bg ?>"><?= e(ucfirst($s['payment_status'])) ?></span>
                    </td>
                    <td class="text-end">
                        <a href="view.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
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