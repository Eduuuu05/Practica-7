<?php
$servername = "mysql";
$username = "root";
$password = "123456";
$dbname = "prueba";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("❌ Error de conexión: " . $conn->connect_error);
}

echo "🎉 Conectado exitosamente a la BD <br>";
echo "✔ Hola Mundo desde PHP + MySQL en Docker";

$conn->close();
?>
