<?php 
session_start();
require_once dirname(__FILE__) . '/entity/Animal.php';
require_once dirname(__FILE__) . '/entity/CarretCompra.php';

$id = "";
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
}

$carret = unserialize($_SESSION['carret']);
$carret->eliminarAnimal($id);
$_SESSION['carret'] = serialize($carret);

header("Location: ../index.php?apartat=apadrina&mostrar=carret");
die();
?>