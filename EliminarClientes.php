<?php
require_once 'conexion.php'; 
$mensaje = "";

if (isset($_POST['eliminar']) && isset($_POST['id'])) {
    $ids_a_eliminar = $_POST['id'];
    if (!empty($ids_a_eliminar)) {
        $ids_seguros = array_map('intval', $ids_a_eliminar);
        $lista_ids = implode(',', $ids_seguros);

        $sql_delete = "DELETE FROM clientes WHERE id_clientes IN ($lista_ids)";

        if (mysqli_query($conectar, $sql_delete)) {
            $mensaje = "<p style='color:green;'>Registros eliminados correctamente.</p>";
        } else {
            $mensaje = "Error al eliminar: " . mysqli_error($conectar);
        }
    }
}

$where = "";
$busqueda = "";
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $busqueda = $_GET['buscar'];

    $busqueda_segura = mysqli_real_escape_string($conectar, $busqueda);
    $where = "WHERE nombres LIKE '%$busqueda_segura%' OR apellido_paterno LIKE '%$busqueda_segura%' OR apellido_materno LIKE '%$busqueda_segura%'";
}

// Consulta para obtener los clientes
$sql = "SELECT * FROM clientes $where";
$consulta = mysqli_query($conectar, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Clientes</title>
    <link rel="stylesheet" href="misestilos.css">
    <script>
        function seleccionarTodos(source) {
            
            checkboxes = document.getElementsByName('id[]');
            for(var i=0, n=checkboxes.length; i<n; i++) {
                checkboxes[i].checked = source.checked;
            }
        }
    </script>
</head>
<body>
    <h2>Eliminar Clientes</h2>
    <?php echo $mensaje; ?>

    <form method="get" action="EliminarClientes.php">
        <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre o apellido">
        <input type="submit" value="Buscar">
        <a href="EliminarClientes.php"><button type="button">Ver Todos</button></a>
    </form>
    <br>

    <form method="post" action="EliminarClientes.php">
        <table border="1">
            <tr>
                <th><input type="checkbox" onClick="seleccionarTodos(this)"></th>
                <th>ID</th>
                <th>Nombres</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>CI</th>
                <th>Dirección</th>
            </tr>
            <?php
            if (mysqli_num_rows($consulta) > 0) {
                while ($columna = mysqli_fetch_assoc($consulta)) {
                    echo "<tr>";
                    echo "<td><input type='checkbox' name='id[]' value='" . $columna['id_clientes'] . "'></td>";
                    echo "<td>" . $columna['id_clientes'] . "</td>";
                    echo "<td>" . $columna['nombres'] . "</td>";
                    echo "<td>" . $columna['apellido_paterno'] . "</td>";
                    echo "<td>" . $columna['apellido_materno'] . "</td>";
                    echo "<td>" . $columna['ci'] . "</td>";
                    echo "<td>" . $columna['direccion'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No se encontraron registros.</td></tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" name="eliminar" value="Eliminar Seleccionados" onclick="return confirm('¿Está seguro de que desea eliminar los registros seleccionados?');">
    </form>
</body>
</html>

<?php
mysqli_close($conectar);
?>