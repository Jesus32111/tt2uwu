<div id="custom-add-product-modal" class="custom-modal">
    <div class="modal-content">
        <a href="#" class="modal-close">&times;</a>
        <h3>Añadir Nuevo Producto</h3>
        <form action="controlador/add_product_controlador.php" method="POST">
            <div class="form-group">
                <label for="name">Nombre del Producto</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="category">Categoría</label>
                <select id="category" name="category" required>
                    <option value="Alimentos">Alimentos</option>
                    <option value="Medicamentos">Medicamentos</option>
                    <option value="Accesorios">Accesorios</option>
                    <option value="Higiene">Higiene</option>
                    <option value="Suplementos">Suplementos</option>
                </select>
            </div>
            <div class="form-group">
                <label for="description">Descripción</label>
                <textarea id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="price">Precio</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="badge">Insignia</label>
                <select id="badge" name="badge">
                    <option value="">Ninguna</option>
                    <option value="Destacado">Destacado</option>
                    <option value="Nuevo">Nuevo</option>
                    <option value="Más vendido">Más vendido</option>
                </select>
            </div>
            <div class="form-group">
                <label for="image">URL de la Imagen (Imgur)</label>
                <input type="text" id="image" name="image" required>
            </div>
            <button type="submit" class="btn btn-primary">Añadir Producto</button>
        </form>
    </div>
</div>
