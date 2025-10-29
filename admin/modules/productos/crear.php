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
      <h1>Registrar Producto</h1>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <form action="acciones/crear.php" method="POST">
              <div class="form-group">
                <label>Nombre del producto</label>
                <input type="text" name="nombre" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Categoría</label>
                <input type="text" name="categoria" class="form-control">
              </div>
              <div class="form-group">
                <label>Precio (S/)</label>
                <input type="number" step="0.01" name="precio" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-success">Guardar</button>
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
