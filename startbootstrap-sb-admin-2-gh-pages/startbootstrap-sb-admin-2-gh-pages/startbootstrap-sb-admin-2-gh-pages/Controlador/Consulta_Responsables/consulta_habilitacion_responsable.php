<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Consulta de Responsables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* Centrar el contenido de la página */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            /* Estilos opcionales para el fondo, similar a login.php */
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
                        <h4 class="fw-bold">Resultados de la Habilitación de Responsable</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        // Obtener la cédula desde el formulario
                        $cedula = $_POST["cedula"] ?? ''; // Usar operador null coalescing para evitar errores si no se envía
    
                        // Conexión a la base de datos
                        include("../../Modelo/conexion.php");
    
                        // Verificar si la conexión fue exitosa
                        if ($conexion) {
                            // Preparar la consulta para prevenir inyección SQL
                            $sql = "SELECT responsable_id, responsable_nombre, responsable_apellido, responsable_sexo, responsable_cedula, responsable_email, responsable_telefono FROM responsable WHERE responsable_cedula = ?";
                            
                            if ($stmt = $conexion->prepare($sql)) {
                                $stmt->bind_param("s", $cedula);
                                $stmt->execute();
                                $result = $stmt->get_result();
    
                                // Verificar si se encontraron resultados
                                if ($result->num_rows > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-bordered table-striped text-center">';
                                    echo '<thead class="table-dark"><tr><th>Campo</th><th>Valor</th></tr></thead>';
                                    echo '<tbody>';
                                    while ($record = $result->fetch_assoc()) {
                                        echo "<tr><td>Nombres del Representante:</td><td>" . htmlspecialchars($record["responsable_nombre"]) . "</td></tr>";
                                        echo "<tr><td>Apellidos del Representante:</td><td>" . htmlspecialchars($record["responsable_apellido"]) . "</td></tr>";
                                        echo "<tr><td>Género del Representante:</td><td>" . htmlspecialchars($record["responsable_sexo"]) . "</td></tr>";
                                        echo "<tr><td>Cédula del Representante:</td><td>" . htmlspecialchars($record["responsable_cedula"]) . "</td></tr>";
                                        echo "<tr><td>Correo del Representante:</td><td>" . htmlspecialchars($record["responsable_email"]) . "</td></tr>";
                                        echo "<tr><td>Número del Representante:</td><td>" . htmlspecialchars($record["responsable_telefono"]) . "</td></tr>";
                                        echo "</tbody></table>";
                                        echo '</div>';
                                        
                                        // Enlace para habilitar con estilo de botón de Bootstrap
                                        echo '<div class="d-grid gap-2 mt-3">';
                                        echo '<a href="habilitar_responsable.php?id=' . htmlspecialchars($record['responsable_id']) . '" class="btn btn-success">Habilitar Responsable</a>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo "<p class='text-danger text-center'>No existe registro en la tabla para la cédula proporcionada.</p>";
                                }
                                $stmt->close();
                            } else {
                                echo "<p class='text-danger text-center'>Error al preparar la consulta: " . $conexion->error . "</p>";
                            }
                            mysqli_close($conexion); // Cerrar la conexión después de usar
                        } else {
                            echo "<p class='text-danger text-center'>Error: No se pudo conectar a la base de datos.</p>";
                        }
                        ?>
                        <div class="d-grid gap-2 mt-3">
                            <a href="../../Controlador/habilitar_responsable.html" class="btn btn-secondary">Volver a Consultar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>