<?php
// Common helper functions

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function is_logged_in() {
    return isset($_SESSION['admin_id']);
}

function require_login() {
    if (!is_logged_in()) {
        redirect(BASE_URL . '/auth/login.php');
    }
}

function current_admin_name() {
    return $_SESSION['admin_name'] ?? 'Admin';
}

function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function money_format_currency($amount) {
    $pdo = db_connect();
    $stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key='currency_symbol'");
    $sym = $stmt->fetchColumn() ?: '$';
    return $sym . number_format((float)$amount, 2);
}

function upload_car_image(array $file, ?string &$error = null) {
    if (empty($file['name'])) {
        return null; // no file uploaded
    }
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        $error = 'Invalid image type. Allowed: ' . implode(', ', $allowed);
        return false;
    }
    if ($file['size'] > 3 * 1024 * 1024) {
        $error = 'Image too large (max 3 MB).';
        return false;
    }
    if (!is_dir(UPLOAD_DIR)) {
        @mkdir(UPLOAD_DIR, 0775, true);
    }
    $filename = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = UPLOAD_DIR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $error = 'Failed to move uploaded file.';
        return false;
    }
    return $filename;
}

function delete_car_image(?string $filename) {
    if ($filename && file_exists(UPLOAD_DIR . $filename)) {
        @unlink(UPLOAD_DIR . $filename);
    }
}

function paginate(int $total, int $perPage, int $currentPage): array {
    $totalPages = max(1, (int)ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return ['totalPages' => $totalPages, 'currentPage' => $currentPage, 'offset' => $offset, 'perPage' => $perPage];
}

function render_pagination(int $totalPages, int $currentPage, string $baseUrl, array $query = []): string {
    if ($totalPages <= 1) return '';
    $out = '<nav aria-label="Pagination"><ul class="pagination justify-content-center">';
    $prevDisabled = $currentPage <= 1 ? ' disabled' : '';
    $out .= '<li class="page-item' . $prevDisabled . '"><a class="page-link" href="' . e($baseUrl . '?' . http_build_query(array_merge($query, ['page' => max(1, $currentPage - 1)]))) . '">&laquo;</a></li>';
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($totalPages > 7 && $i > 2 && $i < $totalPages - 1 && abs($i - $currentPage) > 1) {
            if ($i == 3) $out .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            continue;
        }
        $active = $i === $currentPage ? ' active' : '';
        $out .= '<li class="page-item' . $active . '"><a class="page-link" href="' . e($baseUrl . '?' . http_build_query(array_merge($query, ['page' => $i]))) . '">' . $i . '</a></li>';
    }
    $nextDisabled = $currentPage >= $totalPages ? ' disabled' : '';
    $out .= '<li class="page-item' . $nextDisabled . '"><a class="page-link" href="' . e($baseUrl . '?' . http_build_query(array_merge($query, ['page' => min($totalPages, $currentPage + 1)]))) . '">&raquo;</a></li>';
    $out .= '</ul></nav>';
    return $out;
}