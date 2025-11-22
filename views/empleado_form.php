<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $accionFormulario === 'empleados_guardar' ? 'Crear Nuevo Empleado' : 'Editar Empleado'; ?>
    </title>
</head>
<body>

    <h1><?php echo $accionFormulario === 'empleados_guardar' ? 'Crear Nuevo Empleado' : 'Editar Empleado'; ?></h1>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <!-- 🔹 Corregido: 'accion' → 'action' -->
    <form action="index.php?accion=<?php echo htmlspecialchars($accionFormulario); ?>" 
          method="post"
          enctype="multipart/form-data">

        <?php if ($accionFormulario === 'empleados_actualizar'): ?>
            <input type="hidden" name="codigo_original" value="<?php echo htmlspecialchars($empleado['codigo_original'] ?? ''); ?>">
        <?php endif; ?>
        
        <label for="codigo">Código:</label>
        <input type="text" id="codigo" name="codigo" required
               value="<?php echo htmlspecialchars($empleado['codigo_original'] ?? $empleado['codigo'] ?? ''); ?>">

        <label for="nombres">Nombres:</label>
        <input type="text" id="nombres" name="nombres" required
               value="<?php echo htmlspecialchars($empleado['nombres'] ?? ''); ?>">

        <label for="foto">Foto (jpg, png, gif):</label>
        <input type="file" id="foto" name="foto" accept=".jpg, .jpeg, .png, .gif">

        <?php if (!empty($empleado['foto'])): ?>
            <br>
            <img src="<?php echo htmlspecialchars($empleado['foto']); ?>" alt="Foto Actual" width="150">
            <br>
        <?php endif; ?>
        <br>

        <label for="lugar_nacimiento">Lugar de Nacimiento:</label>
        <input type="text" id="lugar_nacimiento" name="lugar_nacimiento" required 
               value="<?php echo htmlspecialchars($empleado['lugar_nacimiento'] ?? ''); ?>">

        <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required
               value="<?php echo htmlspecialchars($empleado['fecha_nacimiento'] ?? ''); ?>">

        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion" required
               value="<?php echo htmlspecialchars($empleado['direccion'] ?? ''); ?>">

        <label for="telefono">Teléfono:</label>
        <input type="text" id="telefono" name="telefono" required
               value="<?php echo htmlspecialchars($empleado['telefono'] ?? ''); ?>">

        <label for="estado">Estado:</label>
        <select id="estado" name="estado" required>
            <option value="A" <?php echo (isset($empleado['estado']) && $empleado['estado'] === 'A') ? 'selected' : ''; ?>>Activo</option>
            <option value="I" <?php echo (isset($empleado['estado']) && $empleado['estado'] === 'I') ? 'selected' : ''; ?>>Inactivo</option>
        </select>

        <label for="puesto">Puesto:</label>
        <input type="text" id="puesto" name="puesto" required
               value="<?php echo htmlspecialchars($empleado['puesto'] ?? ''); ?>">

        <button type="submit">
            <?php echo ($accionFormulario === 'empleados_guardar') ? 'Crear Empleado' : 'Actualizar Empleado'; ?>
        </button>

    </form>

    <!-- 🔹 También corregido: 'action' en lugar de 'accion' -->
    <p><a href="index.php?accion=empleados">Cancelar</a></p>

</body>
</html>
