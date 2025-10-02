<?php
// Paso 1: Incluir el archivo de conexión a la base de datos
include("../../Modelo/conexion.php");

// Verificar si la conexión fue exitosa
if (mysqli_connect_error()) {
    die("Error de conexión: " . mysqli_connect_error());
}

$estudiante_data = null;
$message = '';

// Paso 2: Verificar el tipo de solicitud (GET para mostrar, POST para procesar)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ---- Lógica para procesar la actualización ----

    // Recuperar y sanear los datos del formulario
    $estudiante_id = $conexion->real_escape_string($_POST['estudiante_id']);
    $nombres = $conexion->real_escape_string($_POST['estudiante_nombres']);
    $apellidos = $conexion->real_escape_string($_POST['estudiante_apellidos']);
    $fecha_nacimiento = $conexion->real_escape_string($_POST['fecha_nacimiento']);
    $sexo = $conexion->real_escape_string($_POST['estudiante_sexo']);
    $tipo_identidad = $conexion->real_escape_string($_POST['tipo_identidad']);
    $cedula_identidad = $conexion->real_escape_string($_POST['estudiante_cedula_identidad']);
    $cedula_escolar = $conexion->real_escape_string($_POST['estudiante_cedula_escolar']);
    $sufre_de_enfermedad = $conexion->real_escape_string($_POST['sufre_de_enfermedad']);
    $enfermedad = $conexion->real_escape_string($_POST['enfermedad']);

    // Paso 3: Preparar la consulta SQL para actualizar el registro del estudiante
    $stmt_update_estudiante = $conexion->prepare("
        UPDATE estudiante
        SET
            estudiante_nombres = ?,
            estudiante_apellidos = ?,
            fecha_nacimiento = ?,
            estudiante_sexo = ?,
            tipo_identidad = ?,
            estudiante_cedula_identidad = ?,
            estudiante_cedula_escolar = ?,
            sufre_de_enfermedad = ?,
            enfermedad = ?
        WHERE
            estudiante_id = ?
    ");

    $stmt_update_estudiante->bind_param(
        "sssssssssi",
        $nombres,
        $apellidos,
        $fecha_nacimiento,
        $sexo,
        $tipo_identidad,
        $cedula_identidad,
        $cedula_escolar,
        $sufre_de_enfermedad,
        $enfermedad,
        $estudiante_id
    );

    // Paso 4: Ejecutar la consulta de actualización
    if ($stmt_update_estudiante->execute()) {
        $message = "Se editaron los datos del estudiante con éxito.";
    } else {
        $message = "Error al actualizar el registro: " . $stmt_update_estudiante->error;
    }
    $stmt_update_estudiante->close();

    // Después de la actualización, recargar los datos para mostrarlos actualizados
    $estudiante_id_to_fetch = $estudiante_id;

} elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    // ---- Lógica para mostrar el formulario de edición ----
    $estudiante_id_to_fetch = $conexion->real_escape_string($_GET['id']);
} else {
    // Si no se recibió un ID por GET ni datos por POST
    echo "Acceso denegado: No se especificó un estudiante para editar.";
    exit();
}

// Consulta para obtener los datos del estudiante
$sql = "
    SELECT
        estudiante_id,
        estudiante_nombres,
        estudiante_apellidos,
        estudiante_sexo,
        estudiante_cedula_identidad,
        estudiante_cedula_escolar,
        fecha_nacimiento,
        tipo_identidad,
        sufre_de_enfermedad,
        enfermedad
    FROM
        estudiante
    WHERE estudiante_id = ?
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $estudiante_id_to_fetch);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $estudiante_data = $result->fetch_assoc();
} else {
    echo "Estudiante no encontrado.";
    exit();
}
$stmt->close();
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Editar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-lg p-4">
                    <div class="card-header text-center border-0 bg-transparent">
                        <h2 class="fw-bold">Editar Estudiante</h2>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-success" role="alert">
                                <?= htmlspecialchars($message) ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($estudiante_data): ?>
                        <form action="editar_estudiante.php" method="POST" class="row g-3">
                            <input type="hidden" name="estudiante_id" value="<?= htmlspecialchars($estudiante_data['estudiante_id']) ?>">

                            <div class="col-md-6">
                                <label for="estudiante_nombres" class="form-label">Nombres</label>
                                <input type="text" name="estudiante_nombres" id="estudiante_nombres" class="form-control" value="<?= htmlspecialchars($estudiante_data['estudiante_nombres']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="estudiante_apellidos" class="form-label">Apellidos</label>
                                <input type="text" name="estudiante_apellidos" id="estudiante_apellidos" class="form-control" value="<?= htmlspecialchars($estudiante_data['estudiante_apellidos']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($estudiante_data['fecha_nacimiento']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="estudiante_sexo" class="form-label">Sexo</label>
                                <select name="estudiante_sexo" id="estudiante_sexo" class="form-select" required>
                                    <option value="Masculino" <?= ($estudiante_data['estudiante_sexo'] == 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                                    <option value="Femenino" <?= ($estudiante_data['estudiante_sexo'] == 'Femenino') ? 'selected' : '' ?>>Femenino</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tipo_identidad" class="form-label">Tipo de Identidad</label>
                                <select name="tipo_identidad" id="tipo_identidad" class="form-select" required>
                                    <option value="Identidad" <?= ($estudiante_data['tipo_identidad'] == 'Identidad') ? 'selected' : '' ?>>Identidad</option>
                                    <option value="Escolar" <?= ($estudiante_data['tipo_identidad'] == 'Escolar') ? 'selected' : '' ?>>Escolar</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="estudiante_cedula_identidad" class="form-label">Cédula de Identidad</label>
                                <input type="text" name="estudiante_cedula_identidad" id="estudiante_cedula_identidad" class="form-control" value="<?= htmlspecialchars($estudiante_data['estudiante_cedula_identidad']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="estudiante_cedula_escolar" class="form-label">Cédula Escolar</label>
                                <input type="text" name="estudiante_cedula_escolar" id="estudiante_cedula_escolar" class="form-control" value="<?= htmlspecialchars($estudiante_data['estudiante_cedula_escolar']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="sufre_de_enfermedad" class="form-label">¿Sufre de alguna enfermedad?</label>
                                <select name="sufre_de_enfermedad" id="sufre_de_enfermedad" class="form-select" required>
                                    <option value="No" <?= ($estudiante_data['sufre_de_enfermedad'] == 'No') ? 'selected' : '' ?>>No</option>
                                    <option value="Si" <?= ($estudiante_data['sufre_de_enfermedad'] == 'Si') ? 'selected' : '' ?>>Sí</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label for="enfermedad" class="form-label">Especificar enfermedad (si aplica)</label>
                                <input type="text" name="enfermedad" id="enfermedad" class="form-control" value="<?= htmlspecialchars($estudiante_data['enfermedad']) ?>">
                            </div>

                            <div class="col-12 mt-4 text-center">
                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                <a href="../../interfaz_gestor_estudiantes.php" class="btn btn-secondary ms-2">Cancelar</a>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>