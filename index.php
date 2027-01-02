<?php 
    session_start();
    require_once './include/entity/Animal.php';
    require_once './include/entity/CarretCompra.php';
    include "./include/funcions.php";
    esborrarVariablesSession();


    $clase_estil = "estil-verd"; // valor por defecto

    if (isset($_POST['estil'])) {
       $_SESSION['estil'] = $_POST['estil']; //guardamos el estilo en la session
    } 
    if (isset($_SESSION['estil'])) {
        $clase_estil = "estil-" . $_SESSION['estil']; // recuperamos valor de la session
    }


    $apartat = "";
    if (isset($_GET['apartat'])) {
        $apartat = $_GET['apartat'];
    } elseif (isset($_POST['apartat'])) {
        $apartat = $_POST['apartat'];
    } else {
        $apartat = "inici";
    }
        
    $ruta_log = dirname(__FILE__) . "/log/navegacio.log";
    //llamamos a la funcion para escribir en el fichero
    registreNavegacio($apartat, $ruta_log);

    // solo el administrador puede ver el panel de administración
    if ($apartat === 'admin' && !esAdmin()) {
        $apartat = 'inici';
    }

    $error = "";
    if (isset($_GET['error'])) {
        $error = $_GET['error'];
    }

    // RECOGEMOS EL FORMULARIO DEL LAS TARJETAS PARA EL CARRITO

    if (isset($_POST['idAnimal']) && isset($_POST['quantitatAnimal'])) {
        

        $idAnimal = intval($_POST['idAnimal']);
        $quantitat = intval($_POST['quantitatAnimal']);

        // Obtenemos el id del usuario
        $idUsuari = isset($_SESSION['correu_login']) ? $_SESSION['correu_login'] : session_id();

        // Creamos el objeto animal con datos de la BD
        $animal = nouAnimal($idAnimal, $quantitat);

        if (isset($_SESSION['carret'])) {
            // deserializamos porque ya existe
            $carret = unserialize($_SESSION['carret']);
            $carret->afegirAnimal($animal);
        } else {
            // creamos nou carret
            $carret = new CarretCompra($idUsuari);
            $carret->afegirAnimal($animal);
        }

        // serializamos el carret para poder guardarlo en la variable session
        $_SESSION['carret'] = serialize($carret);
        $_SESSION['idAnimal'] = $idAnimal;
        $_SESSION['quantitatAnimal'] = $quantitat;
        unset($carret);
    }

    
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
        <?php 
            if ($apartat != "admin") {
                echo "<nav id='contenedor-menu'>";
                include './include/partials/menu.partial.php';
                echo "</nav>";
            }
        ?>
        
        <main id="principal">
            <?php include './include/partials/principal.partial.php'; ?>
        </main>

        <?php include './include/partials/carret.partial.php'; ?>

        <footer id="contenedor-peu">
            <?php include './include/partials/peu.partial.php'; ?>
        </footer>
    </div>
</body>
</html>
