<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Customers';
$pdo = db_connect();

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$search = trim($_GET['search'] ?? '');

$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ?)';
    $like = '%' . $search . '%';
    $params = [$like, $like, $like];
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM customers $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pg = paginate($total, $perPage, $page);

$sql = "SELECT * FROM customers $whereSql ORDER BY created_at DESC LIMIT {$pg['perPage']} OFFSET {$pg['offset']}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();

$queryForPagination = $_GET;
unset($queryForPagination['page']);

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Customers</h5>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Customer</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Search by name, phone, email..." value="<?= e($search) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">Search</button>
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
            <tr><th>Name</th><th>Phone</th><th>Email</th><th>City</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($customers)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No customers found.</td></tr>
            <?php else: foreach ($customers as $c): ?>
                <tr>
                    <td><?= e($c['name']) ?></td>
                    <td><?= e($c['phone']) ?></td>
                    <td><?= e($c['email']) ?></td>
                    <td><?= e($c['city']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <a href="delete.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" data-confirm="Delete this customer? Their sales records will also be removed."><i class="bi bi-trash"></i></a>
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