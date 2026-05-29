<?php

$apartat = "";
if (isset($_GET['apartat'])) {
    $apartat = $_GET['apartat'];
} else {
    $apartat = "inici";
}


    switch ($apartat) {
        case 'inici':
            include './include/partials/inici.partial.php';
            break;
        case 'registre':
            include './include/partials/registre.partial.php';
            break;
        case 'contacte':
            include './include/partials/contacte.partial.php';
            break;
        case 'apadrina':
            include './include/partials/apadrina.partial.php';
            break;
        default:
            include './include/partials/inici.partial.php';
            break;
    }
?>