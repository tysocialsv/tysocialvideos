
<?php
// CONEXION A LA BASE DE DATOS TYSOCIAL VIDEOS

$host = "localhost";
$usuario = "ESCRIBE_TU_USUARIO_MYSQL_COMPLETO";
$password = "ESCRIBE_TU_CONTRASEÑA_MYSQL";
$basedatos = "ESCRIBE_TU_BASE_DE_DATOS_COMPLETA";

$conexion = new mysqli(
    $host,
    $usuario,
    $password,
    $basedatos
);

if ($conexion->connect_error) {
    error_log("Error de conexión MySQL: " . $conexion->connect_error);
    die("No se pudo conectar con la base de datos.");
}

$conexion->set_charset("utf8mb4");
?>

