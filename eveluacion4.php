<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleccionar Mes y Estación</title>
    <link rel="stylesheet" href="evaluacion4.css">
</head>
<body>
    <div class="container">
        <h2>Seleccionar Mes y Estación</h2>
        <form action="" method="post">
            <label for="numero">Ingrese un número (1-12) para seleccionar un mes:</label>
            <input type="number" name="numero" placeholder="Ingrese un número entre 1 y 12" required min="1" max="12">

            <input type="submit" name="btnMostrar" value="Mostrar Mes y Estación">
        </form>

        <?php
        if (isset($_POST['btnMostrar'])) {
            $numero = $_POST['numero'];
            $mes = "";
            $estacion = "";

            switch ($numero) {
                case 1:
                    $mes = "Enero";
                    $estacion = "Verano";
                    break;
                case 2:
                    $mes = "Febrero";
                    $estacion = "Verano";
                    break;
                case 3:
                    $mes = "Marzo";
                    $estacion = "Verano";
                    break;
                case 4:
                    $mes = "Abril";
                    $estacion = "Otoño";
                    break;
                case 5:
                    $mes = "Mayo";
                    $estacion = "Otoño";
                    break;
                case 6:
                    $mes = "Junio";
                    $estacion = "Otoño";
                    break;
                case 7:
                    $mes = "Julio";
                    $estacion = "Invierno";
                    break;
                case 8:
                    $mes = "Agosto";
                    $estacion = "Invierno";
                    break;
                case 9:
                    $mes = "Septiembre";
                    $estacion = "Invierno";
                    break;
                case 10:
                    $mes = "Octubre";
                    $estacion = "Primavera";
                    break;
                case 11:
                    $mes = "Noviembre";
                    $estacion = "Primavera";
                    break;
                case 12:
                    $mes = "Diciembre";
                    $estacion = "Primavera";
                    break;
                default:
                    $mes = "Error: El número debe estar entre 1 y 12.";
                    $estacion = "";
            }

            echo "<div class='resultado'>";
            echo "<p>El mes correspondiente al número $numero es: $mes.</p>";
            echo "<p>Este mes pertenece a la estación: $estacion.</p>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>