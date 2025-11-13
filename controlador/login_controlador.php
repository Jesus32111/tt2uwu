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

    $conexion = obtenerConexion();

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Compara la contraseña encriptada
        $hash = hash('sha256', $contrasena);
        if ($hash === $usuario['contrasena']) {
            $_SESSION['usuario'] = [
                'id' => $usuario['id'],
                'nombre' => $usuario['nombre'],
                'correo' => $usuario['correo'],
                'rol' => $usuario['rol']
            ];

            header("Location: ../../index.php");
            exit;
        } else {
            $_SESSION['error'] = "Contraseña incorrecta.";
        }
    } else {
        $_SESSION['error'] = "El usuario no existe.";
    }

    header("Location: ../vista/pages/login.php");
    exit;
}
?>
