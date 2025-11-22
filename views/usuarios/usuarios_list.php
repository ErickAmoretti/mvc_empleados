<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h1, h2 {
            text-align: center;
            font-weight: normal;
            color: #444;
        }

        .top-info {
            text-align: right;
            font-size: 14px;
            margin-bottom: 25px;
            color: #555;
        }

        .top-info a {
            color: #555;
            text-decoration: none;
            margin-left: 8px;
        }

        .btn-link {
            padding: 7px 12px;
            background: #e6e6e6;
            color: #333;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }

        /* Mensajes */
        .msg-error, .msg-success {
            padding: 10px;
            border-left: 3px solid;
            margin-bottom: 15px;
        }
        .msg-error {
            background: #f3e6e6;
            border-color: #b10000;
            color: #700000;
        }
        .msg-success {
            background: #e6f3e6;
            border-color: #1a7d1a;
            color: #205920;
        }

        /* Tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border: 1px solid #dcdcdc;
        }

        thead {
            background: #eaeaea;
        }

        th, td {
            padding: 10px;
            border: 1px solid #dcdcdc;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background: #f7f7f7;
        }

        /* Acciones */
        .action-edit {
            color: #2b4c7e;
            text-decoration: none;
            margin-right: 8px;
            font-size: 14px;
        }

        .btn-small {
            background: #ddd;
            border: none;
            padding: 5px 8px;
            font-size: 12px;
            border-radius: 3px;
            cursor: pointer;
            color: #333;
        }

        input[type="password"] {
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 3px;
            font-size: 12px;
        }
    </style>

</head>
<body>

    <h1>Gestión de Usuarios del Sistema</h1>
    <h2 style="margin-top: -10px;">(ADMINISTRADOR)</h2>

    <div class="top-info">
        Usuario Conectado: | <?php echo htmlspecialchars($_SESSION['usuario'] ?? ''); ?> | 
        (<?php echo htmlspecialchars($_SESSION['rol'] ?? ''); ?>)
        <br><br>
        <a href="index.php?accion=empleados">Gestión de Empleados</a> | 
        <a href="index.php?accion=logout">Cerrar Sesión</a>
    </div>

    <p>
        <a href="index.php?accion=editarPerfil">Editar Perfil</a>
    </p>

    <p>
        <a class="btn-link" href="index.php?accion=usuarios_crear">Crear Nuevo Usuario</a>
    </p>

    <?php if (isset($_GET['error'])): ?>
        <p class="msg-error"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['msg'])): ?>
        <p class="msg-success"><?php echo htmlspecialchars($_GET['msg']); ?></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($usuarios as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['id_usuario']); ?></td>
                    <td><?php echo htmlspecialchars($user['usuario']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>

                    <td><?php echo htmlspecialchars($user['rol']); ?></td>

                    <td><?php echo $user['estado'] === 'A' ? 'Activo' : 'Inactivo'; ?></td>

                    <td>

    <!-- Botón Editar solo si NO es consultor -->
    
       
    
<a class="action-edit" href="index.php?accion=usuarios_editar&id=<?php echo urlencode($user['id_usuario']); ?>">
            Editar
        </a>
        <?php if ($user['rol'] !== 'CONSULTOR'): ?>
    <!-- Reset SIEMPRE visible -->
    <form action="index.php?accion=usuarios_reset_password" method="post" style="display:inline;">
        <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($user['id_usuario']); ?>">
        <input type="password" name="new_password" placeholder="Nueva" required>
        <input type="password" name="confirm_password" placeholder="Confirmar" required>
        <?php endif; ?>

        <button class="btn-small" type="submit">Reset</button>
    </form>
    <!-- Eliminar SIEMPRE visible -->
    <form action="index.php?accion=usuarios_eliminar" method="post" style="display:inline;">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id_usuario']); ?>">
        <button class="btn-small" type="submit">Eliminar</button>
    </form>
</td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
