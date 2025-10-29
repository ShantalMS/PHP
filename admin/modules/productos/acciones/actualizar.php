<?php
include('../../../../includes/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'];
  $nombre = $_POST['nombre'];
  $categoria = $_POST['categoria'];
  $precio = $_POST['precio'];
  $stock = $_POST['stock'];

  $stmt = $pdo->prepare("UPDATE productos SET nombre=?, categoria=?, precio=?, stock=? WHERE id=?");
  $stmt->execute([$nombre, $categoria, $precio, $stock, $id]);

  header("Location: ../index.php");
  exit;
}
?>
