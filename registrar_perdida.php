<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$fecha = $_POST['fecha'];
$ubicacion = $_POST['ubicacion'];
$desc = $_POST['descripcion'];

// Insertamos con el estado 'Perdido' como en tu diagrama de flujo
$sql = "INSERT INTO inventario (nombre_objeto, descripcion, estado, ubicacion_aprox) 
        VALUES ('$nombre', '$desc', 'Perdido', '$ubicacion')";

if(mysqli_query($conexion, $sql)){
    header("Location: index.php"); // Regresa al muro automáticamente
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>