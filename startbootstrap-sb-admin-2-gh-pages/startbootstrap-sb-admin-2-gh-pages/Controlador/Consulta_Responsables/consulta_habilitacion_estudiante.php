<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Consulta de Estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-image: url('../../img/escuela2.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg p-4">
                    <div class="card-header text-center">
                        <h4 class="fw-bold">Resultados de la Habilitación de Estudiante</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        // Incluir el archivo de conexión a la base de datos
                        include("../../Modelo/conexion.php");

                        // Manejar la acción de habilitación si se recibe un ID por la URL
                        if (isset($_GET['habilitar_id']) && $conexion) {
                            $id = (int)$_GET['habilitar_id'];
                            
                            $stmt = $conexion->prepare("UPDATE estudiante SET estudiante_id = 0 WHERE estudiante_activo = ?");

                            if ($stmt === FALSE) {
                                echo "<p class='text-danger text-center'>Error al preparar la consulta de habilitación: " . $conexion->error . "</p>";
                            } else {
                                $stmt->bind_param("i", $id);
                                if ($stmt->execute()) {
                                    echo "<p class='text-success text-center'>El estudiante ha sido habilitado correctamente.</p>";
                                } else {
                                    echo "<p class='text-danger text-center'>No se pudo habilitar el estudiante: " . $stmt->error . "</p>";
                                }
                                $stmt->close();
                            }
                        }

                        // Procesar la búsqueda si se recibe una cédula por POST
                        $cedula = $_POST["cedula"] ?? '';
    
                        if (!empty($cedula) && $conexion) {
                            $sql = "SELECT estudiante_id, estudiante_nombres, estudiante_apellidos, estudiante_sexo, estudiante_cedula_identidad, estudiante_cedula_escolar FROM estudiante WHERE estudiante_cedula_identidad = ? OR estudiante_cedula_escolar = ?";
                            
                            if ($stmt = $conexion->prepare($sql)) {
                                $stmt->bind_param("ss", $cedula, $cedula);
                                $stmt->execute();
                                $result = $stmt->get_result();
    
                                if ($result->num_rows > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-bordered table-striped text-center">';
                                    echo '<thead class="table-dark"><tr><th>Campo</th><th>Valor</th></tr></thead>';
                                    echo '<tbody>';
                                    while ($record = $result->fetch_assoc()) {
                                        echo "<tr><td>Nombres del Estudiante:</td><td>" . htmlspecialchars($record["estudiante_nombres"]) . "</td></tr>";
                                        echo "<tr><td>Apellidos del Estudiante:</td><td>" . htmlspecialchars($record["estudiante_apellidos"]) . "</td></tr>";
                                        echo "<tr><td>Género del Estudiante:</td><td>" . htmlspecialchars($record["estudiante_sexo"]) . "</td></tr>";
                                        echo "<tr><td>Cédula de Identidad:</td><td>" . htmlspecialchars($record["estudiante_cedula_identidad"]) . "</td></tr>";
                                        echo "<tr><td>Cédula Escolar:</td><td>" . htmlspecialchars($record["estudiante_cedula_escolar"]) . "</td></tr>";
                                        echo "</tbody></table>";
                                        echo '</div>';
                                        
                                        echo '<div class="d-grid gap-2 mt-3">';
                                        // El enlace ahora apunta al mismo script con un parámetro diferente
                                        echo '<a href="consulta_habilitacion_estudiante.php?habilitar_id=' . htmlspecialchars($record['estudiante_id']) . '" class="btn btn-success">Habilitar Estudiante</a>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo "<p class='text-danger text-center'>No existe registro en la tabla para la cédula proporcionada.</p>";
                                }
                                $stmt->close();
                            } else {
                                echo "<p class='text-danger text-center'>Error al preparar la consulta: " . $conexion->error . "</p>";
                            }
                        } else {
                            // Si no hay datos de búsqueda, no mostramos nada
                            if (!isset($_GET['habilitar_id'])) {
                                echo "<p class='text-info text-center'>Utilice el formulario anterior para buscar un estudiante.</p>";
                            }
                        }
                        mysqli_close($conexion);
                        ?>
                        <div class="d-grid gap-2 mt-3">
                            <a href="../../Controlador/habilitar_estudiante.php" class="btn btn-secondary">Volver a Consultar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>