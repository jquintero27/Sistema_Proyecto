<?php
// procesar_habilitacion.php

// Asegúrate de incluir tu archivo de conexión a la base de datos
// La ruta '../Modelo/conexion.php' es relativa al directorio 'Controlador'
include('../Modelo/conexion.php'); // Revisa que esta ruta sea correcta para tu configuración

// Verificar si se ha enviado el ID del responsable por POST
if (isset($_POST['responsable_id']) && !empty($_POST['responsable_id'])) {
    $responsable_id = (int)$_POST['responsable_id'];
    // También obtenemos la cédula para redirigir correctamente
    $cedula_redirigir = $_POST['cedula_original'] ?? '';

    // Verificar conexión
    if ($conn->connect_error) {
        die("<script language='JavaScript'>
            alert('Error de conexión a la base de datos: " . $conn->connect_error . "');
            location.assign('consulta_habilitacion_responsable.php');
            </script>");
    }

    // Consulta SQL para actualizar el campo 'is_hidden' a 0 (habilitado)
    $sql = "UPDATE Responsable SET is_hidden = 0 WHERE responsable_id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $responsable_id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "<script language='JavaScript'>
                    alert('Responsable habilitado exitosamente.');
                    // Redirigir a la página de consulta con la cédula original para mostrar los cambios
                    location.assign('consulta_habilitacion_responsable.php?cedula=" . htmlspecialchars($cedula_redirigir) . "');
                    </script>";
            } else {
                echo "<script language='JavaScript'>
                    alert('El responsable ya está habilitado o no se encontró el ID.');
                    location.assign('consulta_habilitacion_responsable.php?cedula=" . htmlspecialchars($cedula_redirigir) . "');
                    </script>";
            }
        } else {
            echo "<script language='JavaScript'>
                alert('Error al ejecutar la actualización: " . $stmt->error . "');
                location.assign('consulta_habilitacion_responsable.php?cedula=" . htmlspecialchars($cedula_redirigir) . "');
                </script>";
        }
        $stmt->close();
    } else {
        echo "<script language='JavaScript'>
            alert('Error al preparar la consulta: " . $conn->error . "');
            location.assign('consulta_habilitacion_responsable.php?cedula=" . htmlspecialchars($cedula_redirigir) . "');
            </script>";
    }

    $conn->close();

} else {
    echo "<script language='JavaScript'>
        alert('ID de responsable o cédula no proporcionado.');
        location.assign('habilitar_responsable.html'); // O la página principal de consulta
        </script>";
}
?>