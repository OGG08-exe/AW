<?php
session_start();

if ($_SESSION['user_rol'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Crear usuario</title>
    <link rel="stylesheet" href="../css/css.css">
</head>
<body>

<h1>Crear usuario</h1>
<form method="POST" action="procrear.php">
    <input type="text" name="nombre" placeholder="Nombre" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Contraseña" required><br><br>
    <input type="number" name="edad" placeholder="Edad"><br><br>
    <select name="rol">
        <option value="user">Usuario</option>
        <option value="admin">Admin</option>
    </select><br><br>

    <button type="submit">Crear usuario</button>
</form>

<p><a href="users.php">Volver</a></p>

</body>
</html>
