<?php 
    $clase_estil = "estil-verd";

    if (isset($_POST['estil'])) {
        if ($_POST['estil'] === "roig") {
            $clase_estil = "estil-roig";
        } elseif ($_POST['estil'] === "marro") {
            $clase_estil = "estil-marro";
        }
    }

    $apartat = "";
    if (isset($_GET['apartat'])) {
        $apartat = $_GET['apartat'];
    } elseif (isset($_POST['apartat'])) {
        $apartat = $_POST['apartat'];
    } else {
        $apartat = "inici";
    }
        
    include "./include/funcions.php";

    $ruta_fitxer = dirname(__FILE__) . "/log/navegacio.log";
    //llamamos a la funcion para escribir en el fichero
    
    registreNavegacio($apartat, $ruta_fitxer);
    
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto_Catalin</title>
    <link rel="stylesheet" href="./css/estils.css" >
</head>
<body>
    <div id="wrapper" class="<?php echo $clase_estil; ?>">

        <header id="contenedor-cap"> 
            <?php include './include/partials/cap.partial.php'; ?>
        </header>

        <nav id="contenedor-menu">
            <?php include './include/partials/menu.partial.php'; ?>
        </nav>

        <main id="principal">
            <?php include './include/partials/principal.partial.php'; ?>
        </main>

        <footer id="contenedor-peu">
            <?php include './include/partials/peu.partial.php'; ?>
        </footer>
    </div>
</body>
</html>
