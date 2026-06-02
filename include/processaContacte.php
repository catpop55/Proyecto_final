<?php 
    $correu = "Valor Buit";
    $assumpte = "Valor Buit";
    $missatge = "Valor Buit";
    $missatge2 = "Valor Buit";

    if (isset($_POST['correu']) && trim($_POST['correu']) !== "") {
        $correu = trim(htmlspecialchars($_POST['correu']));
    }

    if (isset($_POST['assumpte']) && trim($_POST['assumpte']) !== "") {
       $assumpte = trim(htmlspecialchars($_POST['assumpte']));
    }

    if (isset($_POST['missatge']) && trim($_POST['missatge']) !== "") {
        $missatge = trim(htmlspecialchars($_POST['missatge']));
    }

    // Recogemos Missatge 2
    if (isset($_POST['missatge2']) && trim($_POST['missatge2']) !== "") {
        $missatge2 = trim(htmlspecialchars($_POST['missatge2']));
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto_Catalin</title>
    <link rel="stylesheet" href="../css/estils.css" >
    <link rel="stylesheet" href="../css/estilsProcessaContacte.css" >
</head>
<body>
    <div id="wrapper">
        <header id="contenedor-cap">
            <?php include './partials/cap.partial.php'; ?>
        </header>
        <nav id="contenedor-menu">
            <?php include './partials/menu.partial.php'; ?>
        </nav>
        <main id="principal">
            <h2 class="titulo">Dades de Missatge de Contacte</h2>
            <div class="lista-datos">
                <?php 
            
                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Correu electrònic: </span>
                            <span class='" . (($correu === 'Valor Buit' ? 'especial' : '')) . "'>$correu</span>
                        </div>";

                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Assumpte: </span>
                            <span class='" . (($assumpte === 'Valor Buit' ? 'especial' : '')) . "'>$assumpte</span>
                        </div>";
                    
                    echo "<div class='fila-dato fila-missatge'>
                            <span class='etiqueta-dato'>Missatge 1:</span>
                            <div class='contenedor-palabras'>";

                                if ($missatge !== 'Valor Buit' && $missatge !== '') {

                                    $palabras = preg_split('/\s/', $missatge, -1, PREG_SPLIT_NO_EMPTY);
                                    $keywords = ['animal', 'apadrinar'];

                                    foreach ($palabras as $palabra) {

                                    $clase_extra = 'estil-taronja';
                                    $palabra_lower = strtolower($palabra);

                                    if (in_array($palabra_lower, $keywords)) {
                                        $clase_extra = 'estil-verd';
                                    } elseif (strlen($palabra) > 12) {
                                        $clase_extra = 'estil-negre';
                                    }

                                    echo "<span class='caixa-paraula $clase_extra'>$palabra</span>";
                                }

                                } else {
                                    echo "<span class='especial'>$missatge</span>";
                                }

                        echo "  </div>
                        </div>";
                ?>
            </div>
            
        </main>
        <footer id="contenedor-peu">
            <?php include './partials/peu.partial.php'; ?>
        </footer>
    </div>
</body>
</html>

