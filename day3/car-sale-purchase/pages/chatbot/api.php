<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/chatbot.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$input   = json_decode(file_get_contents('php://input'), true);
$message = $input['message'] ?? '';

$bot    = new DatabaseChatbot(db_connect());   // ← uses YOUR function
$result = $bot->ask($message);

echo json_encode($result);