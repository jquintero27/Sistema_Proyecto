<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card p-4 shadow">
                <h2 class="card-title text-center mb-4">Datos del Representante</h2>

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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const estadoSelect = document.getElementById('estado');
        const municipioSelect = document.getElementById('municipio');
        const parroquiaSelect = document.getElementById('parroquia');
        let venezuelaData = {};

        // Función para cargar estados, municipios y parroquias desde ubicacion_venezuela.json
        async function loadVenezuelaData() {
            try {
                // Se corrige la ruta del archivo JSON, ahora es relativa a index.php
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

        loadVenezuelaData(); // Iniciar la carga de datos

        // ---- VALIDACIÓN DE FORMULARIO CON JAVASCRIPT ----
        const form = document.getElementById('registroForm');
        const nombreInput = document.getElementById('nombre');
        const apellidoInput = document.getElementById('apellido');
        const cedulaInput = document.getElementById('cedula');
        const emailInput = document.getElementById('email');
        const sexoSelect = document.getElementById('sexo');
        const fechaNacimientoInput = document.getElementById('fecha_nacimiento');
        const relacionSelect = document.getElementById('relacion_id');

        const nombreError = document.getElementById('nombreError');
        const apellidoError = document.getElementById('apellidoError');
        const cedulaError = document.getElementById('cedulaError');
        const emailError = document.getElementById('emailError');
        const sexoError = document.getElementById('sexoError');
        const fechaNacimientoError = document.getElementById('fechaNacimientoError');
        const relacionError = document.getElementById('relacionError');
        const estadoError = document.getElementById('estadoError');
        const municipioError = document.getElementById('municipioError');
        const parroquiaError = document.getElementById('parroquiaError');

        form.addEventListener('submit', function(event) {
            let isValid = true;
            
            // Limpiar mensajes de error previos
            nombreError.textContent = '';
            apellidoError.textContent = '';
            cedulaError.textContent = '';
            emailError.textContent = '';
            sexoError.textContent = '';
            fechaNacimientoError.textContent = '';
            relacionError.textContent = '';
            estadoError.textContent = '';
            municipioError.textContent = '';
            parroquiaError.textContent = '';

            // Validación de Nombre
            if (/\d/.test(nombreInput.value)) {
                nombreError.textContent = 'El nombre no debe contener números.';
                isValid = false;
            }

            // Validación de Apellido
            if (/\d/.test(apellidoInput.value)) {
                apellidoError.textContent = 'El apellido no debe contener números.';
                isValid = false;
            }

            // Validación de Cédula
            if (cedulaInput.value.length < 7 || !/^\d+$/.test(cedulaInput.value)) {
                cedulaError.textContent = 'La cédula debe tener al menos 7 dígitos y ser solo números.';
                isValid = false;
            }

            // Validación de Correo Electrónico
            const emailRegex = /@(hotmail\.com|gmail\.com)$/i;
            if (!emailRegex.test(emailInput.value)) {
                emailError.textContent = 'Por favor, ingrese un correo válido de @hotmail.com o @gmail.com.';
                isValid = false;
            }

            // Validación de Sexo
            if (sexoSelect.value === "") {
                sexoError.textContent = 'Por favor, seleccione un género.';
                isValid = false;
            }

            // Validación de Fecha de Nacimiento
            if (fechaNacimientoInput.value === "") {
                fechaNacimientoError.textContent = 'Por favor, ingrese su fecha de nacimiento.';
                isValid = false;
            }

            // Validación de Parentesco
            if (relacionSelect.value === "") {
                relacionError.textContent = 'Por favor, seleccione el parentesco.';
                isValid = false;
            }

            // Validación de Dirección (Estado, Municipio, Parroquia)
            if (estadoSelect.value === "") {
                estadoError.textContent = 'Por favor, seleccione un estado.';
                isValid = false;
            } else if (municipioSelect.value === "") {
                municipioError.textContent = 'Por favor, seleccione un municipio.';
                isValid = false;
            } else if (parroquiaSelect.value === "") {
                parroquiaError.textContent = 'Por favor, seleccione una parroquia.';
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault(); // Evita el envío del formulario si hay errores
            }
        });
    });
</script>