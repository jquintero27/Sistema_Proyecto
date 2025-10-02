<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card p-4 shadow">
                    <h2 class="card-title text-center mb-4"><br><b>Registro de Usuario</b></br></h2>

                    <div id="respuesta" class="alert hidden"></div>
                    
                    <form id="form-usuario" action="Controlador/registro_usuario.php" method="POST" novalidate>
                        <div class="mb-3">
                            <label for="usuario_nombres" class="form-label">Nombres:</label>
                            <input type="text" class="form-control" id="usuario_nombres" name="usuario_nombres" required>
                            <div id="nombresError" class="text-danger"></div>
                        </div>

                        <div class="mb-3">
                            <label for="usuario_apellidos" class="form-label">Apellidos:</label>
                            <input type="text" class="form-control" id="usuario_apellidos" name="usuario_apellidos" required>
                            <div id="apellidosError" class="text-danger"></div>
                        </div>

                        <div class="mb-3">
                            <label for="usuario_email" class="form-label">Correo Electrónico:</label>
                            <input type="email" class="form-control" id="usuario_email" name="usuario_email" required>
                            <div id="emailError" class="text-danger"></div>
                        </div>

                        <div class="mb-3">
                            <label for="perfil_usuario" class="form-label">Perfil de Usuario:</label>
                            <input type="text" class="form-control" id="perfil_usuario" name="perfil_usuario" required>
                            <div id="perfilError" class="text-danger"></div>
                        </div>

                        <div class="mb-3">
                            <label for="usuario_clave" class="form-label">Contraseña:</label>
                            <input type="password" class="form-control" id="usuario_clave" name="usuario_clave" required>
                            <div id="claveError" class="text-danger"></div>
                        </div>

                        <div class="mb-3">
                            <label for="confirmar_clave" class="form-label">Confirmar Contraseña:</label>
                            <input type="password" class="form-control" id="confirmar_clave" name="confirmar_clave" required>
                            <div id="confirmarClaveError" class="text-danger"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="rol" class="form-label">Rol:</label>
                            <select class="form-select" id="rol" name="rol" required>
                                <option value="">Seleccione un Rol</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Colaborador">Colaborador</option>
                                <option value="Usuario">Usuario</option>
                            </select>
                            <div id="rolError" class="text-danger"></div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Registrar Usuario</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('form-usuario');
            const respuestaDiv = document.getElementById("respuesta");

            form.addEventListener('submit', function(event) {
                event.preventDefault();

                // Limpiar mensajes de error previos
                document.querySelectorAll('.text-danger').forEach(el => el.textContent = '');
                document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                respuestaDiv.textContent = "";
                respuestaDiv.classList.add("hidden");

                const formData = new FormData(form);
                let isValid = true;
                
                // Validaciones de JavaScript
                const usuarioNombres = formData.get('usuario_nombres');
                const usuarioApellidos = formData.get('usuario_apellidos');
                const usuarioEmail = formData.get('usuario_email');
                const password = formData.get('usuario_clave');
                const confirmPassword = formData.get('confirmar_clave');

                const nameRegex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
                const emailRegex = /@(gmail\.com|hotmail\.com)$/i;

                if (!nameRegex.test(usuarioNombres)) {
                    document.getElementById('nombresError').textContent = 'Debe ingresar sus nombres,sin caracteres especiales y númericos.';
                    document.getElementById('usuario_nombres').classList.add('is-invalid');
                    isValid = false;
                }
                if (!nameRegex.test(usuarioApellidos)) {
                    document.getElementById('apellidosError').textContent = 'Debe ingresar sus apellidos,sin caracteres especiales y númericos.';
                    document.getElementById('usuario_apellidos').classList.add('is-invalid');
                    isValid = false;
                }
                if (!emailRegex.test(usuarioEmail)) {
                    document.getElementById('emailError').textContent = 'Debe ingresar un correo y debe ser @gmail.com o @hotmail.com.';
                    document.getElementById('usuario_email').classList.add('is-invalid');
                    isValid = false;
                }
                if (password !== confirmPassword) {
                    document.getElementById('confirmarClaveError').textContent = 'Las contraseñas no coinciden.';
                    document.getElementById('usuario_clave').classList.add('is-invalid');
                    document.getElementById('confirmar_clave').classList.add('is-invalid');
                    isValid = false;
                }

                if (!isValid) {
                    respuestaDiv.textContent = "Por favor, corrija los datos que ingreso.";
                    respuestaDiv.classList.remove("hidden");
                    respuestaDiv.classList.remove("alert-success");
                    respuestaDiv.classList.add("alert-danger");
                    return;
                }

                // Realizar la petición fetch si las validaciones pasan
                fetch(form.action, {
                    method: "POST",
                    body: formData,
                })
                .then(response => response.json())
                .then(data => {
                    respuestaDiv.textContent = data.mensaje;
                    respuestaDiv.classList.remove("hidden");

                    if (data.estado === "ok") {
                        respuestaDiv.classList.remove("alert-danger");
                        respuestaDiv.classList.add("alert-success");
                        form.reset();
                        setTimeout(() => {
                            window.location.href = "index.php";
                        }, 2000);
                    } else {
                        respuestaDiv.classList.remove("alert-success");
                        respuestaDiv.classList.add("alert-danger");
                        setTimeout(() => {
                            window.location.href = "interfaz_usuario.php";
                        }, 2000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    respuestaDiv.textContent = "❌ Error al conectar con el servidor.";
                    respuestaDiv.classList.remove("hidden");
                    respuestaDiv.classList.remove("alert-success");
                    respuestaDiv.classList.add("alert-danger");
                    setTimeout(() => {
                        window.location.href = "interfaz_usuario.php";
                    }, 2000);
                });
            });
        });
    </script>
</body>
</html>