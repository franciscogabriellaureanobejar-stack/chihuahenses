<?php
$host = "localhost";
$user = "root";
$password = "SergioPerez11&"; // Pon la que anotaste en el instalador
$database = "sistema_objetos";

$conexion = mysqli_connect($host, $user, $password, $database);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>