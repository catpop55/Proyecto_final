<?php 
session_start();
require_once dirname(__FILE__) . '/entity/Animal.php';
require_once dirname(__FILE__) . '/entity/CarretCompra.php';

$id = intval($_GET['id']);
$novaQuantitat = intval($_POST['quantitatAnimal']);

$carret = unserialize($_SESSION['carret']);
$carret->canviarQuantitatAnimal($id, $novaQuantitat);
$_SESSION['carret'] = serialize($carret);
unset($carret);

header("Location: ../index.php?apartat=apadrina&mostrar=carret" );
die();
?>