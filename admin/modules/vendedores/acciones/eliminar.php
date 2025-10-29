<?php
include('../../../../includes/config.php');

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM vendedores WHERE id=?");
$stmt->execute([$id]);

header("Location: ../index.php");
exit();
?>
