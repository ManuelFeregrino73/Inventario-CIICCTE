<?php
session_start();
if (!isset($_SESSION['expediente'])) {
    header("Location: AccesoInventario.php");
    exit();
}

$conexion = new mysqli("localhost", "root", "", "inventario_ciiccte", "3306");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $folio = intval($_POST['folio']);

    $query = "DELETE FROM registro_material WHERE folio = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $folio);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header("Location: RegistroTabla.php?mensaje=Registro eliminado correctamente");
        exit();
    } else {
        $mensaje = "Error al eliminar el registro.";
    }
} else if (isset($_GET['folio'])) {
    $folio = intval($_GET['folio']);
} else {
    $mensaje = "Folio no válido.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Eliminación - Registro CIICCTE</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            text-align: center;
            padding: 60px;
        }
        .card {
            background-color: #ebebeb;
            border: 2px solid #fff;
            color: #193972;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
        }
        button, a {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease,
                background-color 0.2s ease;

            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
        }
        .btn-delete {
            background-color: #193972;
            color: #fff;
        }
        .btn-cancel {
            background-color: #ccc;
            color: #333;
        }

        
        .btn-delete:hover {
            background-color: #81308D;
            transform: scale(1.05);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
        }

        .btn-cancel:hover {
            background-color: #aaa;
            transform: scale(1.05);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
        }

        
        .btn-delete:active,
        .btn-cancel:active {
            transform: scale(0.97);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
        }

        .logo {
            width: 45%;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <img src="logoCIICCTE.jpg" alt="Logo CIICCTE" class="logo">
    <div class="card">
        <h2>¿Estás seguro de que deseas eliminar este registro?</h2>
        <?php if (isset($mensaje)): ?>
            <p><?= $mensaje ?></p>
        <?php else: ?>
        <form method="POST">
            <input type="hidden" name="folio" value="<?= $folio ?>">
            <button type="submit" class="btn-delete">Sí, eliminar</button>
            <a href="RegistrosTabla.php" class="btn-cancel">Cancelar</a>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>

