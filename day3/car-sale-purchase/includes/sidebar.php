<nav class="sidebar bg-dark text-white" id="sidebar">
    <div class="sidebar-brand p-3 border-bottom border-secondary">
        <a href="<?= BASE_URL ?>/pages/dashboard.php" class="text-white text-decoration-none fw-bold fs-5">
            <i class="bi bi-car-front-fill me-2"></i>AutoMax
        </a>
    </div>
    <ul class="nav flex-column p-2">
        <li class="nav-item">
            <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/dashboard.php">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white <?= strpos($_SERVER['PHP_SELF'], '/cars/') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/cars/index.php">
                <i class="bi bi-car-front me-2"></i>Cars
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white <?= strpos($_SERVER['PHP_SELF'], '/purchases/') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/purchases/index.php">
                <i class="bi bi-cart-plus me-2"></i>Purchases
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white <?= strpos($_SERVER['PHP_SELF'], '/sales/') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/sales/index.php">
                <i class="bi bi-cash-coin me-2"></i>Sales
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white <?= strpos($_SERVER['PHP_SELF'], '/customers/') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/customers/index.php">
                <i class="bi bi-people me-2"></i>Customers
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white <?= strpos($_SERVER['PHP_SELF'], '/reports/') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/reports/sales.php">
                <i class="bi bi-bar-chart me-2"></i>Reports
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/settings.php">
                <i class="bi bi-gear me-2"></i>Settings
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white <?= strpos($_SERVER['PHP_SELF'], '/chatbot/') !== false ? 'active' : '' ?>"
            href="<?= BASE_URL ?>/pages/chatbot/index.php">
                <i class="bi bi-robot me-2"></i>Chatbot
            </a>
        </li>
        <li class="nav-item mt-3">
            <a class="nav-link text-danger" href="<?= BASE_URL ?>/auth/logout.php">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
        </li>
    </ul>
</nav>