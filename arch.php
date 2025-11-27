<?php
// Establecer la conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "proyecto_musica";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Manejar el envío del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $telefono = $_POST["telefono"];
    $edad = $_POST["edad"];

    // Procesar el archivo cargado
    $archivo_nombre = $_FILES["archivo"]["name"];
    $archivo_tmp_name = $_FILES["archivo"]["tmp_name"];
    $archivo_tipo = $_FILES["archivo"]["type"];
    $archivo_tamano = $_FILES["archivo"]["size"];

    $carpeta_destino = "carpeta_de_destino/"; // Cambia esto a la carpeta donde deseas guardar los archivos

    $archivo_ruta = $carpeta_destino . $archivo_ruta;

    if (move_uploaded_file($archivo_tmp_name, $archivo_ruta)) {
        // Archivo cargado exitosamente, ahora puedes guardar la referencia en la base de datos
        $sql = "INSERT INTO musica (nombre, telefono, edad, archivo_ruta) VALUES ('$nombre', '$telefono', '$edad', '$archivo_ruta')";

        if ($conn->query($sql) === true) {
            // Datos y referencia al archivo insertados exitosamente
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error al cargar el archivo.";
    }
}

$conn->close();
?>
