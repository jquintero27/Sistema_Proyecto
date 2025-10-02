<?php
include("/Modelo/conexion.php");

header('Content-Type: application/json');

// Verificar si todos los datos fueron enviados
$campos_requeridos = [
    'estudiante_nombres',
    'estudiante_apellidos',
    'estudiante_sexo',
    'fecha_nacimiento',
    'tipo_identidad',
    'sufre_de_enfermedad',
    'id_representante', // This hidden field is crucial
    'relacion_id'       // This hidden field is crucial for parentesco
];

foreach ($campos_requeridos as $campo) {
    if (!isset($_POST[$campo]) || empty($_POST[$campo])) {
        echo json_encode(['estado' => 'error', 'mensaje' => "Error: Faltan datos en el campo '$campo'."]);
        exit;
    }
}

// Capturar datos del formulario
$estudiante_nombres = $_POST['estudiante_nombres'];
$estudiante_apellidos = $_POST['estudiante_apellidos'];
$estudiante_sexo = $_POST['estudiante_sexo'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$tipo_identidad = $_POST['tipo_identidad'];
$sufre_de_enfermedad = $_POST['sufre_de_enfermedad'];
$enfermedad = ($sufre_de_enfermedad == 'Si') ? $_POST['enfermedad'] : null;

$estudiante_cedula_identidad = null;
$estudiante_cedula_escolar = null;

if ($tipo_identidad == 'Identidad') {
    $estudiante_cedula_identidad = $_POST['cedula_dinamica']; // 'cedula_dinamica' from JS
} elseif ($tipo_identidad == 'Escolar') {
    $estudiante_cedula_escolar = $_POST['cedula_dinamica']; // 'cedula_dinamica' from JS
}

$id_representante = (int)$_POST['id_representante'];
$relacion_id = (int)$_POST['relacion_id']; // The parentesco type ID from the responsible registration

// 1. Insertar el estudiante
$sql_estudiante = "INSERT INTO Estudiante (fecha_nacimiento, estudiante_nombres, estudiante_apellidos, estudiante_sexo, tipo_identidad, estudiante_cedula_identidad, estudiante_cedula_escolar, sufre_de_enfermedad, enfermedad) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt_estudiante = $conn->prepare($sql_estudiante);

if (!$stmt_estudiante) {
    echo json_encode(['estado' => 'error', 'mensaje' => "Error en prepare estudiante: " . $conn->error]);
    exit;
}

$stmt_estudiante->bind_param(
    "sssssssss", // s for string, s for string, s for enum, etc.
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

if ($stmt_estudiante->execute()) {
    $id_estudiante = $conn->insert_id;
    $stmt_estudiante->close();

    // 2. Actualizar el parentesco con el id_estudiante recién creado
    // First, find the parentesco record that links this representative to a NULL student_id,
    // and whose tipo_parentesco matches the 'relacion_id' from the previous form.
    // This assumes a 1-to-1 or 1-to-many relationship where the parentesco record was created
    // when the responsible was registered, and now we're linking the student.

    // Determine tipo_parentesco based on relacion_id (as done in registro_responsable.php)
    $tipo_parentesco = "";
    if ($relacion_id == 1) {
        $tipo_parentesco = "Padre";
    } elseif ($relacion_id == 2) {
        $tipo_parentesco = "Madre";
    } else {
        $tipo_parentesco = "Representante"; // Or whatever default is applicable
    }
    
    // SQL to update the parentesco record
    $sql_update_parentesco = "UPDATE Parentesco SET id_estudiante = ? 
                              WHERE id_representante = ? AND tipo_parentesco = ? AND id_estudiante IS NULL 
                              LIMIT 1"; // LIMIT 1 to update only one record if multiple exist for some reason

    $stmt_update_parentesco = $conn->prepare($sql_update_parentesco);
    if (!$stmt_update_parentesco) {
        echo json_encode(['estado' => 'error', 'mensaje' => "Error en prepare update parentesco: " . $conn->error]);
        // Potentially roll back the student insertion here if parentesco update is critical
        $conn->close();
        exit;
    }
    
    $stmt_update_parentesco->bind_param("iis", $id_estudiante, $id_representante, $tipo_parentesco);
    
    if ($stmt_update_parentesco->execute()) {
        if ($stmt_update_parentesco->affected_rows > 0) {
            echo json_encode(['estado' => 'ok', 'mensaje' => 'Estudiante y parentesco registrados exitosamente.']);
        } else {
            // This might happen if the parentesco record for this representative was already linked to a student,
            // or if the type_parentesco or id_representante did not match an existing NULL id_estudiante entry.
            echo json_encode(['estado' => 'warning', 'mensaje' => 'Estudiante registrado, pero no se encontró un registro de parentesco para actualizar.']);
        }
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'Error al actualizar el parentesco: ' . $stmt_update_parentesco->error]);
    }
    $stmt_update_parentesco->close();

} else {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al registrar el estudiante: ' . $stmt_estudiante->error]);
}

$conn->close();
?>