<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Identificar usuario 
if (!isset($_SESSION['email'])) {
    
    $_SESSION['email'] = 'guest_' . session_id() . '@buzon.local';
}
$user_email = $_SESSION['email'];

$post_id = (int)($_POST['post_id'] ?? 0);
if (!$post_id) {
    http_response_code(400); 
    echo json_encode(['ok' => false, 'message' => 'ID de publicación no válido.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id FROM likes WHERE post_id=:pid AND user_email=:email");
    $stmt->execute([':pid'=>$post_id, ':email'=>$user_email]);
    $like = $stmt->fetch();
    $is_liked = $like !== false;

    if (!$is_liked) {
        // Dar LIKE
        $pdo->prepare("INSERT INTO likes (post_id, user_email) VALUES (:pid, :email)")
            ->execute([':pid'=>$post_id, ':email'=>$user_email]);

        $pdo->prepare("UPDATE posts SET likes = likes + 1 WHERE id=:pid")
            ->execute([':pid'=>$post_id]);
    } else {
        // Quitar LIKE
        $pdo->prepare("DELETE FROM likes WHERE post_id=:pid AND user_email=:email")
            ->execute([':pid'=>$post_id, ':email'=>$user_email]);

        $pdo->prepare("UPDATE posts SET likes = likes - 1 WHERE id=:pid")
            ->execute([':pid'=>$post_id]);
    }

    $stmt_count = $pdo->prepare("SELECT likes FROM posts WHERE id=:pid");
    $stmt_count->execute([':pid' => $post_id]);
    $new_like_count = $stmt_count->fetchColumn();

    echo json_encode([
        'ok' => true,
        'likes' => (int)$new_like_count,
        'liked' => !$is_liked
    ]);

} catch (PDOException $e) {
    error_log("Error en like/unlike: " . $e->getMessage());
    http_response_code(500); 
    echo json_encode(['ok' => false, 'message' => 'Error interno del servidor.']);
}

exit;
