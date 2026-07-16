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
    $docente_id = $_POST['docente_id'] ?? null;
    $alumno_id = $_POST['alumno_id'] ?? null;
    $comentario = $_POST['comentario_texto'] ?? '';

    // Validar que los datos necesarios no estén vacíos
    if ($docente_id && $alumno_id && !empty($comentario)) {
        // Preparar la consulta SQL para insertar el comentario
        $sql = "INSERT INTO comentarios_alumnos (docente_id, alumno_id, comentario, fecha) VALUES (?, ?, ?, NOW())";
        
        $stmt = $conn->prepare($sql);
        // "s" para string, "i" para integer
        $stmt->bind_param("iis", $docente_id, $alumno_id, $comentario);
        
        if ($stmt->execute()) {
            // Redirigir de vuelta a la página del perfil del alumno con un mensaje de éxito
            header("Location: perfil_alumno.php?id=" . $alumno_id . "&success=comentario_guardado");
            exit;
        } else {
            // Redirigir con un mensaje de error
            header("Location: perfil_alumno.php?id=" . $alumno_id . "&error=error_al_guardar");
            exit;
        }

        $stmt->close();
    } else {
        // Redirigir si faltan datos en el formulario
        header("Location: perfil_alumno.php?id=" . $alumno_id . "&error=datos_incompletos");
        exit;
    }

    $conn->close();
} else {
    // Si no es un método POST, redirigir
    header("Location: lista_alumnos.php");
    exit;
}
?>