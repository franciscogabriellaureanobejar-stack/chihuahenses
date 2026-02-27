<?php 
include("conexion.php"); 

// Lógica del buscador
$busqueda = "";
if (isset($_GET['buscar'])) {
    $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Objetos Perdidos - Los Chihuahuenses</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; margin: 0; padding: 20px; color: #333; }
        header { background-color: #2c3e50; color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
        
        .muro-formularios { display: flex; gap: 20px; justify-content: center; margin-bottom: 30px; flex-wrap: wrap; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        
        h2 { font-size: 1.2rem; margin-top: 0; }
        input, select, textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        
        .btn-perdida { background-color: #e74c3c; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .btn-hallazgo { background-color: #27ae60; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-weight: bold; }
        
        .buscador-section { background: white; padding: 20px; border-radius: 12px; max-width: 900px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background-color: #f8f9fa; }
        
        .status-perdido { background: #ffdada; color: #c0392b; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; }
        .status-encontrado { background: #d4f8d4; color: #27ae60; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; }
        .btn-accion { background: #eee; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

<header>
    <h1>🐾 Sistema de Objetos Perdidos</h1>
    <p>Equipo: Los Chihuahuenses</p>
</header>

<div class="muro-formularios">
    <div class="card">
        <h2>📢 Reportar Objeto Perdido</h2>
        <form action="registrar.php" method="POST">
            <input type="hidden" name="tipo_reporte" value="Perdido">
            <input type="text" name="nombre" placeholder="¿Qué perdiste? (Ej. Llaves)" required>
            <input type="date" name="fecha">
            <input type="text" name="ubicacion" placeholder="Lugar/Horario aproximado">
            <textarea name="descripcion" rows="3" placeholder="Descripción detallada (color, marca, etc.)"></textarea>
            <button type="submit" class="btn-perdida">Registrar Pérdida</button>
        </form>
    </div>

    <div class="card">
        <h2>✨ Reportar Objeto Encontrado</h2>
        <form action="registrar.php" method="POST">
            <input type="hidden" name="tipo_reporte" value="Encontrado">
            <input type="text" name="nombre" placeholder="Objeto encontrado" required>
            <select name="categoria">
                <option value="Electrónicos">Electrónicos</option>
                <option value="Llaves">Llaves</option>
                <option value="Mochilas">Mochilas</option>
                <option value="Otros">Otros</option>
            </select>
            <input type="text" name="ubicacion" placeholder="¿Dónde lo encontraste?">
            <button type="submit" class="btn-hallazgo">Subir Hallazgo</button>
        </form>
    </div>
</div>

<div class="buscador-section">
    <h2>🔍 Buscador de Objetos</h2>
    <form action="index.php" method="GET">
        <input type="text" name="buscar" value="<?php echo $busqueda; ?>" placeholder="Buscar por categoría o nombre...">
    </form>

    <table>
        <thead>
            <tr>
                <th>Objeto</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Consulta que se adapta si el usuario busca algo
            $sql = "SELECT * FROM inventario WHERE nombre_objeto LIKE '%$busqueda%' OR categoria LIKE '%$busqueda%' ORDER BY fecha_registro DESC";
            $resultado = mysqli_query($conexion, $sql);

            if (mysqli_num_rows($resultado) > 0) {
                while($fila = mysqli_fetch_array($resultado)) {
                    $claseEstado = ($fila['estado'] == 'Perdido') ? 'status-perdido' : 'status-encontrado';
                    echo "<tr>
                            <td><strong>{$fila['nombre_objeto']}</strong><br><small>{$fila['categoria']}</small></td>
                            <td><span class='$claseEstado'>{$fila['estado']}</span></td>
                            <td>" . date('Y-m-d', strtotime($fila['fecha_registro'])) . "</td>
                            <td><button class='btn-accion'>" . ($fila['estado'] == 'Perdido' ? 'Contactar' : 'Reclamar') . "</button></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No se encontraron resultados.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>