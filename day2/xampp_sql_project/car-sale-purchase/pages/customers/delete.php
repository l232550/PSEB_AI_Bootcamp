<?php
require_once __DIR__ . '/../../includes/auth.php';
$pdo = db_connect();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id FROM customers WHERE id = ?');
$stmt->execute([$id]);
if ($stmt->fetch()) {
    $del = $pdo->prepare('DELETE FROM customers WHERE id = ?');
    $del->execute([$id]);
    set_flash('success', 'Customer deleted successfully.');
} else {
    set_flash('danger', 'Customer not found.');
}
redirect('index.php');