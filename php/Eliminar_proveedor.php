<?php
require __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $stmt = $conexion->prepare("DELETE FROM proveedores WHERE id_proveedor = ?");
    $stmt->execute([$id]);
}

header("Location: Proveedores.php");
exit;
?>
