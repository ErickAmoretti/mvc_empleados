<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo); ?></title>
</head>
<body>

    <h1><?php echo htmlspecialchars($titulo); ?></h1>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    
    <!-- DEBUG: Mostrar el ID que se va a enviar -->
    <?php if ($accionFormulario === 'usuarios_actualizar'): ?>
        <?php 
            $idAEnviar = (int)($usuario['id_original'] ?? $usuario['id_usuario'] ?? 0);
        ?>
        
    <?php endif; ?>

    <form action="index.php?accion=<?php echo htmlspecialchars($accionFormulario); ?>" 
          method="post" onsubmit="console.log('Form submit - id_original:', document.querySelector('[name=id_original]')?.value); return true;">

        <?php if ($accionFormulario === 'usuarios_actualizar'): ?>
            <input type="hidden" name="id_original" value="<?php echo htmlspecialchars((int)($usuario['id_original'] ?? $usuario['id_usuario'] ?? 0)); ?>">
        <?php endif; ?>
        
        <label for="usuario">Nombre de Usuario (Único):</label>
        <input type="text" id="usuario" name="usuario" required
               value="<?php echo htmlspecialchars($usuario['usuario'] ?? ''); ?>">              

        <label for="email">Correo Electrónico (Único):</label>
        <input type="email" id="email" name="email" required
               value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>">

       <?php if ($accionFormulario === 'usuarios_guardar'): ?>
        
<!--AQUI --> <?php if (($usuario['rol'] ?? '') !== 'CONSULTOR'): ?>
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>

            <label for="password_confirm">Confirmar Contraseña:</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
            <?php endif; ?> 
<!--AQUI --><?php endif; ?>

        <?php if ($_SESSION['rol'] === 'ADMIN'): ?>
        <label for="rol">Rol:</label>
        <select id="rol" name="rol" required>
            <option value="ADMIN" <?php echo (isset($usuario['rol']) && $usuario['rol'] === 'ADMIN') ? 'selected' : ''; ?>>Administrador del Sistema (ADMIN)</option>
            <option value="GESTOR" <?php echo (isset($usuario['rol']) && $usuario['rol'] === 'GESTOR') ? 'selected' : ''; ?>>Gestor de Empleados (GESTOR)</option>
            <option value="CONSULTOR" <?php echo (isset($usuario['rol']) && $usuario['rol'] === 'CONSULTOR') ? 'selected' : ''; ?>>Consultor de Empleados (CONSULTOR)</option>
        </select>
        <?php endif; ?>

        <label for="estado">Estado:</label>
        <select id="estado" name="estado" required>
            <option value="A" <?php echo (isset($usuario['estado']) && $usuario['estado'] === 'A') ? 'selected' : ''; ?>>Activo</option>
            <option value="I" <?php echo (isset($usuario['estado']) && $usuario['estado'] === 'I') ? 'selected' : ''; ?>>Inactivo</option>
        </select>

        <button type="submit">
            <?php echo ($accionFormulario === 'usuarios_guardar') ? 'Crear Usuario' : 'Actualizar Usuario'; ?>
        </button>

    </form>

    <p><a href="index.php?accion=usuarios">Cancelar y Volver</a></p>

</body>
</html>