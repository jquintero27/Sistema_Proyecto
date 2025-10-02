<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Representante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card p-4 shadow">
                    <h2 class="card-title text-center mb-4">Registro del Representante</h2>

                    <?php if (isset($_GET['mensaje'])): ?>
                        <div class="alert <?= htmlspecialchars($_GET['tipo'] ?? 'alert-info') ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($_GET['mensaje']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form id="registroForm" action="Controlador/Consulta_Responsables/registro_responsable.php" method="POST" novalidate>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre:</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingrese el nombre" required>
                            <div id="nombreError" class="text-danger"></div>
                        </div>
                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido:</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Ingrese el apellido" required>
                            <div id="apellidoError" class="text-danger"></div>
                        </div>
                        <div class="mb-3">
                            <label for="cedula" class="form-label">Cédula:</label>
                            <input type="text" class="form-control" id="cedula" name="cedula" placeholder="Ingrese la cédula" required>
                            <div id="cedulaError" class="text-danger"></div>
                        </div>

                        <div class="mb-3">
                            <label for="sexo" class="form-label">Sexo:</label>
                            <select class="form-select" id="sexo" name="sexo" required>
                                <option value="">Seleccione</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                            </select>
                            <div id="sexoError" class="text-danger"></div>
                        </div>

                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento:</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                            <div id="fechaNacimientoError" class="text-danger"></div>
                        </div>

                        <hr class="my-4"> <h5 class="mt-4 mb-3">Dirección:</h5>
                        <div class="mb-3">
                            <label for="estado" class="form-label">Estado:</label>
                            <select class="form-select" id="estado" name="estado" required>
                                <option value="">Seleccione un estado</option>
                            </select>
                            <div id="estadoError" class="text-danger"></div>
                        </div>

                        <div class="mb-3">
                            <label for="municipio" class="form-label">Municipio:</label>
                            <select class="form-select" id="municipio" name="municipio" required disabled>
                                <option value="">Seleccione un municipio</option>
                            </select>
                            <div id="municipioError" class="text-danger"></div>
                        </div>

                        <div class="mb-3">
                            <label for="parroquia" class="form-label">Parroquia:</label>
                            <select class="form-select" id="parroquia" name="parroquia" required disabled>
                                <option value="">Seleccione una parroquia</option>
                            </select>
                            <div id="parroquiaError" class="text-danger"></div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mt-4 mb-3">Información de Contacto:</h5>
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico:</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="ejemplo@correo.com" required>
                            <div id="emailError" class="text-danger"></div>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Número de Teléfono:</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Ej: 04121234567" required pattern="[0-9]{11}" title="Por favor, ingrese un número de teléfono válido (11 dígitos numéricos).">
                            <div id="telefonoError" class="text-danger"></div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mt-4 mb-3">Relación con el Estudiante:</h5>
                        <div class="mb-3">
                            <label for="relacion_id" class="form-label">Parentesco:</label>
                            <select class="form-select" id="relacion_id" name="relacion_id" required>
                                <option value="">Seleccione parentesco</option>
                                <option value="1">Padre</option>
                                <option value="2">Madre</option>
                                <option value="3">Representante Legal</option>
                            </select>
                            <div id="relacionError" class="text-danger"></div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Registrar Responsable</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const estadoSelect = document.getElementById('estado');
            const municipioSelect = document.getElementById('municipio');
            const parroquiaSelect = document.getElementById('parroquia');
            const form = document.getElementById('registroForm');
            let venezuelaData = {};

            // Función para cargar estados, municipios y parroquias desde ubicacion_venezuela.json
            async function loadVenezuelaData() {
                try {
                    const response = await fetch('Vista/ubicacion_venezuela.json');
                    venezuelaData = await response.json();
                    cargarEstados();
                } catch (error) {
                    console.error('Error al cargar los datos de ubicación:', error);
                    alert('No se pudieron cargar los datos de ubicación. Verifique que el archivo "ubicacion_venezuela.json" esté en la carpeta "Vista".');
                }
            }

            function cargarEstados() {
                estadoSelect.innerHTML = '<option value="">Seleccione un estado</option>';
                for (const estadoNombre in venezuelaData) {
                    const option = document.createElement('option');
                    option.value = estadoNombre;
                    option.textContent = estadoNombre;
                    estadoSelect.appendChild(option);
                }
            }

            function cargarMunicipios(estadoNombre) {
                municipioSelect.innerHTML = '<option value="">Seleccione un municipio</option>';
                parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia</option>';
                municipioSelect.disabled = true;
                parroquiaSelect.disabled = true;

                if (!estadoNombre) return;

                const municipios = venezuelaData[estadoNombre];
                if (municipios) {
                    for (const municipioNombre in municipios) {
                        const option = document.createElement('option');
                        option.value = municipioNombre;
                        option.textContent = municipioNombre;
                        municipioSelect.appendChild(option);
                    }
                    municipioSelect.disabled = false;
                }
            }

            function cargarParroquias(estadoNombre, municipioNombre) {
                parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia</option>';
                parroquiaSelect.disabled = true;

                if (!municipioNombre) return;

                const parroquias = venezuelaData[estadoNombre]?.[municipioNombre];
                if (parroquias) {
                    parroquias.forEach(parroquia => {
                        const option = document.createElement('option');
                        option.value = parroquia;
                        option.textContent = parroquia;
                        parroquiaSelect.appendChild(option);
                    });
                    parroquiaSelect.disabled = false;
                }
            }

            estadoSelect.addEventListener('change', function() {
                cargarMunicipios(this.value);
            });

            municipioSelect.addEventListener('change', function() {
                cargarParroquias(estadoSelect.value, this.value);
            });

            loadVenezuelaData();

            // ---- VALIDACIÓN DE FORMULARIO CON JAVASCRIPT ----
            form.addEventListener('submit', function(event) {
                let isValid = true;
                
                // Limpiar mensajes de error previos
                document.querySelectorAll('.text-danger').forEach(el => el.textContent = '');
                document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

                const nombreInput = document.getElementById('nombre');
                const apellidoInput = document.getElementById('apellido');
                const cedulaInput = document.getElementById('cedula');
                const emailInput = document.getElementById('email');
                const telefonoInput = document.getElementById('telefono');
                const sexoSelect = document.getElementById('sexo');
                const fechaNacimientoInput = document.getElementById('fecha_nacimiento');
                const relacionSelect = document.getElementById('relacion_id');

                // Validación de Nombre
                if (/\d/.test(nombreInput.value)) {
                    document.getElementById('nombreError').textContent = 'El nombre no debe contener números ni caracteres especiales.';
                    nombreInput.classList.add('is-invalid');
                    isValid = false;
                }
                
                // Validación de Apellido
                if (/\d/.test(apellidoInput.value)) {
                    document.getElementById('apellidoError').textContent = 'El apellido no debe contener números ni caracteres especiales.';
                    apellidoInput.classList.add('is-invalid');
                    isValid = false;
                }

                // Validación de Cédula
                const cedulaRegex = /^\d+$/;
                if (cedulaInput.value.length < 7 || !cedulaRegex.test(cedulaInput.value)) {
                    document.getElementById('cedulaError').textContent = 'La cédula debe tener al menos 7 dígitos y ser solo números.';
                    cedulaInput.classList.add('is-invalid');
                    isValid = false;
                }

                // Validación de Correo Electrónico
                const emailRegex = /@(hotmail\.com|gmail\.com)$/i;
                if (!emailRegex.test(emailInput.value)) {
                    document.getElementById('emailError').textContent = 'Por favor, ingrese un correo válido de @hotmail.com o @gmail.com.';
                    emailInput.classList.add('is-invalid');
                    isValid = false;
                }

                // Validación de Teléfono (asegurarse de que sea un campo de 11 dígitos)
                const telefonoRegex = /^[0-9]{11}$/;
                if (!telefonoRegex.test(telefonoInput.value)) {
                    document.getElementById('telefonoError').textContent = 'El teléfono debe tener 11 dígitos numéricos.';
                    telefonoInput.classList.add('is-invalid');
                    isValid = false;
                }

                // Validación de Sexo
                if (sexoSelect.value === "") {
                    document.getElementById('sexoError').textContent = 'Por favor, seleccione un género.';
                    sexoSelect.classList.add('is-invalid');
                    isValid = false;
                }

                // Validación de Fecha de Nacimiento
                if (fechaNacimientoInput.value === "") {
                    document.getElementById('fechaNacimientoError').textContent = 'Por favor, ingrese su fecha de nacimiento.';
                    fechaNacimientoInput.classList.add('is-invalid');
                    isValid = false;
                }

                // Validación de Parentesco
                if (relacionSelect.value === "") {
                    document.getElementById('relacionError').textContent = 'Por favor, seleccione el parentesco.';
                    relacionSelect.classList.add('is-invalid');
                    isValid = false;
                }

                // Validación de Dirección (Estado, Municipio, Parroquia)
                if (estadoSelect.value === "") {
                    document.getElementById('estadoError').textContent = 'Por favor, seleccione un estado.';
                    estadoSelect.classList.add('is-invalid');
                    isValid = false;
                } else if (municipioSelect.value === "") {
                    document.getElementById('municipioError').textContent = 'Por favor, seleccione un municipio.';
                    municipioSelect.classList.add('is-invalid');
                    isValid = false;
                } else if (parroquiaSelect.value === "") {
                    document.getElementById('parroquiaError').textContent = 'Por favor, seleccione una parroquia.';
                    parroquiaSelect.classList.add('is-invalid');
                    isValid = false;
                }

                if (!isValid) {
                    event.preventDefault(); 
                }
            });
        });
    </script>
</body>
</html>