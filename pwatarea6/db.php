<?php
$host = "sql200.infinityfree.com";
$user = "if0_40462649";
$pass = "xgeKpCTgfWj2oaI";
$db   = "if0_40462649_gestion_";

$conexion = new mysqli($host, $user, $pass, $db);
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}
?>
