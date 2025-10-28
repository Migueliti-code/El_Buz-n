<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['regenerated'])) {
    session_regenerate_id(true);
    $_SESSION['regenerated'] = true;
}

// Control de acceso y modo visitante
$is_logged_in = isset($_SESSION['email']);
$visitor = false;

if (!$is_logged_in && !isset($_SESSION['guest'])) {
    $_SESSION['email'] = null;
    $_SESSION['name']  = "Visitante";
    $_SESSION['user_id'] = null;
    $_SESSION['guest'] = true;
    $visitor = true;
} elseif (isset($_SESSION['guest'])) {
    $visitor = true;
}

// Token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Datos del usuario
$current_name = htmlspecialchars($_SESSION['name'] ?? 'Visitante', ENT_QUOTES, 'UTF-8');

// Mensajes del sistema
$message = htmlspecialchars($_SESSION['message'] ?? '', ENT_QUOTES, 'UTF-8');
unset($_SESSION['message']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Dashboard - Buzón Ciudadano</title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>

<div class="topbar">
    <div class="logo-center">
    <img src="logotipo.png" alt="Logo" class="site-logo-img">
</div>
    <div class="greeting">
        bienvenido, <strong><?= $current_name ?></strong>
        <?php if($visitor): ?>
            <a href="index.php" class="btn ghost" style="margin-left:10px;">Regresar al login</a>
        <?php else: ?>
            <a class="logout" href="logout.php">Cerrar sesión</a>
        <?php endif; ?>
    </div>
</div>


<main class="container">
    <?php if ($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <div class="controls">
        <select id="orderSelect">
            <option value="recent">Más recientes</option>
            <option value="likes">Más me gusta</option>
        </select>

        <?php if (!$visitor): ?>
            <button id="openPostBtn" class="btn">Nueva Publicación</button>
        <?php endif; ?>
    </div>

    <?php if ($visitor): ?>
        <h4 class="info">Estás en modo solo ver.</h4>
    <?php endif; ?>

    <div id="postsGrid" class="posts-grid"></div>
</main>

<!-- Modal Crear -->
<?php if (!$visitor): ?>
<div id="postModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('postModal')">&times;</span>
        <h2>Crear Publicación</h2>
        <form action="actions/create_post.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <textarea name="content" rows="6" placeholder="Escribe tu publicación aquí..." required></textarea>
            <div class="modal-actions">
                <button type="submit" class="btn">Publicar</button>
                <button type="button" class="btn ghost" onclick="closeModal('postModal')">Cancelar</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Modal Editar -->
<div id="editPostModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('editPostModal')">&times;</span>
        <h2>Editar Publicación</h2>
        <form id="editPostForm" method="post" action="actions/update_post.php">
            <textarea name="content" id="editPostContent" rows="6" required></textarea>
            <input type="hidden" name="post_id" id="editPostId">
            <div class="modal-actions">
                <button type="button" class="btn ghost" onclick="closeModal('editPostModal')">Cancelar</button>
                <button type="submit" class="btn">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Eliminar -->
<div id="deletePostModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('deletePostModal')">&times;</span>
        <h2>Eliminar Publicación</h2>
        <p>¿Estás seguro de que quieres eliminar esta publicación?</p>
        <div class="modal-actions">
            <button type="button" class="btn ghost" onclick="closeModal('deletePostModal')">Cancelar</button>
            <button type="button" class="btn" id="confirmDeleteBtn">Eliminar</button>
        </div>
    </div>
</div>

<script>
  const CURRENT_USER_EMAIL = <?= json_encode($_SESSION['email']) ?>;
  let postToDeleteId = null;

  // Función global para cerrar cualquier modal
  window.closeModal = function(modalId){
      const modal = document.getElementById(modalId);
      if(modal) modal.style.display = 'none';
  }
</script>
<script src="js/main.js"></script>
</body>
</html>
