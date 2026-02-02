<?php
if (!isset($_GET['usuario']) || empty($_GET['usuario'])) {
    header('Location: index.php');
    exit;
}

$usuario = htmlspecialchars($_GET['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenida</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <div class="bienvenida-box">
            <div class="icono-exito">✓</div>
            <h1>¡Bienvenido/a!</h1>
            
            <div class="mensaje-bienvenida">
                <p>Has iniciado sesión correctamente</p>
                <p class="usuario-nombre"><?php echo $usuario; ?></p>
            </div>
            
            <div class="info-sesion">
                <p><strong>Fecha y hora:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
            </div>
            
            <a href="index.php" class="btn btn-primary">Cerrar Sesión</a>
        </div>
    </div>
</body>
</html>