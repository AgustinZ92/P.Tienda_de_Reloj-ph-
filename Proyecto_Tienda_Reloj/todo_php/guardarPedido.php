<?php

require_once "conexion.php";

$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$direccion = $_POST["direccion"];
$ciudad = $_POST["ciudad"];
$provincia = $_POST["provincia"];
$codigo_postal = $_POST["codigo_postal"];
$metodoPago = $_POST["metodoPago"];
$notas = $_POST["notas"];
$producto = $_POST["producto"];
$total = $_POST["total"];

$stmt = $conn->prepare("
INSERT INTO pedido
(
nombre,
correo,
direccion,
ciudad,
provincia,
codigo_postal,
metodoPago,
notas,
producto,
total
)
VALUES
(
?,
?,
?,
?,
?,
?,
?,
?,
?,
?
)
");

$stmt->bind_param(
"sssssssssd",
$nombre,
$correo,
$direccion,
$ciudad,
$provincia,
$codigo_postal,
$metodoPago,
$notas,
$producto,
$total
);

if($stmt->execute()){

    header("Location: misPedidos.php");
    exit();
}else{

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>