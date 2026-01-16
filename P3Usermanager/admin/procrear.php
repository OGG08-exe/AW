<?php
session_start();
include "../conexion.php";

if ($_SESSION['user_rol'] !== 'admin') {
    die("Acceso denegado");
}


$nombre   = trim($_POST['nombre'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$edad     = $_POST['edad'] ?? null;
$rol      = $_POST['rol'] ?? 'user';


if ($nombre === "" || $email === "" || $password === "") {
    die("Faltan datos obligatorios");
}


$check = $conn->prepare(
    "SELECT id FROM usuarios WHERE email = ?"
);
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("El email ya existe");
}
$check->close();

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO usuarios (nombre, email, password, edad, rol)
     VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssis",
    $nombre,
    $email,
    $hash,
    $edad,
    $rol
);

$stmt->execute();

$stmt->close();
$conn->close();


header("Location: users.php");
exit;
