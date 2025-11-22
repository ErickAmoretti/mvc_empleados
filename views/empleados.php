<?php 
$rolActual = $_SESSION['rol'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Empleados</title>
</head>
<body>
    <h1>Lista de Empleados</h1>

<?php if (!empty($_SESSION['usuario'])) : ?>
        Usuario Conectado: **<?php echo htmlspecialchars($_SESSION['usuario']); ?>** (<?php echo htmlspecialchars($rolActual); ?>)
        <br>
        <?php if ($rolActual === 'ADMIN'): ?>
            <a href="index.php?accion=usuarios">Gestión de Usuarios</a> | 
        <?php endif; ?>
        <a href="index.php?accion=logout">Cerrar Sesión</a>
    <?php endif; ?>     
    </p>
    
<p>
    <?php if ($rolActual === 'ADMIN' || $rolActual === 'GESTOR'): ?> 
        <a href="index.php?accion=empleados_crear">Crear Nuevo Empleado</a>
    <?php endif; ?>
</p>

<p>
        <a href="index.php?accion=editarPerfil">Editar Perfil</a>
</p>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombres</th>
                <th>Foto</th>
                <th>Lugar de Nacimiento</th>
                <th>Fecha de Nacimiento</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th>Puesto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($empleados as $empleado): ?>
                <tr>
                    <td><?php echo htmlspecialchars($empleado['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($empleado['nombres']); ?></td>
                    <td>
                        <?php if (!empty($empleado['foto'])) : ?>
                            <img src="<?php echo $empleado['foto']; ?>" alt="Foto del empleado" width="50">
                        <?php else : ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($empleado['lugar_nacimiento']); ?></td>
                    <td><?php echo htmlspecialchars($empleado['fecha_nacimiento']); ?></td>
                    <td><?php echo htmlspecialchars($empleado['direccion']); ?></td>
                    <td><?php echo htmlspecialchars($empleado['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($empleado['estado'] === 'A' ? 'Activo' : 'Inactivo'); ?></td>
                    <td><?php echo htmlspecialchars($empleado['puesto']); ?></td>
                    <td>
                        <?php if ($rolActual === 'ADMIN' || $rolActual === 'GESTOR'): ?>
                            <a href="index.php?accion=empleados_editar&codigo=<?php echo urlencode($empleado['codigo']); ?>">Editar</a>
                        <?php endif; ?>
                        
                        <?php if ($rolActual === 'ADMIN'): ?>
                            <form action="index.php?accion=empleados_eliminar" method="post" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($empleado['codigo']); ?>">
                                <button type="submit" onclick="return confirm('¿Estás seguro de que deseas eliminar este empleado?');">Eliminar</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
