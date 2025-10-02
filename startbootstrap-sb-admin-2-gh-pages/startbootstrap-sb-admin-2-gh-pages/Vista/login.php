<?php
// Inicia una nueva sesión o reanuda la existente
session_start();

// Verifica si la solicitud es de tipo POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Detalles de la conexión a la base de datos
    $servername = "localhost";
    $username = "root"; // Reemplaza con tu usuario de MySQL
    $password = ""; // Reemplaza con tu contraseña de MySQL
    $dbname = "inscripcion";

    // Crea la conexión
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verifica la conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Obtiene los datos del formulario de manera segura
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepara la consulta SQL para evitar inyecciones SQL
    // Se busca el usuario por el correo electrónico
    $sql = "SELECT usuario_id, usuario_nombres, usuario_clave, rol FROM usuario WHERE usuario_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Si se encuentra un usuario, verifica la contraseña
        $user = $result->fetch_assoc();
        $hashed_password = $user['usuario_clave'];

        // Compara la contraseña ingresada con el hash almacenado
        if (password_verify($password, $hashed_password)) {
            // La contraseña es correcta, almacena los datos en la sesión
            $_SESSION['usuario_id'] = $user['usuario_id'];
            $_SESSION['usuario_nombres'] = $user['usuario_nombres'];
            $_SESSION['rol'] = $user['rol'];
            
            // Redirige al usuario a index.php
            header("Location: index.php");
            exit();
        } else {
            // Contraseña incorrecta
            echo "Contraseña incorrecta. <a href='login.php'>Volver a intentar</a>";
        }
    } else {
        // Correo electrónico no encontrado
        echo "No se encontró un usuario con ese correo electrónico. <a href='login.php'>Volver a intentar</a>";
    }

    // Cierra la conexión
    $stmt->close();
    $conn->close();
}
?>