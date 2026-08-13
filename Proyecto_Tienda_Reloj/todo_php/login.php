<?php

require_once "conexion.php";

$correo= $_POST["correo"];
$contraseña=$_POST["password"];

$stmt=$conn->prepare(
    "SELECT * FROM usuario
    WHERE correo=?
    AND contraseña=?"
);
$stmt->bind_param(
    "ss",
    $correo,
    %contraseña
);

$smtm->execute();

$resultado=$stmt->get_result();
if($resultado->num_rows>0){
    echo "correcto";
}else{
    echo "na"
}

?>