<?php

session_start();

$id = $_POST["id"];

if(isset($_SESSION["carrito"])){

    $indice = array_search($id, $_SESSION["carrito"]);

    if($indice !== false){

        unset($_SESSION["carrito"][$indice]);

        $_SESSION["carrito"] = array_values($_SESSION["carrito"]);

    }

}

header("Location: ../carthtml.php");
exit();

?>