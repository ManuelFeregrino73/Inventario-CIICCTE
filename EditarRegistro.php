<?php
session_start();
if (!isset($_SESSION['expediente'])) {
    header("Location: AccederInventario.php");
    exit();
}

$conexion = new mysqli("localhost", "root", "", "inventario_ciiccte", "3306");

// Verificamos si nos mandaron un ID
if (!isset($_GET['folio'])) {
    echo "ID no proporcionado.";
    exit();
}

$folio = intval($_GET['folio']);

// Primero, cargamos los datos actuales del registro
$query = "SELECT * FROM registro_material WHERE folio = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("i", $folio);
$stmt->execute();
$resultado = $stmt->get_result();
$registro = $resultado->fetch_assoc();

// Si no existe el registro
if (!$registro) {
    echo "Registro no encontrado.";
    exit();
}

// Si enviaron cambios (o sea, si apretaron "guardar cambios")
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha = $_POST['fecha'];
    $expediente = $_POST['expediente'];
    $nombre = $_POST['nombre'];
    $material = $_POST['material'];
    $responsable = $_POST['responsable'];
    $proyecto = $_POST['proyecto'];
    $estado = $_POST['estado'];
   

    // Actualizamos en la base de datos
    $update = "UPDATE registro_material SET 
        fecha = ?, 
        expediente = ?, 
        nombre = ?, 
        material = ?, 
        responsable = ?, 
        proyecto = ?, 
        estado = ?

        WHERE folio = ?";
    $stmt = $conexion->prepare($update);
        $stmt->bind_param(
            "sssssssi",
            $fecha,
            $expediente,
            $nombre,
            $material,
            $responsable,
            $proyecto,
            $estado,
            $folio
        );
    if ($stmt->execute()) {
        header("Location: RegistrosTabla.php?mensaje=Registro actualizado correctamente");
        exit();
    } else {
        echo "Error al actualizar.";
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Registro - Uso de Material CIICCTE</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            font-size: 22px;
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img {
            height: 60px;
        }
        h2 {
            text-align: center;
            color: #193972;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        input[type="text"],
        input[type="date"] {
            width: 100%;
            font-size: 18px;
            padding: 8px;
            margin: 5px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
    background-color: #193972;
    color: white;
    border: none;
    padding: 12px 25px;
    font-weight: bold;
    font-size: 18px;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    width: 100%;
    align-items: center;
    justify-content: center;

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease,
        background-color 0.2s ease;

    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);

        }
        input[type="submit"]:hover {
                background-color: #81308D;
                transform: scale(1.05);
        }
        input[type="submit"]:active {
            transform: scale(0.97);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
        }
        select {
    width: 100%;
    padding: 8px;
    font-size: 18px;
    margin: 5px 0 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="logoCIICCTE.jpg" alt="Logo CIICCTE">
        </div>
        <h2>Editar Registro</h2>

        <form method="POST" autocomplete="off">
            <label>Fecha:</label>
            <input type="date" name="fecha" value="<?= htmlspecialchars($registro['fecha']) ?>" required>

            <label>Expediente:</label>
            <input type="text" name="expediente" value="<?= htmlspecialchars($registro['expediente']) ?>" required>

            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($registro['nombre']) ?>" required>

            <label>Material:</label>
            <input type="text" name="material" value="<?= $registro['material'] ?>" required>

            <label>Responsable:</label>
            <input type="text" name="responsable" value="<?= htmlspecialchars($registro['responsable']) ?>" required>

            <label>Proyecto:</label>
            <input type="text" name="proyecto" value="<?= htmlspecialchars($registro['proyecto']) ?>" required>

            <label>Estado:
            <select name="estado" required>
                <option value="En uso" <?= $registro['estado'] == 'En uso' ? 'selected' : '' ?>>En uso</option>
                <option value="Devolucion" <?= $registro['estado'] == 'Devolucion' ? 'selected' : '' ?>>Devolucion</option>
                <option value="En mantenimiento" <?= $registro['estado'] == 'En mantenimiento' ? 'selected' : '' ?>>En mantenimiento</option>
            </select>
            </label>

            <input type="submit" value="Guardar cambios">
        </form>
    </div>
</body>
</html>



