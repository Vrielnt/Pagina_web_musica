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

// Recuperar registros de conciertos desde la base de datos
$conciertos = array();
$sql = "SELECT * FROM conciertos";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $conciertos[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="consucon.css"> <!-- Enlazar a tu archivo de hoja de estilos CSS -->
</head>
<body>
    <div class="conciertos-musica">
        <h2>Conciertos Próximos</h2>
        <!-- Mostrar registros de conciertos desde la base de datos -->
        <ul>
            <?php foreach ($conciertos as $concierto) : ?>
                <li>
                    <h3><?php echo $concierto["nombre"]; ?></h3>
                    <p>Fecha: <?php echo $concierto["fecha"]; ?></p>
                    <p>Lugar: <?php echo $concierto["lugar"]; ?></p>
                    <br>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
