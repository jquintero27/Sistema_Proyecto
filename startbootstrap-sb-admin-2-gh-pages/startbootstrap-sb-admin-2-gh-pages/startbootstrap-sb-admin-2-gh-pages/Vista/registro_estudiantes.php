<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card p-4 shadow">
                <h2 class="card-title text-center mb-4">Registro estudiante</h2>

                <div id="respuesta" class="mb-3 text-center alert hidden"></div>

                <form id="form-estudiante" action="../Controlador/registro_estudiantes.php" method="POST" novalidate>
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

        const form = document.getElementById('form-estudiante');
        const respuestaDiv = document.getElementById("respuesta");
        const tipoIdentidadSelect = document.getElementById("tipo_identidad");
        const sufreEnfermedadSelect = document.getElementById("sufre_de_enfermedad");
        const campoEscolar = document.getElementById('campo_escolar');
        const campoIdentidad = document.getElementById('campo_identidad');
        const campoEnfermedad = document.getElementById('campo_enfermedad');
        
        // Función para obtener parámetros de la URL
        function getUrlParameter(name) {
            name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
            var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
            var results = regex.exec(location.search);
            return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
        };

        // Asignar los valores de la URL a los campos ocultos
        const responsableId = getUrlParameter('id_responsable');
        const relacionId = getUrlParameter('relacion_id');
        if (responsableId) {
            document.getElementById('id_representante').value = responsableId;
        }
        if (relacionId) {
            document.getElementById('relacion_id').value = relacionId;
        }

        // Event listener para mostrar/ocultar campos de cédula
        tipoIdentidadSelect.addEventListener('change', function() {
            const tipo = this.value;
            campoEscolar.classList.add('hidden');
            campoIdentidad.classList.add('hidden');
            document.getElementById('cedula_escolar').value = "";
            document.getElementById('cedula_identidad').value = "";

            if (tipo === 'Escolar') {
                campoEscolar.classList.remove('hidden');
                document.getElementById('cedula_escolar').setAttribute('required', 'required');
                document.getElementById('cedula_identidad').removeAttribute('required');
            } else if (tipo === 'Identidad') {
                campoIdentidad.classList.remove('hidden');
                document.getElementById('cedula_identidad').setAttribute('required', 'required');
                document.getElementById('cedula_escolar').removeAttribute('required');
            } else {
                document.getElementById('cedula_escolar').removeAttribute('required');
                document.getElementById('cedula_identidad').removeAttribute('required');
            }
        });

        // Event listener para mostrar/ocultar campo de enfermedad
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

        // Event listener para la validación del formulario al enviar
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Limpiar mensajes de error previos
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            respuestaDiv.textContent = "";
            respuestaDiv.classList.add("hidden");

            let isValid = true;
            const formData = new FormData(form);

            // Validar campos de texto
            const nombresInput = document.getElementById('estudiante_nombres');
            const apellidosInput = document.getElementById('estudiante_apellidos');
            const nombreRegex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
            
            if (!nombreRegex.test(nombresInput.value)) {
                document.getElementById('nombresError').textContent = 'Solo se permiten letras y espacios.';
                nombresInput.classList.add('is-invalid');
                isValid = false;
            }

            if (!nombreRegex.test(apellidosInput.value)) {
                document.getElementById('apellidosError').textContent = 'Solo se permiten letras y espacios.';
                apellidosInput.classList.add('is-invalid');
                isValid = false;
            }

            // Validar campos select
            if (document.getElementById('estudiante_sexo').value === "") {
                document.getElementById('sexoError').textContent = 'Por favor, seleccione un sexo.';
                document.getElementById('estudiante_sexo').classList.add('is-invalid');
                isValid = false;
            }

            if (document.getElementById('fecha_nacimiento').value === "") {
                document.getElementById('fechaNacimientoError').textContent = 'Por favor, ingrese la fecha de nacimiento.';
                document.getElementById('fecha_nacimiento').classList.add('is-invalid');
                isValid = false;
            }
            
            // Validación de cédula (campo dinámico)
            const tipo = tipoIdentidadSelect.value;
            let cedulaInput;
            let cedulaErrorDiv;
            if (tipo === 'Escolar') {
                cedulaInput = document.getElementById('cedula_escolar');
                cedulaErrorDiv = document.getElementById('cedulaEscolarError');
                const escolarRegex = /^(V|E)-\d{1}\d{2}\d{8}$/;
                if (!escolarRegex.test(cedulaInput.value)) {
                    cedulaErrorDiv.textContent = 'Formato de cédula escolar inválido.';
                    cedulaInput.classList.add('is-invalid');
                    isValid = false;
                }
            } else if (tipo === 'Identidad') {
                cedulaInput = document.getElementById('cedula_identidad');
                cedulaErrorDiv = document.getElementById('cedulaIdentidadError');
                const identidadRegex = /^\d{7,}$/;
                if (!identidadRegex.test(cedulaInput.value)) {
                    cedulaErrorDiv.textContent = 'La cédula debe contener al menos 7 dígitos numéricos.';
                    cedulaInput.classList.add('is-invalid');
                    isValid = false;
                }
            } else {
                document.getElementById('tipoIdentidadError').textContent = 'Por favor, seleccione un tipo de cédula.';
                tipoIdentidadSelect.classList.add('is-invalid');
                isValid = false;
            }

            // Validación de enfermedad (campo condicional)
            const sufre = sufreEnfermedadSelect.value;
            if (sufre === 'Si' && document.getElementById('enfermedad').value.trim() === "") {
                document.getElementById('enfermedadError').textContent = 'Por favor, indique el nombre de la enfermedad.';
                document.getElementById('enfermedad').classList.add('is-invalid');
                isValid = false;
            }

            // Validar IDs del representante
            if (!responsableId) {
                respuestaDiv.textContent = "Error: ID de responsable no encontrado. Recargue la página.";
                respuestaDiv.classList.add("alert-danger");
                respuestaDiv.classList.remove("hidden");
                isValid = false;
            }

            if (!isValid) {
                return;
            }

            // Si todas las validaciones pasan, realizar el fetch
            fetch(form.action, {
                method: "POST",
                body: formData,
            })
            .then(res => res.json())
            .then(data => {
                respuestaDiv.textContent = data.mensaje;
                respuestaDiv.classList.remove("hidden");
                if (data.estado === "ok") {
                    respuestaDiv.classList.remove("alert-danger");
                    respuestaDiv.classList.add("alert-success");
                    form.reset();
                    tipoIdentidadSelect.dispatchEvent(new Event('change'));
                    sufreEnfermedadSelect.dispatchEvent(new Event('change'));
                } else {
                    respuestaDiv.classList.remove("alert-success");
                    respuestaDiv.classList.add("alert-danger");
                }
            })
            .catch(() => {
                respuestaDiv.textContent = "❌ Error al conectar con el servidor.";
                respuestaDiv.classList.remove("hidden");
                respuestaDiv.classList.remove("alert-success");
                respuestaDiv.classList.add("alert-danger");
            });
        });
    });
</script>
</body>
</html>