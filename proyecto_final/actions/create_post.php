<?php
require_once __DIR__ . '/../config/db.php';



if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. SEGURIDAD: Bloqueo de visitantes y carga de identidad CONFIABLE
if (!isset($_SESSION['user_id'], $_SESSION['email'], $_SESSION['name'])) {
    header('Location: ../index.php'); 
    exit;
}

$author_name  = $_SESSION['name']; 
$author_email = $_SESSION['email'];
$user_id      = $_SESSION['user_id'];

// 2. Obtener, validar y sanear Contenido
$content = trim($_POST['content'] ?? '');
$csrf_token = $_POST['csrf_token'] ?? '';

if (empty($content) || $csrf_token !== ($_SESSION['csrf_token'] ?? '')) {
    $_SESSION['message'] = "Contenido no válido o error de seguridad.";
    header('Location: ../dashboard.php');
    exit;
}

// Saneamiento de XSS
$content = htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); 

// 3. Insertar publicación
$ins = $pdo->prepare("
    INSERT INTO posts (user_id, author_name, author_email, content) 
    VALUES (:uid, :an, :ae, :ct)
");
$ins->execute([
    ':uid' => $user_id,
    ':an'  => $author_name,
    ':ae'  => $author_email,
    ':ct'  => $content
]);

header('Location: ../dashboard.php');
exit;