<?php

    
$servidor = "localhost";
$usuario = "root";
$contraseña ="";
$basedatos = "relojes_bd";

$conn = new mysqli($servidor,$usuario,$contraseña,$basedatos);

if($conn->connect_error){
    die("error de conexion:" . $coonnect_error);
}

?>