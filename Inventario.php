<?php
$conexion = new mysqli("localhost", "root", "", "inventario_ciiccte", "3306");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}



//Editar
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["editar"])) {

    $folio = intval($_POST['folio']);

    $cantidad        = $_POST['cantidad'];
    $categoria       = $_POST['categoria'];
    $estado           = $_POST['estado'];
    $ubicacion        = $_POST['ubicacion'];
    $responsable      = $_POST['responsable'];
    $procedencia      = $_POST['procedencia'];
    $fecha_revision   = $_POST['fecha_revision'];
    $usuario_actual   = $_POST['usuario_actual'];
    $observaciones    = $_POST['observaciones'];

    $stmt = $conexion->prepare("
        UPDATE material SET
            cantidad = ?,
            categoria = ?,
            estado = ?,
            ubicacion = ?,
            responsable = ?,
            procedencia = ?,
            fecha_revision = ?,
            usuario_actual = ?,
            observaciones = ?
        WHERE folio = ?
    ");

    $stmt->bind_param(
        "issssssssi",
        $cantidad,
        $categoria,
        $estado,
        $ubicacion,
        $responsable,
        $procedencia,
        $fecha_revision,
        $usuario_actual,
        $observaciones,
        $folio
    );

    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
exit;
}


// Eliminar
if (isset($_GET["eliminar"])) {
    $folio = intval($_GET["eliminar"]);
    if ($folio > 0) {
        $stmt = $conexion->prepare("DELETE FROM material WHERE folio=?");
        $stmt->bind_param("i", $folio);
        $stmt->execute();
        $stmt->close();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}


$filtro_nombre = trim($_GET['filtro_nombre'] ?? '');
$filtro_estado = trim($_GET['filtro_estado'] ?? '');
$filtro_procedencia = trim($_GET['filtro_procedencia'] ?? '');

$sql = "SELECT * FROM material WHERE 1=1";
$params = [];
$types = "";

if ($filtro_nombre !== '') {
    $sql .= " AND nombre = ?";
    $params[] = $filtro_nombre;
    $types .= "s";
}

if ($filtro_estado !== '') {
    $sql .= " AND estado = ?";
    $params[] = $filtro_estado;
    $types .= "s";
}

if ($filtro_procedencia !== '') {
    $sql .= " AND procedencia = ?";
    $params[] = $filtro_procedencia;
    $types .= "s";
}

$stmt = $conexion->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$resultado = $stmt->get_result();
$total_registros = $resultado->num_rows;
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["agregar_material"])) {

    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad'];
    $categoria = $_POST['categoria'];
    $estado = $_POST['estado'];
    $ubicacion = $_POST['ubicacion'];
    $responsable = $_POST['responsable'];
    $procedencia = $_POST['procedencia'];
    $fecha_revision = $_POST['fecha_revision'];
    $usuario_actual = $_POST['usuario_actual'];
    $observaciones = $_POST['observaciones'];

    $stmt = $conexion->prepare("
        INSERT INTO material
        (nombre, cantidad, categoria, estado, ubicacion, responsable, procedencia, fecha_revision, usuario_actual, observaciones)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sissssssss",
        $nombre,
        $cantidad,
        $categoria,
        $estado,
        $ubicacion,
        $responsable,
        $procedencia,
        $fecha_revision,
        $usuario_actual,
        $observaciones
    );


    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inventario CIICCTE</title>
  <style>
    body {
      font-size: 20px;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      color: #333;
      margin: 0;
      padding: 20px;
    }
    .tablas-contenedor {
    display: flex;
    gap: 30px;
    flex-wrap: wrap; /* permite que se acomoden en vertical si la pantalla es estrecha */
    justify-content: center;
  }

.tabla-bloque {

  flex: 1 1 300px;
  max-width: 100%;
  min-height: 200px;
  display: block;          
  overflow-x: auto;        
}


    h1 {
      color:#193972;
      text-align: center;
      margin-bottom: 30px;
    }

    form {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 30px;
    }

    input {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      width: 200px;
    }
    input,
select {
  width: 200px;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
}
select {
  width: 200px;
  padding: 10px;
  border-radius: 8px;
}
  .btn {
    background-color: #193972;
    color: white;
    border: none;
    padding: 12px 25px;
    font-weight: bold;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease,
        background-color 0.2s ease;

    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
}

.btn:hover {
    background-color: #81308D;
    transform: scale(1.05);
}

.btn:active {
    transform: scale(0.97);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
}
    table {
      font-size: 20px;
    width: 100%;
    border-collapse: collapse;
    background-color: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    overflow: hidden;
  }

  th {
    background-color: #193972;
    color: white;
    padding: 10px;
  }
thead {
  background-color: #193972;
}

thead th {
  color: white;
  padding: 12px;
  text-align: center;
  font-weight: 600;
  white-space: nowrap;
}
  td {
    padding: 8px;
    text-align: center;
    border-bottom: 1px solid #ddd;
  }

  h2 {
    text-align: center;
    color: #193972;
  }

  td input {
    width: 90%;
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 6px;
  }

    tr:nth-child(even) {
      background-color: #f5f5f5;
    }

    a {
      color:rgb(0, 0, 0);
      text-decoration: none;
      margin-left: 10px;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }


  .formulario-bloque {
    font-size: 20px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    max-width: 1000px;
    margin: 20px auto;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
  }

@media (max-width: 768px) {
  table {
    min-width: 1100px; /* evita que se aplaste */
  }
}
    @media (max-width: 768px) {
      form {
        flex-direction: column;
        align-items: center;
      }

      input {
        width: 90%;
      }
    }
    .menu-volver {
    position: absolute;
    top: 20px;
    right: 20px;
}



@media (max-width: 768px) {
    .menu-volver {
        position: static;
        margin: 16px;
    }

    .btn.volver {
        width: 100%;
        text-align: center;
        padding: 14px;
        font-size: 18px;
    }
}
  </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

  <!-- jsPDF + autoTable para PDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
</head>
<body>

<div style="position: relative; margin-bottom: 30px; height: 100px;">
  <img src="logoCIICCTE.jpg" alt="CIICCTE"
       style="max-width: 300px; height: auto; position: absolute; left: 20px;">

  <div style="width: 800px; margin: 0 auto; background-color: #193972; border-radius: 12px; padding: 10px 20px; font-size: 20px; text-align: center;">
    <h1 style="color: white; margin: 0;">
      Inventario CIICCTE
    </h1>
  </div>
</div>

<div class="menu-volver">
    <a href="RegistrosTabla.php" class="btn">
        Volver al Menú
    </a>
</div>


<div style="display: flex; justify-content: center; margin-bottom: 20px;">
  <form method="GET" style="display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; align-items: center; max-width: 1000px;" class="formulario-bloque">
    <div>
      <label>Filtrar por Nombre:<br>
      <input list="lista_material" name="filtro_nombre" value="<?= isset($_GET['filtro_nombre']) ? htmlspecialchars($_GET['filtro_nombre']) : '' ?>" style="text-transform: uppercase;"></label>
      <datalist id="lista_material">
        <option value="">Todos</option>
        <?php
        $res = $conexion->query("SELECT DISTINCT nombre FROM material");
        while ($fila = $res->fetch_assoc()):
            $nombre = $fila['nombre'];
        ?>
          <option value="<?= htmlspecialchars($nombre) ?>"></option>
        <?php endwhile; ?>
      </datalist>
    </div>

    <div>
      <label>Filtrar por Estado:<br>
      <select name="filtro_estado">
        <option value="">Todos</option>
        <option value="Disponible" <?= @$_GET['filtro_estado'] == 'Disponible' ? 'selected' : '' ?>>Disponible</option>
        <option value="En uso" <?= @$_GET['filtro_estado'] == 'En uso' ? 'selected' : '' ?>>En uso</option>
        <option value="En mantenimiento" <?= @$_GET['filtro_estado'] == 'En mantenimiento' ? 'selected' : '' ?>>En mantenimiento</option></select>
    </label>
    </div>



    <div>
      <label>Filtrar por Procedencia:<br>
      <input list="lista_procedencia" name="filtro_procedencia" value="<?= isset($_GET['filtro_procedencia']) ? htmlspecialchars($_GET['filtro_procedencia']) : '' ?>"></label>
      <datalist id="lista_procedencia">
        <option value="">Todos</option>
        <?php
        $res = $conexion->query("SELECT DISTINCT procedencia FROM material");
        while ($fila = $res->fetch_assoc()):
            $procedencia = $fila['procedencia'];
        ?>
          <option value="<?= htmlspecialchars($procedencia) ?>"></option>
        <?php endwhile; ?>
      </datalist>
    </div>

    <div style="display: flex; align-items: flex-end;">
      <button  class="btn" type="submit">Aplicar</button>
    </div>
  </form>
</div>

<div style="text-align: center; margin-bottom: 20px;">
  <button class="btn" onclick="descargarExcelInventario()">📥 Descargar Excel</button>
  <button class="btn" onclick="descargarPDFInventario()">📄 Descargar PDF</button>
</div>
<div style="text-align: left;">
  <div style="display: inline-block;font-size: 22px;background-color:#193972;color: white;border-radius: 5px;margin-right: 10px;padding: 10px 20px;font-weight: bold;">
    Total de Registros en Tabla: <strong id="total-registros"><?= $total_registros ?></strong>
      
  </div>
</div>
<br>
<div class="tablas-contenedor">
  

 
  <div class="tabla-bloque">

    <table id = "tablaInventario">
  <thead>
    <tr>
      <th>Nombre</th>
      <th>Cantidad</th>
      <th>Categoría</th>
      <th>Estado</th>
      <th>Ubicación</th>
      <th>Responsable</th>
      <th>Procedencia</th>
      <th>Fecha de Revisión</th>
      <th>Usuario Actual</th>
      <th>Observaciones</th>
      <th>Acciones</th>
    </tr>
  </thead>

  <tbody>
    


<tr style="background-color:#f9f9f9;">
  <form method="POST">
    <td><input type="text" name="nombre" placeholder="Nombre" required></td>
    <td><input type="number" name="cantidad" placeholder="Cantidad" required></td>
    <td><input type="text" name="categoria" placeholder="Categoría"></td>
    <td>
      <select name="estado" required>
        <option value="Disponible">Disponible</option>
        <option value="En uso">En uso</option>
        <option value="En mantenimiento">En mantenimiento</option>
      </select>
    </td>
    <td><input type="text" name="ubicacion" placeholder="Ubicación"></td>
    <td><input type="text" name="responsable" placeholder="Responsable"></td>
    <td><input type="text" name="procedencia" placeholder="Procedencia"></td>
    <td><input type="date" name="fecha_revision"></td>
    <td><input type="text" name="usuario_actual" placeholder="Usuario"></td>
    <td><input type="text" name="observaciones" placeholder="Observaciones"></td>
    <td>
      <button type="submit" name="agregar_material" class="btn">
        Agregar
      </button>
    </td>
  </form>
</tr>


    <?php while ($fila = $resultado->fetch_assoc()): ?>
    <tr>
      <form method="POST">
        <input type="hidden" name="folio" value="<?= $fila['folio'] ?>">

        <td><input type="text" name="nombre" value="<?= $fila['nombre'] ?>"></td>
        <td><input type="text" name="cantidad" value="<?= $fila['cantidad'] ?>"></td>
        <td><input type="text" name="categoria" value="<?= $fila['categoria'] ?>"></td>
        <td><input type="text" name="estado" value="<?= $fila['estado'] ?>"></td>
        <td><input type="text" name="ubicacion" value="<?= $fila['ubicacion'] ?>"></td>
        <td><input type="text" name="responsable" value="<?= $fila['responsable'] ?>"></td>
        <td><input type="text" name="procedencia" value="<?= $fila['procedencia'] ?>"></td>
        <td><input type="date" name="fecha_revision" value="<?= $fila['fecha_revision'] ?>"></td>
        <td><input type="text" name="usuario_actual" value="<?= $fila['usuario_actual'] ?>"></td>
        <td><input type="text" name="observaciones" value="<?= $fila['observaciones'] ?>"></td>

        <td>
          <button type="submit" name="editar" class="btn">Guardar</button>
          <a href="?eliminar=<?= $fila['folio'] ?>" onclick="return confirm('¿Eliminar este material?')">Eliminar</a>
        </td>
      </form>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
  </div>
</div>
<script>
function clonarTablaSinInputs(idTabla) {
  const original = document.getElementById(idTabla);
  const clon = original.cloneNode(true);

  clon.querySelectorAll("input, select").forEach(el => {
    const valor = el.value || "";
    const td = el.closest("td");
    if (td) td.textContent = valor;
  });

  clon.querySelectorAll("th:last-child, td:last-child").forEach(el => el.remove());

  return clon;
}
</script>

<script>
    
    const filtroNombre = "<?= isset($_GET['nombre']) ? preg_replace('/\s+/', '_', $_GET['nombre']) : 'todos' ?>";
    const filtroEstado = "<?= isset($_GET['estado']) ? preg_replace('/\s+/', '_', $_GET['estado']) : 'todos' ?>";
    const filtroProcedencia = "<?= isset($_GET['procedencia']) ? preg_replace('/\s+/', '_', $_GET['procedencia']) : 'todos' ?>";
  
  </script>

  <script>
function descargarExcelInventario() {
  const tablaLimpia = clonarTablaSinInputs("tablaInventario");
  const libro = XLSX.utils.table_to_book(tablaLimpia, { sheet: "Inventario" });

  const nombreArchivo = `inventario_${filtroNombre}_${filtroEstado}_${filtroProcedencia}.xlsx`;
  XLSX.writeFile(libro, nombreArchivo);
}

async function descargarPDFInventario() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF("p", "mm", "a4");

  doc.setFontSize(14);
  doc.text(
    "CIICCTE: Inventario",
    doc.internal.pageSize.getWidth() / 2,
    15,
    { align: "center" }
  );

  const total = document.getElementById("total-registros")?.textContent || "0";
  doc.setFontSize(10);
  doc.text(`Total de registros en tabla: ${total}`, 14, 22);

  const tablaLimpia = clonarTablaSinInputs("tablaInventario");

  doc.autoTable({
    html: tablaLimpia,
    startY: 26,
    theme: "grid",
    styles: {
      fontSize: 8,
      cellPadding: 2,
      halign: "center"
    },
    headStyles: {
      fillColor: [25, 57, 114],
      textColor: 255,
      fontStyle: "bold",
      fontSize: 7
    }
  });

  doc.save(`inventario_${filtroNombre}_${filtroEstado}_${filtroProcedencia}.pdf`);
}
</script>

</body>
</html>
