    <?php
    require_once __DIR__ . '/../models/EmpleadoModel.php';
    require_once __DIR__ . '/../models/Conexion.php';
    // 🔹 NUEVO: Incluir la función de autorización global
    require_once __DIR__ . '/../assets/config/functions.php';


    class EmpleadoController {

        private $modelo;  

        
        public function __construct() {
            $conexion = new Conexion();
            $db = $conexion->conectar();

            $this->modelo = new EmpleadoModel($db);
        }

/* Muestra la lista de empleados */
 public function listarEmpleados() {
        // 🔹 NUEVO: Verifica que esté logueado (solo revisa si hay sesión)
        if(empty($_SESSION['usuario'])) {
            header('Location: index.php?accion=login');
            exit();
        }
 $empleados = $this->modelo->getEmpleados();
 include __DIR__ . '/../views/empleados.php';
 }
    

/* Metodo que muestra el formulario para crear un nuevo empleado */
 public function mostrarFormularioCrear(array $datos = [], string $error = ''): void {
// 🔹 NUEVO: Se requiere el rol GESTOR (o ADMIN, que lo incluye)
verificarRol('GESTOR'); 
$empleado = $datos;
$accionFormulario = 'empleados_guardar';
include __DIR__ . '/../views/empleado_form.php';
}


/* Metodo que permite guardar en la base de datos un nuevo empleado */

public function guardarEmpleado(): void {
// 🔹 NUEVO: Se requiere el rol GESTOR (o ADMIN, que lo incluye)
verificarRol('GESTOR'); 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$codigo = $_POST['codigo'] ?? '';
$nombres = $_POST['nombres'] ?? '';
$lugar_nacimiento = $_POST['lugar_nacimiento'] ?? '';
$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
$direccion = $_POST['direccion'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$estado = $_POST['estado'] ?? '';
$puesto = $_POST['puesto'] ?? '';

// Recuperar datos del formulario
$datos = $this->recuperarDatosFormulario();

$foto = $this->procesarFoto($_FILES['foto'] ?? null);

if ($foto === false) {
$error = "Error al subir la foto, solo se permiten extensiones de tipo jpg, png, 
gif y un tamaño de 2 MB o menos";
$this->mostrarFormularioCrear($_POST, $error);
return;
}

$datos['foto'] = $foto;

// Guardar el nuevo empleado
$resultado = $this->modelo->crearEmpleado($datos);

if ($resultado) {
header('Location: index.php?accion=empleados');
exit();
} else {
$error = 'Error al guardar el empleado. Inténtalo de nuevo.';
$this->mostrarFormularioCrear($_POST, $error);
}
}
}


/* Metodo que muestra el formulario para actualizar un empleado */

public function mostrarFormularioEditar(): void {
 // 🔹 NUEVO: Se requiere el rol GESTOR (o ADMIN, que lo incluye)
verificarRol('GESTOR'); 

$codigo = $_GET['codigo'] ?? '';

$empleado = $this->modelo->getEmpleadoByCodigo($codigo);

if (!$empleado) {
header('Location: index.php?accion=empleados');
exit();
}

$empleado['codigo_original'] = $empleado['codigo'];
$accionFormulario = 'empleados_actualizar';
$error = '';
include __DIR__ . '/../views/empleado_form.php';
}

/* Metodo que permite actualizar en la base de datos un empleado existente */
public function actualizarEmpleado(): void {
 // 🔹 NUEVO: Se requiere el rol GESTOR (o ADMIN, que lo incluye)
verificarRol('GESTOR'); 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// Recuperar datos del formulario
$datos = $this->recuperarDatosFormulario();
$codigoOriginal = $_POST['codigo_original'] ?? '';



$empleadoActual = $this->modelo->getEmpleadoByCodigo($codigoOriginal);

if (!$empleadoActual) {
header('Location: index.php?accion=empleados');
exit();
}

$foto = $this->procesarFoto($_FILES['foto'] ?? null, $empleadoActual['foto'] ?? '');

if ($foto === false) {
$error = "Error al subir la foto, solo se permiten extensiones de tipo jpg, png, 
gif y un tamaño de 2 MB o menos";
$datos['codigo_original'] = $codigoOriginal;
$empleado = array_merge($empleadoActual, $datos);
$accionFormulario = 'empleados_actualizar';
include __DIR__ . '/../views/empleado_form.php';
return;
}

if(!empty($empleadoActual['foto']) && $foto !== $empleadoActual['foto']){
$this->eliminarFoto($empleadoActual['foto']);
} 
$datos['foto'] = $foto;



 // Actualizar el empleado
$resultado = $this->modelo->actualizarEmpleado($codigoOriginal, $datos);

if ($resultado) {
 header('Location: index.php?accion=empleados');
exit();
 } else {
$error = "Error al actualizar el empleado.";
$datos['codigo_original'] = $codigoOriginal;
$accionFormulario = 'empleados_actualizar';
include __DIR__ . '/../views/empleado_form.php';
}
}
}

    /* Metodo que permite eliminar un empleado */
    public function eliminarEmpleado(): void{
        // 🔹 NUEVO: Se requiere el rol GESTOR (o ADMIN, que lo incluye)
        verificarRol('GESTOR');

        $codigo = $_POST['codigo'] ?? '';
        if ($codigo) {
            $empleadoActual = $this->modelo->getEmpleadoByCodigo(($codigo));
            $this->modelo->eliminarEmpleado($codigo);
           if($empleadoActual && !empty($empleadoActual['foto'])){
           $this->eliminarFoto($empleadoActual['foto']);
        }
     }
           header('Location: index.php?action=empleados');
           exit();  
}

    /* Metodo que permite capturar los datos del formulario  y enviarlos al modelo para ser guardados */
    public function recuperarDatosFormulario(): array {
        return [
            'codigo' => $_POST['codigo'] ?? '',
            'nombres' => $_POST['nombres'] ?? '',
            'lugar_nacimiento' => $_POST['lugar_nacimiento'] ?? '',
            'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? '',
            'direccion' => $_POST['direccion'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'estado' => $_POST['estado'] ?? '',
            'puesto' => $_POST['puesto'] ?? '',
        ];
    }
  

    private function procesarFoto(?array $archivo, string $fotoActual = '') {

    # Paso 1: Verificar si se ha subido el archivo previamente
    if (!$archivo || $archivo['error'] == UPLOAD_ERR_NO_FILE) {
        return $fotoActual;
    }
    
    # Paso 2: Verificar si hubo un error en la subida de la foto
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

# Paso 3: Validar el tipo y el tamaño del archivo, vamos a dejar que el usuario
# pueda subir fotos de hasta un máximo 2 MB
if ($archivo['size'] > 2 * 1024 * 1024) {
    return false;
}

# Paso 4: Validar extension del archivo, vamos a permitir solo imágenes
$extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];

# Paso 5: Obtener la extensión del archivo
$extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

# Paso 6: Verificar si la extensión del archivo es válida o está permitida
if (!in_array($extension, $extensionesPermitidas, true)) {
    return false;
}

# Paso 7: Mover el archivo a la carpeta Uploads
$directorioDestino = __DIR__ . '/../uploads';
if (!is_dir($directorioDestino) && !mkdir($directorioDestino, 0755, true)) {
    return false;
}

# Paso 8: Generar un nombre único para el archivo que vamos a cargar
$nombreArchivo = uniqid('emp_', true) . '.' . $extension;
$rutaDestino = $directorioDestino . '/' . $nombreArchivo;

# Paso 9: Cargar el archivo al servidor
if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
    return false;
}

# Paso 10: Retornar la ruta de la imagen o archivo cargado
return 'uploads/' . $nombreArchivo;
}

private function eliminarFoto(string $ruta): void {
    # Paso 1: Verificar si la ruta es válida
    $rutaArchivo = realpath(__DIR__ . '/../' . $ruta);
    # Paso 2: Asegurarnos de que el archivo esté dentro del directorio uploads
    $directorioUploads = realpath(__DIR__ . '/../uploads');

# Paso 3: asegurarnos de que el archivo esté dentro de ese directorio y lo vamos a eliminar

if ($rutaArchivo && $directorioUploads && strpos($rutaArchivo, $directorioUploads) === 0 &&
    is_file($rutaArchivo)) {
    unlink($rutaArchivo);
}
} 
}

?>
