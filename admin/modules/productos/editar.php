<?php
include('../../../includes/auth.php');
include('../../../includes/config.php');
include('../header_mod.php');

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();
?>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <?php include('../../navbar.php'); ?>
  <?php include('../../sidebar.php'); ?>

  <div class="content-wrapper">
    <section class="content-header"><h1>Editar Producto</h1></section>
    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <form action="acciones/actualizar.php" method="POST">
              <input type="hidden" name="id" value="<?= $p['id']; ?>">
              <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" value="<?= $p['nombre']; ?>" required>
              </div>
              <div class="form-group">
                <label>Categoría</label>
                <input type="text" name="categoria" class="form-control" value="<?= $p['categoria']; ?>">
              </div>
              <div class="form-group">
                <label>Precio</label>
                <input type="number" step="0.01" name="precio" class="form-control" value="<?= $p['precio']; ?>" required>
              </div>
              <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" value="<?= $p['stock']; ?>" required>
              </div>
              <button type="submit" class="btn btn-primary">Actualizar</button>
              <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
          </div>
        </div>
      </div>
    </section>
  </div>

  <?php include('../../footer.php'); ?>
</div>
</body>
</html>
