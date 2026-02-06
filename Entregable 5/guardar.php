<?php
// infromacion de phpMyAdmin y base de datos
$servidor = "localhost";
$usuario  = "root";
$password = "";
$base_datos = "tienda";

$conexion = new mysqli($servidor, $usuario, $password, $base_datos); //crea la conexion


// Recibe datos del formulario
$nombre   = $_POST['nombre'];
$cantidad = $_POST['cantidad'];
$precio   = $_POST['precio'];

$sql = "INSERT INTO productos (nombre, cantidad, precio) VALUES ('$nombre', '$cantidad', '$precio')"; // Insertar datos


?>