<?php
session_start();
require_once(__DIR__ . '/../modelo/database.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);

    if (empty($nombre) || empty($correo) || empty($contrasena)) {
        $_SESSION['error'] = "Por favor, complete todos los campos.";
        header("Location: ../vista/pages/login.php");
        exit;
    }

    $conexion = get_db_connection();

    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "El correo electrónico ya está registrado.";
        header("Location: ../vista/pages/login.php");
        exit;
    }

    $hash = hash('sha256', $contrasena);
    $rol = 'admin';

    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, correo, contrasena, rol) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $correo, $hash, $rol);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Registro exitoso. Ahora puede iniciar sesión.";
        header("Location: ../vista/pages/login.php");
    } else {
        $_SESSION['error'] = "Error en el registro. Inténtelo de nuevo.";
        header("Location: ../vista/pages/login.php");
    }
    $stmt->close();
    $conexion->close();
    exit;
}
?>