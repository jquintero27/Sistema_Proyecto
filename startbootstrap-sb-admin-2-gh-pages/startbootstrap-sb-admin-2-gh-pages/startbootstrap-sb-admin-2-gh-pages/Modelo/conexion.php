<?php
$host = "localhost"; // O la IP de tu servidor de base de datos
$user = "root";      // Tu usuario de MySQL
$password = "";      // Tu contraseña de MySQL
$database = "inscripcion"; // El nombre de tu base de datos

// Establecer la conexión
$conexion = mysqli_connect($host, $user, $password, $database);

// Verificar la conexión
if (!$conexion) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
}
?>