<?php
include "../conexion.php";
include "autadmin.php";

$result = $conn->query(
    "SELECT id, nombre, email, edad, rol FROM usuarios"
);
?>
<div class="dash">
    <img src="https://www.marcasrenombradas.com/wp-content/uploads/2011/07/web-bbva.jpg" alt="BBVA">
</div>
<h1>Usuarios</h1>

<a href="../dashboard.php">Volver</a>
<a href="crear.php">Crear usuario</a>
<table>
<tr>
    <th>Nombre</th>
    <th>Email</th>
    <th>Edad</th>
    <th>Rol</th>
    <th>Acciones</th>
</tr>

<?php while ($u = $result->fetch_assoc()): ?>
<tr>
    <td><?= $u['nombre'] ?></td>
    <td><?= $u['email'] ?></td>
    <td><?= $u['edad'] ?></td>
    <td><?= $u['rol'] ?></td>
    <td>
        
        <a href="editar.php?id=<?= $u['id'] ?>">Editar</a> |
       <a href="borrar.php?id=<?= $u['id'] ?>"
        onclick=" confirmarBorrado();">
   Borrar
</a>

    </td>
</tr>
  
<?php endwhile; ?>
</table>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/css.css">
</head>
<body>

</body>
</html>
  <script src="../js/validacion.js"></script>