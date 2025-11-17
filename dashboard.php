<?php
require_once 'auth_functions.php';

if (!VerificarSesion()) {
    header('Location: login.php');
    exit(); 
}

$nombre_usuario = htmlspecialchars($_SESSION['usuario_nombre']);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Acceso Restringido</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="dashboard-header">
        <div class="header-content">
            <h3 style="margin: 0;">Panel de Control | Bienvenida</h3>
            <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
        </div>
    </header>
    
    <div class="card-form dashboard-main" style="max-width: 800px; padding: 30px;">
        <h1>¡Bienvenido/a, <?php echo $nombre_usuario; ?>!</h1>
        <p>Has accedido correctamente. Esta página solo es visible si tu sesión PHP está activa y autenticada. ¡El control de acceso funciona!</p>
        <hr style="margin: 20px 0; border-color: #eee;">
        
        <div style="text-align: left; background-color: #f9f9f9; padding: 15px; border-radius: 8px;">
            <p style="font-weight: bold; color: #0056b3;">Detalles Técnicos de Sesión (Prueba de Estado):</p>
            <ul>
                <li>**ID de Usuario (DB):** <?php echo $_SESSION['usuario_id']; ?></li>
                <li>**Estatus:** <span style="color: green; font-weight: bold;">AUTENTICADO Y ACTIVO</span></li>
            </ul>
        </div>
    </div>
</body>
</html>