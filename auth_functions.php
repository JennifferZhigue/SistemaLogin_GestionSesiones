<?php

require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function RegisterUser($nombre, $correo, $contrasena, $conexion) {
    $hash_seguro = password_hash($contrasena, PASSWORD_DEFAULT);

    $sql = "INSERT INTO system_users (nombre, correo, contrasena_hash) VALUES (?, ?, ?)";
    
    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("sss", $nombre, $correo, $hash_seguro);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ["success" => true, "mensaje" => "¡Registro exitoso! Ahora puedes ingresar."];
        } else {
            if ($conexion->errno === 1062) {
                return ["success" => false, "mensaje" => "Error: El correo '$correo' ya está asociado a otra cuenta."];
            }
            $stmt->close();
            return ["success" => false, "mensaje" => "Error al registrar: " . $stmt->error];
        }
    } else {
        return ["success" => false, "mensaje" => "Error al preparar la consulta de registro."];
    }
}

function IniciarSesion($correo, $contrasena, $conexion) {
    $sql = "SELECT id, nombre, contrasena_hash FROM system_users WHERE correo = ?";
    
    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();

            if (password_verify($contrasena, $usuario['contrasena_hash'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                
                $stmt->close();
                return ["success" => true];
            } else {
                $stmt->close();
                return ["success" => false, "mensaje" => "Credenciales incorrectas. Verifique su correo y contraseña."];
            }
        } else {
            $stmt->close();
            return ["success" => false, "mensaje" => "Credenciales inválidas. Verifique su correo y contraseña."];
        }
    } else {
        return ["success" => false, "mensaje" => "Error al preparar la consulta de login."];
    }
}

function VerificarSesion() {
    return isset($_SESSION['usuario_id']);
}