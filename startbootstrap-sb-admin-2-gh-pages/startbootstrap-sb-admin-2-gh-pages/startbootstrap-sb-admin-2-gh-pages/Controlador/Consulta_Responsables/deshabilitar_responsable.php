<?php
// deshabilitar_responsable.php

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    echo "<script language='JavaScript'>
        alert('ID de responsable no proporcionado o inválido para deshabilitar.');
        location.assign('../Vista/consultar_responsables.php');
        </script>";
    exit();
}

include("../../Modelo/conexion.php");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Actualizar la columna 'is_hidden' a 1 para deshabilitar al responsable
$stmt = $conexion->prepare("UPDATE Responsable SET is_hidden = 1 WHERE responsable_id = ?");

if ($stmt === FALSE) {
    echo "<script language='JavaScript'>
        alert('Error al preparar la consulta: " . $conexion->error . "');
        location.assign('../../Vista/consultar_responsables.php');
        </script>";
    exit();
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script language='JavaScript'>
        alert('El responsable ha sido deshabilitado correctamente.');
        location.assign('../../Vista/consultar_responsables.php');
        </script>";
} else {
    echo "<script language='JavaScript'>
        alert('No se pudo deshabilitar el responsable: " . $stmt->error . "');
        location.assign('../../Vista/consultar_responsables.php');
        </script>";
}

$stmt->close();
$conexion->close();
?>