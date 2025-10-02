<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card p-4 shadow">
                <h2 class="card-title text-center mb-4">Datos del Estudiante</h2>

                <div id="respuesta" class="mb-3 text-center"></div>

                <form id="form-estudiante" action="../Controlador/registro_estudiantes.php" method="POST">
                    <div class="mb-3">
                        <label for="estudiante_nombres" class="form-label">Nombres del Estudiante:</label>
                        <input type="text" class="form-control" id="estudiante_nombres" name="estudiante_nombres" required>
                    </div>

                    <div class="mb-3">
                        <label for="estudiante_apellidos" class="form-label">Apellidos del Estudiante:</label>
                        <input type="text" class="form-control" id="estudiante_apellidos" name="estudiante_apellidos" required>
                    </div>

                    <div class="mb-3">
                        <label for="estudiante_sexo" class="form-label">Sexo:</label>
                        <select class="form-select" id="estudiante_sexo" name="estudiante_sexo" required>
                            <option value="">Seleccione...</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento:</label>
                        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                    </div>

                    <div class="mb-3">
                        <label for="tipo_identidad" class="form-label">Tipo de Cédula:</label>
                        <select class="form-select" id="tipo_identidad" name="tipo_identidad" onchange="mostrarCampo(this.value)" required>
                            <option value="">Seleccione...</option>
                            <option value="Escolar">Escolar</option>
                            <option value="Identidad">Identidad</option>
                        </select>
                    </div>

                    <div id="campo_escolar" class="hidden mb-3">
                        <label for="cedula_escolar" class="form-label">Cédula Escolar:</label>
                        <input type="text" class="form-control" id="cedula_escolar" name="estudiante_cedula_escolar">
                    </div>

                    <div id="campo_identidad" class="hidden mb-3">
                        <label for="cedula_identidad" class="form-label">Cédula de Identidad:</label>
                        <input type="text" class="form-control" id="cedula_identidad" name="estudiante_cedula_identidad">
                    </div>

                    <div class="mb-3">
                        <label for="sufre_de_enfermedad" class="form-label">¿Sufre de alguna enfermedad?</label>
                        <select class="form-select" id="sufre_de_enfermedad" name="sufre_de_enfermedad" onchange="mostrarEnfermedad(this.value)" required>
                            <option value="">Seleccione...</option>
                            <option value="Si">Sí</option>
                            <option value="No">No</option>
                        </select>
                    </div>

                    <div id="campo_enfermedad" class="hidden mb-3">
                        <label for="enfermedad" class="form-label">Nombre de la enfermedad:</label>
                        <input type="text" class="form-control" id="enfermedad" name="enfermedad">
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
<script>
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    };

    window.onload = function() {
        const responsableId = getUrlParameter('id_responsable');
        const relacionId = getUrlParameter('relacion_id');

        if (responsableId) {
            document.getElementById('id_representante').value = responsableId;
        } else {
            // alert('No se ha proporcionado un ID de responsable. Por favor, registre un responsable primero.');
        }

        if (relacionId) {
            document.getElementById('relacion_id').value = relacionId;
        } else {
        }
    };

    function mostrarCampo(tipo) {
        document.getElementById('campo_escolar').classList.add('hidden');
        document.getElementById('campo_identidad').classList.add('hidden');
        document.getElementById('cedula_escolar').value = "";
        document.getElementById('cedula_identidad').value = "";

        if (tipo === 'Escolar') {
            document.getElementById('campo_escolar').classList.remove('hidden');
        } else if (tipo === 'Identidad') {
            document.getElementById('campo_identidad').classList.remove('hidden');
        }
    }

    function mostrarEnfermedad(valor) {
        const campo = document.getElementById('campo_enfermedad');
        const input = document.getElementById('enfermedad');
        if (valor === 'Si') {
            campo.classList.remove('hidden');
            input.setAttribute('required', 'required');
        } else {
            campo.classList.add('hidden');
            input.removeAttribute('required');
            input.value = "";
        }
    }

    document.getElementById("form-estudiante").addEventListener("submit", function (e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const respuesta = document.getElementById("respuesta");
        const tipo = document.getElementById("tipo_identidad").value.trim();
        const sufre = form.querySelector('[name="sufre_de_enfermedad"]').value.trim();

        let cedula = "";
        if (tipo === "Escolar") cedula = document.getElementById("cedula_escolar").value.trim();
        if (tipo === "Identidad") cedula = document.getElementById("cedula_identidad").value.trim();

        respuesta.textContent = "";
        respuesta.style.color = "red";
        form.querySelectorAll(".error").forEach(el => el.classList.remove("error"));

        const id_representante = document.getElementById("id_representante").value.trim(); 
        const relacion_id = document.getElementById("relacion_id").value.trim();

        if (!id_representante) { 
            respuesta.textContent = "⚠️ El ID del Responsable no ha sido cargado. Por favor, asegúrese de registrar un responsable primero.";
            return;
        }
        if (!relacion_id) {
            respuesta.textContent = "⚠️ El tipo de parentesco del responsable no ha sido cargado. Refresque la página o registre el responsable nuevamente.";
            return;
        }

        const camposObligatorios = [
            "estudiante_nombres", "estudiante_apellidos", "estudiante_sexo",
            "fecha_nacimiento", "tipo_identidad", "sufre_de_enfermedad"
        ];

        let faltan = false;
        for (const name of camposObligatorios) {
            const field = form.querySelector(`[name="${name}"]`);
            if (!field || !field.value.trim()) {
                field.classList.add("error");
                faltan = true;
            }
        }

        if (sufre === "Si") {
            const enf = form.querySelector('[name="enfermedad"]');
            if (!enf.value.trim()) {
                enf.classList.add("error");
                respuesta.textContent = "⚠️ Indica el nombre de la enfermedad.";
                return;
            }
        }

        if (!cedula && (tipo === "Escolar" || tipo === "Identidad")) {
            respuesta.textContent = "⚠️ Debes ingresar la cédula correspondiente.";
            if (tipo === "Escolar") document.getElementById("cedula_escolar").classList.add("error");
            if (tipo === "Identidad") document.getElementById("cedula_identidad").classList.add("error");
            return;
        }

        if (tipo === "Identidad") {
            if (!/^V-\d{8,}$/.test(cedula)) {
                respuesta.textContent = " La cédula debe iniciar con 'V-' y contener al menos 8 dígitos numéricos.";
                document.getElementById("cedula_identidad").classList.add("error");
                return;
            }
        }

        if (tipo === "Escolar") {
            if (!/^(V|E)-\d{1}\d{2}\d{8}$/.test(cedula)) {
                respuesta.textContent = " Cédula escolar inválida. Formato esperado: V- Primer paso: Comienza colocando cantidad hijos (si es hijo unico es 1, si son hermanos son 2 y etc), Segundo paso:Colocar dos digitos del año de nacimiento, y tercer paso: colocar la cedula del representante. Ej: V-12535846574";
                document.getElementById("cedula_escolar").classList.add("error");
                return;
            }
        }

        if (faltan) {
            respuesta.textContent = " Por favor completa todos los campos requeridos.";
            return;
        }

        formData.append("cedula_dinamica", cedula);

        fetch("../Controlador/registro_estudiantes.php", {
            method: "POST",
            body: formData,
        })
            .then(res => res.json())
            .then(data => {
                respuesta.textContent = data.mensaje;
                respuesta.style.color = data.estado === "ok" ? "green" : "red";
                if (data.estado === "ok") {
                    form.reset();
                    mostrarCampo("");
                    mostrarEnfermedad("No");
                }
            })
            .catch(() => {
                respuesta.textContent = " No se pudo conectar al servidor.";
                respuesta.style.color = "red";
            });
    });
</script>