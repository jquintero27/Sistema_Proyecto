<?php
// editar_estudiante.php

// Paso 1: Incluir el archivo de conexión a la base de datos
include("../Modelo/conexion.php");

// Verificar si la conexión fue exitosa
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Paso 2: Verificar si se han recibido datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Paso 3: Recuperar y sanear los datos del formulario
    $estudiante_id = $conexion->real_escape_string($_POST['estudiante_id']);
    $nombre = $conexion->real_escape_string($_POST['estudiante_nombres']);
    $apellido = $conexion->real_escape_string($_POST['estudiante_apellidos']);
    $sexo = $conexion->real_escape_string($_POST['estudiante_sexo']);
    $fecha_nacimiento = $conexion->real_escape_string($_POST['fecha_nacimiento']);
    $tipo_identidad = $conexion->real_escape_string($_POST['tipo_identidad']);
    $cedula_identidad = $conexion->real_escape_string($_POST['estudiante_cedula_identidad']);
    $cedula_escolar = $conexion->real_escape_string($_POST['estudiante_cedula_escolar']);
    $sufre_enfermedad = $conexion->real_escape_string($_POST['sufre_de_enfermedad']);
    $enfermedad = $conexion->real_escape_string($_POST['enfermedad']);

    // NOTA: La tabla 'estudiante' en inscripcion.sql no tiene campos de dirección directos
    // como id_direccion, id_estado, id_municipio, id_parroquia.
    // Si necesitas manejar la dirección del estudiante, deberías revisar tu esquema de base de datos
    // o considerar que la dirección se gestiona a través de la tabla 'responsable' o 'inscripcion'.
    // Los campos relacionados con dirección se han omitido en esta adaptación.

    // Paso 4: Preparar la consulta de actualización para la tabla `estudiante`
    $sql_update_estudiante = "
        UPDATE estudiante
        SET
            estudiante_nombres = ?,
            estudiante_apellidos = ?,
            estudiante_sexo = ?,
            fecha_nacimiento = ?,
            tipo_identidad = ?,
            estudiante_cedula_identidad = ?,
            estudiante_cedula_escolar = ?,
            sufre_de_enfermedad = ?,
            enfermedad = ?
        WHERE
            estudiante_id = ?
    ";
    
    $stmt_update_estudiante = $conexion->prepare($sql_update_estudiante);

    if ($stmt_update_estudiante === FALSE) {
        die("Error al preparar la consulta de actualización: " . $conexion->error);
    }

    $stmt_update_estudiante->bind_param(
        "sssssssssi", // String (nombres), String (apellidos), String (sexo), String (fecha_nacimiento), String (tipo_identidad), String (cedula_identidad), String (cedula_escolar), String (sufre_enfermedad), String (enfermedad), Integer (estudiante_id)
        $nombre,
        $apellido,
        $sexo,
        $fecha_nacimiento,
        $tipo_identidad,
        $cedula_identidad,
        $cedula_escolar,
        $sufre_enfermedad,
        $enfermedad,
        $estudiante_id
    );

    // Paso 5: Ejecutar la consulta de actualización
    if ($stmt_update_estudiante->execute()) {
        // Redirigir de vuelta a la lista de estudiantes con un mensaje de éxito
        header("Location: ../Vista/consultar_estudiantes.php?status=success_update");
        exit();
    } else {
        // Mostrar error si la actualización falla
        echo "Error al actualizar el registro del estudiante: " . $stmt_update_estudiante->error;
    }
    $stmt_update_estudiante->close();

} else {
    // Si no se recibieron datos por POST, redirigir o mostrar un error
    echo "Acceso denegado: No se recibieron datos para actualizar.";
}
?>