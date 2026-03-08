<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión de Clientes</title>
    <link rel="stylesheet" href="misestilos.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Menú Principal</h2>
            <p>Gestión de Clientes</p>
        </div>
        <nav>
            <ul class="sidebar-nav">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="MostarClientes.php"><i class="fas fa-list"></i> Ver clientes</a></li>
                <li><a href="AgregarClientes.php"><i class="fas fa-user-plus"></i> Adicionar Cliente</a></li>
                <li><a href="ModificarClientes.php"><i class="fas fa-edit"></i> Modificar Cliente</a></li>
                <li><a href="EliminarClientes.php"><i class="fas fa-trash-alt"></i> Eliminar Cliente</a></li>
                <li><a href="login.php?logout=1" class="boton_salir"> Cerrar Sesion </a></li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <div class="header">
            <div><h1><i class="fas fa-users"></i> Dashboard</h1></div>
            <div class="header-info">
                <p><strong>Bienvenido al Sistema</strong></p>
                <p>Gestión Integral de Clientes</p>
            </div>
        </div>

        <h2 class="cards-title">Acciones Rápidas</h2>
        <div class="cards-container">
            <a href="MostarClientes.php" class="card">
                <div class="card-icon"><i class="fas fa-list"></i></div>
                <h3 class="card-title">Ver Clientes</h3>
                <p class="card-description">Visualiza la lista completa de todos los clientes registrados.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="AgregarClientes.php" class="card">
                <div class="card-icon"><i class="fas fa-user-plus"></i></div>
                <h3 class="card-title">Adicionar Cliente</h3>
                <p class="card-description">Registra un nuevo cliente con sus datos completos.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="ModificarClientes.php" class="card">
                <div class="card-icon"><i class="fas fa-edit"></i></div>
                <h3 class="card-title">Modificar Cliente</h3>
                <p class="card-description">Actualiza la información de un cliente existente.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="EliminarClientes.php" class="card">
                <div class="card-icon"><i class="fas fa-trash-alt"></i></div>
                <h3 class="card-title">Eliminar Cliente</h3>
                <p class="card-description">Elimina los registros de clientes del sistema.</p>
                <button class="card-button">Ir</button>
            </a>
        </div>

        <div class="footer">
            <p>&copy; 2026 Sistema de Gestión de Clientes. Todos los derechos reservados.</p>
        </div>
    </main>
</body>
</html>