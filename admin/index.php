<?php
include('../includes/auth.php');
include('header.php');
?>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <?php include('navbar.php'); ?>
  <?php include('sidebar.php'); ?>

  <!-- Contenido principal -->
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <h1>Panel de Control - DELICREATIVA 💖</h1>
        <p>Bienvenida, <b><?php echo $_SESSION['user']; ?></b> 👋</p>
        <p>Has iniciado sesión correctamente. Usa el menú lateral para gestionar tus productos y vendedores.</p>
      </div>
    </section>
  </div>

  <?php include('footer.php'); ?>
</div>
</body>
</html>
