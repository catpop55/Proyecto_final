<?php 
    $nom = "Valor Buit";
    $cognom = "Valor Buit";
    $adreca = "Valor Buit";
    $correu = "Valor Buit";
    $password = "Valor Buit";
    $telefon = "Valor Buit";
    $donacio = "Valor Buit";
    $continent = "Valor Buit";
    $animal_apadrinar = "Valor Buit";
    $estil_registre = "Valor Buit";

    if (isset($_POST['nom']) && trim($_POST['nom']) !== "") {
        $nom = trim(htmlspecialchars($_POST['nom']));
    }

    if (isset($_POST['cognoms']) && trim($_POST['cognoms']) !== "") {
        $cognom = trim(htmlspecialchars($_POST['cognoms']));
    }

    if (isset($_POST['adreca']) && trim($_POST['adreca']) !== "") {
        $adreca = trim(htmlspecialchars($_POST['adreca']));
    }

    if (isset($_POST['correu']) && trim($_POST['correu']) !== "") {
        $correu = trim(htmlspecialchars($_POST['correu']));
    }

    if (isset($_POST['password']) && trim($_POST['password']) !== "") {
        $password = trim(htmlspecialchars($_POST['password']));
    }

    if (isset($_POST['telefon']) && trim($_POST['telefon']) !== "") {
        $telefon = trim(htmlspecialchars($_POST['telefon']));
    }

    if (isset($_POST['donacio']) && trim($_POST['donacio']) !== "") {
        $donacio = trim(htmlspecialchars($_POST['donacio']));
    }

    if (isset($_POST['continent']) && trim($_POST['continent']) !== "") {
        $continent = trim(htmlspecialchars($_POST['continent']));
    }

    //Estil registre

    if (isset($_POST['estil_registre']) && trim($_POST['estil_registre']) !== "") {
        $estil_registre = trim(htmlspecialchars($_POST['estil_registre']));
    }

    $clase_estil = "estil-verd";

    if ($estil_registre == "roig") {
        $clase_estil = "estil-roig";
    } elseif ($estil_registre == "marro") {
        $clase_estil = "estil-marro";
    } else {
        $clase_estil = "estil-verd";
    }

    //Animal a apadrinar
    $animal_titulo = "Animal desconegut";
    $animal_defecto = "../img/defecto.webp";
    $dadesAnimal = null;
    /** @var array $dadesAnimals */
    include "./dadesAnimals.php";
    
    if (isset($_POST['animal_apadrinar']) && trim($_POST['animal_apadrinar']) !== "") {
        
        $animal_apadrinar = trim(htmlspecialchars($_POST['animal_apadrinar']));
        $dadesAnimal = $dadesAnimals[$animal_apadrinar];

    }

    switch ($animal_apadrinar) {
        case 'gorila':
            $animal_foto = "../img/gorila.webp";
            $animal_titulo = "Goril.la";
            break;
        case 'tortuga':
            $animal_foto = "../img/tortuga.jpg";
            $animal_titulo = "Tortuga";
            break;
        case 'tigre':
            $animal_foto = "../img/tigre.jpg";
            $animal_titulo = "Tigre";
            break;
        case 'saola':
            $animal_foto = "../img/saola.jpeg";
            $animal_titulo = "Saola";
            break;
        case 'linx':
            $animal_foto = "../img/lince.jpeg";
            $animal_titulo = "Linx";
            break;
        
        default:
            $animal_foto = "../img/defecto.webp";
            $animal_titulo = "Animal desconegut";
            break;
    }
 

    //Puntuación
    $puntuacion_final = 0;
    $num_input = 0;
    $num_slider = 0;

    if (isset($_POST['puntuacio_num']) && isset($_POST['puntuacio_range'])) {
        $num_input = (int)$_POST['puntuacio_num'];
        $num_slider = (int)$_POST['puntuacio_range'];

        $puntuacion_final = $num_input * $num_slider;
    }

    include "./funcions.php";
    $ruta_fitxer = dirname(__FILE__, 2) . "/log/accionsUsuari.log";
    registreAccionsUsuari("registre", $correu, $ruta_fitxer);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto_Catalin</title>
    <link rel="stylesheet" href="../css/estils.css" >
    <link rel="stylesheet" href="../css/estilsProcessaRegistre.css" >
