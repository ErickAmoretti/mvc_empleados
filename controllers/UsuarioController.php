<?php
// controllers/UsuarioController.php

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/Conexion.php';
// 🔹 NUEVO: Incluimos las funciones de validación y autorización
require_once __DIR__ . '/../assets/config/functions.php';

class UsuarioController {

    private $modelo;  

    public function __construct() {

        $conexion = new Conexion();
        $db = $conexion->conectar();
        $this->modelo = new UsuarioModel($db);
    }
           
    // ------------------------------------------------------------------
    // 1. Listar Usuarios
    // ------------------------------------------------------------------

    public function listarUsuarios(): void {
        verificarRol('ADMIN');
        // 🔹 NUEVO: Llama al método del modelo (que crearemos en el paso 7)
        $usuarios = $this->modelo->getUsuarios(); 
        include __DIR__ . '/../views/usuarios/usuarios_list.php';
    }
    
    
    public function editarPerfil(): void {
        $accionFormulario = 'usuarios_actualizar';
        $titulo = 'Editar Perfil de Usuario';
        $id = (int)($_SESSION['id_usuario'] ?? 0);
        
        // Validar que hay un ID válido
        if ($id <= 0) {
            header('Location: index.php?accion=empleados&error=' . urlencode('Sesión inválida.'));
            exit();
        }
        
        $usuario = $this->modelo->getUsuarioById($id);
        
        // Si no se encuentra el usuario, redirigir
        if (!$usuario) {
            header('Location: index.php?accion=empleados&error=' . urlencode('Usuario no encontrado.'));
            exit();
        }
        
        // IMPORTANTE: Asignar id_original para que el formulario lo tenga
        $usuario['id_original'] = $id;
        
        include __DIR__ . '/../views/usuarios/usuario_form.php';
    }

    // ------------------------------------------------------------------
    // 2. Mostrar Formulario de Creación/Edición
    // ------------------------------------------------------------------

    /**
     * Muestra el formulario para crear un nuevo usuario.
     */
    public function mostrarFormularioCrear(array $datos = [], string $error = ''): void {
        verificarRol('ADMIN');
        $usuario = $datos;
        $accionFormulario = 'usuarios_guardar';
        $titulo = 'Crear Nuevo Usuario';
        include __DIR__ . '/../views/usuarios/usuario_form.php';
    }


    /**
     * Muestra el formulario para editar un usuario existente.
     */
    public function mostrarFormularioEditar(string $error = ''): void {
        verificarRol('ADMIN');
        $id = $_GET['id'] ?? '';
        $usuario = $this->modelo->getUsuarioById((int)$id); // 🔹 NUEVO: Necesita un método getUsuarioById

        if (!$usuario) {
            header('Location: index.php?accion=usuarios');
            exit();
        }

        $usuario['id_original'] = $usuario['id_usuario']; // Guardamos el ID original para la edición
        $accionFormulario = 'usuarios_actualizar';
        $titulo = 'Editar Usuario';
        include __DIR__ . '/../views/usuarios/usuario_form.php';
    }


    // ------------------------------------------------------------------
    // 3. Procesar Guardado (Creación)
    // ------------------------------------------------------------------

    public function guardarUsuario(): void {
        verificarRol('ADMIN');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->recuperarDatosFormulario();
            $datos['password'] = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';
            $error = $this->validarDatosGuardado($datos, $passwordConfirm); // Validación de datos

            if (!empty($error)) {
                $this->mostrarFormularioCrear($datos, $error);
                return;
            }

            // 🔹 NUEVO: Hashing de la contraseña
            $datos['password'] = password_hash($datos['password'], PASSWORD_DEFAULT);

            if ($this->modelo->crearUsuario($datos)) { // 🔹 NUEVO: Método crearUsuario
                header('Location: index.php?accion=usuarios');
                exit();
            } else {
                $this->mostrarFormularioCrear($datos, 'Error al guardar el usuario. Inténtalo de nuevo.');
            }
        }
    }

    // ------------------------------------------------------------------
    // 4. Procesar Actualización
    // ------------------------------------------------------------------

    public function actualizarUsuario(): void {
        verificarRol('ADMIN');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Convertir id_original a int
            $idOriginal = (int)($_POST['id_original'] ?? 0);
            
            // Validar que el ID sea válido
            if ($idOriginal <= 0) {
                header('Location: index.php?accion=usuarios&error=' . urlencode('ID de usuario inválido.'));
                exit();
            }
            
            $datos = $this->recuperarDatosFormulario();
            $datos['id_original'] = $idOriginal;
            
            $error = $this->validarDatosActualizacion($datos);

            if (!empty($error)) {
                $usuario = $this->modelo->getUsuarioById($idOriginal);
                // Verificar que usuario no es null antes de usar array_merge
                if (!is_array($usuario)) {
                    $usuario = $datos;
                } else {
                    $usuario = array_merge($usuario, $datos);
                }
                $accionFormulario = 'usuarios_actualizar';
                $titulo = 'Editar Usuario';
                include __DIR__ . '/../views/usuarios/usuario_form.php';
                return;
            }

            // Evitar autodesactivación si es el único ADMIN activo
            if ($this->esUnicoAdmin($idOriginal, $datos['rol'], $datos['estado'])) {
                $error = "No puedes desactivar o cambiar el rol a GESTOR si eres el único ADMINISTRADOR activo.";
                // Recargar el formulario con el error
                $usuario = $this->modelo->getUsuarioById($idOriginal);
                if (!is_array($usuario)) {
                    $usuario = $datos;
                } else {
                    $usuario = array_merge($usuario, $datos);
                }
                $accionFormulario = 'usuarios_actualizar';
                $titulo = 'Editar Usuario';
                include __DIR__ . '/../views/usuarios/usuario_form.php';
                return;
            }

            if ($this->modelo->actualizarUsuario($idOriginal, $datos)) {
                header('Location: index.php?accion=usuarios');
                exit();
            } else {
                // Recargar el formulario con error
                $usuario = $this->modelo->getUsuarioById($idOriginal);
                if (!is_array($usuario)) {
                    $usuario = $datos;
                } else {
                    $usuario = array_merge($usuario, $datos);
                }
                $accionFormulario = 'usuarios_actualizar';
                $titulo = 'Editar Usuario';
                $error = 'Error al actualizar el usuario. Inténtalo de nuevo.';
                include __DIR__ . '/../views/usuarios/usuario_form.php';
            }
        }
    }


    /**
 * Procesa la eliminación de un usuario.
 */
