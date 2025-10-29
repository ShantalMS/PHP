<?php
// Detecta si estás dentro de un módulo o en el panel principal
$currentPath = basename(dirname($_SERVER['PHP_SELF'])); 
$isInModule = ($currentPath === 'productos' || $currentPath === 'vendedores');
$basePath = $isInModule ? '../' : 'modules/';
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Logo -->
  <a href="<?php echo $isInModule ? '../../index.php' : 'index.php'; ?>" class="brand-link">
    <img src="<?php echo $isInModule ? '../../adminlte/dist/img/AdminLTELogo.png' : 'adminlte/dist/img/AdminLTELogo.png'; ?>" alt="Logo" class="brand-image img-circle elevation-3">
    <span class="brand-text font-weight-light">DELICREATIVA</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
        <li class="nav-item">
          <a href="<?php echo $isInModule ? '../../index.php' : 'index.php'; ?>" class="nav-link">
            <i class="nav-icon fas fa-home"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?php echo $basePath; ?>vendedores/index.php" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>Vendedores</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?php echo $basePath; ?>productos/index.php" class="nav-link">
            <i class="nav-icon fas fa-box"></i>
            <p>Productos</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
