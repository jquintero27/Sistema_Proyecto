<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Consulta de Profesores</title>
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
                        <h4 class="fw-bold">Resultados de la Habilitación de Profesor</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        // Conexión a la base de datos
                        include("../../Modelo/conexion.php");

                        // Verificar si la conexión fue exitosa
                        if (!$conexion) {
                            die("<p class='text-danger text-center'>Error: No se pudo conectar a la base de datos.</p>");
                        }

                        // --- LÓGICA PARA HABILITAR EL PROFESOR ---
                        // Si se recibe un ID por GET, se ejecuta la acción de habilitar
                        if (isset($_GET['id'])) {
                            $id_profesor = $_GET['id'];
                            
                            $sql_update = "UPDATE profesores SET is_hidden = 0 WHERE id_profesor = ?";
                            
                            if ($stmt_update = $conexion->prepare($sql_update)) {
                                $stmt_update->bind_param("i", $id_profesor);
                                if ($stmt_update->execute()) {
                                    echo '<p class="text-success text-center">¡El profesor ha sido habilitado correctamente!</p>';
                                    // Opcional: Redireccionar automáticamente después de un tiempo
                                    echo '<script>setTimeout(function(){ window.location.href = "../../gestor_profesores.php"; }, 2000);</script>';
                                } else {
                                    echo "<p class='text-danger text-center'>Error al habilitar el profesor: " . $stmt_update->error . "</p>";
                                }
                                $stmt_update->close();
                            } else {
                                echo "<p class='text-danger text-center'>Error al preparar la consulta de actualización: " . $conexion->error . "</p>";
                            }
                        } 
                        // --- LÓGICA PARA MOSTRAR LA CONSULTA DE HABILITACIÓN ---
                        else if (isset($_POST["cedula"])) {
                            // Obtener la cédula desde el formulario
                            $cedula = $_POST["cedula"];
                            
                            // Preparar la consulta para prevenir inyección SQL
                            $sql_select = "SELECT id_profesor, nombre, cedula, correo, telefono FROM profesores WHERE cedula = ? AND is_hidden = 1";
                            
                            if ($stmt_select = $conexion->prepare($sql_select)) {
                                $stmt_select->bind_param("s", $cedula);
                                $stmt_select->execute();
                                $result = $stmt_select->get_result();
        
                                // Verificar si se encontraron resultados
                                if ($result->num_rows > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-bordered table-striped text-center">';
                                    echo '<thead class="table-dark"><tr><th>Campo</th><th>Valor</th></tr></thead>';
                                    echo '<tbody>';
                                    $id_profesor_a_habilitar = null; // Declarar la variable aquí
                                    while ($record = $result->fetch_assoc()) {
                                        $id_profesor_a_habilitar = $record['id_profesor']; // Guardar el ID
                                        echo "<tr><td>Nombres:</td><td>" . htmlspecialchars($record["nombre"]) . "</td></tr>";
                                        echo "<tr><td>Cédula:</td><td>" . htmlspecialchars($record["cedula"]) . "</td></tr>";
                                        echo "<tr><td>Correo:</td><td>" . htmlspecialchars($record["correo"]) . "</td></tr>";
                                        echo "<tr><td>Teléfono:</td><td>" . htmlspecialchars($record["telefono"]) . "</td></tr>";
                                    }
                                    echo "</tbody></table>";
                                    echo '</div>';
                                    
                                    // Enlace para habilitar con estilo de botón de Bootstrap, apuntando a sí mismo con el ID
                                    echo '<div class="d-grid gap-2 mt-3">';
                                    // Usamos la variable que almacena el ID
                                    echo '<a href="consulta_habilitacion_profesor.php?id=' . htmlspecialchars($id_profesor_a_habilitar) . '" class="btn btn-success">Habilitar Profesor</a>';
                                    echo '</div>';
                                } else {
                                    echo "<p class='text-danger text-center'>No existe registro de un profesor deshabilitado con la cédula proporcionada.</p>";
                                }
                                $stmt_select->close();
                            } else {
                                echo "<p class='text-danger text-center'>Error al preparar la consulta: " . $conexion->error . "</p>";
                            }
                        } else {
                            // Mensaje si se accede a la página sin datos de formulario
                            echo "<p class='text-danger text-center'>Por favor, ingrese una cédula para consultar.</p>";
                        }
                        
                        // Cerrar la conexión después de usar
                        mysqli_close($conexion);
                        ?>
                        <div class="d-grid gap-2 mt-3">
                            <a href="../../Controlador/habilitar_profesor.php" class="btn btn-secondary">Volver a Consultar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>