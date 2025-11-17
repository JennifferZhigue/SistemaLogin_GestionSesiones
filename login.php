<?php
// Maneja la presentación del formulario y la lógica de inicio de sesión.

require_once 'auth_functions.php';

if (VerificarSesion()) {
    header('Location: dashboard.php');
    exit();
}

$feedback = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = filter_var(trim($_POST['correo']), FILTER_SANITIZE_EMAIL);
    $contrasena = $_POST['contrasena'];

    if (empty($correo) || empty($contrasena)) {
        $feedback = "<div class='mensaje error'>Error: Debe ingresar su correo y contraseña.</div>";
    } else {
        $resultado = IniciarSesion($correo, $contrasena, $conexion);
        
        if ($resultado['success']) {
            header('Location: dashboard.php');
            exit();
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
    <title>Acceso al Sistema | Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="card-form">
        <h2>Ingreso de Usuarios</h2>
        <?php echo $feedback; ?>
        <form action="login.php" method="POST" novalidate>
            <label for="correo">Correo Electrónico:</label>
            <input type="email" id="correo" name="correo" required>
            
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>
            
            <button type="submit" class="btn-accion">Ingresar al Sistema</button>
        </form>
        <a href="registro.php" class="enlace-secundario">¿No tienes cuenta? Regístrate</a>
    </div>
</body>
</html>