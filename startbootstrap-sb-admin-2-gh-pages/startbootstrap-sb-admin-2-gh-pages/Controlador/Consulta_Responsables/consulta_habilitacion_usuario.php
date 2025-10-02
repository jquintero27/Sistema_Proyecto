<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Consulta de Usuarios</title>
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
                        <h4 class="fw-bold">Resultados de la Habilitación de Usuario</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        // Conexión a la base de datos
                        include("../../Modelo/conexion.php");

                        // Verificar si la conexión fue exitosa
                        if (!$conexion) {
                            die("<p class='text-danger text-center'>Error: No se pudo conectar a la base de datos.</p>");
                        }

                        // --- LÓGICA PARA HABILITAR EL USUARIO ---
                        // Si se recibe un ID por GET, se ejecuta la acción de habilitar
                        if (isset($_GET['id'])) {
                            $id_usuario = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

                            $sql_update = "UPDATE usuario SET is_hidden = 0 WHERE usuario_id = ?";
                            
                            if ($stmt_update = $conexion->prepare($sql_update)) {
                                $stmt_update->bind_param("i", $id_usuario);
                                if ($stmt_update->execute()) {
                                    echo '<p class="text-success text-center">¡El usuario ha sido habilitado correctamente!</p>';
                                    // Opcional: Redireccionar automáticamente después de un tiempo
                                    echo '<script>setTimeout(function(){ window.location.href = "../../interfaz_gestor_usuarios.php"; }, 2000);</script>';
                                } else {
                                    echo "<p class='text-danger text-center'>Error al habilitar el usuario: " . $stmt_update->error . "</p>";
                                }
                                $stmt_update->close();
                            } else {
                                echo "<p class='text-danger text-center'>Error al preparar la consulta de actualización: " . $conexion->error . "</p>";
                            }
                        } 
                        // --- LÓGICA PARA MOSTRAR LA CONSULTA DE HABILITACIÓN ---
                        // Ahora se busca por el término de búsqueda (correo o perfil)
                        else if (isset($_POST["search_term"])) {
                            // Obtener el término de búsqueda desde el formulario
                            $search_term = $_POST["search_term"];
                            
                            // Preparar la consulta para prevenir inyección SQL
                            // Se agregó la columna perfil_usuario a la selección
                            $sql_select = "SELECT usuario_id, usuario_nombres, usuario_apellidos, usuario_email, perfil_usuario FROM usuario WHERE (usuario_email = ? OR perfil_usuario = ?) AND is_hidden = 1";
                            
                            if ($stmt_select = $conexion->prepare($sql_select)) {
                                $stmt_select->bind_param("ss", $search_term, $search_term);
                                $stmt_select->execute();
                                $result = $stmt_select->get_result();
        
                                // Verificar si se encontraron resultados
                                if ($result->num_rows > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-bordered table-striped text-center">';
                                    echo '<thead class="table-dark"><tr><th>Campo</th><th>Valor</th></tr></thead>';
                                    echo '<tbody>';
                                    $id_usuario_a_habilitar = null; // Declarar la variable aquí
                                    while ($record = $result->fetch_assoc()) {
                                        $id_usuario_a_habilitar = $record['usuario_id']; // Guardar el ID
                                        echo "<tr><td>Nombres:</td><td>" . htmlspecialchars($record["usuario_nombres"]) . "</td></tr>";
                                        echo "<tr><td>Apellidos:</td><td>" . htmlspecialchars($record["usuario_apellidos"]) . "</td></tr>";
                                        echo "<tr><td>Email:</td><td>" . htmlspecialchars($record["usuario_email"]) . "</td></tr>";
                                        echo "<tr><td>Perfil de Usuario:</td><td>" . htmlspecialchars($record["perfil_usuario"]) . "</td></tr>";
                                    }
                                    echo "</tbody></table>";
                                    echo '</div>';
                                    
                                    // Enlace para habilitar con estilo de botón de Bootstrap, apuntando a sí mismo con el ID
                                    echo '<div class="d-grid gap-2 mt-3">';
                                    // Usamos la variable que almacena el ID
                                    echo '<a href="consulta_habilitacion_usuario.php?id=' . htmlspecialchars($id_usuario_a_habilitar) . '" class="btn btn-success">Habilitar Usuario</a>';
                                    echo '</div>';
                                } else {
                                    echo "<p class='text-danger text-center'>No existe registro de un usuario deshabilitado con el correo o perfil proporcionado.</p>";
                                }
                                $stmt_select->close();
                            } else {
                                echo "<p class='text-danger text-center'>Error al preparar la consulta: " . $conexion->error . "</p>";
                            }
                        } else {
                            // Mensaje si se accede a la página sin datos de formulario
                            echo "<p class='text-danger text-center'>Por favor, ingrese un correo o perfil de usuario para consultar.</p>";
                        }
                        
                        // Cerrar la conexión después de usar
                        mysqli_close($conexion);
                        ?>
                        <div class="d-grid gap-2 mt-3">
                            <a href="../../Controlador/habilitar_usuario.php" class="btn btn-secondary">Volver a Consultar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>