</head>
<body>
    <div id="wrapper" class="<?php echo $clase_estil ?>">
        <header id="contenedor-cap">
            <?php include './partials/cap.partial.php'; ?>
        </header>
        <nav id="contenedor-menu">
            <?php include './partials/menu.partial.php'; ?>
        </nav>
        <main id="principal">
            <h2 class="titulo">Dades de Registre d'Usuari</h2>
            <div class="lista-datos">
                <?php 
                
                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Nom: </span>
                            <span class='" . (($nom === 'Valor Buit') ? 'especial' : '') . "'>$nom</span>
                        </div>";

                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Cognoms: </span>
                            <span class='" . (($cognom === 'Valor Buit') ? 'especial' : '') . "'>$cognom</span>
                        </div>";

                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Adreça: </span>
                            <span class='" . (($adreca === 'Valor Buit') ? 'especial' : '') . "'>$adreca</span>
                        </div>";

                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Correu electrònic: </span>
                            <span class='" . (($correu === 'Valor Buit') ? 'especial' : '') . "'>$correu</span>
                        </div>";

                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Contrasenya: </span>
                            <span class='" . (($password === 'Valor Buit') ? 'especial' : '') . "'>$password</span>
                        </div>";

                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Telèfon: </span>
                            <span class='" . (($telefon === 'Valor Buit') ? 'especial' : '') . "'>$telefon</span>
                        </div>";

                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Donació: </span>
                            <span class='" . (($donacio === 'Valor Buit') ? 'especial' : '') . "'>$donacio</span>
                        </div>";

                    //apadrina un animal

                    echo "<div class='fila-dato' style='flex-direction: column; align-items: center;'>"; 
                        echo "<h3 style='color: red; margin-bottom: 10px;'>Animal a apadrinar:</h3>";       
                        echo "<div style='text-align: center; margin-bottom: 15px;'>";
                            echo "<img src='$animal_foto' alt='$animal_titulo' style='max-width: 400px; border-radius: 5px; border: 1px solid #ccc; display:block; margin: 0 auto;'>";
                            echo "<h4 style='color: #0056b3; margin-top: 5px;'>$animal_titulo</h4>";

                            if ($dadesAnimal) {

                                echo "<table class='tabla-animal'>";
                                echo "<tr>
                                        <th colspan='2' class='cabecera-tabla'>Dades de l'animal:</th>
                                    </tr>";

                                foreach ($dadesAnimal as $clau => $valor) {
                                    echo "<tr>";
                                        echo "<td class='celda-titulo'>$clau</td>";
                                        echo "<td class='celda-dato'>$valor</td>";
                                    echo "</tr>";
                                }

                                echo "</table>";

                            } else {
                                echo "<p style='color:red;'>No hi ha informació disponible per aquest animal.</p>";
                            }
                        echo "</div>";
                    echo "</div>";
            
                    //fin apadrina un animal

                    echo "<div class='fila-dato'>
                            <span class='etiqueta-dato'>Continent: </span>
                            <span class='" . (($continent === 'Valor Buit') ? 'especial' : '') . "'>$continent</span>
                        </div>";

                    echo "<div class='fila-dato contenedor-muñecos'>";
                        echo "<div class='info-puntuacion'>
                                <span class='etiqueta-dato'>Puntuació:</span>
                                <span class='valor-dato'>$num_input * $num_slider</span>
                            </div>";

                        if ($puntuacion_final > 0) {
                            for ($i = 0; $i < $puntuacion_final; $i++) {
                                echo "⭐ "; 
                            }
                        } else {
                            echo "Sense valoració.";
                        }
                    echo "</div>";

                    echo "<div class='fila-dato' style='flex-direction: column; text-align: center;'>";
                            echo "<h3 style='color: red; margin: 5px 0 15px 0;'>Animals del mes:</h3>";
                            echo "<div style='display: flex; flex-wrap: wrap; gap: 15px; justify-content: center;'>";

                    if (isset($_POST['animal_perill'])) {
                        
                        $animales_seleccionados = $_POST['animal_perill'];

                        $mapa_fotos = [
                            "Elefant africà de bosc" => "../img/elefante.jpg",
                            "Lleopard d'Amur" => "../img/lleopard.jpg",
                            "Marsopa de Califòrnia" => "../img/marsopa.jpg",
                            "Mussol de Blewitt" => "../img/mussol.jpg",
                            "Pangolí Malai" => "../img/pangoli.avif",
                            "Saolà" => "../img/saola.jpeg"
                        ];

                        foreach ($animales_seleccionados as $animal) {
                            if (array_key_exists($animal, $mapa_fotos)) {
                                $ruta_foto = $mapa_fotos[$animal];

                                echo "<img src='$ruta_foto' alt='$animal' title='$animal' 
                                style='width: 200px; height: 100px; object-fit: cover;
                                border-radius: 5px; border: 1px solid #ccc;'>";
                                    
                            }
                        }

                            
                    } else {
                        $ruta_foto = "../img/defecto.webp";
                        $animal = "Desconocido";
                        
                        echo "<img src='$ruta_foto' alt='$animal' title='$animal' 
                                style='width: 200px; height: 100px; object-fit: cover;
                                border-radius: 5px; border: 1px solid #ccc;'>";
                    }

                        echo "</div>";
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