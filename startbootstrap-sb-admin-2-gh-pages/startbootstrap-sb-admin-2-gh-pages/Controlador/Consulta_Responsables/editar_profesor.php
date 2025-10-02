<?php
// Paso 1: Incluir el archivo de conexión a la base de datos
include("../../Modelo/conexion.php");

// Verificar si la conexión fue exitosa
if (mysqli_connect_error()) {
    die("Error de conexión: " . mysqli_connect_error());
}

$profesor_data = null;

// Paso 2: Verificar el tipo de solicitud (GET para mostrar el formulario, POST para procesar la actualización)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ---- Lógica para procesar la actualización ----

    // Recuperar y sanear los datos del formulario
    $id_profesor = $conexion->real_escape_string($_POST['id_profesor']);
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $cedula = $conexion->real_escape_string($_POST['cedula']);
    $correo = $conexion->real_escape_string($_POST['correo']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);

    // Paso 3: Preparar la consulta SQL para actualizar el registro del profesor
    $stmt_update_profesor = $conexion->prepare("
        UPDATE profesores
        SET
            nombre = ?,
            cedula = ?,
            correo = ?,
            telefono = ?
        WHERE
            id_profesor = ?
    ");
    $stmt_update_profesor->bind_param(
        "ssssi",
        $nombre,
        $cedula,
        $correo,
        $telefono,
        $id_profesor
    );

    // Paso 4: Ejecutar la consulta de actualización
    if ($stmt_update_profesor->execute()) {
        header("Location: editar_profesor.php?id=" . $id_profesor . "&status=success_update");
        exit();
    } else {
        echo "Error al actualizar el registro: " . $stmt_update_profesor->error;
    }
    $stmt_update_profesor->close();

} elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    // ---- Lógica para mostrar el formulario de edición ----
    $id_profesor = $conexion->real_escape_string($_GET['id']);

    // Consulta para obtener los datos del profesor
    $sql = "
        SELECT
            id_profesor,
            nombre,
            cedula,
            correo,
            telefono
        FROM
            profesores
        WHERE id_profesor = ?
    ";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_profesor);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $profesor_data = $result->fetch_assoc();
    } else {
        echo "Profesor no encontrado o no disponible para edición.";
        exit();
    }
    $stmt->close();
} else {
    echo "Acceso denegado: No se especificó un profesor para editar.";
    exit();
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Editar Profesor</title>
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
                        <h2 class="fw-bold">Editar Profesor</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($profesor_data): ?>
                        <form action="editar_profesor.php" method="POST" class="row g-3">
                            <input type="hidden" name="id_profesor" value="<?= htmlspecialchars($profesor_data['id_profesor']) ?>">

                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" name="nombre" id="nombre" class="form-control" value="<?= htmlspecialchars($profesor_data['nombre']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="cedula" class="form-label">Cédula</label>
                                <input type="number" name="cedula" id="cedula" class="form-control" value="<?= htmlspecialchars($profesor_data['cedula']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" name="correo" id="correo" class="form-control" value="<?= htmlspecialchars($profesor_data['correo']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="telefono" class="form-label">Número de Teléfono</label>
                                <input type="text" name="telefono" id="telefono" class="form-control" value="<?= htmlspecialchars($profesor_data['telefono']) ?>" required>
                            </div>

                            <div class="col-12 mt-4 text-center">
                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                <a href="../../interfaz_gestor_profesores.php" class="btn btn-secondary ms-2">Cancelar</a>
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
    <script>
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');

            if (status === 'success_update') {
                alert('Se Edito los Datos del Profesor con exito');
                const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?id=' + urlParams.get('id');
                history.replaceState(null, '', newUrl);
            }
        });
    </script>
</body>
</html>