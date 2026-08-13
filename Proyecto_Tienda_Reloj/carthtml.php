<?php
session_start();
require_once("todo_php/conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tienda — Carrito</title>
  <link rel="icon" href="Imagenes/ico.png" type="Imagenes">
  <link rel="stylesheet" href="todo_css/cart.css"/>
  <link rel="stylesheet" href="https://fonts.google.com/specimen/Sedan+SC?categoryFilters=Serif:%2FSerif%2FOld+Style+Garalde">
  <link rel="stylesheet" href="https://fonts.google.com/specimen/Quintessential?categoryFilters=Feeling:%2FExpressive%2FSophisticated">
</head>
<body>
  <header class="header">
    <div class="container header-inner">
      <div class="logo">
       <a href="home(antesHtml).php"><img src="https://cdn.create.vista.com/downloads/a4ca08ec-0385-4c01-95fa-aecf24eeec78_1024.jpeg" width="150" height="150" alt="Mi tienda"></a>
      <nav class="nav">
        <a href="home(antesHtml).php">Inicio</a>
        <a href="#">Catálogo</a>
        <a href="#">Ofertas</a>
        <a href="#">Contacto</a>
      </nav>
      
  </header>

  <main class="container" style="padding:24px 0 40px">
    <h1>Carrito</h1>
    <div class="cart-list" style="margin-top:16px">
      <?php

$total = 0;

if (isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0) {

    $ids = implode(",", $_SESSION["carrito"]);

    $sql = "SELECT * FROM producto WHERE id IN ($ids)";
    $resultado = $conn->query($sql);

    while ($producto = $resultado->fetch_assoc()) {

        $total += $producto["precio"];
?>

<div class="cart-item">

    <div class="thumb">
        <img src="Imagenes/<?php echo $producto["imagen"]; ?>" alt="">
    </div>

    <div class="meta">
        <div style="font-weight:700">
            <?php echo $producto["nombre"]; ?>
        </div>

        <div style="color:#6B7280;font-size:14px">
            $<?php echo $producto["precio"]; ?>
        </div>
        <form action="todo_php/eliminarCarrito.php" method="POST">

          <input
          type="hidden"
         name="id"
         value="<?php echo $producto["id"]; ?>">

          <button type="submit">
              Eliminar
           </button>

        ss</form>

    </div>

    <div style="display:grid;gap:6px;min-width:120px;text-align:right">
        <div>Cant. 1</div>
        <div style="font-weight:700">
            $<?php echo $producto["precio"]; ?>
        </div>
    </div>

</div>

<?php

    }

} else {

    echo "<h2>El carrito está vacío.</h2>";

}

?>

      <!-- Item 2
      <div class="cart-item">
        <div class="thumb">
          <img src="https://images.unsplash.com/photo-1524805444291-43a95fead1e9?q=80&w=1200&auto=format&fit=crop" alt="Reloj Deportivo"/>
        </div>
        <div class="meta">
          <div style="font-weight:700">Reloj Deportivo Carbono</div>
          <div style="color:#6B7280;font-size:14px">$72.999</div>
        </div>
        <div style="display:grid;gap:6px;min-width:120px;text-align:right">
          <div>Cant. 1</div>
          <div style="font-weight:700">$72.999</div>
        </div>
      </div>
    </div> -->

    <div class="cart-summary">
      <div>Total</div>
      <div class="suma">
    $<?php echo $total; ?>
</div>
    </div>

    <div style="display:flex;gap:12px;margin-top:16px">
      <a class="btn" href="home(antesHtml).php">Seguir comprando</a>
      <a class="btn primary" href="checkout.php">Comprar</a>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <div>
        <strong>© 2025 TimeWatch</strong><br/>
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
