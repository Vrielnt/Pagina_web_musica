<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "root"; // Reemplaza con tu nombre de usuario de la base de datos
$password = ""; // Reemplaza con tu contraseña
$dbname = "proyecto_musica"; // Reemplaza con el nombre de tu base de datos

// Crear la conexión a la base de datos
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Manejar el envío de un nuevo concierto
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $fecha = $_POST["fecha"];
    $lugar = $_POST["lugar"];
    $descripcion = $_POST["descripcion"];
    $imagen_url = $_POST["imagen_url"];

    // Consulta SQL para insertar un nuevo concierto
    $sql = "INSERT INTO conciertos (nombre, fecha, lugar, descripcion, imagen_url)
            VALUES ('$nombre', '$fecha', '$lugar', '$descripcion', '$imagen_url')";

    if ($conn->query($sql) === true) {
        // La inserción se realizó con éxito
        header("Location: conciertos.php"); // Redirigir a una página de éxito o donde lo desees
    } else {
        echo "Error al agregar el concierto: " . $conn->error;
    }
}

// Cerrar la conexión a la base de datos
$conn->close();
?>
