<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Obtener datos
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? ''; 
$csrf_token = $_POST['csrf_token'] ?? '';

// 2. SEGURIDAD: Validación de campos requeridos y CSRF
if (empty($email) || empty($password) || $csrf_token !== ($_SESSION['csrf_token'] ?? '')) {
    $_SESSION['message'] = "Solicitud inválida.";
    header('Location: ../index.php');
    exit;
}

// 3. Buscar usuario por email
$stmt = $pdo->prepare("SELECT id, name, email, password_hash FROM users WHERE email = :email");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $_SESSION['message'] = "Credenciales incorrectas.";
    header('Location: ../index.php');
    exit;
}

// 4. SEGURIDAD CRÍTICA: Verificar la contraseña
if (password_verify($password, $user['password_hash'])) {
    
    // Autenticación exitosa
    if (isset($_SESSION['guest'])) {
        unset($_SESSION['guest']); 
    }

    // Crear sesión 
    $_SESSION['name'] = $user['name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['user_id'] = $user['id'];

    header('Location: ../dashboard.php');
    exit;
    
} else {
    $_SESSION['message'] = "Credenciales incorrectas.";
    header('Location: ../index.php');
    exit;
    
}