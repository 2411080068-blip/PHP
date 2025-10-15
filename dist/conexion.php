<?php

$servername = "localhost";
$username = "Hugo";
$password = "hugo199115"; // pon aquí la contraseña correcta
$database = "bd-ventas";

$conexion = new mysqli($servername, $username, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
echo "¡Conexión exitosa a MySQL desde PHP!";
?>
