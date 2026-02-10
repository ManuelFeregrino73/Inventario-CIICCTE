
<?php
session_start();

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_ciiccte", 3306);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

if (isset($_POST['login'])) {

    if (empty($_POST['expediente']) || empty($_POST['contraseña'])) {
        echo "<script>alert('Todos los campos son obligatorios');</script>";
        exit;
    }

    $expediente = $_POST['expediente'];
    $contraseña = $_POST['contraseña'];

    // Consulta preparada (evita SQL Injection)
    $stmt = $conexion->prepare("SELECT contraseña FROM administrador WHERE expediente = ?");
    $stmt->bind_param("s", $expediente);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();

        // Verificar contraseña encriptada
        if ($contraseña == $fila['contraseña']) {
            $_SESSION['expediente'] = $expediente;
            header("Location: RegistrosTabla.php");
            exit;
        } else {
            echo "<script>alert('Expediente o contraseña incorrectos');</script>";
        }
    } else {
        echo "<script>alert('Expediente o contraseña incorrectos');</script>";
    }

    $stmt->close();
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Login Inventario - Mestros CIICTE</title>
    <style>
        * {
            box-sizing: border-box;
        }
@media (max-width: 768px) {
    .login-container {
        width: 100%;
        height: 100vh;
        max-width: none;
        border-radius: 0;
        box-shadow: none;
    }

    .titulo {
        font-size: 20px;
    }
}
input:focus {
    outline: none;
    border-color: #193972;
    box-shadow: 0 0 0 2px rgba(25, 57, 114, 0.2);
}
        body {
            margin: 0;
            padding: 0;
            background: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-container {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 420px;
            text-align: center;
            
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo img {
            height: 60px;
        }

        .titulo {
            color: #193972;
            font-size: 24px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        button {
            background-color: #193972;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: 
                transform 0.2s ease,
                box-shadow 0.2s ease,
                background-color 0.2s ease;

            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
        }

        button:hover {
            background-color: #81308D;;
            transform: scale(1.05);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
        }
        button:active {
            transform: scale(0.97);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
        }


        footer {
            margin-top: 30px;
            font-size: 12px;
            color: #888;
        }
        .btn-secundario {
    display: block;
    margin-top: 12px;
    background-color: #555;
    color: white;
    text-align: center;
    padding: 12px;
    border-radius: 8px;
    font-weight: bold;
    text-decoration: none;
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.btn-secundario:hover {
    background-color: #333;
    transform: scale(1.03);
}
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="logoCIICCTE.jpg" alt="Logo CIICCTE">
        </div>
        <div class="titulo">Inventario - Maestros</div>
       <form method="POST" action="">
    <input autocomplete="off" type="text" name="expediente" placeholder="Expediente" required>
    <input type="password" name="contraseña" placeholder="Contraseña" required>
    <button type="submit" name="login">Entrar</button>
</form>

<a href="Inicio.html" class="btn-secundario">Regresar</a>
        
    </div>
</body>
</html>
