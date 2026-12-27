<?php
require_once __DIR__ . '/../../includes/auth.php';
$pdo = db_connect();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT image FROM cars WHERE id = ?');
$stmt->execute([$id]);
$car = $stmt->fetch();

if ($car) {
    if ($car['image']) delete_car_image($car['image']);
    $del = $pdo->prepare('DELETE FROM cars WHERE id = ?');
    $del->execute([$id]);
    set_flash('success', 'Car deleted successfully.');
} else {
    set_flash('danger', 'Car not found.');
}
redirect('index.php');