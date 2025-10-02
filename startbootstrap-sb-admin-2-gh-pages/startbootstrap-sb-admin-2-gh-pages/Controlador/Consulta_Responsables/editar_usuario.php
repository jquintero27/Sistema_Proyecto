<?php
// Paso 1: Incluir el archivo de conexión a la base de datos
include("../../Modelo/conexion.php");

// Verificar si la conexión fue exitosa
if (mysqli_connect_error()) {
    die("Error de conexión: " . mysqli_connect_error());
}

$usuario_data = null;

// Paso 2: Verificar el tipo de solicitud (GET para mostrar el formulario, POST para procesar la actualización)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ---- Lógica para procesar la actualización ----

    // Recuperar y sanear los datos del formulario
    $id_usuario = filter_var($_POST['usuario_id'], FILTER_SANITIZE_NUMBER_INT);
    $nombres = $conexion->real_escape_string($_POST['usuario_nombres']);
    $apellidos = $conexion->real_escape_string($_POST['usuario_apellidos']);
    $email = $conexion->real_escape_string($_POST['usuario_email']);
    $rol = $conexion->real_escape_string($_POST['rol']);
    $perfil_usuario = $conexion->real_escape_string($_POST['perfil_usuario']);
    $clave = $_POST['usuario_clave']; // Recuperar la nueva clave

    // Paso 3: Preparar la consulta SQL para actualizar el registro del usuario
    // Se incluye la actualización de la clave solo si se proporciona un valor
    if (!empty($clave)) {
        $stmt_update_usuario = $conexion->prepare("
            UPDATE usuario
            SET
                usuario_nombres = ?,
                usuario_apellidos = ?,
                usuario_email = ?,
                rol = ?,
                perfil_usuario = ?,
                usuario_clave = ?
            WHERE
                usuario_id = ?
        ");
        $stmt_update_usuario->bind_param(
            "ssssssi",
            $nombres,
            $apellidos,
            $email,
            $rol,
            $perfil_usuario,
            $clave,
            $id_usuario
        );
    } else {
        // Si la clave está vacía, no se actualiza
        $stmt_update_usuario = $conexion->prepare("
            UPDATE usuario
            SET
                usuario_nombres = ?,
                usuario_apellidos = ?,
                usuario_email = ?,
                rol = ?,
                perfil_usuario = ?
            WHERE
                usuario_id = ?
        ");
        $stmt_update_usuario->bind_param(
            "sssssi",
            $nombres,
            $apellidos,
            $email,
            $rol,
            $perfil_usuario,
            $id_usuario
        );
    }

    // Paso 4: Ejecutar la consulta de actualización
    if ($stmt_update_usuario->execute()) {
        header("Location: editar_usuario.php?id=" . $id_usuario . "&status=success_update");
        exit();
    } else {
        echo "Error al actualizar el registro: " . $stmt_update_usuario->error;
    }
    $stmt_update_usuario->close();

} elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    // ---- Lógica para mostrar el formulario de edición ----
    $id_usuario = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // Consulta para obtener los datos del usuario, sin el campo is_hidden
    $sql = "
        SELECT
            usuario_id,
            usuario_nombres,
            usuario_apellidos,
            usuario_email,
            rol,
            perfil_usuario
        FROM
            usuario
        WHERE usuario_id = ?
    ";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario_data = $result->fetch_assoc();
    } else {
        echo "Usuario no encontrado o no disponible para edición.";
        exit();
    }
    $stmt->close();
} else {
    echo "Acceso denegado: No se especificó un usuario para editar.";
    exit();
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-lg p-4">
                    <div class="card-header text-center border-0 bg-transparent">
                        <h2 class="fw-bold">Editar Usuario</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($usuario_data): ?>
                        <form action="editar_usuario.php" method="POST" class="row g-3">
                            <input type="hidden" name="usuario_id" value="<?= htmlspecialchars($usuario_data['usuario_id']) ?>">

                            <div class="col-md-6">
                                <label for="usuario_nombres" class="form-label">Nombres</label>
                                <input type="text" name="usuario_nombres" id="usuario_nombres" class="form-control" value="<?= htmlspecialchars($usuario_data['usuario_nombres']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="usuario_apellidos" class="form-label">Apellidos</label>
                                <input type="text" name="usuario_apellidos" id="usuario_apellidos" class="form-control" value="<?= htmlspecialchars($usuario_data['usuario_apellidos']) ?>" required>
                            </div>
                            <div class="col-md-12">
                                <label for="usuario_email" class="form-label">Correo Electrónico</label>
                                <input type="email" name="usuario_email" id="usuario_email" class="form-control" value="<?= htmlspecialchars($usuario_data['usuario_email']) ?>" required>
                            </div>
                            
                            <div class="col-md-12">
                                <label for="usuario_clave" class="form-label">Contraseña (Dejar en blanco para no cambiar)</label>
                                <input type="password" name="usuario_clave" id="usuario_clave" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="rol" class="form-label">Rol</label>
                                <select class="form-select" id="rol" name="rol" required>
                                    <option value="Administrador" <?= ($usuario_data['rol'] == 'Administrador') ? 'selected' : '' ?>>Administrador</option>
                                    <option value="Colaborador" <?= ($usuario_data['rol'] == 'Colaborador') ? 'selected' : '' ?>>Colaborador</option>
                                    <option value="Usuario" <?= ($usuario_data['rol'] == 'Usuario') ? 'selected' : '' ?>>Usuario</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="perfil_usuario" class="form-label">Perfil de Usuario</label>
                                <input type="text" name="perfil_usuario" id="perfil_usuario" class="form-control" value="<?= htmlspecialchars($usuario_data['perfil_usuario']) ?>" required>
                            </div>
                            
                            <div class="col-12 mt-4 text-center">
                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                <a href="../../interfaz_gestor_usuarios.php" class="btn btn-secondary ms-2">Cancelar</a>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');

            if (status === 'success_update') {
                alert('Se editaron los datos del usuario con éxito');
                const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?id=' + urlParams.get('id');
                history.replaceState(null, '', newUrl);
            }
        });
    </script>
</body>
</html>