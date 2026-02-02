<?php
//Si existe la variable saludo en la URL
if (isset($_GET['saludo'])) {
// Guardo el contenido de esa variable en $saludo
    $saludo = $_GET['saludo'];
//Muestro su contenido en un h2
    echo "<h2>El contenido de la variable es $saludo</h2>";
} 
//Si existe la variable saludo enviada con el metodo POST
if (isset($_POST['saludo'])) {
//Guardo el contenido de esa variable en $Saludo
    $saludo = $_POST['saludo'];
//Comprobamos el tipo de saludo
if ($saludo == "hola") {
    echo "<h2>Es el saludo en Castellano/h2>";
} elseif ($saludo == "hello") {
    echo "<h2>Es un saludo en Ingles</h2>";
} elseif ($saludo == "ciao") {
    echo "<h2>Es un saludo en Italiano</h2>";
} elseif ($saludo == "kaixo") {
    echo "<h2>Es un saludo en Euskera</h2>";
} else {
    echo "<h2>No conozco ese saludo</h2>";
}
}