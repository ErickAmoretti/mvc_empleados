<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class AuthController {

    private $modelo;  

    public function __construct() {
        // Asegúrate de iniciar la conexión aquí, asumiendo que el constructor de Conexion
        // ya carga las variables de entorno si es necesario.
        $conexion = new Conexion();
        $db = $conexion->conectar();
        $this->modelo = new UsuarioModel($db);
    }
           
    public function mostrarFormularioLogin(array $datos = [], string $error = ''): void {
        $usuario = $datos['usuario'] ?? ''; 
        // Si el usuario ya está logueado, lo redirigimos a empleados
        if (!empty($_SESSION['usuario'])) {
            header('Location: index.php?accion=empleados');
            exit;
        }
        include __DIR__ . '/../views/login_form.php';
    }


    /**
    * Método para procesar el inicio de sesión.
    * @return void
    */
    public function iniciarSesion(): void {
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $usuario = trim($_POST['usuario'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';

            if(empty($usuario) || empty($contrasena)) {
                $msgError = 'Por favor, complete todos los campos.';
                $this->mostrarFormularioLogin(['usuario' => $usuario], $msgError);
                return;
            }

            $usuarioEncontrado = $this->modelo->getUsuario($usuario);

            if (
                $usuarioEncontrado && 
                $this->validarContrasena($contrasena, $usuarioEncontrado['password'])
            ) {
                // 🔹 REQUERIMIENTO: Verificar que el usuario esté ACTIVO
                if ($usuarioEncontrado['estado'] !== 'A') {
                    $msgError = 'Su cuenta está inactiva. Contacte al administrador.';
                    $this->mostrarFormularioLogin(['usuario' => $usuario], $msgError);
                    return;
                }
                
                // 🔹 REQUERIMIENTO: Guardar datos necesarios en la sesión
                // Guardar el ID tal y como lo devuelve el modelo (clave 'id_usuario')
                $_SESSION['id_usuario'] = $usuarioEncontrado['id_usuario']; // Útil para validaciones
                $_SESSION['usuario'] = $usuarioEncontrado['usuario'];
                $_SESSION['rol'] = $usuarioEncontrado['rol']; // 👈 Nuevo: Guardamos el rol
                
                // Redirigir a la página de empleados después del login exitoso
                header('Location: index.php?accion=empleados');
                exit();
            } else {
                
                $msgError = 'Usuario o contraseña incorrectos.';
                $this->mostrarFormularioLogin(['usuario' => $usuario], $msgError);
                return;
            }

        } else {
            // Manejar la ruta si se accede por GET
            header('Location: index.php?accion=login');
            exit;
        }
    }


    public function cerrarSesion(): void {
        $_SESSION = [];
        if(ini_get("session.use_cookies")){
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly'] );
        }
        session_destroy();
        header('Location: index.php?accion=login');
        exit;
    }

    private function validarContrasena(string $contrasenaIngresada, string $contrasenaAlmacenada): bool {
        return password_verify($contrasenaIngresada, $contrasenaAlmacenada);
    }
}
?>