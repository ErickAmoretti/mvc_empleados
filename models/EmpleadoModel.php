<?php 

class EmpleadoModel {
    private $conexion;

    public function __construct($conexion)
    {
        $this -> conexion = $conexion;
    }

    public function getEmpleados() {
        $sql = "SELECT * FROM EMPLEADOS";
        $resultado = $this->conexion->query($sql);

        $empleados = array();

        while ($fila = $resultado->fetch_assoc()) {
            $empleados[] = $fila;
        }

        return $empleados;
    }

public function getEmpleadoByCodigo(string $codigo) {

    $limite = 1;

    $stmt = $this->conexion->prepare("SELECT * FROM empleados WHERE codigo = ? LIMIT ?");
    $stmt->bind_param("si", $codigo, $limite);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $empleado = $resultado->fetch_assoc() ?? null;
    $stmt->close();
    return $empleado;
}


    public function crearEmpleado(array $datos): bool {
        $codigo = $this->conexion->real_escape_string($datos['codigo']);
        $nombres = $this->conexion->real_escape_string($datos['nombres']);
        $foto = $datos['foto'];
        $lugar_nacimiento = $this->conexion->real_escape_string($datos['lugar_nacimiento']);
        $fecha_nacimiento = $this->conexion->real_escape_string($datos['fecha_nacimiento']);
        $direccion = $this->conexion->real_escape_string($datos['direccion']);
        $telefono = $this->conexion->real_escape_string($datos['telefono']);
        $estado = $this->conexion->real_escape_string($datos['estado']);
        $puesto = $this->conexion->real_escape_string($datos['puesto']);
        

        $sql = "INSERT INTO EMPLEADOS (codigo, nombres, foto, lugar_nacimiento, fecha_nacimiento, direccion, telefono, estado, puesto) VALUES ('$codigo', '$nombres', '$foto', '$lugar_nacimiento', '$fecha_nacimiento', '$direccion', '$telefono', '$estado', '$puesto')";

        return $this->conexion->query($sql) === TRUE;
    }


    public function actualizarEmpleado(string $codigo, array $datos): bool {
        $nombres = $this->conexion->real_escape_string($datos['nombres']);
        $foto = $datos['foto'];
        $lugar_nacimiento = $this->conexion->real_escape_string($datos['lugar_nacimiento']);
        $fecha_nacimiento = $this->conexion->real_escape_string($datos['fecha_nacimiento']);
        $direccion = $this->conexion->real_escape_string($datos['direccion']);
        $telefono = $this->conexion->real_escape_string($datos['telefono']);
        $estado = $this->conexion->real_escape_string($datos['estado']);
        $puesto = $this->conexion->real_escape_string($datos['puesto']);

        $sql = "UPDATE EMPLEADOS SET nombres='$nombres', foto='$foto', lugar_nacimiento='$lugar_nacimiento', fecha_nacimiento='$fecha_nacimiento', direccion='$direccion', telefono='$telefono', estado='$estado', puesto='$puesto' WHERE codigo='$codigo'";

        return $this->conexion->query($sql) === TRUE;
    }

public function eliminarEmpleado(string $codigo): bool {
    $stmt = $this->conexion->prepare("DELETE FROM empleados WHERE codigo = ?");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();

    $filas_afectadas = $stmt->affected_rows;
    return $filas_afectadas > 0;
}
}

?>