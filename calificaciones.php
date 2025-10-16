<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Calificaciones PHP</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f0f0;
      text-align: center;
    }
    table {
      border-collapse: collapse;
      margin: 20px auto;
      width: 600px;
      background: #fff;
    }
    th, td {
      border: 1px solid #000;
      padding: 8px;
      text-align: center;
    }
    th {
      background: #7a0076;
      color: white;
    }
    h2 {
      text-align: center;
    }
    select {
      padding: 4px;
    }
    input[type="submit"] {
      margin-top: 15px;
      padding: 8px 15px;
      background: #7a0076;
      color: #fff;
      border: none;
      cursor: pointer;
      font-weight: bold;
      border-radius: 4px;
    }
    .np-table th {
      background: #a30000;
    }
  </style>
</head>
<body>

<h2>Captura de Calificaciones</h2>

<?php
$alumnos = ["Ana", "Berta", "Carolina", "Diana", "Elvira", "Fernanda", "Hortensia", "Iliana", "Jazmín", "Juan"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $calificaciones = $_POST['calificacion'];
    $np = [];
    $area_op = [];
    $mejor = 0;
    $peor = 10;
    $suma = 0;
    $aprobados = 0;
    $reprobados = 0;
    $validos = 0;

    foreach ($calificaciones as $i => $valor) {
        $valor = strtoupper(trim($valor));

        if ($valor === "NP") {
            $np[] = $alumnos[$i];
            continue;
        }

        $nota = floatval($valor);
        $validos++;
        $suma += $nota;

        if ($nota > $mejor) $mejor = $nota;
        if ($nota < $peor) $peor = $nota;

        if ($nota >= 6) $aprobados++;
        else $reprobados++;

        if ($nota < 7) $area_op[] = $alumnos[$i];
    }

    $promedio = $validos > 0 ? $suma / $validos : 0;
    $por_aprob = $validos > 0 ? ($aprobados / $validos) * 100 : 0;
    $por_reprob = $validos > 0 ? ($reprobados / $validos) * 100 : 0;

    // === TABLA DE RESULTADOS ===
    echo "<h2>Resultados Generales</h2>";
    echo "<table>";
    echo "<tr><th>Nombre</th><th>Calificación</th><th>Estado</th></tr>";
    foreach ($alumnos as $i => $nombre) {
        $valor = htmlspecialchars($calificaciones[$i]);
        $estado = "";

        if ($valor === "NP") {
            $estado = "No presentó";
        } elseif ($valor >= 6) {
            $estado = "Aprobado";
        } else {
            $estado = "Reprobado";
        }

        echo "<tr><td>$nombre</td><td>$valor</td><td>$estado</td></tr>";
    }
    echo "</table>";

    // === TABLA DE ESTADÍSTICAS ===
    echo "<h2>Estadísticas</h2>";
    echo "<table>";
    echo "<tr><th>Aprovechamiento general</th><td>" . number_format($promedio, 2) . "</td></tr>";
    echo "<tr><th>% Aprobados</th><td>" . number_format($por_aprob, 2) . "%</td></tr>";
    echo "<tr><th>% Reprobados</th><td>" . number_format($por_reprob, 2) . "%</td></tr>";
    echo "<tr><th>Mejor calificación</th><td>" . ($validos ? $mejor : "N/A") . "</td></tr>";
    echo "<tr><th>Peor calificación</th><td>" . ($validos ? $peor : "N/A") . "</td></tr>";
    echo "<tr><th>Área de oportunidad</th><td>" . (count($area_op) ? implode(", ", $area_op) : "Ninguno") . "</td></tr>";
    echo "</table>";

    // === TABLA DE NP ===
    if (count($np) > 0) {
        echo "<h2 style='color:red;'>Alumnos con NP (No Presentó)</h2>";
        echo "<table class='np-table'>";
        echo "<tr><th>Nombre</th><th>Observación</th></tr>";
        foreach ($np as $nombreNP) {
            echo "<tr><td>$nombreNP</td><td>No presentó</td></tr>";
        }
        echo "</table>";
    }

    echo "<p><a href='calificaciones.php'>Volver a capturar</a></p>";

} else {
    // === FORMULARIO ===
    echo "<form method='POST'>";
    echo "<table>";
    echo "<tr><th>Nombre</th><th>Calificación</th></tr>";
    foreach ($alumnos as $nombre) {
        echo "<tr><td>$nombre</td><td>";
        echo "<select name='calificacion[]' required>";
        echo "<option value='' disabled selected>Seleccione</option>";
        for ($i = 1; $i <= 10; $i++) {
            echo "<option value='$i'>$i</option>";
        }
        echo "<option value='NP'>NP (No presentó)</option>";
        echo "</select>";
        echo "</td></tr>";
    }
    echo "</table>";
    echo "<input type='submit' value='Enviar'>";
    echo "</form>";
}
?>
</body>
</html>
