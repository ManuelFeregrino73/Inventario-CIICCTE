<?php
header("Content-Type: application/json; charset=utf-8");

$conexion = new mysqli("localhost", "root", "", "inventario_ciiccte", "3306");

if ($conexion->connect_error) {
    echo json_encode([
        "status" => "error",
        "mensaje" => "Conexión fallida"
    ]);
    exit;
}

function limpiar($dato) {
    return trim($dato);
}

// Datos del formulario
$fecha       = limpiar($_POST['fecha'] ?? '');
$expediente  = limpiar($_POST['expediente'] ?? '');
$nombre      = limpiar($_POST['nombre'] ?? '');
$material    = limpiar($_POST['material'] ?? '');
$responsable = limpiar($_POST['responsable'] ?? '');
$proyecto    = limpiar($_POST['proyecto'] ?? '');
$estado      = limpiar($_POST['estado'] ?? '');

// Validación
if (
    empty($fecha) || empty($expediente) || empty($nombre) ||
    empty($material) || empty($responsable) ||
    empty($proyecto) || empty($estado)
) {
    echo json_encode([
        "status" => "error",
        "mensaje" => "Todos los campos son obligatorios"
    ]);
    exit;
}

/* =========================
   INSERTAR REGISTRO
========================= */
$insert = $conexion->prepare("
    INSERT INTO registro_material
    (fecha, expediente, nombre, material, responsable, proyecto, estado)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$insert->bind_param(
    "sssssss",
    $fecha,
    $expediente,
    $nombre,
    $material,
    $responsable,
    $proyecto,
    $estado
);

if (!$insert->execute()) {
    echo json_encode([
        "status" => "error",
        "mensaje" => "Error al insertar registro"
    ]);
    exit;
}

$insert->close();


if ($estado === "En uso") {
    $nuevo_estado = "En uso";
    $usuario_actual = $nombre;

} elseif ($estado === "Devolucion") {
    $nuevo_estado = "Disponible";
    $usuario_actual = "No Asignado";

} elseif ($estado === "En mantenimiento") {
    $nuevo_estado = "En mantenimiento";
    $usuario_actual = $nombre;
}

$update = $conexion->prepare("
    UPDATE material
    SET estado = ?, usuario_actual = ?
    WHERE nombre = ?
");

$update->bind_param(
    "sss",
    $nuevo_estado,
    $usuario_actual,
    $material
);

$update->execute();
$update->close();

$conexion->close();

echo json_encode([
    "status" => "ok",
    "mensaje" => "Registro guardado y inventario actualizado correctamente"
]);
?>
