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
    <section class="content-header"><h1>Detalle del Producto</h1></section>
    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <p><strong>ID:</strong> <?= $p['id']; ?></p>
            <p><strong>Nombre:</strong> <?= $p['nombre']; ?></p>
            <p><strong>Categoría:</strong> <?= $p['categoria']; ?></p>
            <p><strong>Precio:</strong> S/ <?= number_format($p['precio'], 2); ?></p>
            <p><strong>Stock:</strong> <?= $p['stock']; ?></p>
            <p><strong>Fecha de registro:</strong> <?= $p['fecha_registro']; ?></p>
            <a href="index.php" class="btn btn-secondary">Volver</a>
          </div>
        </div>
      </div>
    </section>
  </div>

  <?php include('../../footer.php'); ?>
</div>
</body>
</html>
