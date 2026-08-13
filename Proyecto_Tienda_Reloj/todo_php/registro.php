<?php
require_once "conexion.php";
$nombre=$_POST["nombre"];
$apellido=$_POST["apellido"];
$edad=$_POST["edad"];
$correo=$_POST["email"];
$contraseña=$_POST["contraseña"];

$stmt= $conn->prepare(
    "INSERT INTO usuario (nombre, apellido, edad, correo, contraseña)
    VALUES (? ,? ,? ,? ,?)"
);

$stmt->bind_param(
    "ssiss",
    $nombre,
    $apellido,
    $edad,
    $correo,
    $contraseña
);

$stmt->execute();


?>