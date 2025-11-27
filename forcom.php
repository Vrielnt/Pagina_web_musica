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

// Manejar el envío de un nuevo comentario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $comentario = $_POST["comentario"];
    
    $sql = "INSERT INTO comentarios (usuario, comentario) VALUES ('$usuario', '$comentario')";

    if ($conn->query($sql) === true) {
        // Comentario insertado exitosamente
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Recuperar comentarios desde la base de datos
$comentarios = array();
$sql = "SELECT * FROM comentarios";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $comentarios[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="foro.css"> <!-- Enlazar a tu archivo de hoja de estilos CSS -->
</head>
<body>
    <div class="foro-musica">
        <div class="comentarios">
            <h2>Foro de Música</h2>
            <!-- Mostrar comentarios desde la base de datos -->
            <?php foreach ($comentarios as $comentario) : ?>
                <div class="comentario">
                    <h3><?php echo $comentario["usuario"]; ?> (<?php echo $comentario["fecha"]; ?>)</h3>
                    <p><?php echo $comentario["comentario"]; ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="formulario-comentario">
            <h2>Deja tu Comentario</h2>
            <form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" required>

                <label for="comentario">Comentario:</label>
                <textarea id="comentario" name="comentario" required></textarea>

                <input type="submit" value="Publicar Comentario">
            </form>
        </div>
    </div>
</body>
</html>
