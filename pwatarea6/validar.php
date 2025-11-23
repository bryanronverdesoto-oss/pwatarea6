<?php
session_start();
include "db.php";

$email = $_POST['email'];
$pass  = $_POST['password'];

$query = $conexion->query("SELECT * FROM users WHERE email='$email' LIMIT 1");

if ($query->num_rows > 0) {

    $usuario = $query->fetch_assoc();

    if ($pass == $usuario['password']) {

        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['rol'] = $usuario['role_id'];

        switch ($usuario['role_id']) {
            case 1: header("Location: admin/index.php"); break;
            case 2: header("Location: chef/index.php"); break;
            case 3: header("Location: camarero/index.php"); break;
            case 4: header("Location: cliente/index.php"); break;
        }
        exit;

    } else {
        echo "Contraseña incorrecta";
    }

} else {
    echo "Usuario no encontrado";
}
?>
