<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Restaurante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 p-4 bg-white shadow rounded">
            <h3 class="text-center">Iniciar Sesión</h3>

            <form action="validar.php" method="POST">
                <label>Email</label>
                <input type="email" class="form-control" name="email" required>

                <label class="mt-3">Contraseña</label>
                <input type="password" class="form-control" name="password" required>

                <button class="btn btn-primary mt-3 w-100">Ingresar</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
