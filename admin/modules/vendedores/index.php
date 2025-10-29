<?php
include('../../../includes/auth.php');
include('../../../includes/config.php');
include('../header_mod.php');
?>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <?php include('../../navbar.php'); ?>
  <?php include('../../sidebar.php'); ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Vendedores</h1>
      <a href="crear.php" class="btn btn-primary mt-2"><i class="fas fa-plus"></i> Nuevo Vendedor</a>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <table class="table table-bordered table-hover">
              <thead class="thead-dark">
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Dirección</th>
                  <th>Teléfono</th>
                  <th>Fecha</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM vendedores ORDER BY id DESC");
                while($v = $stmt->fetch()){
                ?>
                <tr>
                  <td><?= $v['id']; ?></td>
                  <td><?= $v['nombre']; ?></td>
                  <td><?= $v['direccion']; ?></td>
                  <td><?= $v['telefono']; ?></td>
                  <td><?= $v['fecha_registro']; ?></td>
                  <td>
                    <a href="detalle.php?id=<?= $v['id']; ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                    <a href="editar.php?id=<?= $v['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <a href="acciones/eliminar.php?id=<?= $v['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este vendedor?')"><i class="fas fa-trash"></i></a>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </div>

  <?php include('../../footer.php'); ?>
</div>    

<!-- Scripts -->
<script src="../../adminlte/plugins/jquery/jquery.min.js"></script>
<script src="../../adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../adminlte/dist/js/adminlte.min.js"></script>
</body>
</html>
