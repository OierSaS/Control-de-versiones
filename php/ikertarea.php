 <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = htmlspecialchars($_POST['nombre']);
            $ciclo = htmlspecialchars($_POST['ciclo']);
            $motivo = htmlspecialchars($_POST['motivo']);
            $euskera = isset($_POST['euskera']) ? 'Euskera' : 'Castellano';
            
            $ciclosCompletos = [
                'DAW' => 'Desarrollo de Aplicaciones Web (DAW)',
                'DAM' => 'Desarrollo de Aplicaciones Multiplataforma (DAM)',
                'ASIR' => 'Administración de Sistemas Informáticos en Red (ASIR)',
                'Ciberseguridad' => 'Ciberseguridad',
                'Marketing' => 'Marketing y Publicidad',
                'Automatización' => 'Automatización y Robótica Industrial'
            ];
            
            $cicloCompleto = isset($ciclosCompletos[$ciclo]) ? $ciclosCompletos[$ciclo] : $ciclo;
        ?>
        
        <h1>✓ Preinscripción realizada</h1>
        
        <div class="dato">
            <strong>Nombre y apellidos:</strong> <?php echo $nombre; ?>
        </div>
        
        <div class="dato">
            <strong>Ciclo elegido:</strong> <?php echo $cicloCompleto; ?>
        </div>
        
        <div class="dato">
            <strong>Motivo:</strong> <?php echo nl2br($motivo); ?>
        </div>
        
        <div class="dato">
            <strong>Idioma:</strong> <?php echo $euskera; ?>
        </div>
        
        <?php
        if ($ciclo == 'DAW' || $ciclo == 'DAM') {
            echo '<div class="alerta">';
            echo '<strong>⚠️ Importante:</strong> Recuerda que programación será parte importante del ciclo.';
            echo '</div>';
        }
        ?>
        
        <a href="ikertarea.html" class="volver">← Volver al formulario</a>
        
        <?php
        } else {
            echo '<h1>Error</h1>';
            echo '<p>No se han recibido datos del formulario.</p>';
            echo '<a href="preinscripcion.html" class="volver">← Ir al formulario</a>';
        }
        ?>
    </div>
</body>
</html>