<?php
// conexion.php
$host = 'localhost'; // Cambia a tu host si no es localhost
$usuario = 'root'; // Nombre de usuario de tu base de datos
$clave = ''; // Contraseña de la base de datos
$base_de_datos = 'historia_clinica'; // Nombre de la base de datos

// Crear conexión
$conn = new mysqli($host, $usuario, $clave, $base_de_datos);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
