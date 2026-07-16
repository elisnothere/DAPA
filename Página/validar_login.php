<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "demotpc";

// Conexión a la base de datos
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Verificar si se enviaron datos por el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cedula = $_POST['cedulaLogin'];
    $contrasena = $_POST['contrasenaLogin'];

    // Buscar el usuario en la tabla de alumnos por la cédula
    // Usamos declaraciones preparadas para prevenir inyecciones SQL
    $stmt = $conn->prepare("SELECT contrasena_hash FROM alumnos WHERE cedula = ?");
    $stmt->bind_param("s", $cedula);
    $stmt->execute();
    $stmt->store_result();
    
    // Verificar si se encontró un usuario con esa cédula
    if ($stmt->num_rows > 0) {
        // Enlazar el resultado a una variable
        $stmt->bind_result($contrasena_hash);
        $stmt->fetch();

        // Verificar la contraseña ingresada con el hash de la base de datos
        if (password_verify($contrasena, $contrasena_hash)) {
            // Contraseña correcta, inicio de sesión exitoso
            // Aquí iría la lógica para iniciar la sesión (ej. con sesiones de PHP)
            echo "¡Inicio de sesión exitoso!";
        } else {
            // Contraseña incorrecta
            echo "Contraseña incorrecta.";
        }
    } else {
        // No se encontró ningún usuario con esa cédula
        echo "Número de cédula no registrado.";
    }

    $stmt->close();
    $conn->close();

} else {
    // Si la solicitud no es POST, redirigir
    header("Location: login.html");
}
?>