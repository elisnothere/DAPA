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

// Obtener el ID del alumno desde la URL
$alumno_id = $_GET['id'] ?? 0;

// Consultar la información del alumno
$sql_alumno = "SELECT cedula, nombre_completo, correo FROM alumnos WHERE id = ?";
$stmt_alumno = $conn->prepare($sql_alumno);
$stmt_alumno->bind_param("i", $alumno_id);
$stmt_alumno->execute();
$result_alumno = $stmt_alumno->get_result();
$alumno = $result_alumno->fetch_assoc();
$stmt_alumno->close();

// Consultar los comentarios del alumno
$sql_comentarios = "SELECT comentario, fecha FROM comentarios_alumnos WHERE alumno_id = ? ORDER BY fecha DESC";
$stmt_comentarios = $conn->prepare($sql_comentarios);
$stmt_comentarios->bind_param("i", $alumno_id);
$stmt_comentarios->execute();
$result_comentarios = $stmt_comentarios->get_result();
$stmt_comentarios->close();

// Si no se encuentra el alumno, mostrar un error
if (!$alumno) {
    echo "<h1>Error: Alumno no encontrado.</h1>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?php echo htmlspecialchars($alumno['nombre_completo']); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .perfil-card {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            margin: 2rem auto;
        }
        .comentarios-container, .agregar-comentario-form {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #eee;
        }
        .comentario {
            border-bottom: 1px solid #ddd;
            padding: 1rem 0;
        }
        .comentario:last-child {
            border-bottom: none;
        }
        .comentario p {
            margin: 0;
        }
        .comentario-fecha {
            font-size: 0.8em;
            color: #777;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Perfil de Alumno</h1>
    </header>

    <main>
        <div class="perfil-card">
            <h2><?php echo htmlspecialchars($alumno['nombre_completo']); ?></h2>
            <p><strong>Cédula:</strong> <?php echo htmlspecialchars($alumno['cedula']); ?></p>
            <p><strong>Correo:</strong> <?php echo htmlspecialchars($alumno['correo']); ?></p>

            <div class="comentarios-container">
                <h3>Comentarios de los docentes</h3>
                <?php if ($result_comentarios->num_rows > 0): ?>
                    <?php while($comentario = $result_comentarios->fetch_assoc()): ?>
                        <div class="comentario">
                            <p><?php echo htmlspecialchars($comentario['comentario']); ?></p>
                            <span class="comentario-fecha"><?php echo htmlspecialchars($comentario['fecha']); ?></span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No hay comentarios para este alumno.</p>
                <?php endif; ?>
            </div>

            <div class="agregar-comentario-form">
                <h3>Agregar nuevo comentario</h3>
                <form action="guardar_comentario.php" method="POST">
                    <input type="hidden" name="alumno_id" value="<?php echo htmlspecialchars($alumno_id); ?>">
                    <input type="hidden" name="docente_id" value="1">
                    <div class="form-group">
                        <label for="comentario_texto">Comentario:</label>
                        <textarea id="comentario_texto" name="comentario_texto" rows="4" required></textarea>
                    </div>
                    <button type="submit">Guardar Comentario</button>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Portal Académico. Todos los derechos reservados.</p>
    </footer>

</body>
</html>

<?php
$conn->close();
?>