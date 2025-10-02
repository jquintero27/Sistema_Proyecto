<?php
// Incluye el archivo de conexión a la base de datos
include("../../Modelo/conexion.php"); // Asegúrate de que este archivo define la conexión como $conexion

// Verificar si todos los datos fueron enviados
$campos = ['nombre', 'apellido', 'cedula', 'sexo', 'fecha_nacimiento', 'estado', 'municipio', 'parroquia', 'email', 'telefono', 'relacion_id'];
foreach ($campos as $campo) {
    if (!isset($_POST[$campo]) || empty($_POST[$campo])) {
        // Redirige con un mensaje de error si falta algún campo
        header("Location: registro_responsable.php?mensaje=Error: Faltan datos en el campo '$campo'.&tipo=danger");
        exit;
    }
}

// Capturar datos del formulario
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$cedula = $_POST['cedula'];
$sexo = $_POST['sexo'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$estado_nombre = $_POST['estado']; // Renombrado a _nombre para claridad
$municipio_nombre = $_POST['municipio']; // Renombrado a _nombre para claridad
$parroquia_nombre = $_POST['parroquia']; // Renombrado a _nombre para claridad
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$relacion_id = $_POST['relacion_id'];

// Iniciar una transacción para asegurar la integridad de los datos
// Cambiado $conn a $conexion para coincidir con la variable esperada de conexion.php
$conexion->begin_transaction();

try {
    // 1. Obtener o insertar id_estado
    // Prepara una consulta para buscar el estado por su nombre
    $stmt_estado_check = $conexion->prepare("SELECT id_estado FROM estado WHERE estado = ?");
    if (!$stmt_estado_check) throw new Exception("Error en prepare estado check: " . $conexion->error);
    $stmt_estado_check->bind_param("s", $estado_nombre);
    $stmt_estado_check->execute();
    $result_estado = $stmt_estado_check->get_result();
    $row_estado = $result_estado->fetch_assoc();
    $id_estado = null;

    if ($row_estado) {
        $id_estado = $row_estado['id_estado'];
    } else {
        // Si no existe, insertarlo
        $stmt_estado_insert = $conexion->prepare("INSERT INTO estado (estado) VALUES (?)");
        if (!$stmt_estado_insert) throw new Exception("Error en prepare estado insert: " . $conexion->error);
        $stmt_estado_insert->bind_param("s", $estado_nombre);
        $stmt_estado_insert->execute();
        $id_estado = $conexion->insert_id;
        $stmt_estado_insert->close();
    }
    $stmt_estado_check->close();

    // 2. Obtener o insertar id_municipio
    $stmt_municipio_check = $conexion->prepare("SELECT id_municipio FROM municipio WHERE municipio = ? AND id_estado = ?");
    if (!$stmt_municipio_check) throw new Exception("Error en prepare municipio check: " . $conexion->error);
    $stmt_municipio_check->bind_param("si", $municipio_nombre, $id_estado);
    $stmt_municipio_check->execute();
    $result_municipio = $stmt_municipio_check->get_result();
    $row_municipio = $result_municipio->fetch_assoc();
    $id_municipio = null;

    if ($row_municipio) {
        $id_municipio = $row_municipio['id_municipio'];
    } else {
        $stmt_municipio_insert = $conexion->prepare("INSERT INTO municipio (id_estado, municipio) VALUES (?, ?)");
        if (!$stmt_municipio_insert) throw new Exception("Error en prepare municipio insert: " . $conexion->error);
        $stmt_municipio_insert->bind_param("is", $id_estado, $municipio_nombre);
        $stmt_municipio_insert->execute();
        $id_municipio = $conexion->insert_id;
        $stmt_municipio_insert->close();
    }
    $stmt_municipio_check->close();

    // 3. Obtener o insertar id_parroquia
    $stmt_parroquia_check = $conexion->prepare("SELECT id_parroquia FROM parroquia WHERE parroquia = ? AND id_municipio = ?");
    if (!$stmt_parroquia_check) throw new Exception("Error en prepare parroquia check: " . $conexion->error);
    $stmt_parroquia_check->bind_param("si", $parroquia_nombre, $id_municipio);
    $stmt_parroquia_check->execute();
    $result_parroquia = $stmt_parroquia_check->get_result();
    $row_parroquia = $result_parroquia->fetch_assoc();
    $id_parroquia = null;

    if ($row_parroquia) {
        $id_parroquia = $row_parroquia['id_parroquia'];
    } else {
        $stmt_parroquia_insert = $conexion->prepare("INSERT INTO parroquia (id_municipio, parroquia) VALUES (?, ?)");
        if (!$stmt_parroquia_insert) throw new Exception("Error en prepare parroquia insert: " . $conexion->error);
        $stmt_parroquia_insert->bind_param("is", $id_municipio, $parroquia_nombre);
        $stmt_parroquia_insert->execute();
        $id_parroquia = $conexion->insert_id;
        $stmt_parroquia_insert->close();
    }
    $stmt_parroquia_check->close();

    // 4. Insertar la dirección
    $sql_direccion = "INSERT INTO Direccion (id_estado, id_municipio, id_parroquia) VALUES (?, ?, ?)";
    $stmt_direccion = $conexion->prepare($sql_direccion);
    if (!$stmt_direccion) throw new Exception("Error en prepare direccion: " . $conexion->error);
    $stmt_direccion->bind_param("iii", $id_estado, $id_municipio, $id_parroquia);
    $stmt_direccion->execute();
    $id_direccion = $conexion->insert_id;
    $stmt_direccion->close();

    // 5. Insertar responsable
    $sql_responsable = "INSERT INTO Responsable (responsable_nombre, responsable_apellido, responsable_sexo, responsable_cedula, fecha_nacimiento, id_direccion, responsable_email, responsable_telefono)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_responsable = $conexion->prepare($sql_responsable);
    if (!$stmt_responsable) throw new Exception("Error en prepare responsable: " . $conexion->error);
    $stmt_responsable->bind_param("sssssiss", $nombre, $apellido, $sexo, $cedula, $fecha_nacimiento, $id_direccion, $email, $telefono);
    $stmt_responsable->execute();
    $id_responsable = $conexion->insert_id;
    $stmt_responsable->close();

    // 6. Insertar parentesco (sin id_estudiante todavía)
    $sql_parentesco = "INSERT INTO Parentesco (id_estudiante, id_representante, tipo_parentesco, prioridad) VALUES (?, ?, ?, ?)";
    $stmt_parentesco = $conexion->prepare($sql_parentesco);
    if (!$stmt_parentesco) throw new Exception("Error en prepare parentesco: " . $conexion->error);

    $id_estudiante = null; // NULL al principio, se actualizará al registrar el estudiante

    // Determinar el tipo_parentesco basado en el valor de relacion_id
    switch ($relacion_id) {
        case "1":
            $tipo_parentesco = "Padre";
            break;
        case "2":
            $tipo_parentesco = "Madre";
            break;
        case "3":
            $tipo_parentesco = "Representante";
            break;
    }
    // El schema original usa ENUM ('Principal', 'Secundario')
    $prioridad = 'Principal'; // Se asume que este es el parentesco principal al registrar
    $stmt_parentesco->bind_param("iiss", $id_estudiante, $id_responsable, $tipo_parentesco, $prioridad);
    $stmt_parentesco->execute();
    $stmt_parentesco->close();

    // Confirma la transacción si todas las operaciones fueron exitosas
    $conexion->commit();

    // Redirecciona al formulario de estudiante con el ID del responsable y el ID de parentesco
    // Nota: Necesitas el ID de parentesco que acabamos de crear para pasarlo a registro_estudiantes.php
    // Sin embargo, como el ID del parentesco es un AUTO_INCREMENT, no lo tenemos directamente aquí,
    // y para esta estructura donde `registro_estudiantes.php` busca el parentesco por id_representante
    // y tipo_parentesco con id_estudiante IS NULL, no es estrictamente necesario pasarlo.
    // Solo pasamos id_responsable y relacion_id (que es el tipo de parentesco).
    header("Location: registro_estudiantes.php?id_responsable=" . $id_responsable . "&relacion_id=" . $relacion_id . "&mensaje=Responsable registrado exitosamente. Registre ahora al estudiante.&tipo=success");
    exit;

} catch (Exception $e) {
    // Si ocurre algún error, revierte la transacción para deshacer los cambios
    $conexion->rollback();
    // Redirecciona con un mensaje de error
    header("Location: registro_responsable.php?mensaje=Error al registrar el responsable: " . $e->getMessage() . "&tipo=danger");
    exit;
}

$conexion->close();
?>