<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//  Bloqueo de acceso
if (!isset($_SESSION['email'])) {
    http_response_code(401); 
    exit;
}

// Saneamiento y validación
$post_id = (int)($_POST['post_id'] ?? 0); 
$content = htmlspecialchars(trim($_POST['content'] ?? ''), ENT_QUOTES, 'UTF-8');
$current_email = $_SESSION['email'];

if ($post_id <= 0 || $content === '') {
    http_response_code(400); 
    exit;
}

// SEGURIDAD: Verificar que el usuario sea el autor y actualizar
$upd = $pdo->prepare("
    UPDATE posts 
    SET content = :ct 
    WHERE id = :id AND author_email = :ae
");
$upd->execute([
    ':ct' => $content, 
    ':id' => $post_id,
    ':ae' => $current_email 
]);

if ($upd->rowCount() === 0) {
    http_response_code(403); 
} else {
    http_response_code(204); 
}

exit;