<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Sanciones</title>
</head>
<body>
    <h2>GESTIÓN DE SANCIONES - Listado general</h2>

    <?php
    // Abrimos el fichero en modo lectura.
    $fichero = @fopen("AlumnosSancionados.txt", "r");

    if (!$fichero) {
        echo "<p style='color:red;'>Error: No se puede abrir el fichero AlumnosSancionados.txt</p>";
    } else {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>Código</th>
                <th>Alumno</th>
                <th>Fecha</th>
                <th>Tipo de falta</th>
                <th>Sanción</th>
                <th>Estado</th>
              </tr>";

        // Recorremos el fichero línea por línea hasta el final.
        while (!feof($fichero)) {
            $linea = fgets($fichero);

            // Comprobamos que la línea no esté vacía.
            if (trim($linea) != "") {
                $datos = explode(",", $linea);

                $codigo = trim($datos[0]);
                $alumno = trim($datos[1]);
                $fecha = trim($datos[2]);
                $falta = trim($datos[3]);
                $sancion = trim($datos[4]);
                $estado = trim($datos[5]);

                // Traducimos las siglas de falta para mostrarlas legibles.
                if ($falta == "L") 



































</body>
</html>