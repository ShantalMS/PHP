<?php
include('../../../includes/auth.php');
include('../../../includes/config.php');
include('../header_mod.php');
<form action="acciones/crear.php" method="POST">

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = $_POST['nombre'];
  $categoria = $_POST['categoria'];
  $precio = $_POST['precio'];
  $stock = $_POST['stock'];

  $stmt = $pdo->prepare("INSERT INTO productos (nombre, categoria, precio, stock, fecha_registro) VALUES (?, ?, ?, ?, NOW())");
  $stmt->execute([$nombre, $categoria, $precio, $stock]);

  header("Location: ../index.php");
  exit;
}
?>
