<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

<h2 class="mb-4">Editar Producto</h2>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach (session()->getFlashdata('errors') as $err): ?>
        <li><?= esc($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="<?= base_url('productos/update/'.$producto['id']) ?>" method="post" enctype="multipart/form-data" class="p-4 border rounded bg-white shadow">
  <?= csrf_field() ?>

  <div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" value="<?= old('nombre', $producto['nombre']) ?>"
           class="form-control <?= session('errors.nombre') ? 'is-invalid' : '' ?>" required>
    <div class="invalid-feedback"><?= session('errors.nombre') ?></div>
  </div>

  <div class="mb-3">
    <label class="form-label">Categoría</label>
    <input type="text" name="categoria" value="<?= old('categoria', $producto['categoria']) ?>"
           class="form-control <?= session('errors.categoria') ? 'is-invalid' : '' ?>" required>
    <div class="invalid-feedback"><?= session('errors.categoria') ?></div>
  </div>

  <div class="mb-3">
    <label class="form-label">Precio (S/.)</label>
    <input type="number" step="0.01" name="precio" value="<?= old('precio', $producto['precio']) ?>"
           class="form-control <?= session('errors.precio') ? 'is-invalid' : '' ?>" required>
    <div class="invalid-feedback"><?= session('errors.precio') ?></div>
  </div>

  <div class="mb-3">
    <label class="form-label">Stock</label>
    <input type="number" name="stock" value="<?= old('stock', $producto['stock']) ?>"
           class="form-control <?= session('errors.stock') ? 'is-invalid' : '' ?>" required>
    <div class="invalid-feedback"><?= session('errors.stock') ?></div>
  </div>

  <div class="mb-3">
    <label class="form-label">Descripción (opcional)</label>
    <textarea name="descripcion" rows="3"
              class="form-control <?= session('errors.descripcion') ? 'is-invalid' : '' ?>"><?= old('descripcion', $producto['descripcion']) ?></textarea>
    <div class="invalid-feedback"><?= session('errors.descripcion') ?></div>
  </div>

  <div class="mb-3">
    <label class="form-label">Imagen (opcional)</label>
    <input type="file" name="imagen" class="form-control <?= session('errors.imagen') ? 'is-invalid' : '' ?>">
    <div class="invalid-feedback"><?= session('errors.imagen') ?></div>

    <?php if (!empty($producto['imagen'])): ?>
      <p class="mt-2">Imagen actual:</p>
      <img src="<?= base_url('uploads/'.$producto['imagen']) ?>" width="120" class="img-thumbnail">
    <?php endif; ?>
  </div>

  <div class="d-flex gap-2">
    <button class="btn btn-success" type="submit">Guardar</button>
    <a class="btn btn-secondary" href="<?= base_url('productos') ?>">Cancelar</a>
  </div>

  <?php if (isset($_SESSION['success'])): ?>
    <div style="color: green; font-weight: bold;">
        <?= $_SESSION['success'] ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div style="color: red; font-weight: bold;">
        <?= $_SESSION['error'] ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

</form>
</body>
</html>

