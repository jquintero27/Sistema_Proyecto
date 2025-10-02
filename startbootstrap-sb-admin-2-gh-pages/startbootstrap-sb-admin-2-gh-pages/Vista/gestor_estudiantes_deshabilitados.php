<?php
// Incluye el archivo de conexión a la base de datos
include("Modelo/conexion.php");

// Verifica si la conexión fue exitosa
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Consulta SQL para seleccionar solo a los estudiantes deshabilitados (estudiante_activo = 0)
$sql = "
    SELECT
        estudiante_id,
        estudiante_nombres,
        estudiante_apellidos,
        estudiante_cedula_identidad,
        estudiante_cedula_escolar
    FROM
        estudiante
    WHERE
        estudiante_activo = 0
";

// Ejecuta la consulta
$resultado = mysqli_query($conexion, $sql);

// Valida si la consulta se ejecutó correctamente
if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

// Cuenta el número total de estudiantes deshabilitados
$total_estudiantes_deshabilitados = mysqli_num_rows($resultado);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gestor de Estudiantes Deshabilitados</title>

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
                                    <h5 class="m-0 font-weight-bold text-primary"><center><b>ESTUDIANTES DESHABILITADOS</b></center></h5>
                                </div>
                                <div class="col-sm-6 text-right">
                                    <a href="../interfaz_gestor_estudiantes.php" class="btn btn-info"><i class="material-icons">&#xE150;</i> <span>Volver</span></a>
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
                                            <th><center>Acciones</center></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if ($total_estudiantes_deshabilitados > 0) {
                                            while ($filas = mysqli_fetch_assoc($resultado)) { 
                                        ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($filas['estudiante_nombres'] . ' ' . $filas['estudiante_apellidos']) ?></td>
                                                    <td><?= htmlspecialchars($filas['estudiante_cedula_identidad']) ?></td>
                                                    <td><?= htmlspecialchars($filas['estudiante_cedula_escolar']) ?></td>
                                                    <td>
                                                        <a href="Controlador/habilitar_estudiante.php?id=<?= htmlspecialchars($filas['estudiante_id']) ?>" class="edit">
                                                            <center><i class="material-icons" data-toggle="tooltip" title="Habilitar">&#xE5ca;</i></center>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php 
                                            }
                                        } else {
                                        ?>
                                            <tr>
                                                <td colspan="4"><center>No hay estudiantes deshabilitados.</center></td>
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

</body>

</html>