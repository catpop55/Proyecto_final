<?php
require_once dirname(__FILE__, 2) . '/entity/Animal.php';
require_once dirname(__FILE__, 2) . '/entity/CarretCompra.php';

if (isset($_SESSION['carret'])) {
    $carret = unserialize($_SESSION['carret']);
    
    if (!empty($carret->getAnimals())) {
        $carret->mostrarApadrina();
        
        if (isset($_SESSION['correu_login'])) {
            echo "<div class='contenedor-total'>";
            echo "<a class='total-general' href='./include/processaApadrina.php'>Realitza l'apadrinament</a>";
            echo "</div>";
        } else {
            echo "<div class='contenedor-total'>";
            echo "<span class='total-general'>T'has d'<a href='index.php?apartat=registre'>autenticar</a> per poder efectuar l'apadrinament.</span>";
            echo "</div>";
        }
    } else {
        echo "<p class='titulo'>No hi ha res al carret</p>";
        echo "<p class='titulo'>Encara no tens animals al carret</p>";
    }
} else {
    echo "<p class='titulo'>No hi ha res al carret</p>";
    echo "<p class='titulo'>Encara no tens animals al carret</p>";
}
echo "<a class='enllac-tornar' href='index.php?apartat=apadrina'>Torna a la llista d'animals</a>";
?>