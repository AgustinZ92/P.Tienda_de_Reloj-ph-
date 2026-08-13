<?php
require_once("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Mis Pedidos</title>

<link rel="stylesheet" href="todo_css/home.css">

<style>

.contenedor{

width:900px;
margin:auto;
margin-top:40px;

}

.card{

background:white;
padding:20px;
margin-bottom:20px;
border-radius:10px;
box-shadow:0px 0px 10px gray;

}

h1{

text-align:center;

}

</style>

</head>

<body>

<div class="contenedor">

<h1>Mis pedidos</h1>

<?php

$sql="SELECT * FROM pedido ORDER BY id DESC";

$resultado=$conn->query($sql);

if($resultado->num_rows>0){

while($pedido=$resultado->fetch_assoc()){

?>

<div class="card">

<h2>Pedido #<?php echo $pedido["id"]; ?></h2>

<p><b>Cliente:</b> <?php echo $pedido["nombre"]; ?></p>

<p><b>Correo:</b> <?php echo $pedido["correo"]; ?></p>

<p><b>Dirección:</b> <?php echo $pedido["direccion"]; ?></p>

<p><b>Ciudad:</b> <?php echo $pedido["ciudad"]; ?></p>

<p><b>Provincia:</b> <?php echo $pedido["provincia"]; ?></p>

<p><b>Código Postal:</b> <?php echo $pedido["codigo_postal"]; ?></p>

<p><b>Método de Pago:</b> <?php echo $pedido["metodoPago"]; ?></p>

<p><b>Producto:</b> <?php echo $pedido["producto"]; ?></p>

<p><b>Total:</b> $<?php echo $pedido["total"]; ?></p>

<?php

if(isset($pedido["notas"])){

echo "<p><b>Notas:</b> ".$pedido["notas"]."</p>";

}

?>

</div>

<?php

}

}else{

?>

<div class="card">

<h2>Sin pedidos registrados</h2>

<p>No se encontró ningún pedido.</p>

</div>

<?php

}

?>

<br>

<a href="../home(antesHtml).php" class="btn">
Volver al Inicio
</a>

</div>

</body>

</html>