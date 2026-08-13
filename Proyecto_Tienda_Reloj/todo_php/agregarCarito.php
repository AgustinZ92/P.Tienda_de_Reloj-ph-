<?php
session_start();

$id = $_GET["id"];

$_SESSION["carrito"] = [];

//esto tiene que dejar el ultimo seleccionado
$_SESSION["carrito"][] = $id;

header("Location: ../carthtml.php");
exit;