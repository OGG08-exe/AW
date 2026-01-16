<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/css.css">
</head>
<body>
<div class="dash">
    <img src="https://www.marcasrenombradas.com/wp-content/uploads/2011/07/web-bbva.jpg" alt="BBVA">
</div>
<h1>Dashboard</h1>

<p><b>Nombre:</b> <?=($_SESSION['user_nombre']) ?></p>
<p><b>Email:</b> <?= ($_SESSION['user_email']) ?></p>
<p><b>Rol:</b> <?= $_SESSION['user_rol'] ?></p>
<p><b>Edad:</b> <?= $_SESSION['user_edad'] ?></p>

<div class="derecha">
<?php if ($_SESSION['user_rol'] === 'admin'): ?>
    <p><a href="admin/users.php">Panel de administración</a></p>
<?php endif; ?>

<p><a href="logout.php"
   onclick="confirmarLogout();">
   Cerrar sesión
</a>
</p>
</div>
</body>
</html>
  <script src="js/validacion.js"></script>