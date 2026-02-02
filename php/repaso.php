<?php
   $izena = $_POST["nombre"]
   echo "Tu nombre es $izena";
   $adina = $_POST["edad"]
   $adina "Tienes $adina años";
   $herria = $_POST["pueblo"]
   echo "Eres de $herria";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Repaso resultado</title>
</head>
<body>
<h2>Tu nombre es: <?= $izena?></h2>
<h2>Tu edad es: <?= $adina?></h2>
<h2>Eres del pueblo: <?= $herria?></h2>
</body>
</html>