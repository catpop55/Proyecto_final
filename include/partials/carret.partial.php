<?php
    if (isset($_SESSION['carret'])) {
        $carret = unserialize($_SESSION['carret']);
        $animals = $carret->getAnimals();
        $totalApadrinats = count($animals);

        echo "<div id='carret'>";
        echo "<div class='titol-carret'>Informació carret</div>";
    
        if (!empty($animals) && isset($_SESSION['idAnimal']) && $carret->getAnimal(intval($_SESSION['idAnimal'])) !== null) {
            $ultimAnimal = $carret->getAnimal(intval($_SESSION['idAnimal']));
            $quantitatAfegida = $_SESSION['quantitatAnimal'];
            $quantitatTotal = $ultimAnimal->getQuantitat();
            $total = $ultimAnimal->getDonacio() * $quantitatTotal;
           
            echo "<div class='dada-carret'>Id: " . $ultimAnimal->getId() . "</div>";
            echo "<div class='dada-carret'>" . $ultimAnimal->getNomComu() . "</div>";
            echo "<div class='dada-carret'>Donació: " . $ultimAnimal->getDonacio() . "€</div>";
            echo "<div class='dada-carret'>Quantitat: " . $quantitatAfegida . "/" . $quantitatTotal . "</div>";
            echo "<div class='dada-carret'>Total: " . $total . "€</div>";
        }

        if (isset($_SESSION['correu_login'])) {
            echo "<div class='dada-carret'>Usuari: " . $_SESSION['correu_login'] . "</div>";
        } else {
            echo "<div class='dada-carret'>Usuari no registrat</div>";
        }
        
        echo "<div class='dada-carret'>Total Apadrinats: " . $totalApadrinats . "</div>";
        echo "<hr>";
        echo "<div class='dada-carret'><a href='index.php?apartat=apadrina&mostrar=carret'>🛒 Ves al carret</a></div>";
        echo "<div class='dada-carret'><a href='index.php?apartat=apadrina&mostrar=apadrina'>💳 Apadrina</a></div>";
        echo "</div>";
        
    }
?>