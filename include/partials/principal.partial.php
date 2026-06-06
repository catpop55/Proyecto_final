<?php
    /** @var string $apartat */

    if ($apartat === 'registre' && isset($_SESSION['nom_login'])) {
        $apartat = 'inici';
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
        case 'admin':
            include './include/partials/admin.partial.php';
            break;
        default:
            include './include/partials/inici.partial.php';
            break;
    }
?>