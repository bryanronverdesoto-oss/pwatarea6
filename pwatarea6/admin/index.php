<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4">Panel del Administrador</h1>

    <div class="row g-3">

        <!-- Gestionar Menú -->
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="card-title">Administrar Menú</h4>
                    <p class="card-text">Crear, editar y eliminar platos del restaurante.</p>
                    <a href="menu.php" class="btn btn-primary w-100">Entrar</a>
                </div>
            </div>
        </div>

        <!-- Gestionar Usuarios -->
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="card-title">Usuarios</h4>
                    <p class="card-text">Crear, editar y eliminar cuentas de usuarios.</p>
                    <a href="usuarios.php" class="btn btn-primary w-100">Entrar</a>
                </div>
            </div>
        </div>

        <!-- Ver Pedidos -->
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="card-title">Pedidos</h4>
                    <p class="card-text">Monitorear los pedidos y cambiar estados.</p>
                    <a href="pedidos.php" class="btn btn-primary w-100">Entrar</a>
                </div>
            </div>
        </div>

    </div>

    <a href="../logout.php" class="btn btn-danger mt-4">Cerrar sesión</a>
</div>

</body>
</html>
