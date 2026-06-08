<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $equipo = $_POST['equipo'];
    $pais = $_POST['pais'];

    if (!empty($equipo) && !empty($pais)) {
        $sql = "INSERT INTO equipos (nombre, pais) VALUES ('$equipo', '$pais')";
        mysqli_query($conexion, $sql);
        echo "Equipo creado exitosamente.";
    }
}

mysqli_close($conexion);
?>