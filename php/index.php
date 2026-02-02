<?php
// Procesar el formulario si se envió
$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_ingresado = trim($_POST['usuario']);
    $password_ingresado = trim($_POST['password']);
    
    if (empty($usuario_ingresado) || empty($password_ingresado)) {
        $mensaje = '⚠️ Por favor, complete todos los campos';
        $tipo_mensaje = 'error';
    } else {
        $usuarios = file('usuarios.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $passwords = file('contraseñas.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
       
        $login_exitoso = false;
        for ($i = 0; $i < count($usuarios); $i++) {
            if (trim($usuarios[$i]) === $usuario_ingresado && trim($passwords[$i]) === $password_ingresado) {
                $login_exitoso = true;
                break;
            }
        }
        
        if ($login_exitoso) {
            header('Location: bienvenida.php?usuario=' . urlencode($usuario_ingresado));
            exit;
        } else {
            $mensaje = '❌ Usuario o contraseña incorrectos';
            $tipo_mensaje = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h1>Iniciar Sesión</h1>
            
            <?php if (!empty($mensaje)): ?>
                <div class="mensaje <?php echo $tipo_mensaje; ?>">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="usuario">Usuario:</label>
                    <input type="text" id="usuario" name="usuario" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Acceder</button>
            </form>
        </div>
    </div>
</body>
</html>