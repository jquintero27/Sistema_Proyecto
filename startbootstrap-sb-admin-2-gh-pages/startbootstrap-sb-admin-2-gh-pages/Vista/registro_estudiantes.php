<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hidden {
            display: none;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card p-4 shadow">
                <h2 class="card-title text-center mb-4">Registro estudiante</h2>

                <div id="respuesta" class="mb-3 text-center alert hidden"></div>

                <form id="form-estudiante" action="Controlador/registro_estudiantes.php" method="POST" novalidate>
                    <div class="mb-3">
                        <label for="estudiante_nombres" class="form-label">Nombres del Estudiante:</label>
                        <input type="text" class="form-control" id="estudiante_nombres" name="estudiante_nombres" required>
                        <div id="nombresError" class="text-danger error-message"></div>
                    </div>

                    <div class="mb-3">
                        <label for="estudiante_apellidos" class="form-label">Apellidos del Estudiante:</label>
                        <input type="text" class="form-control" id="estudiante_apellidos" name="estudiante_apellidos" required>
                        <div id="apellidosError" class="text-danger error-message"></div>
                    </div>

                    <div class="mb-3">
                        <label for="estudiante_sexo" class="form-label">Sexo:</label>
                        <select class="form-select" id="estudiante_sexo" name="estudiante_sexo" required>
                            <option value="">Seleccione...</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                        <div id="sexoError" class="text-danger error-message"></div>
                    </div>

                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento:</label>
                        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                        <div id="fechaNacimientoError" class="text-danger error-message"></div>
                    </div>

                    <div class="mb-3">
                        <label for="tipo_identidad" class="form-label">Tipo de Cédula:</label>
                        <select class="form-select" id="tipo_identidad" name="tipo_identidad" required>
                            <option value="">Seleccione...</option>
                            <option value="Escolar">Escolar</option>
                            <option value="Identidad">Identidad</option>
                        </select>
                        <div id="tipoIdentidadError" class="text-danger error-message"></div>
                    </div>

                    <div id="campo_escolar" class="hidden mb-3">
                        <label for="cedula_escolar" class="form-label">Cédula Escolar:</label>
                        <input type="text" class="form-control" id="cedula_escolar" name="estudiante_cedula_escolar">
                        <div id="cedulaEscolarError" class="text-danger error-message"></div>
                    </div>

                    <div id="campo_identidad" class="hidden mb-3">
                        <label for="cedula_identidad" class="form-label">Cédula de Identidad:</label>
                        <input type="text" class="form-control" id="cedula_identidad" name="estudiante_cedula_identidad">
                        <div id="cedulaIdentidadError" class="text-danger error-message"></div>
                    </div>

                    <div class="mb-3">
                        <label for="sufre_de_enfermedad" class="form-label">¿Sufre de alguna enfermedad?</label>
                        <select class="form-select" id="sufre_de_enfermedad" name="sufre_de_enfermedad" required>
                            <option value="">Seleccione...</option>
                            <option value="Si">Sí</option>
                            <option value="No">No</option>
                        </select>
                        <div id="enfermedadSelectError" class="text-danger error-message"></div>
                    </div>

                    <div id="campo_enfermedad" class="hidden mb-3">
                        <label for="enfermedad" class="form-label">Nombre de la enfermedad:</label>
                        <input type="text" class="form-control" id="enfermedad" name="enfermedad">
                        <div id="enfermedadError" class="text-danger error-message"></div>
                    </div>

                    <input type="hidden" name="id_representante" id="id_representante" required> 
                    <input type="hidden" name="relacion_id" id="relacion_id" required>
                    
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Registrarse</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tipoIdentidadSelect = document.getElementById("tipo_identidad");
        const sufreEnfermedadSelect = document.getElementById("sufre_de_enfermedad");
        const campoEscolar = document.getElementById('campo_escolar');
        const campoIdentidad = document.getElementById('campo_identidad');
        const campoEnfermedad = document.getElementById('campo_enfermedad');
        
        // Event listener to show/hide ID fields
        tipoIdentidadSelect.addEventListener('change', function() {
            const tipo = this.value;
            campoEscolar.classList.add('hidden');
            campoIdentidad.classList.add('hidden');
            document.getElementById('cedula_escolar').value = "";
            document.getElementById('cedula_identidad').value = "";
            document.getElementById('cedula_escolar').removeAttribute('required');
            document.getElementById('cedula_identidad').removeAttribute('required');

            if (tipo === 'Escolar') {
                campoEscolar.classList.remove('hidden');
                document.getElementById('cedula_escolar').setAttribute('required', 'required');
            } else if (tipo === 'Identidad') {
                campoIdentidad.classList.remove('hidden');
                document.getElementById('cedula_identidad').setAttribute('required', 'required');
            }
        });

        // Event listener to show/hide sickness field
        sufreEnfermedadSelect.addEventListener('change', function() {
            const valor = this.value;
            if (valor === 'Si') {
                campoEnfermedad.classList.remove('hidden');
                document.getElementById('enfermedad').setAttribute('required', 'required');
            } else {
                campoEnfermedad.classList.add('hidden');
                document.getElementById('enfermedad').removeAttribute('required');
                document.getElementById('enfermedad').value = "";
            }
        });

        // Optional: Trigger change events on page load to set initial state
        tipoIdentidadSelect.dispatchEvent(new Event('change'));
        sufreEnfermedadSelect.dispatchEvent(new Event('change'));
    });
</script>
</body>
</html>