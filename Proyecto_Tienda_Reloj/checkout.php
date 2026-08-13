<?php
session_start();
require_once("todo_php/conexion.php");

$total = 0;
$envio = 3000; // envío ficticio
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tienda — Checkout</title>
  <link rel="icon" href="Imagenes/ico.png" type="Imagenes">
  <link rel="stylesheet" href="todo_css/checkout.css"/>
  <link rel="stylesheet" href="https://fonts.google.com/specimen/Sedan+SC?categoryFilters=Serif:%2FSerif%2FOld+Style+Garalde">
  <link rel="stylesheet" href="https://fonts.google.com/specimen/Quintessential?categoryFilters=Feeling:%2FExpressive%2FSophisticated">
</head>
<body>
  <header class="header">
    <div class="container header-inner">
      <div class="logo">
        <img src="https://cdn.create.vista.com/downloads/a4ca08ec-0385-4c01-95fa-aecf24eeec78_1024.jpeg" width="150" height="150" alt="Mi tienda">
      </div>
      <nav class="nav">
        <a href="home(antesHtml).php">Inicio</a>
        <a href="#">Catálogo</a>
        <a href="#">Ofertas</a>
        <a href="#">Contacto</a>
      </nav>
      <div class="spacer"></div>
      <a class="btn" href="carthtml.php">Volver al carrito</a>
    </div>
  </header>

  <main class="container" style="padding:24px 0 40px">
    <h1>Checkout</h1>
    <div class="checkout" style="margin-top:16px">
      <section class="card-panel">
        <form action="todo_php/guardarPedido.php" method="POST">

<h2>Datos de envío</h2>

<div class="field">
<label>Nombre completo</label>
<input class="input" type="text" name="nombre" placeholder="Nombre Completo" required>
</div>

<div class="field">
<label>Email</label>
<input class="input" type="email" name="correo" placeholder="tu@email.com" required>
</div>

<div class="field">
<label>Dirección</label>
<input class="input" type="text" name="direccion" placeholder="Dirección" required>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">

<div class="field">
<label>Ciudad</label>
<input class="input" type="text" name="ciudad" placeholder="Ciudad" required>
</div>

<div class="field">
<label>Provincia</label>
<input class="input" type="text" name="provincia" placeholder="Provincia">
</div>

</div>

<div class="field">
<label>Código Postal</label>
<input class="input" type="text" name="codigo_postal" placeholder="Código Postal" required>
</div>

<h2 style="margin-top:16px">Pago</h2>

<div class="field">

<label>Método</label>

<select class="select" name="metodoPago">

<option value="Mercado Pago">Mercado Pago</option>
<option value="Tarjeta de crédito">Tarjeta de crédito</option>
<option value="Transferencia">Transferencia</option>

</select>

</div>

<div class="field">
<label>Notas</label>
<textarea class="textarea" name="notas" placeholder="Aclaraciones para la entrega"></textarea>
</div>

<?php

$productos = "";

if(isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0){

    $ids = implode(",", $_SESSION["carrito"]);

    $sqlProductos = "SELECT nombre FROM producto WHERE id IN ($ids)";
    $resultadoProductos = $conn->query($sqlProductos);

    while($fila = $resultadoProductos->fetch_assoc()){

        $productos .= $fila["nombre"] . ", ";

    }

}

?>

<input type="hidden" name="producto" value="<?php echo $productos; ?>">

<input type="hidden" name="total" value="<?php echo $total + $envio; ?>">

<div style="margin-top:8px">

<button class="btn primary" type="submit">

Comprar

</button>

</div>

</form>
      </section>

      <aside class="card-panel">

<h3>CARRITO:</h3>

<div class="totals">

<?php

if(isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0){

    $ids = implode(",", $_SESSION["carrito"]);

    $sql = "SELECT * FROM producto WHERE id IN ($ids)";
    $resultado = $conn->query($sql);

    while($producto = $resultado->fetch_assoc()){

        $total += $producto["precio"];

?>

<div class="row">
    <span><?php echo $producto["nombre"]; ?></span>
    <span>$<?php echo $producto["precio"]; ?></span>
</div>

<?php
    }
}
?>

<div class="row">
    <span>Envío</span>
    <span>$<?php echo $envio; ?></span>
</div>

<div class="row total-strong">
    <span>Total</span>
    <span>$<?php echo $total + $envio; ?></span>
</div>

</div>

</aside>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <div>
        <strong>© 2025 TimeWatch </strong><br/>
        <span>Todos los derechos reservados.</span>
      </div>
      <div style="display:flex;gap:16px">
        <a href="#">Privacidad</a>
        <a href="#">Términos</a>
        <a href="#">Soporte</a>
      </div>
    </div>
  </footer>
</body>
</html>
