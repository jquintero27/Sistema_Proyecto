<?php
// Paso 1: Incluir el archivo de conexión
// La ruta ha sido corregida para subir dos directorios y encontrar la carpeta Modelo
include("Modelo/conexion.php");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Paso 2: Consulta SQL para seleccionar los estudiantes
// Se añade la columna 'enfermedad' a la consulta.
// Se filtra la consulta para mostrar solo los estudiantes habilitados (is_hidden = 0).
$sql = "
    SELECT
        estudiante_id,
        estudiante_nombres,
        estudiante_apellidos,
        estudiante_cedula_identidad,
        estudiante_cedula_escolar,
        fecha_nacimiento,
        estudiante_sexo,
        tipo_identidad,
        enfermedad
    FROM
        estudiante
    WHERE
    estudiante_activo = 0
";

// Paso 3: Ejecutar consulta
$resultado = mysqli_query($conexion, $sql);

// Validar resultado
if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

// Count total number of rows for pagination hint
$total_estudiantes = mysqli_num_rows($resultado);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Gestor de Estudiantes</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">

    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800"><center>Gestor de Información</center></h1>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <div class="row">
                                <div class="col-sm-6">
                                    <h5 class="m-0 font-weight-bold text-primary"><center><b>DATOS DE LOS ESTUDIANTES</b></center></h5>
                                </div>
                                <div class="col-sm-6 text-right">
                                    <a href="Controlador/habilitar_estudiante.php" class="btn btn-info"><i class="material-icons">&#xE147;</i> <span>Habilitar Estudiante</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th><center>Nombres y Apellidos</center></th>
                                            <th><center>Cédula de Identidad</center></th>
                                            <th><center>Cédula Escolar</center></th>
                                            <th><center>Fecha de Nacimiento</center></th>
                                            <th><center>Enfermedad</center></th>
                                            <th><center>Acciones</center></th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th><center>Nombres y Apellidos</center></th>
                                            <th><center>Cédula de Identidad</center></th>
                                            <th><center>Cédula Escolar</center></th>
                                            <th><center>Fecha de Nacimiento</center></th>
                                            <th><center>Enfermedad</center></th>
                                            <th><center>Acciones</center></th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        if ($total_estudiantes > 0) {
                                            while ($filas = mysqli_fetch_assoc($resultado)) {
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($filas['estudiante_nombres'] . ' ' . $filas['estudiante_apellidos']) ?></td>
                                                    <td>
                                                        <?= empty($filas['estudiante_cedula_identidad']) ? 'No posee cédula de identidad' : htmlspecialchars($filas['estudiante_cedula_identidad']) ?>
                                                    </td>
                                                    <td><?= empty($filas['estudiante_cedula_escolar']) ? 'No posee cédula escolar' : htmlspecialchars($filas['estudiante_cedula_escolar']) ?></td>
                                                    <td><?= htmlspecialchars($filas['fecha_nacimiento']) ?></td>
                                                    <td>
                                                        <?= empty($filas['enfermedad']) ? 'No sufre de ninguna condición' : htmlspecialchars($filas['enfermedad']) ?>
                                                    </td>
                                                    <td>
                                                        <a href="Controlador/Consulta_Responsables/editar_estudiante.php?id=<?= htmlspecialchars($filas['estudiante_id']) ?>" class="edit">
                                                            <center><i class="material-icons" data-toggle="tooltip" title="Editar">&#xE254;</i></center>
                                                        </a>
                                                        <a href="#deleteEstudianteModal" class="delete" data-toggle="modal" data-id="<?= htmlspecialchars($filas['estudiante_id']) ?>">
                                                            <center><i class="material-icons" data-toggle="tooltip" title="Deshabilitar">&#xE872;</i></center>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        } else {
                                        ?>
                                            <tr>
                                                <td colspan="6"><center>No se encontraron estudiantes registrados.</center></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div id="deleteEstudianteModal" class="modal fade">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="Controlador/deshabilitar_estudiante.php" method="GET">
                    <input type="hidden" name="id" id="delete_estudiante_id">
                    <div class="modal-header">
                        <h4 class="modal-title">Deshabilitar Estudiante</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p>¿Está seguro de deshabilitar este registro?</p>
                        <p class="text-warning"><small>Esta acción no se puede deshacer (para habilitar, use la opción "Habilitar Estudiante").</small></p>
                    </div>
                    <div class="modal-footer">
                        <input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
                        <input type="submit" class="btn btn-danger" value="Deshabilitar">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    
    <script src="js/demo/datatables-demo.js"></script>

    <script>
    $(document).ready(function(){
        // Activate tooltip
        $('[data-toggle="tooltip"]').tooltip();

        // Set up data for delete modal when delete button is clicked
        $('#deleteEstudianteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var id = button.data('id');
            var modal = $(this);
            modal.find('#delete_estudiante_id').val(id);
        });
    });
    </script>
</body>
</html>