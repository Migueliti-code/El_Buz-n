<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// usuario y modo visitante
$current_email = $_SESSION['email'] ?? null;
$isVisitor = empty($current_email);

// SEGURIDAD: Whitelist para Ordenamiento
$valid_orders = [
    'recent' => 'created_at DESC',
    'likes'  => 'likes DESC, created_at DESC'
];
$order = $_GET['order'] ?? 'recent';
$order_sql = $valid_orders[$order] ?? $valid_orders['recent']; // Usar valor seguro

// Obtener publicaciones
$stmt = $pdo->prepare("SELECT * FROM posts ORDER BY $order_sql");
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);


foreach($posts as $p){
    $id = htmlspecialchars($p['id']); 
    
    $content = htmlspecialchars($p['content'], ENT_QUOTES, 'UTF-8');
    $author = htmlspecialchars($p['author_name'], ENT_QUOTES, 'UTF-8');
    $created = date("d/m/Y H:i", strtotime($p['created_at']));
    $likes = (int)$p['likes'];

    
    $isOwner = (!$isVisitor && $current_email === $p['author_email']);

    echo "<div class='post post-card' data-id='{$id}'>";
    echo "  <div class='post-header'>";
    echo "    <strong>{$author}</strong>";
    if($isOwner){
        echo '<div class="post-actions">';
        //editar y eliminar
        echo '<button class="edit-btn" data-id="'.$id.'">Editar</button>';
        echo '<button class="delete-btn" data-id="'.$id.'">Eliminar</button>';
        echo '</div>';
    }
    echo '  </div>';
    echo "  <p class='post-content post-body'>{$content}</p>";
    echo "  <div class='post-footer'>";
    echo "    <span class='post-date'>{$created}</span>";
    //me gusta
    echo "      <button class='like-btn' data-id='{$id}'>Me gusta</button>";
    echo "      <span class='likes-count' data-id='{$id}'>{$likes} ❤</span>";
    echo '  </div>';
    echo '</div>';
}
?>