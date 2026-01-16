<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="css/css.css">
</head>
<body>
<img src="https://www.marcasrenombradas.com/wp-content/uploads/2011/07/web-bbva.jpg" alt="BBVA">

<form method="POST" action="prologin.php"  onsubmit="return validarFormulario();">
<h3>Iniciar sesión</h3>
    <input type="email" name="email" id="email" placeholder="Email">

    <input type="password" name="password" id="password" placeholder="Contraseña">

    <button type="submit">Entrar</button>

</form>

<script src="js/validacion.js"></script>

<a href="reg.php">Crear cuenta</a>

</body>
</html>




