<?php
include('../../../includes/auth.php');
include('../../../includes/config.php');

// Solo procesar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    try {
        // Si ya tienes $pdo en config.php, esta parte NO es necesaria.
        // Solo mantenla si no tienes conexión previa.
        $pdo = new PDO("mysql:host=localhost;dbname=market_db;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Insertar datos
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, categoria, precio, stock, fecha_registro)
                               VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$nombre, $categoria, $precio, $stock]);

        // Redirigir después de insertar
        header("Location: ../index.php");
        exit;
    } catch (PDOException $e) {
        echo "❌ Error al insertar el producto: " . $e->getMessage();
    }
} else {
    // Si entran directamente al archivo sin formulario, redirigir
    header("Location: ../crear.php");
    exit;
}
?>
