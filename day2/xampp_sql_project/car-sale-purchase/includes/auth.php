<?php
require_once __DIR__ . '/../config/config.php';

// If not logged in, redirect to login
if (!is_logged_in()) {
    redirect(BASE_URL . '/auth/login.php');
}