<?php
//el primer paso en conectarnos a la base de datos
require('conexion.php');
//si todo es correcto tendremos una conexion establecida en $conexion
$query = "SELECT * FROM alumnado ORDER BY ID DESC";

$result = $mysqli->query($query);

/* fetch associative array */
while ($row = $result->fetch_assoc()) {
    printf("%s (%s)\n", $row["nombre"], $row["apellido1"]);
}