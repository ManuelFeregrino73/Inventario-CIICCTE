<?php
require_once "phpqrcode/qrlib.php";

$logoPath = "logoQR.png";
$material = $_GET['material'] ?? '';
$data = [];  
$filename = 'qr_material.png';



$data['material'] = strtoupper($_GET['material'] ?? '');
$filename =  $data['material'] . ".png";
        
// Crear QR básico
$qr_text = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$tempQR = "qr_preview.png";
QRcode::png($qr_text, $tempQR, QR_ECLEVEL_H, 10);

// Cargar QR y logo
$QR = imagecreatefrompng($tempQR);
$logo = imagecreatefrompng($logoPath);

$qrWidth = imagesx($QR);
$qrHeight = imagesy($QR);
$logoWidth = imagesx($logo);
$logoHeight = imagesy($logo);

// Insertar logo en el centro del QR
$logoX = ($qrWidth - $logoWidth) / 2;
$logoY = ($qrHeight - $logoHeight) / 2;
imagecopy($QR, $logo, $logoX, $logoY, 0, 0, $logoWidth, $logoHeight);

// Crear nueva imagen con espacio extra para texto
// Crear nueva imagen con espacio extra para texto
$fontSize = 6; // para imagestring
$lineHeight = 20;
$textLines = [];


if (!empty($data['material'])) {
    $textLines[] = "Nombre del Material: " . $data['material'];
}




$extraHeight = count($textLines) * $lineHeight + 20;
$newHeight = $qrHeight + $extraHeight;
$finalImg = imagecreatetruecolor($qrWidth, $newHeight);

// Colores
$white = imagecolorallocate($finalImg, 255, 255, 255);
$black = imagecolorallocate($finalImg, 0, 0, 0);
imagefill($finalImg, 0, 0, $white);

// Copiar QR arriba
imagecopy($finalImg, $QR, 0, 0, 0, 0, $qrWidth, $qrHeight);

// Dibujar texto debajo del QR
$y = $qrHeight + 10;
foreach ($textLines as $line) {
    $textWidth = imagefontwidth($fontSize) * strlen($line);
    $x = ($qrWidth - $textWidth) / 2;
    imagestring($finalImg, $fontSize, $x, $y, $line, $black);
    $y += $lineHeight;
}

// Guardar imagen final
imagepng($finalImg, $tempQR);

// Liberar memoria
imagedestroy($QR);
imagedestroy($finalImg);
// Mostrar vista previa y mensaje de éxito
// ... todo tu código previo sigue igual ...

// Mostrar vista previa y mensaje de éxito
echo "<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background-color: #f4f4f4;
  text-align: center;
  padding: 30px;
}
.container {
  background-color: white;
  max-width: 600px;
  margin: auto;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
h2 {
  color: green;
}
a.button {
  background-color: #193972;
  color: white;
  text-decoration: none;
  padding: 10px 20px;
  margin: 10px;
  display: inline-block;
  border-radius: 5px;
    transition: 
    transform 0.2s ease,
    box-shadow 0.2s ease,
    background-color 0.2s ease;

    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
}
a.button:hover {
    background-color: #81308D;;
    transform: scale(1.05);
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
}
            a.button:active {
            transform: scale(0.97);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
        }

.info-box {
  text-align: left;
  background: #f9f9f9;
  padding: 15px;
  border: 1px solid #ccc;
  border-radius: 8px;
  margin-top: 20px;
  font-size: 16px;
}
.info-box strong {
  color: #333;
  display: inline-block;
  width: 180px;
}
</style>";

echo "<div class='container'>";
echo "<h2>✅ QR generado exitosamente</h2>";
echo "<img src='$tempQR' alt='QR generado' style='max-width: 100%; height: auto;'><br><br>";
echo "<a class='button' href='$tempQR' download='$filename'>Descargar QR</a>";
echo "<a class='button' href='GenerarQR.html'>← Volver al formulario</a>";
echo "</div>";

?>
