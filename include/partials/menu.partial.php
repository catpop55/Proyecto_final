<?php 
    $paginaActual = basename($_SERVER['PHP_SELF']);
    $ruta = "";

    if ($paginaActual != "index.php") {
        $ruta = "../";
    }

?>

<ul id="menu">
    
    <?php

        if ($apartat === 'inici' || $apartat === '') {
            echo "<li><span class='activo'>Inici</span></li>";
        } else {
            echo "<li><a href='{$ruta}index.php?apartat=inici'>Inici</a></li>";
        }

        if ($apartat === 'registre') {
            echo "<li><span class='activo'>Registre</span></li>";
        } else {
            if (!isset($_SESSION['nom_login'])) {
                echo "<li><a href='" . $ruta . "index.php?apartat=registre'>Registre</a></li>"; 
            }
        }

        if ($apartat === 'contacte') {
            echo "<li><span class='activo'>Contacte</span></li>";
        } else {
            echo "<li><a href='" . $ruta . "index.php?apartat=contacte'>Contacte</a></li>";
        }

        if ($apartat === 'apadrina') {
            echo "<li><span class='activo'>Apadrina</span></li>";
        } else {
            echo "<li><a href='" . $ruta . "index.php?apartat=apadrina'>Apadrina</a></li>";
        }

    ?>
    
</ul>