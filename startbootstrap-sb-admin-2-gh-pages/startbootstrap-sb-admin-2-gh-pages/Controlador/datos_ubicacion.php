<?php
include '../Modelo/conexion.php'; // Asegúrate de que esta línea apunte a tu archivo de conexión

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$id_estado = $_GET['id_estado'] ?? null;
$id_municipio = $_GET['id_municipio'] ?? null;

// Asegúrate de usar la variable de conexión correcta, que es $conn de conexion.php
$conexion = $conn; 

switch ($action) {
    case 'estados':
        $sql = "SELECT id_estado, estado FROM estado ORDER BY estado";
        $resultado = $conexion->query($sql);
        $datos = [];
        while ($row = $resultado->fetch_assoc()) {
            $datos[] = $row;
        }
        echo json_encode($datos);
        break;

    case 'municipios':
        if ($id_estado) {
            $sql = "SELECT id_municipio, municipio FROM municipio WHERE id_estado = ? ORDER BY municipio";
            $stmt = $conexion->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("i", $id_estado);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $datos = [];
                while ($row = $resultado->fetch_assoc()) {
                    $datos[] = $row;
                }
                echo json_encode($datos);
                $stmt->close();
            } else {
                echo json_encode(['error' => 'Error preparando la consulta de municipios: ' . $conexion->error]);
            }
        } else {
            echo json_encode([]);
        }
        break;

    case 'parroquias':
        if ($id_municipio) {
            $sql = "SELECT id_parroquia, parroquia FROM parroquia WHERE id_municipio = ? ORDER BY parroquia";
            $stmt = $conexion->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("i", $id_municipio);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $datos = [];
                while ($row = $resultado->fetch_assoc()) {
                    $datos[] = $row;
                }
                echo json_encode($datos);
                $stmt->close();
            } else {
                echo json_encode(['error' => 'Error preparando la consulta de parroquias: ' . $conexion->error]);
            }
        } else {
            echo json_encode([]);
        }
        break;

    default:
        echo json_encode(['error' => 'Acción no válida']);
        break;
}

$conexion->close();
?>