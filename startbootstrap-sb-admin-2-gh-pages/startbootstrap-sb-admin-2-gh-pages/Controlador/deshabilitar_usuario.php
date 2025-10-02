<?php
// deshabilitar_usuario.php

// 1. Obtener el ID del usuario de la URL.
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    echo "<script language='JavaScript'>
        alert('ID de usuario no proporcionado o inválido para deshabilitar.');
        location.assign('../interfaz_gestor_usuarios.php');
        </script>";
    exit();
}

// 2. Incluir el archivo de conexión a la base de datos.
include("../Modelo/conexion.php");

// 3. Verificar la conexión a la base de datos.
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 4. Preparar la consulta SQL para actualizar 'is_hidden' a 1.
// Se ha corregido la columna a 'usuario_id' para que coincida con la tabla.
$stmt = $conexion->prepare("UPDATE usuario SET is_hidden = 1 WHERE usuario_id = ?");

// 5. Verificar si la preparación de la consulta fue exitosa.
if ($stmt === FALSE) {
    echo "<script language='JavaScript'>
        alert('Error al preparar la consulta: " . $conexion->error . "');
        location.assign('../interfaz_gestor_usuarios.php');
        </script>";
    exit();
}

// 6. Vincular el parámetro 'id' a la consulta preparada.
$stmt->bind_param("i", $id);

// 7. Ejecutar la consulta.
if ($stmt->execute()) {
    echo "<script language='JavaScript'>
        alert('El usuario ha sido deshabilitado correctamente.');
        location.assign('../interfaz_gestor_usuarios.php');
        </script>";
} else {
    echo "<script language='JavaScript'>
        alert('No se pudo deshabilitar el usuario: " . $stmt->error . "');
        location.assign('../interfaz_gestor_usuarios.php');
        </script>";
}

// 8. Cerrar la declaración y la conexión.
$stmt->close();
$conexion->close();
?>