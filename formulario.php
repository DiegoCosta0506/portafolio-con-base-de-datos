<?php
$conn = new mysqli("localhost", "root", "", "portafolio_db");

if ($conn->connect_error) {
    $error_mensaje = "Error en el servidor. Por favor, inténtalo más tarde.";
}

$enviado = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($error_mensaje)) {
    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $mensaje = trim($_POST["mensaje"]);
    
    if (!empty($nombre) && !empty($correo) && !empty($mensaje)) {
        
        $stmt = $conn->prepare("INSERT INTO contactos (nombre, correo, mensaje) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $correo, $mensaje);
        
        if ($stmt->execute()) {
            $enviado = true;
        } else {
            $error_mensaje = "Lo sentimos, hubo un problema al guardar tu mensaje.";
        }
        $stmt->close();
    } else {
         $error_mensaje = "Por favor, completa todos los campos del formulario.";
    }
}
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contacto</title>
<link rel="stylesheet" href="styles.css" />
<style>
    body { 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        min-height: 100vh; 
        background-color: var(--fondo); 
    }
    .contact-form-container { 
        width: 100%; 
        max-width: 500px; 
        padding: 30px; 
        background: var(--panel); 
        border-radius: var(--radio); 
        box-shadow: var(--sombra); 
        box-sizing: border-box; 
    }
    input, textarea { 
        width: 100%; 
        margin-bottom: 15px; 
        padding: 10px; 
        border: 1px solid var(--borde); 
        border-radius: 8px; 
        box-sizing: border-box; 
    }
    
    .mensaje-box { 
        text-align: center; 
        padding: 20px; 
        border-radius: var(--radio); 
    }
    .mensaje-exito { 
        color: var(--azul); 
        background-color: #d4edda; 
        border: 1px solid #c3e6cb;
    }
    .mensaje-error {
        color: #721c24; 
        background-color: #f8d7da; 
        border: 1px solid #f5c6cb;
    }
    .icono-check { 
        font-size: 50px; 
        display: block; 
        margin-bottom: 10px; 
    }
</style>
</head>
<body>

<div class="contact-form-container">

    <?php if ($enviado): ?>
        <div class="mensaje-box mensaje-exito">
            <span class="icono-check">✅</span>
            <h2>¡Gracias por escribir!</h2>
            <p>He recibido tu mensaje correctamente.</p>
            <br>
            <a href="index.html" class="btn">Volver al Portafolio</a>
        </div>

    <?php else: ?>
        
        <?php if (isset($error_mensaje)): ?>
            <div class="mensaje-box mensaje-error" style="margin-bottom: 20px;">
                <p>⚠️ <?php echo htmlspecialchars($error_mensaje); ?></p>
            </div>
        <?php endif; ?>

        <h2 style="color: var(--azul); text-align: center;">Envíame un mensaje</h2>
        <form action="" method="POST">
            <label>Nombre:</label>
            <input type="text" name="nombre" required>
            
            <label>Correo:</label>
            <input type="email" name="correo" required>
            
            <label>Mensaje:</label>
            <textarea name="mensaje" rows="5" required></textarea>
            
            <button type="submit" class="btn" style="width: 100%; cursor: pointer;">Enviar Mensaje</button>
        </form>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.html" style="text-decoration: none; color: var(--azul);">← Volver al Portafolio</a>
        </div>
        
    <?php endif; ?>

</div>

</body>
</html>