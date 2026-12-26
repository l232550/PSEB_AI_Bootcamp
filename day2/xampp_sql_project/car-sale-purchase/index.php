<?php
require_once __DIR__ . '/config/config.php';
if (is_logged_in()) {
    redirect(BASE_URL . '/pages/dashboard.php');
}
redirect(BASE_URL . '/auth/login.php');