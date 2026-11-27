<h1>Catálogo de productos</h1>

<label for="categoria">Categoría</label>
<select id="categoria" name="categoria_id">
    <option value="">Seleccione una categoría</option>
    <?php foreach ($categorias as $categoria): ?>
        <option value="<?= (int) $categoria['id'] ?>">
            <?= htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8') ?>
        </option>
    <?php endforeach; ?>
</select>

<div id="filtros" aria-live="polite"></div>

<label for="buscar">Buscar producto</label>
<input id="buscar" type="search" autocomplete="off">

<table>
    <thead>
        <tr><th>Producto</th><th>Categoría</th><th>Atributos</th></tr>
    </thead>
    <tbody id="resultados"></tbody>
</table>

<!-- Añade aquí tu JavaScript de fetch() y los endpoints del laboratorio. -->
