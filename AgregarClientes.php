<?php
require_once 'conexion.php'; 

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombres = mysqli_real_escape_string($conectar, $_POST['nombres']);
    $apellido_paterno = mysqli_real_escape_string($conectar, $_POST['apellido_paterno']);
    $apellido_materno = mysqli_real_escape_string($conectar, $_POST['apellido_materno']);
    $ci = mysqli_real_escape_string($conectar, $_POST['ci']);
    $direccion = mysqli_real_escape_string($conectar, $_POST['direccion']);

    // Consulta SQL para insertar datos
    $sql = "INSERT INTO clientes (nombres, apellido_paterno, apellido_materno, ci, direccion) 
            VALUES('$nombres', '$apellido_paterno', '$apellido_materno', '$ci', '$direccion')";

    // Ejecutar la consulta
    if (mysqli_query($conectar, $sql)) {
        echo "<p style='color:green;'>Cliente agregado correctamente.</p>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conectar);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Clientes</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <h2>Adicionar Nuevo Cliente</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label for="nombres">Nombres:</label><br>
        <input type="text" id="nombres" name="nombres" required><br><br>

        <label for="apellido_paterno">Apellido Paterno:</label><br>
        <input type="text" id="apellido_paterno" name="apellido_paterno" required><br><br>

        <label for="apellido_materno">Apellido Materno:</label><br>
        <input type="text" id="apellido_materno" name="apellido_materno" required><br><br>

        <label for="ci">CI:</label><br>
        <input type="text" id="ci" name="ci" required><br><br>

        <label for="direccion">Dirección:</label><br>
        <input type="text" id="direccion" name="direccion" required><br><br>

        <input type="submit" value="Adicionar Cliente">
    </form>
    <br>
    <a href="MostarClientes.php">Ver lista de Clientes</a>
</body>
</html>

<?php
mysqli_close($conectar);
?>