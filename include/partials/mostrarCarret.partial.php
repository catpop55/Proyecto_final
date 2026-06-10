<?php 
    if (isset($_SESSION['carret'])) {
        require_once dirname(__FILE__, 2) . '/entity/Animal.php';
        require_once dirname(__FILE__, 2) . '/entity/CarretCompra.php';

        $carret = unserialize($_SESSION['carret']);

        if (!empty($carret->getAnimals())) {
            $carret->mostrarCarret();
        } else {
            echo "<p class='titulo'>No hi ha res al carret</p>";
        }
    } else {
        echo "<p class='titulo'>No hi ha res al carret</p>";
    }
    echo "<a href='index.php?apartat=apadrina' class='enllac-tornar'>Torna a la llista d'animals</a>";
?>