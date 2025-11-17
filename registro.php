<?php
// Maneja la presentación del formulario y la lógica de registro.

require_once 'auth_functions.php';

$feedback = ""; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $correo = filter_var(trim($_POST['correo']), FILTER_SANITIZE_EMAIL);
    $contrasena = $_POST['contrasena'];
    $contrasena2 = $_POST['contrasena2'];

    if (empty($nombre) || empty($correo) || empty($contrasena) || empty($contrasena2)) {
        $feedback = "<div class='mensaje error'>Error: Todos los campos son obligatorios.</div>";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $feedback = "<div class='mensaje error'>Error: Ingrese un formato de correo válido.</div>";
    } elseif ($contrasena !== $contrasena2) {
        $feedback = "<div class='mensaje error'>Error: Las contraseñas ingresadas no coinciden.</div>";
    } elseif (strlen($contrasena) < 6) {
        $feedback = "<div class='mensaje error'>Error: La contraseña debe tener al menos 6 caracteres.</div>";
    } else {
        $resultado = RegisterUser($nombre, $correo, $contrasena, $conexion);
        
        if ($resultado['success']) {
            $feedback = "<div class='mensaje success'>{$resultado['mensaje']}</div>";
            $nombre = $correo = ""; 
        } else {
            $feedback = "<div class='mensaje error'>{$resultado['mensaje']}</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cuenta | Sistema Seguro</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="card-form">
        <h2>Crear Cuenta de Acceso</h2>
        <?php echo $feedback; ?>
        <form action="registro.php" method="POST" novalidate>
            <label for="nombre">Nombre Completo:</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre ?? '') ?>" required>
            
            <label for="correo">Correo Electrónico:</label>
            <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($correo ?? '') ?>" required>
            
            <label for="contrasena">Contraseña (mín. 6 caracteres):</label>
            <input type="password" id="contrasena" name="contrasena" required>
            
            <label for="contrasena2">Confirmar Contraseña:</label>
            <input type="password" id="contrasena2" name="contrasena2" required>
            
            <button type="submit" class="btn-accion">Registrarse</button>
        </form>
        <a href="login.php" class="enlace-secundario">¿Ya tienes una cuenta? Inicia sesión aquí</a>
    </div>
</body>
</html>