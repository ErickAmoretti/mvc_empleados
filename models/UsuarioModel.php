<?php
// models/UsuarioModel.php

class UsuarioModel{

    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    // ------------------------------------------------------------------
    // Métodos de Lectura (Read)
    // ------------------------------------------------------------------

    public function getUsuario(string $usuario): ?array {
        // Se asegura de seleccionar todos los campos relevantes, incluyendo ID
        $stmt = $this->conexion->prepare("SELECT id_usuario, usuario, email, password, rol, estado FROM usuarios WHERE usuario = ? LIMIT 1");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc() ?: null;
        $stmt->close();
        return $usuario;
    }
    
    // Obtiene un usuario por ID
    public function getUsuarioById(int $id): ?array {
        $stmt = $this->conexion->prepare("SELECT id_usuario, usuario, email, rol, estado FROM usuarios WHERE id_usuario = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc() ?: null;
        
        $stmt->close();
        return $usuario;
    }

    // Lista todos los usuarios
    public function getUsuarios(): array {
        $sql = "SELECT id_usuario, usuario, email, rol, estado FROM usuarios ORDER BY rol DESC, estado DESC, usuario ASC";
        $resultado = $this->conexion->query($sql);

        $usuarios = array();
        while ($fila = $resultado->fetch_assoc()) {
            $usuarios[] = $fila;
        }
        return $usuarios;
    }

    // ------------------------------------------------------------------
    // Métodos de Creación y Modificación (CRUD)
    // ------------------------------------------------------------------

    // Crea un nuevo usuario
    public function crearUsuario(array $datos): bool {
        //  Uso de Sentencias Preparadas (Obligatorio por seguridad)
        $sql = "INSERT INTO usuarios (usuario, email, password, rol, estado) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        
        $usuario = $datos['usuario'];
        $email = $datos['email'];
        $password = $datos['password'];
        $rol = $datos['rol'];
        $estado = $datos['estado'];
        
        $stmt->bind_param("sssss", $usuario, $email, $password, $rol, $estado);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    //Actualiza los datos de un usuario (excepto contraseña)
    public function actualizarUsuario(int $id, array $datos): bool {
        //Uso de Sentencias Preparadas (Obligatorio por seguridad)
        $sql = "UPDATE usuarios SET usuario = ?, email = ?, rol = ?, estado = ? WHERE id_usuario = ?";
        $stmt = $this->conexion->prepare($sql);
        
        $usuario = $datos['usuario'];
        $email = $datos['email'];
        $rol = $datos['rol'];
        $estado = $datos['estado'];
        
        $stmt->bind_param("ssssi", $usuario, $email, $rol, $estado, $id);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    }

    //Actualiza la contraseña de un usuario
    public function actualizarPassword(int $id, string $hashedPassword): bool {
        $sql = "UPDATE usuarios SET password = ? WHERE id_usuario = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("si", $hashedPassword, $id);

        $resultado = $stmt->execute();
        $stmt->close();
        return $resultado;
    
    
    }


    /**
 * Elimina un usuario por su ID.
 * @param int $id El ID del usuario a eliminar.
 * @return bool True si se eliminó correctamente, False en caso contrario.
 */
public function eliminarUsuario(int $id): bool {
    // Usamos prepare para seguridad contra inyecciones SQL.
    $stmt = $this->conexion->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $id);
    $ejecutado = $stmt->execute();
    $stmt->close();
    return $ejecutado;
}



    // ------------------------------------------------------------------
    // Métodos de Validación (Unicidad y conteo de ADMINs)
    // ------------------------------------------------------------------

    /**
     * Cuenta el número de administradores activos.
     * @return int
     */
    public function countActiveAdmins(): int {
        // 🔹 NUEVO: Se mantiene la consulta simple con query()
        $sql = "SELECT COUNT(*) AS total FROM usuarios WHERE rol = 'ADMIN' AND estado = 'A'";
        $resultado = $this->conexion->query($sql);
        return $resultado ? (int)$resultado->fetch_assoc()['total'] : 0;
    }

    /**
     * Verifica si un username o email ya existen (para el guardado/edición).
     * @param string $campo 'usuario' o 'email'
     * @param string $valor Valor a buscar
     * @param int|null $idExcluir ID del usuario actual (en caso de edición)
     * @return bool
     */
    public function existeValor(string $campo, string $valor, ?int $idExcluir = null): bool {
        $sql = "SELECT COUNT(*) FROM usuarios WHERE $campo = ?";
        $tipos = "s";
        $params = [&$valor]; // 🔹 NUEVO: Usar referencia para bind_param

        if ($idExcluir !== null) {
            $sql .= " AND id_usuario != ?";
            $tipos .= "i";
            $params[] = &$idExcluir; // 🔹 NUEVO: Usar referencia para bind_param
        }

        $stmt = $this->conexion->prepare($sql);
        // 🔹 NUEVO: bind_param debe recibir referencias (usando call_user_func_array)
        call_user_func_array([$stmt, 'bind_param'], array_merge([$tipos], $params));

        $stmt->execute();
        
        $resultado = $stmt->get_result();
        $cuenta = $resultado->fetch_array()[0];
        $stmt->close();
        
        return $cuenta > 0;
    }
}
?>