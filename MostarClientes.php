<?php

require_once 'conexion.php';


$query = "SELECT id_clientes, nombres, apellido_paterno, apellido_materno, ci, direccion FROM clientes ORDER BY id_clientes ASC";

$resultado = mysqli_query($conectar, $query);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conectar));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de clientes</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <h2>Listado de Clientes</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombres</th>         
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>CI</th>        
            <th>Dirección</th> 
        </tr>         
        <?php
        while($fila = mysqli_fetch_assoc($resultado)){
            echo "<tr>";
            echo "<td>".$fila['id_clientes']."</td>";
            echo "<td>".$fila['nombres']."</td>";
            echo "<td>".$fila['apellido_paterno']."</td>";
            echo "<td>".$fila['apellido_materno']."</td>";
            echo "<td>".$fila['ci']."</td>";
            echo "<td>".$fila['direccion']."</td>";
            echo "</tr>";
        }
        ?> 
    </table> 
</body> 
</html>

<?php
mysqli_close($conectar);
?>