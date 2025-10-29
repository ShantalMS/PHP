<?php
include('../../../../includes/config.php');

$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];

$stmt = $pdo->prepare("INSERT INTO vendedores (nombre, direccion, telefono) VALUES (?, ?, ?)");
$stmt->execute([$nombre, $direccion, $telefono]);

header("Location: ../index.php");
exit();
?>
