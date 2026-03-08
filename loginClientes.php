<?php
session_start();
require_once 'conexion.php'; 

$error = "";

// 1. Procesar cierre de sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: loginClientes.php");
    exit;
}

// 2. Si ya está logueado, redirigir al Dashboard de Clientes
if (isset($_SESSION['usuario_id']) && $_SESSION['tipo_usuario'] == 'cliente') {
    header("Location: index_clientes.php");
    exit;
}

// 3. Procesar formulario de login
if(isset($_POST['acceder'])) {
    $nombre_usuario = mysqli_real_escape_string($conectar, $_POST['nombre_usuario']);
    $contraseña = $_POST['contraseña'];

    if (empty($nombre_usuario) || empty($contraseña)) {
        $error = "Por favor, complete todos los campos.";
    } else {
        // FILTRO POR TIPO_USUARIO = 'cliente'
        $sql = "SELECT id_usuario, nombre_usuario, contraseña, tipo_usuario 
                FROM usuario 
                WHERE nombre_usuario = '$nombre_usuario' 
                AND tipo_usuario = 'cliente'";
        
        $resultado = mysqli_query($conectar, $sql);

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $usuario = mysqli_fetch_array($resultado);

            if ($contraseña === $usuario['contraseña']) {
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
                $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

                header("Location: index_clientes.php");
                exit;
            } else {
                $error = 'Contraseña incorrecta.';
            }
        } else {
            $error = "Usuario no autorizado o no existe.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Clientes</title>
    <link rel="stylesheet" href="misestilos.css">
</head>
<body>
    <div class="contenedor_login">
        <h1>Acceso Clientes</h1>
        <?php if($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="loginClientes.php" class="formulario">
            <input type="hidden" name="acceder" value="1">
            <div class="grupo_formulario">
                <label>Usuario Cliente:</label>
                <input type="text" name="nombre_usuario" required autofocus>
            </div>
            <div class="grupo_formulario">
                <label>Contraseña:</label>
                <input type="password" name="contraseña" required>
            </div>
            <button type="submit" class="boton_acceder">Entrar al Portal</button>
        </form>
    </div>
</body>
</html>
<?php mysqli_close($conectar); ?>