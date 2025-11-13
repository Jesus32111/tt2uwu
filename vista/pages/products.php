<?php
$pageTitle = 'Productos';
$currentPage = 'products';
?>

<main>
    <div class="breadcrumb">
        <div class="container">
            <a href="/">Inicio</a>
            <span>/</span>
            <span>Productos</span>
        </div>
    </div>

    <section class="section products-section">
        <div class="container">
            <div class="section-header animate-fade-in-up">
                <h2 class="section-title">Nuestros Productos</h2>
                <p class="section-subtitle">Encuentra productos de alta calidad para el cuidado integral de tu mascota</p>
            </div>

            <div class="products-filters">
                <?php
                $current_category = isset($_GET['category']) ? $_GET['category'] : 'all';
                $categories = ['all' => 'Todos', 'Alimentos' => 'Alimentos', 'Medicamentos' => 'Medicamentos', 'Accesorios' => 'Accesorios', 'Higiene' => 'Higiene', 'Suplementos' => 'Suplementos'];
                
                foreach ($categories as $key => $value) {
                    $active_class = ($current_category === $key) ? 'active' : '';
                    echo '<a href="?page=products&category=' . $key . '" class="filter-btn ' . $active_class . '">' . $value . '</a>';
                }
                ?>
            </div>
            
            <?php if (isset($_SESSION['usuario'])) : ?>
                <div class="add-product-container">
                    <a href="#custom-add-product-modal" class="btn btn-primary">Añadir Producto</a>
                </div>
            <?php endif; ?>

            <div class="products-grid">
                <?php
                require_once __DIR__ . '/../../controlador/productos_controlador.php';
                $products = get_products();

                if (!empty($products)) {
                    foreach ($products as $product) {
                        include __DIR__ . '/../partials/product-card.php';
                    }
                } else {
                    echo '<p class="empty-products-message">Aún no hay productos disponibles. ¡Vuelve pronto!</p>';
                }
                ?>
            </div>

            <div class="pagination">
                <button class="pagination-btn">&laquo;</button>
                <button class="pagination-btn active">1</button>
                <button class="pagination-btn">2</button>
                <button class="pagination-btn">3</button>
                <button class="pagination-btn">4</button>
                <button class="pagination-btn">&raquo;</button>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../partials/add-product-modal.php'; ?>
