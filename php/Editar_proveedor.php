<?php
require __DIR__ . '/conexion.php';
require __DIR__ . '/../includes/Funciones_Proveedores.php';

if (!isset($_GET['id'])) {
    header("Location: Proveedores.php");
    exit;
}

$id = $_GET['id'];

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre_proveedor'];
    $empresa = $_POST['nombre_empresa'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    $stmt = $conexion->prepare("UPDATE proveedores SET nombre_proveedor=?, nombre_empresa=?, telefono=?, direccion=? WHERE id_proveedor=?");
    $stmt->execute([$nombre, $empresa, $telefono, $direccion, $id]);

    header("Location: Proveedores.php");
    exit;
}

// Obtener datos actuales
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
<title>Editar Proveedor</title>
<link rel="stylesheet" href="../css/inven.css">
</head>
<body>
<h2>Editar proveedor</h2>
<form action="" method="POST">
  <label>Nombre:</label>
  <input type="text" name="nombre_proveedor" value="<?php echo htmlspecialchars($proveedor['nombre_proveedor']); ?>" required>
  <label>Empresa:</label>
  <input type="text" name="nombre_empresa" value="<?php echo htmlspecialchars($proveedor['nombre_empresa']); ?>" required>
  <label>Teléfono:</label>
  <input type="text" name="telefono" value="<?php echo htmlspecialchars($proveedor['telefono']); ?>" required>
  <label>Dirección:</label>
  <input type="text" name="direccion" value="<?php echo htmlspecialchars($proveedor['direccion']); ?>" required>
  <button type="submit">Guardar cambios</button>
</form>
<a href="Proveedores.php">⬅️ Volver</a>
</body>
</html>
