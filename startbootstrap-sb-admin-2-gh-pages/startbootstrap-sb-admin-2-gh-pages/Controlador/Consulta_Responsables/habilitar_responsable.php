<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    echo "<script>
        alert('ID de responsable no proporcionado o inválido.');
        location.assign('../../interfaz_gestor_responsables.php');
        </script>";
    exit();
}

include("../../Modelo/conexion.php");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$stmt = $conexion->prepare("UPDATE Responsable SET is_hidden = 0 WHERE responsable_id = ?");
if ($stmt === FALSE) {
    echo "<script>
        alert('Error en la consulta: " . $conexion->error . "');
        location.assign('../../interfaz_gestor_responsables.php');
        </script>";
    exit();
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>
        alert('Responsable habilitado correctamente.');
        location.assign('../../interfaz_gestor_responsables.php');
        </script>";
} else {
    echo "<script>
        alert('No se pudo habilitar el responsable: " . $stmt->error . "');
        location.assign('../../interfaz_gestor_responsables.php');
        </script>";
}

$stmt->close();
$conexion->close();
?>