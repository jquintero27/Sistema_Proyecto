<?php
// Incluye el archivo de conexión a la base de datos
include("../Modelo/conexion.php"); // Asegúrate de que este archivo define la conexión como $conexion

// Verificar si todos los datos fueron enviados
$campos = ['nombre', 'cedula', 'correo', 'telefono'];
foreach ($campos as $campo) {
    if (!isset($_POST[$campo]) || empty($_POST[$campo])) {
        // Redirige con un mensaje de error si falta algún campo
        // Cambiado a index.php para la redirección
        header("Location: ../index.php?mensaje=Error: Faltan datos en el campo '$campo'.&tipo=danger");
        exit;
    }
}

// Capturar datos del formulario
$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];

// Iniciar una transacción para asegurar la integridad de los datos
$conexion->begin_transaction();

try {
    // 1. Verificar si el profesor ya existe por cédula
    $stmt_check = $conexion->prepare("SELECT id_profesor FROM Profesores WHERE cedula = ?");
    if (!$stmt_check) throw new Exception("Error en prepare check: " . $conexion->error);
    $stmt_check->bind_param("s", $cedula);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        throw new Exception("Ya existe un profesor registrado con esta cédula.");
    }
    $stmt_check->close();

    // 2. Insertar el nuevo profesor en la tabla Profesores
    $sql_profesor = "INSERT INTO Profesores (nombre, cedula, correo, telefono) VALUES (?, ?, ?, ?)";
    $stmt_profesor = $conexion->prepare($sql_profesor);
    if (!$stmt_profesor) throw new Exception("Error en prepare insert: " . $conexion->error);
    $stmt_profesor->bind_param("ssss", $nombre, $cedula, $correo, $telefono);
    $stmt_profesor->execute();
    $stmt_profesor->close();

    // Confirma la transacción si la operación fue exitosa
    $conexion->commit();

    // Redirecciona con un mensaje de éxito
    // Cambiado a index.php para la redirección
    header("Location: ../index.php?mensaje=Profesor registrado exitosamente.&tipo=success");
    exit;

} catch (Exception $e) {
    // Si ocurre algún error, revierte la transacción
    $conexion->rollback();
    // Redirecciona con un mensaje de error
    // Cambiado a index.php para la redirección
    header("Location: ../index.php?mensaje=Error al registrar el profesor: " . $e->getMessage() . "&tipo=danger");
    exit;
}

$conexion->close();
?>