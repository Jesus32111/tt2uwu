<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_admin() {
    if (!isset($_SESSION['usuario']['rol']) || $_SESSION['usuario']['rol'] !== 'admin') {
        http_response_code(403);
        echo "Acceso denegado. No tienes permisos de administrador.";
        exit;
    }
}
?>