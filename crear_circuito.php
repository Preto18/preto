<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $circuito = $_POST['circuito'];
    $pais = $_POST['pais'];
    $longitud = $_POST['longitud'];

    if (!empty($circuito) && !empty($pais) && !empty($longitud)) {
        $sql = "INSERT INTO circuitos (nombre, pais, longitud_km) VALUES ('$circuito', '$pais', '$longitud')";
        mysqli_query($conexion, $sql);
        echo "Circuito creado exitosamente.";
    }
}

mysqli_close($conexion);
?>