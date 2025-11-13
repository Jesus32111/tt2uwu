<?php
session_start();
require_once(__DIR__ . '/../modelo/database.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);

    if (empty($correo) || empty($contrasena)) {
        $_SESSION['error'] = "Por favor, complete todos los campos.";
        header("Location: ../vista/pages/login.php");
        exit;
    }

    $conexion = get_db_connection();

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();

    if ($usuario) {
        $hash = hash('sha256', $contrasena);
        if ($hash === $usuario['contrasena']) {
            $_SESSION['usuario'] = $usuario;
            header("Location: ../index.php");
            exit;
        } else {
            $_SESSION['error'] = "La contraseña es incorrecta. Por favor, inténtelo de nuevo.";
        }
    } else {
        $_SESSION['error'] = "No se encontró ninguna cuenta con ese correo electrónico.";
    }

    $stmt->close();
    $conexion->close();
    header("Location: ../vista/pages/login.php");
    exit;
}
?>