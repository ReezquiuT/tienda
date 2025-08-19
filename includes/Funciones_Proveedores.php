<?php
// Obtener todos los proveedores
function obtenerProveedores($conexion) {
    $stmt = $conexion->query("SELECT * FROM proveedores ORDER BY nombre_proveedor");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Obtener visitas próximas
function obtenerVisitas($conexion) {
    $stmt = $conexion->query("
        SELECT v.fecha_visita, p.nombre_proveedor
        FROM visitas v
        JOIN proveedores p ON v.id_proveedor = p.id_proveedor
        WHERE v.fecha_visita >= CURDATE()
        ORDER BY v.fecha_visita ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
