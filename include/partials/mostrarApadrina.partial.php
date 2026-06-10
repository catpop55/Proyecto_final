<?php
require_once dirname(__FILE__, 2) . '/entity/Animal.php';
require_once dirname(__FILE__, 2) . '/entity/CarretCompra.php';

if (isset($_SESSION['carret'])) {
    $carret = unserialize($_SESSION['carret']);
    $totalGeneral = 0;

    echo "<div class='contenedor-carret'>";
        foreach ($carret->getAnimals() as $animal) {
            $subtotal = $animal->getQuantitat() * $animal->getDonacio();
            $totalGeneral += $subtotal;
            echo "<div class='animal-carret'>";
                echo "<div class='fila-carret'><span class='etiqueta-carret'>Id:</span><span>" . $animal->getId() . "</span></div>";
                echo "<div class='fila-carret'><span class='etiqueta-carret'>Nom:</span><span>" . $animal->getNomComu() . "</span></div>";
                echo "<div class='fila-carret'><span class='etiqueta-carret'>Quantitat:</span><span>" . $animal->getQuantitat() . "</span></div>";
                echo "<div class='fila-carret'><span class='etiqueta-carret'>Donació:</span><span>" . $animal->getDonacio() . "€</span></div>";
                echo "<div class='fila-carret'><span class='etiqueta-carret'>Total:</span><span>" . $subtotal . "€</span></div>";
            echo "</div>";
        }
    echo "</div>";
    echo "<div class='contenedor-total'><span class='total-general'>Total general: " . $totalGeneral . "€</span></div>";
} else {
    echo "<p class='titulo'>No hi ha res al carret</p>";
}
echo "<a class='enllac-tornar' href='index.php?apartat=apadrina'>Tornar al llistat</a>";
?>