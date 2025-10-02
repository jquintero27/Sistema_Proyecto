<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Profesor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card p-4 shadow">
                    <h2 class="card-title text-center mb-4">Registro de Profesor</h2>

                    <?php if (isset($_GET['mensaje'])): ?>
                        <div class="alert <?= htmlspecialchars($_GET['tipo'] ?? 'alert-info') ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($_GET['mensaje']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form id="registroForm" action="Controlador/registro_profesores.php" method="POST" novalidate>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre Completo:</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingrese el nombre completo" required>
                            <div id="nombreError" class="text-danger"></div>
                        </div>
                        <div class="mb-3">
                            <label for="cedula" class="form-label">Cédula:</label>
                            <input type="text" class="form-control" id="cedula" name="cedula" placeholder="Ingrese la cédula" required>
                            <div id="cedulaError" class="text-danger"></div>
                        </div>
                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo Electrónico:</label>
                            <input type="email" class="form-control" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
                            <div id="correoError" class="text-danger"></div>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Número de Teléfono:</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Ej: 04121234567" required pattern="[0-9]{11}" title="Por favor, ingrese un número de teléfono válido (11 dígitos numéricos).">
                            <div id="telefonoError" class="text-danger"></div>
                        </div>
                        <div class="d-grid mt-4">
                            <a href="registro_profesores.php">  <center><button type="submit" class="btn btn-primary btn-lg">Registrar Profesor</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ---- VALIDACIÓN DE FORMULARIO CON JAVASCRIPT ----
            const form = document.getElementById('registroForm');
            const nombreInput = document.getElementById('nombre');
            const cedulaInput = document.getElementById('cedula');
            const correoInput = document.getElementById('correo');
            const telefonoInput = document.getElementById('telefono');

            const nombreError = document.getElementById('nombreError');
            const cedulaError = document.getElementById('cedulaError');
            const correoError = document.getElementById('correoError');
            const telefonoError = document.getElementById('telefonoError');

            form.addEventListener('submit', function(event) {
                let isValid = true;
                
                // Limpiar mensajes de error previos
                nombreError.textContent = '';
                cedulaError.textContent = '';
                correoError.textContent = '';
                telefonoError.textContent = '';

                // Validación de Nombre
                if (/\d/.test(nombreInput.value)) {
                    nombreError.textContent = 'El nombre no debe contener números.';
                    isValid = false;
                }

                // Validación de Cédula
                if (cedulaInput.value.length < 7 || !/^\d+$/.test(cedulaInput.value)) {
                    cedulaError.textContent = 'La cédula debe tener al menos 7 dígitos y ser solo números.';
                    isValid = false;
                }

                // Validación de Correo Electrónico
                const emailRegex = /@(hotmail\.com|gmail\.com)$/i;
                if (!emailRegex.test(correoInput.value)) {
                    correoError.textContent = 'Por favor, ingrese un correo válido de @hotmail.com o @gmail.com.';
                    isValid = false;
                }

                // Validación de Teléfono (opcional, el patrón de HTML ya lo hace, pero es un extra)
                if (!/^[0-9]{11}$/.test(telefonoInput.value)) {
                    telefonoError.textContent = 'Por favor, ingrese un número de teléfono válido (11 dígitos).';
                    isValid = false;
                }

                if (!isValid) {
                    event.preventDefault(); // Evita el envío del formulario si hay errores
                }
            });
        });
    </script>
</body>
</html>