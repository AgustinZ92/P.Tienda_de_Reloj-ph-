<?php

require_once("todo_php/conexion.php");

$sql = "SELECT * FROM producto";

$resultado = $conn->query($sql);

if (!$resultado) {
    die("Error en la consulta: " . $conn->error);
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TimeWatch</title>
  <link rel="icon" href="Imagenes/ico.png" type="Imagenes">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="stylesheet" href="todo_css/home.css">
  <link rel="stylesheet" href="https://fonts.google.com/specimen/Sedan+SC?categoryFilters=Serif:%2FSerif%2FOld+Style+Garalde">
  <link rel="stylesheet" href="https://fonts.google.com/specimen/Quintessential?categoryFilters=Feeling:%2FExpressive%2FSophisticated">
</head>
<body>
  
  <header class="header">
    <div class="container header-inner">
      <div class="logo">
        <a href="home(antesHtml).php"><img src="https://cdn.create.vista.com/downloads/a4ca08ec-0385-4c01-95fa-aecf24eeec78_1024.jpeg" width="150" height="150" alt="Mi tienda"></a>
      </div>
      <nav class="nav">
        <a href="home(antesHtml).php">Inicio</a>
        <a href="#">Catálogo</a>
        <a href="#">Ofertas</a>
        <a href="https://www.instagram.com/agus_z92">Contacto</a>
      </nav>
      <div class="spacer"></div>
      <!-- LUEGO VER EL COMO HACERLO 
       <div class="search">
        <span class="icon">🔍</span>
        <input type="text" placeholder="Buscar productos (visual)"/>
      </div>-->
      <a class="btn" href="login.html">
         <i class="fa-solid fa-user"></i>
    </a> 
     <a class="btn" href="todo_php/misPedidos.php">Mis pedidos</a>
      <a class="btn2" href="carthtml.php"> <!-- CON EL LINK DE FONT TRAJE EL CARRITO-->
        <i class="fa-solid fa-cart-shopping">      
        </i>
      </a>
    </div>
  </header>

  <main class="container">
    <section class="hero">
      <div>
        <div class="centrar"> 
          <h1>Relojes para todos los estilos</h1>
          <p>Elegí entre diseños clásicos, deportivos y minimalistas. Calidad premium y envío a todo el país.</p>
        </div>
        <div class="cta-row">
          <a class="btn primary" href="#productos">Ver productos</a>
          <a class="btn" href="checkout.html">Información personal</a>
        </div>
      </div>
    </section>

    <section id="productos">
      <div class="section-title">
        <h2 class="Pr">Productos</h2>
        <div class="tabs">
          <button class="tab active">Todos</button>
          <button class="tab">Destacados</button>
          <button class="tab">Ofertas</button>
        </div>
      </div>

     <div class="grid grid-3">

<?php while($producto = $resultado->fetch_assoc()) { ?>
  
    <article class="card">

        <div style="position:relative">
            <img src="Imagenes/reloj_1.jpg" width="380" height="400">
        </div>

        <div class="card-body">

            <h3><?php echo $producto["nombre"]; ?></h3>

            <p><?php echo $producto["descripcion"]; ?></p>

            <div class="price">
                $<?php echo $producto["precio"]; ?>
            </div>

            <div style="margin-top:10px;display:flex;gap:10px">
                <a class="btn" href="detail.html">Ver detalle</a>
                <a class="btn primary" href="todo_php/agregarCarito.php?id=<?php echo $producto['id'];?>">Agregar</a>
            </div

         </div>

    </article>

<?php } ?>

</div>
    </section>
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

<!-- en otra version probar lo de favoritos-->
