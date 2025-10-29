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
      <h1>Registrar Vendedor</h1>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <form action="acciones/crear.php" method="POST">
              <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
              </div>

              <div class="form-group">
                <label for="direccion">Dirección</label>
                <input type="text" name="direccion" id="direccion" class="form-control" required>
              </div>

              <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" name="telefono" id="telefono" class="form-control" required>
              </div>

              <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Guardar</button>
                <a href="index.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>
  </div>

  <?php include('../../footer.php'); ?>
</div>

<!-- Scripts de AdminLTE -->
<script src="../../adminlte/plugins/jquery/jquery.min.js"></script>
<script src="../../adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../adminlte/dist/js/adminlte.min.js"></script>
</body>
</html>
