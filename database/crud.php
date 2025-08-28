<?php
require_once 'conexion.php';

class CRUD {
    private $conn;
    
    public function __construct() {
        $database = new Conexion();
        $this->conn = $database->obtenerConexion();
    }
    
    // Obtener todos los equipos
    public function obtenerEquipos() {
        $query = "SELECT * FROM equipos ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Obtener equipos activos
    public function obtenerEquiposActivos() {
        $query = "SELECT * FROM equipos WHERE activo = 1 ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Agregar nuevo equipo
    public function agregarEquipo($nombre, $numero_inventario, $activo, $descripcion_inactivo = null) {
        $query = "INSERT INTO equipos (nombre, numero_inventario, activo, descripcion_inactivo) 
                  VALUES (:nombre, :numero_inventario, :activo, :descripcion_inactivo)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":numero_inventario", $numero_inventario);
        $stmt->bindParam(":activo", $activo);
        $stmt->bindParam(":descripcion_inactivo", $descripcion_inactivo);
        return $stmt->execute();
    }
    
    // Buscar usuario por credencial
    public function buscarUsuarioPorCredencial($credencial) {
        $query = "SELECT * FROM usuarios WHERE matricula_credential = :credencial AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":credencial", $credencial);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Crear solicitud de préstamo
    public function crearSolicitudPrestamo($datos) {
        $query = "INSERT INTO prestamos (id_usuario, id_equipo, fecha_entrega, fecha_devolucion, horas_uso, 
                  codigo_prestamo, aula, materia, nombre_maestro) 
                  VALUES (:id_usuario, :id_equipo, :fecha_entrega, :fecha_devolucion, :horas_uso, 
                  :codigo_prestamo, :aula, :materia, :nombre_maestro)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_usuario", $datos['id_usuario']);
        $stmt->bindParam(":id_equipo", $datos['id_equipo']);
        $stmt->bindParam(":fecha_entrega", $datos['fecha_entrega']);
        $stmt->bindParam(":fecha_devolucion", $datos['fecha_devolucion']);
        $stmt->bindParam(":horas_uso", $datos['horas_uso']);
        $stmt->bindParam(":codigo_prestamo", $datos['codigo_prestamo']);
        $stmt->bindParam(":aula", $datos['aula']);
        $stmt->bindParam(":materia", $datos['materia']);
        $stmt->bindParam(":nombre_maestro", $datos['nombre_maestro']);
        return $stmt->execute();
    }
    
    // Obtener préstamos pendientes
    public function obtenerPrestamosPendientes() {
        $query = "SELECT p.*, u.nombre_completo, u.tipo, e.nombre as equipo_nombre 
                  FROM prestamos p 
                  JOIN usuarios u ON p.id_usuario = u.id 
                  JOIN equipos e ON p.id_equipo = e.id 
                  WHERE p.estado = 'pendiente' 
                  ORDER BY p.fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Actualizar estado de préstamo
    public function actualizarEstadoPrestamo($id, $estado) {
        $query = "UPDATE prestamos SET estado = :estado WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":estado", $estado);
        return $stmt->execute();
    }
    
    // Obtener historial de préstamos
    public function obtenerHistorialPrestamos() {
        $query = "SELECT p.*, u.nombre_completo, u.tipo, e.nombre as equipo_nombre 
                  FROM prestamos p 
                  JOIN usuarios u ON p.id_usuario = u.id 
                  JOIN equipos e ON p.id_equipo = e.id 
                  ORDER BY p.fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Obtener equipos prestados actualmente
    public function obtenerEquiposPrestados() {
        $query = "SELECT p.*, u.nombre_completo, u.tipo, e.nombre as equipo_nombre 
                  FROM prestamos p 
                  JOIN usuarios u ON p.id_usuario = u.id 
                  JOIN equipos e ON p.id_equipo = e.id 
                  WHERE p.estado = 'aprobado' 
                  ORDER BY p.fecha_entrega DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Verificar credenciales de administrador
    public function verificarAdmin($usuario, $password) {
        $query = "SELECT * FROM administradores WHERE usuario = :usuario AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":usuario", $usuario);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        return false;
    }
}
?>