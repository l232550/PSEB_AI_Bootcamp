<?php
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Settings';
$pdo = db_connect();

$keys = ['dealership_name', 'dealership_address', 'dealership_phone', 'dealership_email', 'currency_symbol'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($keys as $k) {
        $val = trim($_POST[$k] ?? '');
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
                               ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->execute([$k, $val]);
    }
    set_flash('success', 'Settings saved successfully.');
    redirect('settings.php');
}

$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
$settings = [];
foreach ($stmt->fetchAll() as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Dealership Settings</h5>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Dealership Name</label>
                <input type="text" name="dealership_name" class="form-control" value="<?= e($settings['dealership_name'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="dealership_phone" class="form-control" value="<?= e($settings['dealership_phone'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="dealership_email" class="form-control" value="<?= e($settings['dealership_email'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Currency Symbol</label>
                <input type="text" name="currency_symbol" class="form-control" value="<?= e($settings['currency_symbol'] ?? '$') ?>" maxlength="5">
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="dealership_address" class="form-control" rows="2"><?= e($settings['dealership_address'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Save Settings</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>