<?php
include('../../../../includes/config.php');

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];

$stmt = $pdo->prepare("UPDATE vendedores SET nombre=?, direccion=?, telefono=? WHERE id=?");
$stmt->execute([$nombre, $direccion, $telefono, $id]);

header("Location: ../index.php");
exit();
?>
