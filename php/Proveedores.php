<?php

require __DIR__ . '/conexion.php';  // tu conexión a la DB
require __DIR__ . '/../includes/Funciones_Proveedores.php';

// Eliminar proveedor
if(isset($_POST['id_eliminar'])){
    $id = $_POST['id_eliminar'];
    $stmt = $conexion->prepare("DELETE FROM proveedores WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: Proveedores.php");
    exit;
}

// Editar proveedor
if(isset($_POST['id_editar'])){
    $id = $_POST['id_editar'];
    $nombre = $_POST['nombre_proveedor'];
    $empresa = $_POST['nombre_empresa'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    $stmt = $conexion->prepare("UPDATE proveedores SET nombre_proveedor=?, nombre_empresa=?, telefono=?, direccion=? WHERE id=?");
    $stmt->execute([$nombre, $empresa, $telefono, $direccion, $id]);
    header("Location: Proveedores.php");
    exit;
}

// Obtener todos los proveedores
$proveedores = obtenerProveedores($conexion);

// Mostrar HTML
include __DIR__ . '/../html/proveedores.html';
?>
