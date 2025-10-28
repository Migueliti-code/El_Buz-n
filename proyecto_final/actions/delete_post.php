<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Bloqueo de acceso
if (!isset($_SESSION['email'])) {
    http_response_code(401); 
    exit;
}

$current_email = $_SESSION['email'];
$post_id = (int)($_POST['post_id'] ?? 0);

if (!$post_id) {
    http_response_code(400); 
    exit;
}

// 2. SEGURIDAD: Eliminación combinada con verificación de autoría 
$del = $pdo->prepare("
    DELETE FROM posts 
    WHERE id = :id AND author_email = :email
");
$del->execute([
    ':id' => $post_id,
    ':email' => $current_email
]);

if ($del->rowCount() > 0) {
    http_response_code(204); 
} else {
    http_response_code(403); }

exit;