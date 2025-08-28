<?php
// crear_bd.php
require_once 'conexion.php';

try {
    // Crear conexión sin seleccionar base de datos
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear base de datos si no existe
    $sql = "CREATE DATABASE IF NOT EXISTS prestamos_itsc CHARACTER SET utf8 COLLATE utf8_spanish_ci";
    $conn->exec($sql);
    echo "Base de datos creada correctamente.<br>";
    
    // Seleccionar la base de datos
    $sql = "USE prestamos_itsc";
    $conn->exec($sql);
    
    // Crear tabla de equipos
    $sql = "CREATE TABLE IF NOT EXISTS equipos (
        id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(255) NOT NULL,
        numero_inventario VARCHAR(100) NOT NULL UNIQUE,
        activo TINYINT(1) DEFAULT 1,
        descripcion_inactivo TEXT,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "Tabla 'equipos' creada correctamente.<br>";
    
    // Crear tabla de usuarios
    $sql = "CREATE TABLE IF NOT EXISTS usuarios (
        id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        tipo ENUM('alumno', 'docente', 'personal') NOT NULL,
        matricula_credential VARCHAR(100) UNIQUE,
        nombre_completo VARCHAR(255) NOT NULL,
        carrera VARCHAR(255),
        grado VARCHAR(50),
        grupo VARCHAR(50),
        activo TINYINT(1) DEFAULT 1,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "Tabla 'usuarios' creada correctamente.<br>";
    
    // Crear tabla de préstamos
    $sql = "CREATE TABLE IF NOT EXISTS prestamos (
        id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT(11) UNSIGNED NOT NULL,
        id_equipo INT(11) UNSIGNED NOT NULL,
        fecha_entrega DATETIME NOT NULL,
        fecha_devolucion DATETIME NOT NULL,
        horas_uso INT(11) NOT NULL,
        codigo_prestamo VARCHAR(100) NOT NULL UNIQUE,
        estado ENUM('pendiente', 'aprobado', 'rechazado', 'devuelto') DEFAULT 'pendiente',
        aula VARCHAR(100),
        materia VARCHAR(255),
        nombre_maestro VARCHAR(255),
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
        FOREIGN KEY (id_equipo) REFERENCES equipos(id)
    )";
    $conn->exec($sql);
    echo "Tabla 'prestamos' creada correctamente.<br>";
    
    // Insertar datos de ejemplo en equipos
    $sql = "INSERT IGNORE INTO equipos (nombre, numero_inventario, activo, descripcion_inactivo) VALUES
        ('Laptop HP EliteBook', 'ITSC-LAP-001', 1, NULL),
        ('Proyector Epson', 'ITSC-PRO-002', 1, NULL),
        ('Tableta gráfica Wacom', 'ITSC-TAB-003', 0, 'En mantenimiento'),
        ('Cámara Canon EOS', 'ITSC-CAM-004', 1, NULL)";
    $conn->exec($sql);
    echo "Datos de ejemplo insertados en 'equipos'.<br>";
    
    // Insertar datos de ejemplo en usuarios
    $sql = "INSERT IGNORE INTO usuarios (tipo, matricula_credential, nombre_completo, carrera, grado, grupo, activo) VALUES
        ('alumno', '19131000', 'Juan Pérez Hernández', 'Ingeniería en Sistemas', '4to', 'A', 1),
        ('docente', 'DOC12345', 'María García López', NULL, NULL, NULL, 1),
        ('personal', 'PERS6789', 'Carlos Rodríguez Martínez', NULL, NULL, NULL, 1)";
    $conn->exec($sql);
    echo "Datos de ejemplo insertados en 'usuarios'.<br>";
    
    echo "<p style='color: green; font-weight: bold;'>Base de datos y tablas creadas exitosamente con datos de ejemplo.</p>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$conn = null;
?>