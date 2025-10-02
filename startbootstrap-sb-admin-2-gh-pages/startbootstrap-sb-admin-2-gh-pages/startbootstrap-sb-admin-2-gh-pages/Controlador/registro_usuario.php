<?php
// Incluye el archivo de conexión a la base de datos
include("../Modelo/conexion.php"); // Asegúrate de que este archivo define la conexión como $conexion

// Establece el encabezado para indicar que la respuesta será JSON
header('Content-Type: application/json');

// Verificar si la conexión a la base de datos existe y es válida
if (!isset($conexion) || $conexion === null) {
    echo json_encode(['estado' => 'error', 'mensaje' => "Error: No se pudo establecer la conexión con la base de datos."]);
    exit;
}

// Definir los campos requeridos del formulario de usuario
$campos_requeridos = [
    'usuario_nombres',
    'usuario_apellidos',
    'usuario_email',
    'perfil_usuario',
    'usuario_clave',
    'rol'
];

// Verificar si se han enviado todos los datos requeridos
foreach ($campos_requeridos as $campo) {
    if (!isset($_POST[$campo]) || empty(trim($_POST[$campo]))) {
        echo json_encode(['estado' => 'error', 'mensaje' => "Error: El campo '$campo' es obligatorio."]);
        exit;
    }
}

// Capturar y sanear los datos del formulario
$usuario_nombres = trim($_POST['usuario_nombres']);
$usuario_apellidos = trim($_POST['usuario_apellidos']);
$usuario_email = filter_var(trim($_POST['usuario_email']), FILTER_SANITIZE_EMAIL);
$perfil_usuario = trim($_POST['perfil_usuario']);
$usuario_clave = $_POST['usuario_clave']; // La contraseña se usará directamente
$rol = trim($_POST['rol']);

// Validación del lado del servidor para nombres y apellidos (solo texto)
if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $usuario_nombres) || !preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $usuario_apellidos)) {
    echo json_encode(['estado' => 'error', 'mensaje' => "Error: El nombre y apellido solo pueden contener letras y espacios."]);
    exit;
}

// Validación del lado del servidor para el correo electrónico (solo gmail.com o hotmail.com)
$email_valido = filter_var($usuario_email, FILTER_VALIDATE_EMAIL);
$email_dominio_valido = preg_match("/@(gmail\.com|hotmail\.com)$/i", $usuario_email);

if (!$email_valido || !$email_dominio_valido) {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Formato de correo electrónico inválido o no es @gmail.com o @hotmail.com.']);
    exit;
}

// Iniciar una transacción para asegurar la integridad de los datos
$conexion->begin_transaction();

try {
    // 1. Verificar si el correo electrónico ya existe en la tabla Usuario
    $sql_check_email = "SELECT COUNT(*) FROM Usuario WHERE usuario_email = ?";
    $stmt_check_email = $conexion->prepare($sql_check_email);
    if (!$stmt_check_email) {
        throw new Exception("Error al preparar la consulta de email: " . $conexion->error);
    }
    $stmt_check_email->bind_param("s", $usuario_email);
    $stmt_check_email->execute();
    $stmt_check_email->bind_result($email_count);
    $stmt_check_email->fetch();
    $stmt_check_email->close();

    if ($email_count > 0) {
        throw new Exception('El correo electrónico ya está registrado.');
    }

    // 2. Insertar el nuevo usuario en la tabla Usuario
    $sql_insert_usuario = "INSERT INTO Usuario (usuario_nombres, usuario_apellidos, usuario_email, perfil_usuario, usuario_clave, rol) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_insert_usuario = $conexion->prepare($sql_insert_usuario);

    if (!$stmt_insert_usuario) {
        throw new Exception("Error al preparar la inserción del usuario: " . $conexion->error);
    }

    $stmt_insert_usuario->bind_param(
        "ssssss",
        $usuario_nombres,
        $usuario_apellidos,
        $usuario_email,
        $perfil_usuario,
        $usuario_clave,
        $rol
    );

    if ($stmt_insert_usuario->execute()) {
        $conexion->commit();
        echo json_encode(['estado' => 'ok', 'mensaje' => 'Usuario registrado exitosamente.']);
    } else {
        throw new Exception('Error al registrar el usuario: ' . $stmt_insert_usuario->error);
    }

    $stmt_insert_usuario->close();

} catch (Exception $e) {
    if (isset($conexion)) {
        $conexion->rollback();
    }
    echo json_encode(['estado' => 'error', 'mensaje' => '' . $e->getMessage()]);
}

if (isset($conexion)) {
    $conexion->close();
}
?>