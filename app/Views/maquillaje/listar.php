<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light container py-5">

<h2 class="mb-4">Productos de Maquillaje</h2>

<!-- Mensajes de éxito o error -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<!-- 🔍 Barra de búsqueda y filtros -->
<form method="get" action="<?= base_url('/productos') ?>" class="row g-3 mb-4">

    <!-- Barra de búsqueda -->
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" 
               placeholder="Buscar por nombre o descripción" 
               value="<?= isset($_GET['search']) ? esc($_GET['search']) : '' ?>">
    </div>

    <!-- Filtro por categoría -->
    <div class="col-md-3">
        <select name="categoria" class="form-select">
            <option value="">Todas las categorías</option>
            <option value="labios" <?= (isset($_GET['categoria']) && $_GET['categoria']=="labios") ? "selected" : "" ?>>Labios</option>
            <option value="rostro" <?= (isset($_GET['categoria']) && $_GET['categoria']=="rostro") ? "selected" : "" ?>>Rostro</option>
            <option value="ojos" <?= (isset($_GET['categoria']) && $_GET['categoria']=="ojos") ? "selected" : "" ?>>Ojos</option>
        </select>
    </div>

    <!-- Filtro por precio -->
    <div class="col-md-2">
        <input type="number" step="0.01" name="precio_min" class="form-control" 
               placeholder="Precio mínimo" value="<?= isset($_GET['precio_min']) ? esc($_GET['precio_min']) : '' ?>">
    </div>

    <div class="col-md-2">
        <input type="number" step="0.01" name="precio_max" class="form-control" 
               placeholder="Precio máximo" value="<?= isset($_GET['precio_max']) ? esc($_GET['precio_max']) : '' ?>">
    </div>

    <div class="col-md-1">
        <button type="submit" class="btn btn-success w-100">Filtrar</button>
    </div>
</form>

<!-- Botón para agregar producto -->
<div class="mb-3">
    <a href="<?= base_url('productos/create') ?>" class="btn btn-primary">➕ Agregar Producto</a>
</div>

<!-- Tabla de productos -->
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php if(!empty($productos)): ?>
        <?php foreach($productos as $producto): ?>
            <tr>
                <td>
                    <?php if ($producto['imagen']): ?>
                        <img src="<?= base_url('uploads/'.$producto['imagen']) ?>" width="60">
                    <?php else: ?>
                        Sin imagen
                    <?php endif; ?>
                </td>
                <td><?= esc($producto['nombre']) ?></td>
                <td><?= esc($producto['descripcion']) ?></td>
                <td><?= esc($producto['categoria']) ?></td>
                <td>S/ <?= number_format($producto['precio'], 2) ?></td>
                <td><?= esc($producto['stock']) ?></td>
                <td>
                    <a href="<?= base_url('/productos/edit/'.$producto['id']) ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="<?= base_url('/productos/delete/'.$producto['id']) ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Seguro de eliminar este producto?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7" class="text-center">No se encontraron productos</td></tr>
    <?php endif; ?>
    </tbody>
</table>

</body>
</html>
