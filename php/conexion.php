<?php
$conexion = mysqli_connect("localhost", "root", "", "escuela");
// Verificar la conexión
if (!$conexion) {
   die("Error de conexión: " . mysqli_connect_error());
}
echo "Conexión exitosa";
// Cerrar la conexión
mysqli_close($conexion);
?>