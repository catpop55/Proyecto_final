<?php 
    session_start();
    include "./funcions.php";
    $ruta_log = dirname(__FILE__, 2) . "/log/accionsUsuari.log";
    registreAccionsUsuari("LOGOUT", $_SESSION['correu_login'], $ruta_log);
    unset($_SESSION['carret']);
    unset($_SESSION['idAnimal']);
    unset($_SESSION['quantitatAnimal']);
    session_destroy();
    header("Location: ../index.php");
    die;
?>