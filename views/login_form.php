<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesion</title>
</head>
<body>
<h1>Iniciar Sesión</h1>
<?php if (isset($error)): ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="index.php?accion=login_ingresar" method="POST">

    <label for="usuario">Usuario:</label>
    <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuario); ?>" required>

    <br>

    <label for="contrasena">Contraseña</label>
    <input type="password" id="contrasena" name="contrasena" required>

    <br>

    <input type="submit" value="Iniciar Sesión">

</form>
    
</body>
</html>