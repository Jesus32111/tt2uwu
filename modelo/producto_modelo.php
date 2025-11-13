<?php
require_once(__DIR__ . '/database.php');

function get_all_products($category = null) {
    $conexion = get_db_connection();
    
    $sql = "SELECT * FROM products";
    if ($category && $category !== 'all') {
        $sql .= " WHERE category = ?";
    }
    $sql .= " ORDER BY created_at DESC";

    $stmt = $conexion->prepare($sql);

    if ($category && $category !== 'all') {
        $stmt->bind_param("s", $category);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    $conexion->close();
    return $products;
}

function add_product($name, $category, $description, $price, $badge, $image) {
    $conexion = get_db_connection();
    $stmt = $conexion->prepare("INSERT INTO products (name, category, description, price, badge, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdss", $name, $category, $description, $price, $badge, $image);
    
    $success = $stmt->execute();
    
    $stmt->close();
    $conexion->close();
    
    return $success;
}
?>