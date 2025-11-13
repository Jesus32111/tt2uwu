<?php
require_once(__DIR__ . '/../modelo/producto_modelo.php');

function get_products() {
    $category = isset($_GET['category']) ? $_GET['category'] : 'all';
    return get_all_products($category);
}
?>