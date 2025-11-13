<?php
require_once __DIR__ . '/../modelo/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars(strip_tags(trim($_POST["nombre"])));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $telefono = htmlspecialchars(strip_tags(trim($_POST["telefono"])));
    $mensaje = htmlspecialchars(strip_tags(trim($_POST["mensaje"])));

    if (empty($nombre) || empty($email) || empty($telefono) || empty($mensaje) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?page=contact&status=error");
        exit;
    }

    $conn = get_db_connection();
    $stmt = $conn->prepare("INSERT INTO citas (nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $telefono, $mensaje);

    if ($stmt->execute()) {
        header("Location: index.php?page=contact&status=success");
    } else {
        header("Location: index.php?page=contact&status=error");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
}
exit;
?>