public function eliminarUsuario(): void {
    // 🔹 La verificación de rol ('ADMIN') ya se hizo en el constructor.

    // 1. Obtener el ID del usuario a eliminar
    $id = (int)($_POST['id_usuario'] ?? 0);
    
    // 2. Comprobación de seguridad: No permitir que un usuario se elimine a sí mismo
    if ($id === (int)($_SESSION['id_usuario'] ?? 0)) {
        header('Location: index.php?accion=usuarios&error=' . urlencode('Error: No puedes eliminar tu propia cuenta de usuario.'));
        exit();
    }

    // 3. Ejecutar la eliminación
    if ($id > 0 && $this->modelo->eliminarUsuario($id)) {
        header('Location: index.php?accion=usuarios&mensaje=' . urlencode('Usuario eliminado correctamente.'));
    } else {
        header('Location: index.php?accion=usuarios&error=' . urlencode('Error al intentar eliminar el usuario o ID no válido.'));
    }
    exit();
}




    // ------------------------------------------------------------------
    // 5. Procesar Cambio de Contraseña (Admin)
    // ------------------------------------------------------------------

    public function resetPassword(): void {
        verificarRol('ADMIN');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_usuario'] ?? 0;
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (empty($newPassword) || $newPassword !== $confirmPassword) {
                // Lógica de error, podrías redirigir a una vista de cambio de password
                header('Location: index.php?accion=usuarios&error=Las contraseñas no coinciden.');
                exit;
            }
            
            if (!validarComplejidadPassword($newPassword)) { // 🔹 NUEVO: Usa la función global
                header('Location: index.php?accion=usuarios&error=La contraseña no cumple con la complejidad.');
                exit;
            }

            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            if ($this->modelo->actualizarPassword((int)$id, $hashedPassword)) { // 🔹 NUEVO: Método actualizarPassword
                header('Location: index.php?accion=usuarios&msg=Contraseña actualizada con éxito.');
                exit();
            }
        }
    }


    // ------------------------------------------------------------------
    // 6. Funciones de Ayuda y Validación
    // ------------------------------------------------------------------

    private function recuperarDatosFormulario(): array {
        return [
            'usuario' => trim($_POST['usuario'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'rol' => $_POST['rol'] ?? 'GESTOR',
            'estado' => $_POST['estado'] ?? 'I',
        ];
    }

    private function validarDatosGuardado(array $datos, string $passwordConfirm): string {
        if ($datos['password'] !== $passwordConfirm) {
            return 'Las contraseñas no coinciden.';
        }
        if (!validarComplejidadPassword($datos['password'])) { // 🔹 NUEVO: Validación de complejidad
            return 'La contraseña debe tener mínimo 8 caracteres, 1 mayúscula, 1 minúscula y 1 dígito.';
        }
        if ($this->modelo->existeValor('usuario', $datos['usuario'])) {
            return 'El nombre de usuario ya existe.';
        }
        if ($this->modelo->existeValor('email', $datos['email'])) {
            return 'El correo electrónico ya existe.';
        }
        return '';
    }

    private function validarDatosActualizacion(array $datos): string {
        $id = (int)$datos['id_original'];
        if ($this->modelo->existeValor('usuario', $datos['usuario'], $id)) {
            return 'El nombre de usuario ya existe.';
        }
        if ($this->modelo->existeValor('email', $datos['email'], $id)) {
            return 'El correo electrónico ya existe.';
        }
        return '';
    }

    /**
     * @return bool True si el usuario es el único ADMIN activo y se está intentando desactivar/cambiar rol.
     */
    private function esUnicoAdmin(string $idActual, string $nuevoRol, string $nuevoEstado): bool {
        // Si el usuario actual no es ADMIN, o no está intentando desactivarse/cambiar rol, no hay riesgo.
        $usuarioActual = $this->modelo->getUsuarioById((int)$idActual);
        if ($usuarioActual['rol'] !== 'ADMIN') {
            return false;
        }

        // Si el usuario es ADMIN, pero el nuevo rol sigue siendo ADMIN y el estado sigue activo, está bien.
        if ($nuevoRol === 'ADMIN' && $nuevoEstado === 'A') {
            return false;
        }

        // Si intenta desactivarse o cambiarse el rol: contamos los admins activos
        $totalAdmins = $this->modelo->countActiveAdmins();
        
        // Si solo hay 1 (él mismo) y está intentando desactivarse o dejar de ser ADMIN
        if ($totalAdmins === 1 && (int)$idActual === (int)$_SESSION['id_usuario']) { 
            return true;
        }

        return false;
    }
}