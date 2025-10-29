<?php
include('../../../includes/auth.php');
include('../../../includes/config.php');
include('../header_mod.php');

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM vendedores WHERE id=?");
$stmt->execute([$id]);
$v = $stmt->fetch();
?>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <?php include('../../navbar.php'); ?>
  <?php include('../../sidebar.php'); ?>

  <div class="content-wrapper">
    <section class="content-header"><h1>Editar Vendedor</h1></section>
    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <form action="acciones/actualizar.php" method="POST">
              <input type="hidden" name="id" value="<?= $v['id']; ?>">
              <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" value="<?= $v['nombre']; ?>" required>
              </div>
              <div class="form-group">
                <label>Dirección</label>
                <input type="text" name="direccion" class="form-control" value="<?= $v['direccion']; ?>">
              </div>
              <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="<?= $v['telefono']; ?>">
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
