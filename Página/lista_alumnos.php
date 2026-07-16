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

// Consultar todos los alumnos de la base de datos
$sql = "SELECT id, cedula, nombre_completo, correo FROM alumnos";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alumnos - Portal Académico</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .tabla-alumnos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .tabla-alumnos th, .tabla-alumnos td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .tabla-alumnos th {
            background-color: #f2f2f2;
        }
        .btn-perfil {
            background-color: #3498db;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <header>
        <h1>Administración de Alumnos</h1>
    </header>

    <main>
        <section class="form-container">
            <h2>Listado de Alumnos Registrados</h2>
            <table class="tabla-alumnos">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Nombre Completo</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        // Iterar a través de cada fila de resultados
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["cedula"]. "</td>";
                            echo "<td>" . $row["nombre_completo"]. "</td>";
                            echo "<td>" . $row["correo"]. "</td>";
                            echo "<td><a href='perfil_alumno.php?id=" . $row["id"] . "' class='btn-perfil'>Ver Perfil</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No hay alumnos registrados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Portal Académico. Todos los derechos reservados.</p>
    </footer>

</body>
</html>

<?php
$conn->close();
?>