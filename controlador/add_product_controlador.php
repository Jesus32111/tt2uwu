<?php
session_start();
require_once(__DIR__ . '/../modelo/producto_modelo.php');
require_once(__DIR__ . '/auth_controlador.php');

require_admin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $badge = trim($_POST['badge']);
    $image = trim($_POST['image']);

    if (empty($name) || empty($category) || empty($description) || empty($price) || empty($image)) {
        $_SESSION['error'] = "Por favor, complete todos los campos requeridos.";
        header("Location: ../index.php?page=products");
        exit;
    }

    if (!is_numeric($price) || $price < 0) {
        $_SESSION['error'] = "Por favor, ingrese un precio válido.";
        header("Location: ../index.php?page=products");
        exit;
    }

    if (!filter_var($image, FILTER_VALIDATE_URL)) {
        $_SESSION['error'] = "Por favor, ingrese una URL de imagen válida.";
        header("Location: ../index.php?page=products");
        exit;
    }

    $success = add_product($name, $category, $description, $price, $badge, $image);

    if ($success) {
        $_SESSION['success'] = "Producto añadido con éxito.";
    } else {
        $_SESSION['error'] = "Hubo un error al añadir el producto. Por favor, inténtelo de nuevo.";
    }

    header("Location: ../index.php?page=products");
    exit;
}
?>
