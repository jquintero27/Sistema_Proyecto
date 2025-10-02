<?php
// Corregir la ruta de inclusión del archivo de conexión
include("../Modelo/conexion.php");

// Asignar la conexión a la variable $conn para compatibilidad con el script
$conn = $conexion;

header('Content-Type: application/json');

// Validar que la conexión a la base de datos sea exitosa
if (!$conn) {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Error en la conexión a la base de datos: ' . mysqli_connect_error()]);
    exit;
}

// Campos requeridos para el registro del estudiante
$campos_requeridos = [
    'estudiante_nombres',
    'estudiante_apellidos',
    'estudiante_sexo',
    'fecha_nacimiento',
    'tipo_identidad',
    'sufre_de_enfermedad',
];

foreach ($campos_requeridos as $campo) {
    if (!isset($_POST[$campo]) || empty(trim($_POST[$campo]))) {
        echo json_encode(['estado' => 'error', 'mensaje' => "Error: Faltan datos en el campo '$campo'."]);
        exit;
    }
}

// Sanear y capturar los datos del formulario
$estudiante_nombres = trim($_POST['estudiante_nombres']);
$estudiante_apellidos = trim($_POST['estudiante_apellidos']);
$estudiante_sexo = $_POST['estudiante_sexo'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$tipo_identidad = $_POST['tipo_identidad'];
$sufre_de_enfermedad = $_POST['sufre_de_enfermedad'];
$enfermedad = ($sufre_de_enfermedad == 'Si' && isset($_POST['enfermedad'])) ? trim($_POST['enfermedad']) : null;

$estudiante_cedula_identidad = null;
$estudiante_cedula_escolar = null;

// Manejar la entrada dinámica de la cédula
if ($tipo_identidad == 'Identidad' && isset($_POST['estudiante_cedula_identidad'])) {
    $estudiante_cedula_identidad = trim($_POST['estudiante_cedula_identidad']);
    if (empty($estudiante_cedula_identidad)) {
        echo json_encode(['estado' => 'error', 'mensaje' => 'Error: Cédula de Identidad es requerida.']);
        exit;
    }
} elseif ($tipo_identidad == 'Escolar' && isset($_POST['estudiante_cedula_escolar'])) {
    $estudiante_cedula_escolar = trim($_POST['estudiante_cedula_escolar']);
    if (empty($estudiante_cedula_escolar)) {
        echo json_encode(['estado' => 'error', 'mensaje' => 'Error: Cédula Escolar es requerida.']);
        exit;
    }
} else {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Error: Tipo de cédula no válido o no proporcionado.']);
    exit;
}

// Iniciar una transacción para asegurar la integridad de los datos
$conn->begin_transaction();

try {
    // 1. Verificar si el estudiante ya existe por su número de cédula
    $stmt_check = $conn->prepare("SELECT estudiante_id FROM estudiante WHERE estudiante_cedula_identidad = ? OR estudiante_cedula_escolar = ?");
    if (!$stmt_check) {
        throw new Exception("Error al preparar la declaración de verificación: " . $conn->error);
    }
    $stmt_check->bind_param("ss", $estudiante_cedula_identidad, $estudiante_cedula_escolar);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        throw new Exception("Ya existe un estudiante registrado con este número de cédula.");
    }
    $stmt_check->close();

    // 2. Insertar el nuevo estudiante en la tabla `estudiante`
    $sql_estudiante = "INSERT INTO estudiante (fecha_nacimiento, estudiante_nombres, estudiante_apellidos, estudiante_sexo, tipo_identidad, estudiante_cedula_identidad, estudiante_cedula_escolar, sufre_de_enfermedad, enfermedad)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_estudiante = $conn->prepare($sql_estudiante);
    if (!$stmt_estudiante) {
        throw new Exception("Error al preparar la declaración de inserción: " . $conn->error);
    }
    $stmt_estudiante->bind_param(
        "sssssssss",
        $fecha_nacimiento,
        $estudiante_nombres,
        $estudiante_apellidos,
        $estudiante_sexo,
        $tipo_identidad,
        $estudiante_cedula_identidad,
        $estudiante_cedula_escolar,
        $sufre_de_enfermedad,
        $enfermedad
    );
    $stmt_estudiante->execute();
    $estudiante_id = $conn->insert_id;
    $stmt_estudiante->close();

    // Si todas las operaciones fueron exitosas, se confirma la transacción
    $conn->commit();

    echo json_encode(['estado' => 'ok', 'mensaje' => 'Estudiante registrado exitosamente.']);

} catch (Exception $e) {
    // Si ocurre un error, se revierte la transacción
    $conn->rollback();
    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al registrar el estudiante: ' . $e->getMessage()]);
}

$conn->close();
?>