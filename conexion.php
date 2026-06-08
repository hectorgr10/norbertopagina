<?php
$conexion = new mysqli("localhost", "root", "", "basenorberto");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>