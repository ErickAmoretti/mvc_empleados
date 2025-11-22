<?php 
// index.php

session_start();
require 'assets/config/env.php';
// Incluimos las funciones de autorización y validación
require 'assets/config/functions.php';

require 'Router.php';
require 'controllers/EmpleadoController.php';
require 'controllers/AuthController.php';
// Incluimos el controlador del nuevo módulo de usuarios
require 'controllers/UsuarioController.php'; 

# Instanciar el Router
$router = new Router();
$empleadoController = new EmpleadoController();
$authController = new AuthController();
$usuarioController = new UsuarioController();


# ====================================================================
# RUTAS MÓDULO EMPLEADOS (ACCESO: ADMIN y GESTOR)
# ====================================================================

// Lista de empleados
$router ->add('empleados', [$empleadoController, 'listarEmpleados']);

// CRUD: Crear
$router ->add('empleados_crear', function() use ($empleadoController) {
    $empleadoController->mostrarFormularioCrear();
});
$router ->add('empleados_guardar', function() use ($empleadoController) {
    $empleadoController->guardarEmpleado();
});

// CRUD: Editar/Actualizar
$router->add('empleados_editar', function() use ($empleadoController) {
    $empleadoController->mostrarFormularioEditar();
});
$router->add('empleados_actualizar', function() use ($empleadoController) {
    $empleadoController->actualizarEmpleado();
});

// CRUD: Eliminar
$router->add('empleados_eliminar', function() use ($empleadoController) {
    $empleadoController->eliminarEmpleado();
});


# ====================================================================
# RUTAS MÓDULO USUARIOS (ACCESO: SOLO ADMIN)
# ====================================================================

// Lista de usuarios
$router->add('usuarios', [$usuarioController, 'listarUsuarios']);

// CRUD: Crear
$router->add('usuarios_crear', function() use ($usuarioController) {
    $usuarioController->mostrarFormularioCrear();
});
$router->add('usuarios_guardar', function() use ($usuarioController) {
    $usuarioController->guardarUsuario();
});

// CRUD: Editar
$router->add('usuarios_editar', function() use ($usuarioController) {
    $usuarioController->mostrarFormularioEditar();
});
$router->add('usuarios_actualizar', function() use ($usuarioController) {
    $usuarioController->actualizarUsuario();
});

// Acción: Resetear Contraseña
$router->add('usuarios_reset_password', function() use ($usuarioController) {
    $usuarioController->resetPassword();
});


// 🔹 NUEVO: Acción: Eliminar Usuario
$router->add('usuarios_eliminar', function() use ($usuarioController) {
    $usuarioController->eliminarUsuario();
});

// Editar perfil usuario independiente
$router->add('editarPerfil', function() use ($usuarioController) {
    $usuarioController->editarPerfil();
});


# ====================================================================
# RUTAS DE AUTENTICACIÓN
# ====================================================================

// Mostrar formulario de login
$router->add('login', function() use ($authController) { 
    $authController->mostrarFormularioLogin();
});

// Procesar el inicio de sesión
$router->add('login_ingresar', function() use ($authController) {
    $authController->iniciarSesion();
});

// Cerrar sesión
$router->add('logout', function() use ($authController) {
    $authController->cerrarSesion();
});


# ====================================================================
# DESPACHO DE RUTA
# ====================================================================

// Si el usuario está logueado, la ruta por defecto es 'empleados', si no, es 'login'.
$rutaDefault = isset($_SESSION['usuario']) ? 'empleados' : 'login';

// Despachar la ruta solicitada
$router->dispatch($rutaDefault);