<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

    <h2 class="mb-4">Editar Producto</h2>

    <form action="<?= base_url('productos/update/'.$producto['id']) ?>" method="post">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="<?= $producto['nombre'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="categoria" class="form-label">Categoría</label>
            <input type="text" name="categoria" id="categoria" value="<?= $producto['categoria'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" id="precio" value="<?= $producto['precio'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" name="stock" id="stock" value="<?= $producto['stock'] ?>" class="form-control" required>
        </div>
        <div class="d-flex gap-2">
            <!-- Botón Guardar -->
            <button type="submit" class="btn btn-success">Guardar</button>
            <!-- Botón Cancelar -->
            <a href="<?= base_url('productos') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>

</body>
</html>
