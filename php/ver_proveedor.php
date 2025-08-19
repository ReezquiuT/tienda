<?php
require __DIR__ . '/conexion.php';
require __DIR__ . '/../includes/Funciones_Proveedores.php';

if (!isset($_GET['id'])) {
    header("Location: Proveedores.php");
    exit;
}

$id = $_GET['id'];
$stmt = $conexion->prepare("SELECT * FROM proveedores WHERE id_proveedor = ?");
$stmt->execute([$id]);
$proveedor = $stmt->fetch();

if (!$proveedor) {
    echo "Proveedor no encontrado";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ver Proveedor</title>
<link rel="stylesheet" href="../css/inven.css">
</head>
<body>
<h2>Detalles del proveedor</h2>
<p><strong>Nombre:</strong> <?php echo htmlspecialchars($proveedor['nombre_proveedor']); ?></p>
<p><strong>Empresa:</strong> <?php echo htmlspecialchars($proveedor['nombre_empresa']); ?></p>
<p><strong>Teléfono:</strong> <?php echo htmlspecialchars($proveedor['telefono']); ?></p>
<p><strong>Dirección:</strong> <?php echo htmlspecialchars($proveedor['direccion']); ?></p>
<a href="Proveedores.php">⬅️ Volver</a>
</body>
</html>
