<?php
require_once __DIR__ . '/../../includes/auth.php';
$pageTitle = 'Cars';
$pdo = db_connect();

$perPage = 8;
$page = max(1, (int)($_GET['page'] ?? 1));
$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$condition = $_GET['condition'] ?? '';
$brand = trim($_GET['brand'] ?? '');
$yearFrom = (int)($_GET['year_from'] ?? 0);
$yearTo = (int)($_GET['year_to'] ?? 0);
$priceFrom = (float)($_GET['price_from'] ?? 0);
$priceTo = (float)($_GET['price_to'] ?? 0);

$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(brand LIKE ? OR model LIKE ? OR registration_number LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($status !== '') { $where[] = 'status = ?'; $params[] = $status; }
if ($condition !== '') { $where[] = 'condition_type = ?'; $params[] = $condition; }
if ($brand !== '') { $where[] = 'brand LIKE ?'; $params[] = '%' . $brand . '%'; }
if ($yearFrom > 0) { $where[] = 'year >= ?'; $params[] = $yearFrom; }
if ($yearTo > 0) { $where[] = 'year <= ?'; $params[] = $yearTo; }
if ($priceFrom > 0) { $where[] = 'price >= ?'; $params[] = $priceFrom; }
if ($priceTo > 0) { $where[] = 'price <= ?'; $params[] = $priceTo; }

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM cars $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();

$pg = paginate($total, $perPage, $page);
$sql = "SELECT * FROM cars $whereSql ORDER BY created_at DESC LIMIT {$pg['perPage']} OFFSET {$pg['offset']}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

$queryForPagination = $_GET;
unset($queryForPagination['page']);

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Car Inventory</h5>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Car</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search brand, model, reg..." value="<?= e($search) ?>">
            </div>
            <div class="col-md-2">
                <input type="text" name="brand" class="form-control" placeholder="Brand" value="<?= e($brand) ?>">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="available" <?= $status === 'available' ? 'selected' : '' ?>>Available</option>
                    <option value="sold" <?= $status === 'sold' ? 'selected' : '' ?>>Sold</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="condition" class="form-select">
                    <option value="">All Conditions</option>
                    <option value="New" <?= $condition === 'New' ? 'selected' : '' ?>>New</option>
                    <option value="Used" <?= $condition === 'Used' ? 'selected' : '' ?>>Used</option>
                </select>
            </div>
            <div class="col-md-1">
                <input type="number" name="year_from" class="form-control" placeholder="Year ≥" value="<?= $yearFrom ?: '' ?>">
            </div>
            <div class="col-md-1">
                <input type="number" name="year_to" class="form-control" placeholder="Year ≤" value="<?= $yearTo ?: '' ?>">
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" name="price_from" class="form-control" placeholder="Price ≥" value="<?= $priceFrom ?: '' ?>">
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" name="price_to" class="form-control" placeholder="Price ≤" value="<?= $priceTo ?: '' ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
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
            <tr>
                <th>Image</th>
                <th>Brand / Model</th>
                <th>Reg No.</th>
                <th>Year</th>
                <th>Price</th>
                <th>Condition</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($cars)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No cars found.</td></tr>
            <?php else: foreach ($cars as $car): ?>
                <tr>
                    <td>
                        <?php if ($car['image']): ?>
                            <img src="<?= UPLOAD_URL . e($car['image']) ?>" class="car-img-thumb" alt="">
                        <?php else: ?>
                            <span class="text-muted"><i class="bi bi-image fs-4"></i></span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($car['brand'] . ' ' . $car['model']) ?></td>
                    <td><?= e($car['registration_number']) ?></td>
                    <td><?= e($car['year']) ?></td>
                    <td><?= e(money_format_currency($car['price'])) ?></td>
                    <td><?= e($car['condition_type']) ?></td>
                    <td>
                        <?php if ($car['status'] === 'available'): ?>
                            <span class="badge bg-success">Available</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Sold</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="view.php?id=<?= $car['id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        <a href="edit.php?id=<?= $car['id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <a href="delete.php?id=<?= $car['id'] ?>" class="btn btn-sm btn-outline-danger" data-confirm="Delete this car permanently?"><i class="bi bi-trash"></i></a>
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