<?php
$a = $_POST["a"];
$b = $_POST["b"];
$op = $_POST["op"];

if ($op == "+") $r = $a + $b;
if ($op == "-") $r = $a - $b;
if ($op == "*") $r = $a * $b;
if ($op == "/") $r = ($b != 0) ? $a / $b : "Error";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

<h2>Resultado</h2>
<p><?php echo $r; ?></p>

<a href="calculadora.html">Volver</a>

</body>
</html>

