<?php
// Iniciar una nueva sesión o reanudar una existente
session_start();

// Incluir el archivo de conexión a la base de datos
include("../Modelo/conexion.php");

// Verificar si las variables POST están configuradas para evitar errores
// Ahora el campo es 'login_input' en lugar de 'perfil_usuario'
if (!isset($_POST['login_input']) || !isset($_POST['contraseña'])) {
    header("location: ../index.php"); // Redirigir a la página de inicio de sesión si faltan datos del formulario
    exit();
}

// Asignar variables POST a variables locales
$login_input = $_POST['login_input'];
$contrasena_plana = $_POST['contraseña']; // 'contraseña' es la contraseña de texto sin formato del formulario

// Establecer la variable de sesión
// Se usa el valor de 'login_input' para la sesión
$_SESSION['usuario'] = $login_input;

// Usar una declaración preparada para prevenir la inyección de SQL 🛡️
// La consulta ahora busca el 'login_input' en dos campos: 'perfil_usuario' y 'usuario_email'
$consulta = "SELECT rol, usuario_clave FROM usuario WHERE perfil_usuario = ? OR usuario_email = ?";
$stmt = mysqli_prepare($conexion, $consulta);
// Se vinculan dos parámetros de cadena, uno para cada campo de la consulta
mysqli_stmt_bind_param($stmt, "ss", $login_input, $login_input);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

// Obtener los datos del usuario
$fila = mysqli_fetch_assoc($resultado);

// Verificar si se encontró un usuario y si la contraseña es correcta
if ($fila && password_verify($contrasena_plana, $fila['usuario_clave'])) {
    // Autenticación exitosa
    // Redirigir según el rol del usuario
    if ($fila['rol'] == 'Administrador') {
        header("location: ../index.php");
        exit();
    } elseif ($fila['rol'] == 'Colaborador') {
        header("location: indexColaborador.php");
        exit();
    } elseif ($fila['rol'] == 'Usuario') {
        header("location: indexUsuario.php");
        exit();
    }
} else {
    // Si no se encuentra un usuario o la contraseña no coincide
    ?>
    <h1 class="bad">ERROR EN LA AUTENTIFICACIÓN</h1>
    <?php
}

// Limpiar
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>