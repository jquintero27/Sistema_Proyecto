<?php
// deshabilitar_profesor.php

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    echo "<script language='JavaScript'>
        alert('ID de profesor no proporcionado o inválido para deshabilitar.');
        location.assign('../interfaz_gestor_profesores.php');
        </script>";
    exit();
}

include("../Modelo/conexion.php");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Actualizar la columna 'is_hidden' a 1 para deshabilitar al profesor
$stmt = $conexion->prepare("UPDATE profesores SET is_hidden = 1 WHERE id_profesor = ?");

if ($stmt === FALSE) {
    echo "<script language='JavaScript'>
        alert('Error al preparar la consulta: " . $conexion->error . "');
        location.assign('../interfaz_gestor_profesores.php');
        </script>";
    exit();
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script language='JavaScript'>
        alert('El profesor ha sido deshabilitado correctamente.');
        location.assign('../interfaz_gestor_profesores.php');
        </script>";
} else {
    echo "<script language='JavaScript'>
        alert('No se pudo deshabilitar el profesor: " . $stmt->error . "');
        location.assign('../interfaz_gestor_profesores.php');
        </script>";
}

$stmt->close();
$conexion->close();
?>