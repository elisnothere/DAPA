<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "root"; // Nombre de usuario por defecto en XAMPP
$password = "";     // Contraseña por defecto en XAMPP es vacía
$dbname = "demotpc"; // El nombre de la base de datos que creaste

// Conexión a la base de datos
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Verificar si se han enviado datos por el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recuperar los datos del formulario
    $cedula = $_POST['cedula'] ?? '';
    $nombre = $_POST['nombreCompleto'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';


    


    // Validar que la cédula y la contraseña no estén vacías
    if (empty($cedula) || empty($contrasena)) {
        header('Location: registro.html?error=Faltan_datos.');
        exit;
    }

    // Hashear la contraseña para almacenarla de forma segura
    $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

    // Mover la foto de la cédula al directorio de alumnos
    $directorio_alumnos = 'alumnos/';
    if (!is_dir($directorio_alumnos)) {
        mkdir($directorio_alumnos, 0777, true);
    }
    
    // Generar un nombre único para la foto
    $foto_cedula_temp = $_FILES['cedulaFoto']['tmp_name'];
    $extension = pathinfo($_FILES['cedulaFoto']['name'], PATHINFO_EXTENSION);
    $nombre_foto = $cedula . '_' . uniqid() . '.' . $extension;
    $ruta_foto_guardada = $directorio_alumnos . $nombre_foto;

    if (!move_uploaded_file($foto_cedula_temp, $ruta_foto_guardada)) {
        header('Location: registro.html?error=Error_al_subir_foto.');
        exit;
    }
    
    // Preparar y ejecutar la consulta de inserción
    $stmt = $conn->prepare("INSERT INTO alumnos (cedula, nombre_completo, telefono, correo, contrasena_hash, foto_cedula_path) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $cedula, $nombre, $telefono, $correo, $contrasena_hash, $ruta_foto_guardada);

    if ($stmt->execute()) {
        header('Location: registro_exito.html'); // Redirige a una página de éxito
    } else {
        header('Location: registro.html?error=Error_registro.');
    }

    $stmt->close();
    $conn->close();

} else {
    header('Location: registro.html?error=Metodo_no_valido.');
    exit;
}
?>