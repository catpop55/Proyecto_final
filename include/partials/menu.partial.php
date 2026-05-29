<?php 
    $paginaActual = basename($_SERVER['PHP_SELF']);
    $ruta = "";

    if ($paginaActual != "index.php") {
        $ruta = "../";
    }

    // function esActivo($nomApartat) {

    //     if (isset($_GET['apartat']) && $_GET['apartat'] == $nomApartat) {
    //         echo 'class="activo"'; 
    //     }
    // }
?>

<ul id="menu">
    <li><a href="<?php echo $ruta; ?>index.php?apartat=inici">Inici</a></li>
    <li><a href="<?php echo $ruta; ?>index.php?apartat=registre">Registre</a></li>
    <li><a href="<?php echo $ruta; ?>index.php?apartat=contacte">Contacte</a></li>
    <li><a href="<?php echo $ruta; ?>index.php?apartat=apadrina">Apadrina</a></li>
</ul>