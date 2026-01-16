<?php
session_start();
include "conexion.php";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    die("<h1>Complete email y contraseña</h1>");
}

$sql = "SELECT id, nombre, password, rol, edad FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("<h2>Usuario no encontrado. <a href='login.php'>Volver</a></h2>");
}

$user = $result->fetch_assoc();


if (!password_verify($password, $user['password'])) {
    die("<h2>Contraseña incorrecta. <a href='login.php'>Volver</a></h2>");
}


$_SESSION['user_id'] = $user['id'];
$_SESSION['user_nombre'] = $user['nombre'];
$_SESSION['user_rol'] = $user['rol'];
$_SESSION['user_email'] = $email;
$_SESSION['user_edad'] = $user['edad'];


header("Location: dashboard.php");
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/css.ss">
</head>
<body>
    <div class="dash">
    <img src="https://www.marcasrenombradas.com/wp-content/uploads/2011/07/web-bbva.jpg" alt="BBVA">
</div>
</body>
</html>