<?php
session_start();
include('includes/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario = $_POST['usuario'];
  $password = $_POST['password'];

  $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ? AND password = ?");
  $stmt->execute([$usuario, $password]);
  $user = $stmt->fetch();

  if ($user) {
    $_SESSION['user'] = $user['usuario'];
    header("Location: admin/index.php");
    exit;
  } else {
    $error = "Usuario o contraseña incorrectos";
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | DELICREATIVA</title>

  <link rel="stylesheet" href="admin/adminlte/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="admin/adminlte/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <b>DELI</b>CREATIVA
  </div>

  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Inicia sesión para continuar</p>

      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="input-group mb-3">
          <input type="text" name="usuario" class="form-control" placeholder="Usuario" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="admin/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="admin/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="admin/adminlte/dist/js/adminlte.min.js"></script>
</body>
</html>
