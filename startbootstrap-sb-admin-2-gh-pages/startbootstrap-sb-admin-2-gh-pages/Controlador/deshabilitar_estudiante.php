<?php
// deshabilitar_estudiante.php

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    echo "<script language='JavaScript'>
        alert('ID de estudiante no proporcionado o inválido para deshabilitar.');
        location.assign('../interfaz_gestor_estudiantes.php');
        </script>";
    exit();
}

include("../Modelo/conexion.php");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Actualizar la columna 'is_hidden' a 1 para deshabilitar al estudiante
$stmt = $conexion->prepare("UPDATE estudiante SET estudiante_activo = 1 WHERE estudiante_activo = ?");

if ($stmt === FALSE) {
    echo "<script language='JavaScript'>
        alert('Error al preparar la consulta: " . $conexion->error . "');
        location.assign('../interfaz_gestor_estudiantes.php');
        </script>";
    exit();
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script language='JavaScript'>
        alert('El estudiante ha sido deshabilitado correctamente.');
        location.assign('../interfaz_gestor_estudiantes.php');
        </script>";
} else {
    echo "<script language='JavaScript'>
        alert('No se pudo deshabilitar el estudiante: " . $stmt->error . "');
        location.assign('../interfaz_gestor_estudiantes.php');
        </script>";
}

$stmt->close();
$conexion->close();
?>