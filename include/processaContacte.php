<?php 
    session_start();
    $apartat = "contacte";
    $error = "";

    $clase_estil = "estil-verd";
    if (isset($_POST['estil'])) {
        $_SESSION['estil'] = $_POST['estil'];
    }
    if (isset($_SESSION['estil'])) {
        $clase_estil = "estil-" . $_SESSION['estil'];
    }

    $correu = "Valor Buit";
    $assumpte = "Valor Buit";
    $missatge = "Valor Buit";
    $missatge2 = "Valor Buit";

    // correu
    if (isset($_POST['correu']) && trim($_POST['correu']) !== "") {
        $_SESSION['correu'] = trim(htmlspecialchars($_POST['correu']));
    }
    if (isset($_SESSION['correu'])) {
        $correu = $_SESSION['correu'];
    }

    // assumpte
    if (isset($_POST['assumpte']) && trim($_POST['assumpte']) !== "") {
       $_SESSION['assumpte'] = trim(htmlspecialchars($_POST['assumpte']));
    }
    if (isset($_SESSION['assumpte'])) {
        $assumpte = $_SESSION['assumpte'];
    }

    // missatge 1
    if (isset($_POST['missatge']) && trim($_POST['missatge']) !== "") {
       $_SESSION['missatge'] = trim(htmlspecialchars($_POST['missatge']));
    }
    if (isset($_SESSION['missatge'])) {
        $missatge = $_SESSION['missatge'];
    }

    // missatge 2
    if (isset($_POST['missatge2']) && trim($_POST['missatge2']) !== "") {
        $_SESSION['missatge2'] = trim(htmlspecialchars($_POST['missatge2']));
    }
    if (isset($_SESSION['missatge2'])) {
        $missatge2 = $_SESSION['missatge2'];
    }

    function getEstiloRandom() {
        $estilos = [
            ['bg' => '#ffffcc', 'txt' => '#ff8c00', 'brd' => '#ffD700'], // Amarillo pálido / Naranja
            ['bg' => '#ff69b4', 'txt' => '#ffffff', 'brd' => '#c71585'], // Rosa fuerte / Blanco
            ['bg' => '#191970', 'txt' => '#ffffff', 'brd' => '#000080'], // Azul noche / Blanco
            ['bg' => '#7fff00', 'txt' => '#006400', 'brd' => '#32cd32'], // Verde chartreuse / Verde oscuro
            ['bg' => '#808080', 'txt' => '#ffffff', 'brd' => '#a9a9a9'], // Gris / Blanco
            ['bg' => '#ff4500', 'txt' => '#ffff00', 'brd' => '#8b0000'], // Rojo naranja / Amarillo
            ['bg' => '#ffffff', 'txt' => '#000000', 'brd' => '#000000'], // Blanco / Negro
            ['bg' => '#000000', 'txt' => '#ffffff', 'brd' => '#ffffff']  // Negro / Blanco
        ];
        return $estilos[array_rand($estilos)];
    }

    include_once "./funcions.php";
    $ruta_fitxer = dirname(__FILE__, 2) . "/log/accionsUsuari.log";
    registreAccionsUsuari("contacte", $correu, $ruta_fitxer);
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
    <div id="wrapper" class="<?php echo $clase_estil; ?>">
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
                            echo "</div>";
                        echo "</div>";

                    echo "<div class='fila-dato fila-missatge' style='flex-direction: column'>";
                        echo "<span class='etiqueta-dato' style='margin-bottom: 10px; color: red'>Missatge 2:</span>";

                        if ($missatge2 !== "Valor Buit" && $missatge2 !== "") {
                            //Array de palabras
                            $palabras2 = preg_split('/\s+/', $missatge2, -1, PREG_SPLIT_NO_EMPTY);
                            $total_palabras = count($palabras2);
                                    
                            //Cálculo de columnas y filas (la raíz cuadrada del total nos da el ancho ideal)
                            $cols = ceil(sqrt($total_palabras)); 
                            $rows = ceil($total_palabras / $cols);

                            //Generamos tabla
                            echo "<table class='tabla-random'>";
                            $wordIndex = 0; //Contador palabras

                            for ($r = 0; $r < $rows; $r++) {
                                echo "<tr>";
                                for ($c = 0; $c < $cols; $c++) {
                                            
                                    //Si quedan palabras por generar, continuamos
                                    if ($wordIndex < $total_palabras) {
                                        $palabra_actual = $palabras2[$wordIndex];
                                        $estilo = getEstiloRandom(); //Generamos estilo random
                                                
                                        echo "<td style='background-color: {$estilo['bg']}; 
                                                color: {$estilo['txt']}; 
                                                border: 4px solid {$estilo['brd']};'>
                                                $palabra_actual
                                                </td>";
                                        $wordIndex++;
                                    } else {
                                        //Celda vacía (relleno para completar la tabla)
                                        echo "<td style='border: none;'></td>";
                                    }
                                }
                                echo "</tr>";
                            }
                            echo "</table>";
                                    
                        } else {
                            echo "<span class='valor-dato'>$missatge2</span>";
                        }
                    echo "</div>";
                ?>
            </div>
            
        </main>
        <footer id="contenedor-peu">
            <?php include './partials/peu.partial.php'; ?>
        </footer>
    </div>
</body>
</html>

