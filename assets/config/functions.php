<?php
// config/functions.php

/**
 * Verifica si el usuario actual tiene el rol requerido.
 * Si no está autenticado o no tiene el rol, redirige al login o a la página principal.
 * @param string $rolRequerido El rol mínimo requerido ('ADMIN' o 'GESTOR').
 * @return void
 */
function verificarRol(string $rolRequerido): void {
    // 1. Verificar autenticación (ya lo tienes en EmpleadoController, pero es mejor centralizar)
    if (empty($_SESSION['usuario']) || empty($_SESSION['rol'])) {
        header('Location: index.php?accion=login');
        exit();
    }

    $rolActual = $_SESSION['rol'];
    
    // 2. Lógica de Autorización
    $accesoConcedido = false;

    if ($rolRequerido === 'ADMIN' && $rolActual === 'ADMIN') {
        $accesoConcedido = true;
    } elseif ($rolRequerido === 'GESTOR') {
        // GESTOR y ADMIN tienen acceso al módulo de Empleados
        if ($rolActual === 'GESTOR' || $rolActual === 'ADMIN') {
            $accesoConcedido = true;
        }
    }

    // Si el acceso es denegado, redirigir a un lugar seguro (por ejemplo, la lista de empleados)
    if (!$accesoConcedido) {
        // Usamos 403 Forbidden y una redirección
        http_response_code(403);
        // Si el usuario está logueado pero no tiene el rol, lo mandamos a su dashboard (empleados)
        if ($rolActual === 'GESTOR' && $rolRequerido === 'ADMIN') {
            header('Location: index.php?accion=empleados');
            exit();
        }
        // Si no está logueado, la primera verificación ya lo envió a login.
    }
}

// ------------------------------------------------------------------
// Función para validar la complejidad de la contraseña (REQUERIMIENTO)
// ------------------------------------------------------------------
function validarComplejidadPassword(string $password): bool {
    // Mínimo 8 caracteres
    if (strlen($password) < 8) return false;
    // Al menos 1 mayúscula
    if (!preg_match('/[A-Z]/', $password)) return false;
    // Al menos 1 minúscula
    if (!preg_match('/[a-z]/', $password)) return false;
    // Al menos 1 dígito
    if (!preg_match('/[0-9]/', $password)) return false;
    
    return true;
}

?>