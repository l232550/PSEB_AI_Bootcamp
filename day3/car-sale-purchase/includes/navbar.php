<nav class="navbar navbar-light bg-white border-bottom px-3 px-md-4">
    <div class="d-flex align-items-center">
        <button class="btn btn-outline-secondary d-lg-none me-2" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <span class="navbar-text fw-semibold"><?= isset($pageTitle) ? e($pageTitle) : 'Dashboard' ?></span>
    </div>
    <div class="d-flex align-items-center">
        <span class="text-muted me-3 d-none d-sm-inline">
            <i class="bi bi-person-circle me-1"></i><?= e(current_admin_name()) ?>
        </span>
    </div>
</nav>