<?php
// Paso 1: Incluir el archivo de conexión
include("../Modelo/conexion.php");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Paso 2: Consulta SQL para seleccionar solo representantes no ocultos (is_hidden = 0)
// Se han añadido los IDs de dirección, estado, municipio y parroquia para facilitar la lógica de edición.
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
        E.id_estado,
        E.estado,
        M.id_municipio,
        M.municipio,
        P.id_parroquia,
        P.parroquia
    FROM
        Responsable AS R
    JOIN Direccion AS D ON R.id_direccion = D.id_direccion
    LEFT JOIN Estado AS E ON D.id_estado = E.id_estado
    LEFT JOIN Municipio AS M ON D.id_municipio = M.id_municipio
    LEFT JOIN Parroquia AS P ON D.id_parroquia = P.id_parroquia
    WHERE R.is_hidden = 0
";

// Paso 3: Ejecutar consulta
$resultado = mysqli_query($conexion, $sql);

// Validar resultado
if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

// Contar el número total de filas para la paginación
$total_responsables = mysqli_num_rows($resultado);

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Lista de Representantes</title>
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
						<h2>Gestionar <b>Representantes</b></h2>
					</div>
					<div class="col-sm-6">
						<a href="../Vista/registro_responsables_consulta.html" class="btn btn-success"><i class="material-icons">&#xE147;</i> <span>Agregar Nuevo Representante</span></a>
						<a href="../Controlador/Consulta Responsables/habilitar_responsable.html" class="btn btn-info"><i class="material-icons">&#xE147;</i> <span>Habilitar Representante</span></a>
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
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Género</th>
                        <th>Cédula</th>
                        <th>Fecha de Nacimiento</th>
                        <th>Correo Electrónico</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
						<th>Acciones</th>
					</tr>
				</thead>
				<tbody>
                    <?php
                    if ($total_responsables > 0) {
                        while ($filas = mysqli_fetch_assoc($resultado)) {
                    ?>
					<tr>
						<td>
							<span class="custom-checkbox">
								<input type="checkbox" id="checkbox<?= htmlspecialchars($filas['responsable_id']) ?>" name="options[]" value="<?= htmlspecialchars($filas['responsable_id']) ?>">
								<label for="checkbox<?= htmlspecialchars($filas['responsable_id']) ?>"></label>
							</span>
						</td>
						<td><?= htmlspecialchars($filas['responsable_id']) ?></td>
                        <td><?= htmlspecialchars($filas['responsable_nombre']) ?></td>
                        <td><?= htmlspecialchars($filas['responsable_apellido']) ?></td>
                        <td><?= htmlspecialchars($filas['responsable_sexo']) ?></td>
                        <td><?= htmlspecialchars($filas['responsable_cedula']) ?></td>
                        <td><?= htmlspecialchars($filas['fecha_nacimiento']) ?></td>
                        <td><?= htmlspecialchars($filas['responsable_email']) ?></td>
                        <td><?= htmlspecialchars($filas['responsable_telefono']) ?></td>
                        <td><?= htmlspecialchars($filas['estado'] . ', ' . $filas['municipio'] . ', ' . $filas['parroquia']) ?></td>
						<td>
							<a href="../Controlador/Consulta Responsables/editar_responsable.php?id=<?= htmlspecialchars($filas['responsable_id']) ?>" class="edit"
                            ><i class="material-icons" data-toggle="tooltip" title="Editar">&#xE254;</i></a>
							<a href="#deleteResponsableModal" class="delete" data-toggle="modal" data-id="<?= htmlspecialchars($filas['responsable_id']) ?>"><i class="material-icons" data-toggle="tooltip" title="Deshabilitar">&#xE872;</i></a>
						</td>
					</tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="11">No se encontraron representantes activos.</td>
                        </tr>
                    <?php
                    }
                    ?>
				</tbody>
			</table>
			<div class="clearfix">
				<div class="hint-text">Son <b><?= $total_responsables ?></b> El Total de Representantes</div>
				<ul class="pagination">
					<li class="page-item disabled"><a href="#">Anterior</a></li>
					<li class="page-item active"><a href="#" class="page-link">1</a></li>
					<li class="page-item disabled"><a href="../Vista/consultar_estudiantes.php" >Siguiente</a></li>
				</ul>
			</div>
		</div>
	</div>
</div>
<div id="addResponsableModal" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="../Controlador/Consulta Responsables/registro_responsable.php" method="POST">
				<div class="modal-header">
					<h4 class="modal-title">Agregar Representante</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
				<div class="modal-body">
					<div class="form-group">
						<label>Nombre</label>
						<input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
					</div>
					<div class="form-group">
						<label>Apellido</label>
						<input type="text" name="apellido" class="form-control" placeholder="Apellido" required>
					</div>
					<div class="form-group">
						<label>Cédula</label>
						<input type="number" name="cedula" class="form-control" placeholder="Cédula" required>
					</div>
                    <div class="form-group">
						<label>Sexo</label>
						<select name="sexo" class="form-control" required>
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
						<label>Estado</label>
						<select id="add_estado" name="estado" class="form-control" required>
							<option value="">Seleccione estado</option>
						</select>
					</div>
					<div class="form-group">
						<label>Municipio</label>
						<select id="add_municipio" name="municipio" class="form-control" required>
							<option value="">Seleccione municipio</option>
						</select>
					</div>
					<div class="form-group">
						<label>Parroquia</label>
						<select id="add_parroquia" name="parroquia" class="form-control" required>
							<option value="">Seleccione parroquia</option>
						</select>
					</div>
					<div class="form-group">
						<label>Correo Electrónico</label>
						<input type="email" name="email" class="form-control" placeholder="Correo Electrónico" required>
					</div>
					<div class="form-group">
						<label>Número de Teléfono</label>
						<input type="text" name="telefono" class="form-control" placeholder="Número de Teléfono" required>
					</div>
					<div class="form-group">
						<label>Relación con el Estudiante</label>
						<select name="relacion_id" class="form-control" required>
							<option value="">Seleccione parentesco</option>
							<option value="1">Padre</option>
							<option value="2">Madre</option>
							<option value="3">Representante Legal</option>
						</select>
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
<div id="deleteResponsableModal" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="../Controlador/Consulta Responsables/deshabilitar_responsable.php" method="GET">
                <input type="hidden" name="id" id="delete_responsable_id">
				<div class="modal-header">
					<h4 class="modal-title">Deshabilitar Representante</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				</div>
				<div class="modal-body">
					<p>¿Está seguro de deshabilitar este registro?</p>
					<p class="text-warning"><small>Esta acción no se puede deshacer (para habilitar, use la opción "Habilitar Representante").</small></p>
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

    // Variable global para almacenar los datos de ubicación
    let ubicaciones; 

    // Obtener los datos de ubicación una vez que el documento esté listo
    fetch('../Controlador/ubicacion_venezuela.json')
        .then(response => response.json())
        .then(data => {
            ubicaciones = data; // Asignar datos a la variable global

            // Llenar los estados del modal "Agregar Responsable"
            const addEstadoSel = document.getElementById("add_estado");
            for (const estado in ubicaciones) {
                const opt = document.createElement("option");
                opt.value = estado;
                opt.textContent = estado;
                addEstadoSel.appendChild(opt);
            }
        });

    // Listener de evento para el cambio de Estado en el modal "Agregar Responsable"
    document.getElementById("add_estado").addEventListener("change", function () {
        const estado = this.value;
        const municipioSel = document.getElementById("add_municipio");
        const parroquiaSel = document.getElementById("add_parroquia");

        municipioSel.innerHTML = '<option value="">Seleccione municipio</option>';
        parroquiaSel.innerHTML = '<option value="">Seleccione parroquia</option>';

        if (estado && ubicaciones[estado]) {
            for (const municipio in ubicaciones[estado]) {
                const opt = document.createElement("option");
                opt.value = municipio;
                opt.textContent = municipio;
                municipioSel.appendChild(opt);
            }
        }
    });

    // Listener de evento para el cambio de Municipio en el modal "Agregar Responsable"
    document.getElementById("add_municipio").addEventListener("change", function () {
        const estado = document.getElementById("add_estado").value;
        const municipio = this.value;
        const parroquiaSel = document.getElementById("add_parroquia");

        parroquiaSel.innerHTML = '<option value="">Seleccione parroquia</option>';

        const parroquias = ubicaciones[estado]?.[municipio] || [];
        parroquias.forEach(parroquia => {
            const opt = document.createElement("option");
            opt.value = parroquia;
            opt.textContent = parroquia;
            parroquiaSel.appendChild(opt);
        });
    });

    // Configurar los datos para el modal de eliminación cuando se hace clic en el botón de eliminar
    $('#deleteResponsableModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Botón que activó el modal
        var id = button.data('id');
        var modal = $(this);
        modal.find('#delete_responsable_id').val(id);
    });
});
</script>

</body>
</html>