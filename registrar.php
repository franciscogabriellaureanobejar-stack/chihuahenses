<?php
include("conexion.php");

// Recibimos los datos de los formularios
$nombre    = $_POST['nombre'];
$tipo      = $_POST['tipo_reporte']; // 'Perdido' o 'Encontrado'
$ubicacion = $_POST['ubicacion'];
// La categoría y descripción pueden ser opcionales dependiendo del formulario
$categoria = isset($_POST['categoria']) ? $_POST['categoria'] : 'Otros';
$desc      = isset($_POST['descripcion']) ? $_POST['descripcion'] : 'Sin descripción';

// Insertamos en la tabla 'inventario'
$sql = "INSERT INTO inventario (nombre_objeto, categoria, descripcion, estado, ubicacion_aprox) 
        VALUES ('$nombre', '$categoria', '$desc', '$tipo', '$ubicacion')";

if (mysqli_query($conexion, $sql)) {
    // Si todo sale bien, regresa al muro de publicaciones
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>