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
    <section class="content-header"><h1>Detalle del Vendedor</h1></section>
    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <p><strong>ID:</strong> <?= $v['id']; ?></p>
            <p><strong>Nombre:</strong> <?= $v['nombre']; ?></p>
            <p><strong>Dirección:</strong> <?= $v['direccion']; ?></p>
            <p><strong>Teléfono:</strong> <?= $v['telefono']; ?></p>
            <p><strong>Fecha Registro:</strong> <?= $v['fecha_registro']; ?></p>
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
