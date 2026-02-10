<?php
session_start();

// Si no hay sesión iniciada, redirige al login
if (!isset($_SESSION['expediente'])) {
    header("Location: AccesoInventario.php");
    exit();
}


// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inventario_ciiccte", "3306");



// Obtener filtros desde GET
$mes = isset($_GET['mes']) ? $_GET['mes'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');
$dia = isset($_GET['dia']) ? $_GET['dia'] : null;
$expediente = isset($_GET['expediente']) ? $_GET['expediente'] : null;
$estado = isset($_GET['estado']) ? $_GET['estado'] : null;
$material = isset($_GET['material']) ? $_GET['material'] : null;


// Construcción dinámica del WHERE
$condiciones = ["MONTH(fecha) = ?", "YEAR(fecha) = ?"];
$parametros = [$mes, $year];
$tipos = "ii";

if (!empty($dia)) {
    $condiciones[] = "DAY(fecha) = ?";
    $parametros[] = $dia;
    $tipos .= "i";
}

if (!empty($expediente)) {
    $condiciones[] = "expediente = ?";
    $parametros[] = $expediente;
    $tipos .= "s";
}

if (!empty($estado)) {
    $condiciones[] = "estado = ?";
    $parametros[] = $estado;
    $tipos .= "s";
}
if (!empty($material)) {
    $condiciones[] = "material = ?";
    $parametros[] = $material;
    $tipos .= "s";
}




// Consulta final
$query = "
    SELECT * 
    FROM registro_material 
    WHERE " . implode(" AND ", $condiciones) . "
    ORDER BY fecha DESC, folio DESC
";
$stmt = $conexion->prepare($query);

// Asociar parámetros
$stmt->bind_param($tipos, ...$parametros);
$stmt->execute();
$resultado = $stmt->get_result();
$total_registros = $resultado->num_rows;
?>


<!DOCTYPE html>
<html lang="es">
<head>


  <meta charset="UTF-8">
  <title>Registro de Uso de Material</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background-color: #fafafa;
    }
    h1, h2 {
      color: #333;
    }
    
    table {
  width: 100%;
  border-collapse: collapse;
  font-size: 20px;
  background-color: white;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  border-radius: 12px;
  overflow: hidden;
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
  .formulario-bloque {
    font-size: 24px;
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
td {
  padding: 8px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}

tr:nth-child(even) {
  background-color: #f5f5f5;
}
    button {
      margin-right: 10px;
      font-size: 18px;
      padding: 10px 20px;
      font-weight: bold;
      cursor: pointer;
      border: none;
      background-color:#193972;
      color: white;
      border-radius: 5px;
          transition: 
        transform 0.2s ease,
        box-shadow 0.2s ease,
        background-color 0.2s ease;

    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
    }
    
        button:hover {
            background-color: #81308D;
            transform: scale(1.05);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
        }
        button:active {
            transform: scale(0.97);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
        }

    form {
      margin-bottom: 20px;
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

  </style>





  <!-- SheetJS para Excel -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

  <!-- jsPDF + autoTable para PDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
</head>





<body>

<br><br>
<div style="position: relative; margin-bottom: 30px; height: 100px;">
  <img src="logoCIICCTE.jpg" alt="CIICCTE"
       style="max-width: 300px; height: auto; position: absolute; left: 20px;">

  <div style="width: 800px; margin: 0 auto; background-color: #193972; border-radius: 12px; padding: 10px 20px; font-size: 20px; text-align: center;">
    <h1 style="color: white; margin: 0;">
      Registro de Entrada y Salida de Material
    </h1>
  </div>
</div>




<div style="position: absolute; top: 20px; right: 20px; display: flex; flex-direction: column; gap: 10px;">
  
  <form action="AccesoInventario.php" method="post">
    <button type="submit" style="background-color: #555; color: white; width: 180px;">Cerrar sesión</button>
  </form>

  <a href="Inventario.php">
    <button style="background-color: solid #193972; color: white; width: 180px;">Inventario</button>
  </a>
    <br>
    <a href="GenerarQR.html">
    <button style="background-color: solid #193972; color: white; width: 180px;">Generar QR</button>
  </a>

</div>




<br> <br><br>
<div style="display: flex; justify-content: center; margin-bottom: 20px; ">
  <form method="GET" style="display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; align-items: center; max-width: 1300px; font-size: 24px;" class="formulario-bloque">
    <div >
  <label>Día:
      <select name="dia">
        <option value="">Todos</option>
        <?php for ($d = 1; $d <= 31; $d++): ?>
          <option value="<?= $d ?>" <?= isset($_GET['dia']) && $_GET['dia'] == $d ? "selected" : "" ?>><?= $d ?></option>
        <?php endfor; ?>
      </select>
    </label>
        </div>
  <div>
    <label>Mes:
      <select name="mes">
        <?php for ($m = 1; $m <= 12; $m++): ?>
          <option value="<?= $m ?>" <?= $m == $mes ? "selected" : "" ?>><?= date("F", mktime(0, 0, 0, $m, 10)) ?></option>
        <?php endfor; ?>
      </select>
    </label>
        </div>
  <div>
    <label>Año:
      <select name="year">
        <?php for ($a = 2023; $a <= date("Y") + 1; $a++): ?>
          <option value="<?= $a ?>" <?= $a == $year ? "selected" : "" ?>><?= $a ?></option>
        <?php endfor; ?>
      </select>
    </label>
        </div>
        <div>
<label>Expediente:
  <input list="expediente" style="text-transform: uppercase;" name="expediente" value="<?= isset($_GET['expediente']) ? htmlspecialchars($_GET['expediente']) : '' ?>">
  <datalist id="expediente">
    <option value="">Todos</option>
    <?php
    $res = $conexion->query("SELECT DISTINCT expediente FROM registro_material");
    while ($fila = $res->fetch_assoc()):
      $expediente = $fila['expediente'];
    ?>
      <option value="<?= htmlspecialchars($expediente) ?>"></option>
    <?php endwhile; ?>
  </datalist>
</label>
    </div>
    <div>
    <label>Estado:
      <select name="estado">
        <option value="">Todos</option>
        <option value="En uso" <?= @$_GET['En uso'] == 'En uso' ? 'selected' : '' ?>>En uso</option>
        <option value="Devolucion" <?= @$_GET['Devolucion'] == 'Devolucion' ? 'selected' : '' ?>>Devolucion</option>
        <option value="En mantenimiento" <?= @$_GET['En mantenimiento'] == 'En mantenimiento' ? 'selected' : '' ?>>En mantenimiento</option>
      </select>
    </label>
    </div>
  <div>
<label>Material:
  <input list="lista_material" name="material" value="<?= isset($_GET['material']) ? htmlspecialchars($_GET['material']) : '' ?>">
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
</label>
    </div>



    <div style="flex-basis: 100%; text-align: center; margin-top: 10px;">
      <button type="submit" style="width: 180px;">Filtrar</button>
    </div>
  </form>
</div>

<!-- Botones de descarga centrados -->
<div style="text-align: center; margin-bottom: 20px;">
  <button onclick="descargarExcel()">📥 Descargar Excel</button>
  <button onclick="descargarPDF()">📄 Descargar PDF</button>
</div>

<div style="text-align: left;">
  <div style="display: inline-block;font-size: 22px;background-color:#193972;color: white;border-radius: 5px;margin-right: 10px;padding: 10px 20px;font-weight: bold;">
    Total de Registros en Tabla: <strong id="total-registros"><?= $total_registros ?></strong>
      
  </div>
</div>
  <br> 
  <table id="tablaMaterial">
 
    <thead>
      <tr>
        <th>No.</th>
        <th>Fecha</th>
        <th>Expediente</th>
        <th>Nombre</th>
        <th>Material</th>
        <th>Responsable</th>
        <th>Proyecto</th>
        <th>Estado</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($fila = $resultado->fetch_assoc()): ?>
        <tr>
          <td><?= $fila['folio'] ?></td>
          <td><?= $fila['fecha'] ?></td>
          <td><?= $fila['expediente'] ?></td>
          <td><?= $fila['nombre'] ?></td>
          <td><?= $fila['material'] ?></td>
          <td><?= $fila['responsable'] ?></td>
          <td><?= $fila['proyecto'] ?></td>
          <td><?= $fila['estado'] ?></td>
          <td>
          <a href="EditarRegistro.php?folio=<?= $fila['folio'] ?>">Editar</a> |

          <a href="eliminar_registro.php?folio=<?= $fila['folio'] ?>" onclick="return confirm('¿Seguro que quieres eliminar este registro?')">Eliminar</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <script>
    const filtroYear = "<?= $year ?>";
    const filtroMes = "<?= str_pad($mes, 2, '0', STR_PAD_LEFT) ?>";
    const filtroDia = "<?= isset($_GET['dia']) ? str_pad($_GET['dia'], 2, '0', STR_PAD_LEFT) : 'todos' ?>";
    const filtroExpediente = "<?= isset($_GET['expediente']) ? preg_replace('/\s+/', '_', $_GET['expediente']) : 'todos' ?>";
    const filtroEstado = "<?= isset($_GET['estado']) ? preg_replace('/\s+/', '_', $_GET['estado']) : 'todos' ?>";
    const filtroMaterial = "<?= isset($_GET['material']) ? preg_replace('/\s+/', '_', $_GET['material']) : 'todos' ?>";
  
  </script>

  <script>
    function descargarExcel() {
      const tabla = document.getElementById("tablaMaterial");
      const libro = XLSX.utils.table_to_book(tabla, { sheet: "Registro Material" });

      const nombreArchivo = `registros_${filtroYear}-${filtroMes}-${filtroDia}_${filtroExpediente}_${filtroEstado}_${filtroMaterial}.xlsx`;
      XLSX.writeFile(libro, nombreArchivo);
    }

    async function descargarPDF() {
  const { jsPDF } = window.jspdf;

  
  const doc = new jsPDF("p", "mm", "a4");

  
  doc.setFontSize(14);
  doc.text(
  "CIICCTE: Registro de Material",
  doc.internal.pageSize.getWidth() / 2,
  15,
  { align: "center" }
);

  const total = document.getElementById("total-registros")?.textContent || "0";
  doc.setFontSize(10);
  doc.text(`Total de registros en tabla: ${total}`, 14, 22);

  doc.autoTable({
    html: "#tablaMaterial",
    startY: 26,
    theme: "grid",

    styles: {
      fontSize: 8,
      cellPadding: 2,
      halign: "center",
      valign: "middle",
      overflow: "linebreak",
    },

    headStyles: {
      fillColor: [25, 57, 114], 
      textColor: 255,
      fontStyle: "bold",
    },

    tableWidth: "auto", 
    margin: { left: 10, right: 10 }
  });

      const nombreArchivo = `registros_${filtroYear}-${filtroMes}-${filtroDia}_${filtroExpediente}_${filtroEstado}_${filtroMaterial}.pdf`;
      doc.save(nombreArchivo);
    }
  </script>

</body>
</html>

