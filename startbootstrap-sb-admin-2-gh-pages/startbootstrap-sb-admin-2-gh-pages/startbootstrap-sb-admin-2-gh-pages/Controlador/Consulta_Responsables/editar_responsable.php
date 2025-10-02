<?php
// Paso 1: Incluir el archivo de conexión a la base de datos
include("../../Modelo/conexion.php");

// Verificar si la conexión fue exitosa
// Usando mysqli_connect_error para la conexión procedural
if (mysqli_connect_error()) {
    die("Error de conexión: " . mysqli_connect_error());
}

$responsable_data = null;
$ubicaciones_json = file_get_contents('../ubicacion_venezuela.json');
$ubicaciones = json_decode($ubicaciones_json, true);

// Paso 2: Verificar el tipo de solicitud (GET para mostrar el formulario, POST para procesar la actualización)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ---- Lógica para procesar la actualización (ya existente) ----

    // Recuperar y sanear los datos del formulario
    $responsable_id = $conexion->real_escape_string($_POST['responsable_id']);
    $id_direccion_actual = $conexion->real_escape_string($_POST['id_direccion']);
    $nombre = $conexion->real_escape_string($_POST['responsable_nombre']);
    $apellido = $conexion->real_escape_string($_POST['responsable_apellido']);
    $sexo = $conexion->real_escape_string($_POST['responsable_sexo']);
    $cedula = $conexion->real_escape_string($_POST['responsable_cedula']);
    $fecha_nacimiento = $conexion->real_escape_string($_POST['fecha_nacimiento']);
    $email = $conexion->real_escape_string($_POST['responsable_email']);
    $telefono = $conexion->real_escape_string($_POST['responsable_telefono']);
    $estado_nombre = $conexion->real_escape_string($_POST['estado']);
    $municipio_nombre = $conexion->real_escape_string($_POST['municipio']);
    $parroquia_nombre = $conexion->real_escape_string($_POST['parroquia']);

    // Buscar o insertar el estado
    $sql_estado_id = "SELECT id_estado FROM Estado WHERE estado = ?";
    $stmt_estado_id = $conexion->prepare($sql_estado_id);
    $stmt_estado_id->bind_param("s", $estado_nombre);
    $stmt_estado_id->execute();
    $result_estado_id = $stmt_estado_id->get_result();
    $id_estado = 0;
    if ($row = $result_estado_id->fetch_assoc()) {
        $id_estado = $row['id_estado'];
    } else {
        $sql_insert_estado = "INSERT INTO Estado (estado) VALUES (?)";
        $stmt_insert_estado = $conexion->prepare($sql_insert_estado);
        $stmt_insert_estado->bind_param("s", $estado_nombre);
        $stmt_insert_estado->execute();
        $id_estado = $conexion->insert_id;
        $stmt_insert_estado->close();
    }
    $stmt_estado_id->close();

    // Buscar o insertar el municipio
    $sql_municipio_id = "SELECT id_municipio FROM Municipio WHERE municipio = ? AND id_estado = ?";
    $stmt_municipio_id = $conexion->prepare($sql_municipio_id);
    $stmt_municipio_id->bind_param("si", $municipio_nombre, $id_estado);
    $stmt_municipio_id->execute();
    $result_municipio_id = $stmt_municipio_id->get_result();
    $id_municipio = 0;
    if ($row = $result_municipio_id->fetch_assoc()) {
        $id_municipio = $row['id_municipio'];
    } else {
        $sql_insert_municipio = "INSERT INTO Municipio (municipio, id_estado) VALUES (?, ?)";
        $stmt_insert_municipio = $conexion->prepare($sql_insert_municipio);
        $stmt_insert_municipio->bind_param("si", $municipio_nombre, $id_estado);
        $stmt_insert_municipio->execute();
        $id_municipio = $conexion->insert_id;
        $stmt_insert_municipio->close();
    }
    $stmt_municipio_id->close();

    // Buscar o insertar la parroquia
    $sql_parroquia_id = "SELECT id_parroquia FROM Parroquia WHERE parroquia = ? AND id_municipio = ?";
    $stmt_parroquia_id = $conexion->prepare($sql_parroquia_id);
    $stmt_parroquia_id->bind_param("si", $parroquia_nombre, $id_municipio);
    $stmt_parroquia_id->execute();
    $result_parroquia_id = $stmt_parroquia_id->get_result();
    $id_parroquia = 0;
    if ($row = $result_parroquia_id->fetch_assoc()) {
        $id_parroquia = $row['id_parroquia'];
    } else {
        $sql_insert_parroquia = "INSERT INTO Parroquia (parroquia, id_municipio) VALUES (?, ?)";
        $stmt_insert_parroquia = $conexion->prepare($sql_insert_parroquia);
        $stmt_insert_parroquia->bind_param("si", $parroquia_nombre, $id_municipio);
        $stmt_insert_parroquia->execute();
        $id_parroquia = $conexion->insert_id;
        $stmt_insert_parroquia->close();
    }
    $stmt_parroquia_id->close();

    // Actualizar la dirección existente o insertar una nueva si cambió
    $new_id_direccion = $id_direccion_actual; // Por defecto, mantener la misma dirección si no hay cambios.
    $sql_check_direccion = "SELECT id_direccion FROM Direccion WHERE id_estado = ? AND id_municipio = ? AND id_parroquia = ?";
    $stmt_check_direccion = $conexion->prepare($sql_check_direccion);
    $stmt_check_direccion->bind_param("iii", $id_estado, $id_municipio, $id_parroquia);
    $stmt_check_direccion->execute();
    $result_check_direccion = $stmt_check_direccion->get_result();

    if ($row = $result_check_direccion->fetch_assoc()) {
        // La dirección ya existe, usar su ID
        $new_id_direccion = $row['id_direccion'];
    } else {
        // La dirección es nueva, insertarla
        $sql_insert_direccion = "INSERT INTO Direccion (id_estado, id_municipio, id_parroquia) VALUES (?, ?, ?)";
        $stmt_insert_direccion = $conexion->prepare($sql_insert_direccion);
        $stmt_insert_direccion->bind_param("iii", $id_estado, $id_municipio, $id_parroquia);
        $stmt_insert_direccion->execute();
        $new_id_direccion = $conexion->insert_id;
        $stmt_insert_direccion->close();
    }
    $stmt_check_direccion->close();

    // Paso 4: Preparar la consulta SQL para actualizar el registro del responsable
    $stmt_update_responsable = $conexion->prepare("
        UPDATE Responsable
        SET
            responsable_nombre = ?,
            responsable_apellido = ?,
            responsable_sexo = ?,
            responsable_cedula = ?,
            fecha_nacimiento = ?,
            responsable_email = ?,
            responsable_telefono = ?,
            id_direccion = ?
        WHERE
            responsable_id = ?
    ");
    $stmt_update_responsable->bind_param(
        "sssssssii", // String, String, String, String, String, String, String, Integer, Integer
        $nombre,
        $apellido,
        $sexo,
        $cedula,
        $fecha_nacimiento,
        $email,
        $telefono,
        $new_id_direccion,
        $responsable_id
    );

    // Paso 5: Ejecutar la consulta de actualización
    if ($stmt_update_responsable->execute()) {
        // Redirigir a la misma página con un parámetro de éxito
        header("Location: editar_responsable.php?id=" . $responsable_id . "&status=success_update");
        exit();
    } else {
        // Mostrar error si la actualización falla
        echo "Error al actualizar el registro: " . $stmt_update_responsable->error;
    }
    $stmt_update_responsable->close();

} elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    // ---- Lógica para mostrar el formulario de edición (NUEVO) ----
    $responsable_id = $conexion->real_escape_string($_GET['id']);

    // Consulta para obtener los datos del responsable y su dirección
    $sql = "
        SELECT
            R.responsable_id,
            R.responsable_nombre,
            R.responsable_apellido,
            R.responsable_sexo,
            R.responsable_cedula,
            R.fecha_nacimiento,
            R.responsable_email,
            R.responsable_telefono,
            R.id_direccion,
            E.estado,
            M.municipio,
            P.parroquia
        FROM
            Responsable AS R
        JOIN Direccion AS D ON R.id_direccion = D.id_direccion
        LEFT JOIN Estado AS E ON D.id_estado = E.id_estado
        LEFT JOIN Municipio AS M ON D.id_municipio = M.id_municipio
        LEFT JOIN Parroquia AS P ON D.id_parroquia = P.id_parroquia
        WHERE R.responsable_id = ? AND R.is_hidden = 0
    ";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $responsable_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $responsable_data = $result->fetch_assoc();
    } else {
        // No se encontró el responsable o está oculto
        echo "Responsable no encontrado o no disponible para edición.";
        exit();
    }
    $stmt->close();

} else {
    // Si no se recibió un ID por GET ni datos por POST
    echo "Acceso denegado: No se especificó un responsable para editar.";
    exit();
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Editar Representante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* Usamos Flexbox para centrar todo el contenido vertical y horizontalmente */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: #f8f9fa; /* Color de fondo ligero, puedes cambiarlo */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-lg p-4">
                    <div class="card-header text-center border-0 bg-transparent">
                        <h2 class="fw-bold">Editar Representante</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($responsable_data): ?>
                        <form action="editar_responsable.php" method="POST" class="row g-3">
                            <input type="hidden" name="responsable_id" value="<?= htmlspecialchars($responsable_data['responsable_id']) ?>">
                            <input type="hidden" name="id_direccion" value="<?= htmlspecialchars($responsable_data['id_direccion']) ?>">

                            <div class="col-md-6">
                                <label for="responsable_nombre" class="form-label">Nombre</label>
                                <input type="text" name="responsable_nombre" id="responsable_nombre" class="form-control" value="<?= htmlspecialchars($responsable_data['responsable_nombre']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="responsable_apellido" class="form-label">Apellido</label>
                                <input type="text" name="responsable_apellido" id="responsable_apellido" class="form-control" value="<?= htmlspecialchars($responsable_data['responsable_apellido']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="responsable_cedula" class="form-label">Cédula</label>
                                <input type="number" name="responsable_cedula" id="responsable_cedula" class="form-control" value="<?= htmlspecialchars($responsable_data['responsable_cedula']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="responsable_sexo" class="form-label">Sexo</label>
                                <select name="responsable_sexo" id="responsable_sexo" class="form-select" required>
                                    <option value="Masculino" <?= ($responsable_data['responsable_sexo'] == 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                                    <option value="Femenino" <?= ($responsable_data['responsable_sexo'] == 'Femenino') ? 'selected' : '' ?>>Femenino</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($responsable_data['fecha_nacimiento']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_estado" class="form-label">Estado</label>
                                <select id="edit_estado" name="estado" class="form-select" required>
                                    <option value="">Seleccione estado</option>
                                    <?php foreach ($ubicaciones as $estado_nombre => $municipios_data): ?>
                                        <option value="<?= htmlspecialchars($estado_nombre) ?>" <?= ($responsable_data['estado'] == $estado_nombre) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($estado_nombre) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_municipio" class="form-label">Municipio</label>
                                <select id="edit_municipio" name="municipio" class="form-select" required>
                                    <option value="">Seleccione municipio</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_parroquia" class="form-label">Parroquia</label>
                                <select id="edit_parroquia" name="parroquia" class="form-select" required>
                                    <option value="">Seleccione parroquia</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="responsable_email" class="form-label">Correo Electrónico</label>
                                <input type="email" name="responsable_email" id="responsable_email" class="form-control" value="<?= htmlspecialchars($responsable_data['responsable_email']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="responsable_telefono" class="form-label">Número de Teléfono</label>
                                <input type="text" name="responsable_telefono" id="responsable_telefono" class="form-control" value="<?= htmlspecialchars($responsable_data['responsable_telefono']) ?>" required>
                            </div>

                            <div class="col-12 mt-4 text-center">
                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                <a href="../../interfaz_gestor_responsables.php" class="btn btn-secondary ms-2">Cancelar</a>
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
        // Ubicaciones cargadas desde PHP
        const ubicaciones = <?= $ubicaciones_json ?>;

        $(document).ready(function() {
            const editEstadoSel = $('#edit_estado');
            const editMunicipioSel = $('#edit_municipio');
            const editParroquiaSel = $('#edit_parroquia');

            const initialEstado = editEstadoSel.val();
            const initialMunicipio = "<?= htmlspecialchars($responsable_data['municipio'] ?? '') ?>";
            const initialParroquia = "<?= htmlspecialchars($responsable_data['parroquia'] ?? '') ?>";

            // Function to populate municipalities
            function populateMunicipios(estado, selectedMunicipio = '') {
                editMunicipioSel.empty().append('<option value="">Seleccione municipio</option>');
                if (estado && ubicaciones[estado]) {
                    for (const municipio in ubicaciones[estado]) {
                        const option = $('<option></option>')
                            .val(municipio)
                            .text(municipio);
                        if (municipio === selectedMunicipio) {
                            option.attr('selected', 'selected');
                        }
                        editMunicipioSel.append(option);
                    }
                }
            }

            // Function to populate parishes
            function populateParroquias(estado, municipio, selectedParroquia = '') {
                editParroquiaSel.empty().append('<option value="">Seleccione parroquia</option>');
                if (estado && municipio && ubicaciones[estado] && ubicaciones[estado][municipio]) {
                    ubicaciones[estado][municipio].forEach(parroquia => {
                        const option = $('<option></option>')
                            .val(parroquia)
                            .text(parroquia);
                        if (parroquia === selectedParroquia) {
                            option.attr('selected', 'selected');
                        }
                        editParroquiaSel.append(option);
                    });
                }
            }

            // Initial population on page load
            if (initialEstado) {
                populateMunicipios(initialEstado, initialMunicipio);
                if (initialMunicipio) {
                    populateParroquias(initialEstado, initialMunicipio, initialParroquia);
                }
            }

            // Event listener for Estado change
            editEstadoSel.on('change', function() {
                const estado = $(this).val();
                populateMunicipios(estado);
                editParroquiaSel.empty().append('<option value="">Seleccione parroquia</option>');
            });

            // Event listener for Municipio change
            editMunicipioSel.on('change', function() {
                const estado = editEstadoSel.val();
                const municipio = $(this).val();
                populateParroquias(estado, municipio);
            });

            // Código NUEVO para mostrar el mensaje de éxito
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');
            
            if (status === 'success_update') {
                alert('Se Edito los Datos del Representante con exito');
                
                // Opcional: Eliminar el parámetro de la URL para que el mensaje no se muestre al refrescar
                const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?id=' + urlParams.get('id');
                history.replaceState(null, '', newUrl);
            }
        });
    </script>
</body>
</html>