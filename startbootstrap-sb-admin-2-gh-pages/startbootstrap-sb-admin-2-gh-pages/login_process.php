<?php
session_start();
require_once 'Modelo/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_input = $_POST['usuario'];
    $password_input = $_POST['password'];

    // Prepara la consulta para buscar al usuario y su rol
    $sql = "SELECT usuario_id, usuario_nombres, usuario_clave, rol FROM usuario WHERE usuario_email = ? OR perfil_usuario = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    // Enlaza los parámetros
    mysqli_stmt_bind_param($stmt, "ss", $usuario_input, $usuario_input);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $usuario = mysqli_fetch_assoc($resultado);

    if ($usuario) {
        // Compara la contraseña directamente en texto plano
        if ($password_input === $usuario['usuario_clave']) {
            // Inicio de sesión exitoso
            $_SESSION['usuario_id'] = $usuario['usuario_id'];
            $_SESSION['usuario_nombres'] = $usuario['usuario_nombres'];
            $_SESSION['loggedin'] = true;

            // Redirección basada en el rol
            if ($usuario['rol'] == 'Administrador') {
                header("Location: index.php");
                exit();
            } elseif ($usuario['rol'] == 'Colaborador') {
                header("Location: indexcolaborador.php");
                exit();
            } elseif ($usuario['rol'] == 'Usuario') {
                header("Location: indexusuario.php");
                exit();
            }
        } else {
            // Contraseña incorrecta
            header("Location: login.php?error=password_incorrecta");
            exit();
        }
    } else {
        // Usuario no encontrado
        header("Location: login.php?error=usuario_no_encontrado");
        exit();
    }

    // Cierra la sentencia y la conexión
    mysqli_stmt_close($stmt);
    mysqli_close($conexion);
}
?>