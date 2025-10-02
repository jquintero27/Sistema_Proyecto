<?php
// Paso 1: Incluir el archivo de conexión
include("../Modelo/conexion.php");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Paso 2: Consulta SQL para seleccionar todos los estudiantes
$sql = "
    SELECT
        estudiante_id,
        fecha_nacimiento,
        estudiante_nombres,
        estudiante_apellidos,
        estudiante_sexo,
        tipo_identidad,
        estudiante_cedula_identidad,
        estudiante_cedula_escolar,
        sufre_de_enfermedad,
        enfermedad
    FROM
        estudiante
";

// Paso 3: Ejecutar consulta
$resultado = mysqli_query($conexion, $sql);

// Validar resultado
if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

// Contar el número total de filas para la paginación
$total_estudiantes = mysqli_num_rows($resultado);

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Lista de Estudiantes</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<style>
body {
    color: #566787;
    background: #ffd890ff;
    font-family: 'Varela Round', sans-serif;
    font-size: 13px;
}
.table-responsive {
    margin: 30px 0;
}
.table-wrapper {
    background: #fff;
    padding: 20px 25px;
    border-radius: 3px;
    min-width: 1000px;
    box-shadow: 0 1px 1px rgba(0,0,0,.05);
}
.table-title {
    padding-bottom: 15px;
    background: #435d7d;
    color: #fff;
    padding: 16px 30px;
    min-width: 100%;
    margin: -20px -25px 10px;
    border-radius: 3px 3px 0 0;
}
.table-title h2 {
    margin: 5px 0 0;
    font-size: 24px;
}
.table-title .btn-group {
    float: right;
}
.table-title .btn {
    color: #fff;
    float: right;
    font-size: 13px;
    border: none;
    min-width: 50px;
    border-radius: 2px;
    border: none;
    outline: none !important;
    margin-left: 10px;
}
.table-title .btn i {
    float: left;
    font-size: 21px;
    margin-right: 5px;
}
.table-title .btn span {
    float: left;
    margin-top: 2px;
}
table.table tr th, table.table tr td {
    border-color: #e9e9e9;
    padding: 12px 15px;
    vertical-align: middle;
}
table.table tr th:first-child {
    width: 60px;
}
table.table tr th:last-child {
    width: 100px;
}
table.table-striped tbody tr:nth-of-type(odd) {
    background-color: #fcfcfc;
}
table.table-striped.table-hover tbody tr:hover {
    background: #f5f5f5;
}
table.table th i {
    font-size: 13px;
    margin: 0 5px;
    cursor: pointer;
}
table.table td:last-child i {
    opacity: 0.9;
    font-size: 22px;
    margin: 0 5px;
}
table.table td a {
    font-weight: bold;
    color: #566787;
    display: inline-block;
    text-decoration: none;
    outline: none !important;
}
table.table td a:hover {
    color: #2196F3;
}
table.table td a.edit {
    color: #FFC107;
}
table.table td a.delete {
    color: #F44336;
}
table.table td i {
    font-size: 19px;
}
table.table .avatar {
    border-radius: 50%;
    vertical-align: middle;
    margin-right: 10px;
}
.pagination {
    float: right;
    margin: 0 0 5px;
}
.pagination li a {
    border: none;
    font-size: 13px;
    min-width: 30px;
    min-height: 30px;
    color: #999;
    margin: 0 2px;
    line-height: 30px;
    border-radius: 2px !important;
    text-align: center;
    padding: 0 6px;
}
.pagination li a:hover {
    color: #666;
}
.pagination li.active a, .pagination li.active a.page-link {
    background: #03A9F4;
}
.pagination li.active a:hover {
    background: #0397d6;
}
.pagination li.disabled i {
    color: #ccc;
}
.pagination li i {
    font-size: 16px;
    padding-top: 6px
}
.hint-text {
    float: left;
    margin-top: 10px;
    font-size: 13px;
}
/* Estilos personalizados para el checkbox */
.custom-checkbox {
    position: relative;
}
.custom-checkbox input[type="checkbox"] {
    opacity: 0;
    position: absolute;
    margin: 5px 0 0 3px;
    z-index: 9;
}
.custom-checkbox label:before{
    width: 18px;
    height: 18px;
}
.custom-checkbox label:before {
    content: '';
    margin-right: 10px;
    display: inline-block;
    vertical-align: text-top;
    background: white;
    border: 1px solid #bbb;
    border-radius: 2px;
    box-sizing: border-box;
    z-index: 2;
}
.custom-checkbox input[type="checkbox"]:checked + label:after {
    content: '';
    position: absolute;
    left: 6px;
    top: 3px;
    width: 6px;
    height: 11px;
    border: solid #000;
    border-width: 0 3px 3px 0;
    transform: inherit;
    z-index: 3;
    transform: rotateZ(45deg);
}
.custom-checkbox input[type="checkbox"]:checked + label:before {
    border-color: #03A9F4;
    background: #03A9F4;
}
.custom-checkbox input[type="checkbox"]:checked + label:after {
    border-color: #fff;
}
.custom-checkbox input[type="checkbox"]:disabled + label:before {
    color: #b8b8b8;
    cursor: auto;
    box-shadow: none;
    background: #ddd;
}
/* Estilos del Modal */
.modal .modal-dialog {
    max-width: 400px;
}
.modal .modal-header, .modal .modal-body, .modal .modal-footer {
    padding: 20px 30px;
}
.modal .modal-content {
    border-radius: 3px;
    font-size: 14px;
}
.modal .modal-footer {
    background: #ecf0f1;
    border-radius: 0 0 3px 3px;
}
.modal .modal-title {
    display: inline-block;
}
.modal .form-control {
    border-radius: 2px;
    box-shadow: none;
    border-color: #dddddd;
}
.modal textarea.form-control {
    resize: vertical;
}
.modal .btn {
    border-radius: 2px;
    min-width: 100px;
}
.modal form label {
    font-weight: normal;
}
</style>
</head>
<body>
<div class="container-xl">
    <div class="table-responsive">
        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-6">
                        <h2>Gestionar <b>Estudiantes</b></h2>
                    </div>
                    <div class="col-sm-6">
                        <a href="../Vista/registro _estudiantes_consulta.html" class="btn btn-success"><i class="material-icons">&#xE147;</i> <span>Agregar Nuevo Estudiante</span></a>
                    </div>
                </div>
            </div>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>
                            <span class="custom-checkbox">
                                <input type="checkbox" id="selectAll">
                                <label for="selectAll"></label>
                            </span>
                        </th>
                        <th>Nro.</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Género</th>
                        <th>Fecha de Nacimiento</th>
                        <th>Tipo de Identidad</th>
                        <th>Cédula de Identidad</th>
                        <th>Cédula Escolar</th>
                        <th>Sufre de Enfermedad</th>
                        <th>Enfermedad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($total_estudiantes > 0) {
                        while ($filas = mysqli_fetch_assoc($resultado)) {
                    ?>
                    <tr>
                        <td>
                            <span class="custom-checkbox">
                                <input type="checkbox" id="checkbox<?= htmlspecialchars($filas['estudiante_id']) ?>" name="options[]" value="<?= htmlspecialchars($filas['estudiante_id']) ?>">
                                <label for="checkbox<?= htmlspecialchars($filas['estudiante_id']) ?>"></label>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($filas['estudiante_id']) ?></td>
                        <td><?= htmlspecialchars($filas['estudiante_nombres']) ?></td>
                        <td><?= htmlspecialchars($filas['estudiante_apellidos']) ?></td>
                        <td><?= htmlspecialchars($filas['estudiante_sexo']) ?></td>
                        <td><?= htmlspecialchars($filas['fecha_nacimiento']) ?></td>
                        <td><?= htmlspecialchars($filas['tipo_identidad']) ?></td>
                        <td><?= htmlspecialchars($filas['estudiante_cedula_identidad'] ?: 'N/A') ?></td>
                        <td><?= htmlspecialchars($filas['estudiante_cedula_escolar'] ?: 'N/A') ?></td>
                        <td><?= htmlspecialchars($filas['sufre_de_enfermedad']) ?></td>
                        <td><?= htmlspecialchars($filas['enfermedad'] ?: 'N/A') ?></td>
                        <td>
                            <a href="../Controlador/Consulta Estudiantes/editar_estudiante.php?id=<?= htmlspecialchars($filas['estudiante_id']) ?>" class="edit"
                            ><i class="material-icons" data-toggle="tooltip" title="Editar">&#xE254;</i></a>
                            <a href="#deleteEstudianteModal" class="delete" data-toggle="modal" data-id="<?= htmlspecialchars($filas['estudiante_id']) ?>"><i class="material-icons" data-toggle="tooltip" title="Deshabilitar">&#xE872;</i></a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="12">No se encontraron estudiantes registrados.</td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
            <div class="clearfix">
                <div class="hint-text">Son <b><?= $total_estudiantes ?></b> El Total de Estudiantes</div>
                <ul class="pagination">
                    <li class="page-item disabled"><a href="../Vista/consultar_responsables.php">Anterior</a></li>
                    <li class="page-item active"><a href="#" class="page-link">2</a></li>
                    <li class="page-item disabled"><a href="#" class="page-link">Siguiente</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div id="addEstudianteModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../Controlador/Consulta Estudiantes/registro_estudiante.php" method="POST">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Estudiante</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombres</label>
                        <input type="text" name="estudiante_nombres" class="form-control" placeholder="Nombres" required>
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" name="estudiante_apellidos" class="form-control" placeholder="Apellidos" required>
                    </div>
                    <div class="form-group">
                        <label>Sexo</label>
                        <select name="estudiante_sexo" class="form-control" required>
                            <option value="">Seleccione sexo</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tipo de Identidad</label>
                        <select name="tipo_identidad" class="form-control" required>
                            <option value="">Seleccione tipo de identidad</option>
                            <option value="Identidad">Identidad</option>
                            <option value="Escolar">Escolar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cédula de Identidad</label>
                        <input type="text" name="estudiante_cedula_identidad" class="form-control" placeholder="Cédula de Identidad (Opcional)">
                    </div>
                    <div class="form-group">
                        <label>Cédula Escolar</label>
                        <input type="text" name="estudiante_cedula_escolar" class="form-control" placeholder="Cédula Escolar (Opcional)">
                    </div>
                    <div class="form-group">
                        <label>Sufre de Enfermedad</label>
                        <select name="sufre_de_enfermedad" id="sufre_de_enfermedad" class="form-control" required>
                            <option value="">Seleccione opción</option>
                            <option value="Si">Si</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="form-group" id="enfermedad_field" style="display: none;">
                        <label>Enfermedad</label>
                        <input type="text" name="enfermedad" class="form-control" placeholder="Especifique la enfermedad">
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
                    <input type="submit" class="btn btn-success" value="Agregar">
                </div>
            </form>
        </div>
    </div>
</div>
<div id="deleteEstudianteModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../Controlador/Consulta Estudiantes/eliminar_estudiante.php" method="GET">
                <input type="hidden" name="id" id="delete_estudiante_id">
                <div class="modal-header">
                    <h4 class="modal-title">Deshabilitar Estudiante</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <p>¿Está seguro de Deshabilitar a este estudiante?</p>
                    <p class="text-warning"><small>Esta acción no se puede deshacer.</small></p>
                </div>
                <div class="modal-footer">
                    <input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
                    <input type="submit" class="btn btn-danger" value="Deshabilitar">
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Activar tooltip
    $('[data-toggle="tooltip"]').tooltip();

    // Seleccionar/Deseleccionar checkboxes
    var checkbox = $('table tbody input[type="checkbox"]');
    $("#selectAll").click(function(){
        if(this.checked){
            checkbox.each(function(){
                this.checked = true;
            });
        } else{
            checkbox.each(function(){
                this.checked = false;
            });
        }
    });
    checkbox.click(function(){
        if(!this.checked){
            $("#selectAll").prop("checked", false);
        }
    });

    // Mostrar/ocultar campo de enfermedad basado en la selección
    $('#sufre_de_enfermedad').change(function() {
        if ($(this).val() === 'Si') {
            $('#enfermedad_field').show();
            $('#enfermedad_field input').prop('required', true);
        } else {
            $('#enfermedad_field').hide();
            $('#enfermedad_field input').prop('required', false);
            $('#enfermedad_field input').val(''); // Clear the field if "No" is selected
        }
    });

    // Configurar los datos para el modal de eliminación cuando se hace clic en el botón de eliminar
    $('#deleteEstudianteModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Botón que activó el modal
        var id = button.data('id');
        var modal = $(this);
        modal.find('#delete_estudiante_id').val(id);
    });
});
</script>

</body>
</html>