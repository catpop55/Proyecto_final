<?php 
    function registreNavegacio(string $apartat,string $ruta_fitxer): void {

        $ruta_backup = dirname(__FILE__, 2) . "/log/backup/backup_" . date('dmY') . "_" . date('His') . ".log";

        if (!file_exists(dirname($ruta_fitxer))) {
            mkdir(dirname($ruta_fitxer), 0777, true);
        }

        if (!file_exists(dirname($ruta_backup))) {
            mkdir(dirname($ruta_backup), 0777, true);
        }

        if (file_exists($ruta_fitxer)) {
            $lineas = file($ruta_fitxer);
            $num_lineas = count($lineas);
        } else {
            $num_lineas = 0;
        }
        $dia = date('d/m/Y');
        $hora = date('H:i:s');
        $texto = ($num_lineas + 1) . " :: Accés a l'apartat " . strtoupper($apartat) . " el dia " . $dia . " a l'hora " . $hora . "\n";

        file_put_contents($ruta_fitxer, $texto, FILE_APPEND);

        
        if (($num_lineas + 1) % 10 == 0) {
            copy($ruta_fitxer, $ruta_backup);
        }
    };


    function registreAccionsUsuari(string $accion, string $correo, string $ruta_fitxero) :void {

    if (!file_exists(dirname($ruta_fitxero))) {
       mkdir(dirname($ruta_fitxero), 0777, true); 
    }

        $dia = date("d/m/Y");
        $hora = date('H:i:s');

        if (file_exists($ruta_fitxero)) {
            $lineas = file($ruta_fitxero);
            $num_lineas = count($lineas);
        } else {
            $num_lineas = 0;
        }

        $texto = ($num_lineas + 1) . " :: L'usuari " . $correo . " ha realitzat l'acció " . strtoupper($accion) . " el dia " . $dia . " a l'hora " . $hora . "\n";

        file_put_contents($ruta_fitxero, $texto, FILE_APPEND);

    };

    function esborrarVariablesSession() :void {
        unset($_SESSION['correu']);
        unset($_SESSION['assumpte']);
        unset($_SESSION['missatge']);
        unset($_SESSION['missatge2']);

        unset($_SESSION['nom']);
        unset($_SESSION['cognoms']);
        unset($_SESSION['adreca']);
        unset($_SESSION['password']);
        unset($_SESSION['telefon']);
        unset($_SESSION['donacio']);
        unset($_SESSION['continent']);
        unset($_SESSION['animal_apadrinar']);
        unset($_SESSION['puntuacio_num']);
        unset($_SESSION['puntuacio_range']);
        unset($_SESSION['animal_perill']);
    }

    function insereixUsuari(string $nom, string $cognoms, string $correu, string $contrasenya): string {
        try {
            include dirname(__FILE__) . "/entity/CredencialsBD.php";
            $contrasenya_xifrada = password_hash($contrasenya, PASSWORD_BCRYPT);
            $conexio = new PDO('mysql:host=' . CredencialsBD::SERVIDOR . ';dbname=' . CredencialsBD::BASEDADES, CredencialsBD::USUARI, CredencialsBD::CONTRASENYA);
            $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            if (usuariExisteix($correu)) {
                return "usuariExisteix";
            } else {
                $sql = "INSERT INTO usuari (nom, cognoms, email, contrasenya)
                VALUES (:nom, :cognoms, :email, :contrasenya)";
                $stmt = $conexio->prepare($sql);
                $stmt->execute([
                    ':nom' => $nom, 
                    ':cognoms' => $cognoms,
                    ':email' => $correu,
                    ':contrasenya' => $contrasenya_xifrada
                ]);
                return "usuariInserit";
            }

        } catch (PDOException $e) {
            return "error: " . $e->getMessage();
        }
    }

    function usuariExisteix(string $correu): bool {
        try {
            include_once dirname(__FILE__) . "/entity/CredencialsBD.php";
            $conexio = new PDO('mysql:host=' . CredencialsBD::SERVIDOR . ';dbname=' . CredencialsBD::BASEDADES, CredencialsBD::USUARI, CredencialsBD::CONTRASENYA);
            $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT * FROM usuari WHERE email= :correu";
            $stmt = $conexio->prepare($sql);
            $stmt->execute([':correu' => $correu]);

            return $stmt->rowCount() > 0;
            
        } catch (PDOException $e) {
            return false;
        }
    }

    // Comprova si l'usuari que ha iniciat sessió és l'administrador
    function esAdmin(): bool {
        return isset($_SESSION['correu_login']) && strtolower($_SESSION['correu_login']) === 'admin@daw.com';
    }

    function redireccionError(string $ruta): void {
        header("Location: " . $ruta);
        die();
    }

    function mostraAnimals(): void {

        try {
            include_once dirname(__FILE__) . "/entity/CredencialsBD.php";
            $conexio = new PDO('mysql:host=' . CredencialsBD::SERVIDOR . ';dbname=' . CredencialsBD::BASEDADES, CredencialsBD::USUARI, CredencialsBD::CONTRASENYA);
            $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT * FROM animal";
            $stmt = $conexio->prepare($sql);
            $stmt->execute();

            echo "<h3 class='subtitol-apadrina'>Animals disponibles</h3>";
            echo "<div class='contenedor-animals'>";
        
                while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<div class='animal'>";
                        echo "<span class='id-animal'>id: " . $fila['id'] . "</span>";
                        echo "<h3 class='nom-animal'>" . $fila['nomcomu'] . "</h3>";
                        echo "<div class='contenedor-imatge-animal'>";
                            echo "<img src='./img/" . $fila['imatge'] . "' alt='imatge " . $fila['nomcomu'] . "'            class='imatgeAnimal'>";
                        echo "</div>";
                        echo "<p class='nom-scientific'><em>" . $fila['nomcientific'] . "</em></p>";
                        echo "<p class='descripcio-animal'>" . $fila['descripcio'] . "</p>";
                        echo "<div class='donacio-animal'>Donació: " . $fila['donacio'] . "€</div>";
                        mostraFormulariAnimal($fila['id']);
                    echo "</div>";
                }
 
            echo "</div>";
        } catch (PDOException $e) {
            echo "Error: " . $e;
        }   
        
    }

    function mostraFormulariAnimal(int $id): void {
        echo "<form id='formAnimal$id' name='formAnimal$id' action='index.php?apartat=apadrina' method='post'>";
            echo "<div class='form-animal-contingut'>";
                echo "<input type='hidden' id='idAnimal$id' name='idAnimal' value='$id'>";
                echo "<div class='fila-quantitat'>";
                    echo "<label for='quantitatAnimal$id'>Quantitat:</label>";
                    echo "<input id='quantitatAnimal$id' name='quantitatAnimal' type='number' min='0' step='1'>";
                echo "</div>";
                echo "<div>";
                    echo "<button id='enviaFormAnimal$id' name='envia' type='submit'>Afegeix al carret</button>";
                echo "</div>";
            echo "</div>";
        echo "</form>";
    }

    function nouAnimal(int $id, int $quantitat): Animal {
        require_once dirname(__FILE__) . "/entity/CredencialsBD.php";
        require_once dirname(__FILE__) . "/entity/Animal.php";
        require_once dirname(__FILE__) . "/entity/CarretCompra.php";

        try {
           $conexio = new PDO('mysql:host=' .CredencialsBD::SERVIDOR .';dbname='.CredencialsBD::BASEDADES.'', CredencialsBD::USUARI, CredencialsBD::CONTRASENYA);
            $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT * FROM animal WHERE id = :id";

            $stmt = $conexio->prepare($sql);
            $stmt->execute([':id' => $id]);

            $datosAnimal = $stmt->fetch(PDO::FETCH_ASSOC);
        
            $nomComun = $datosAnimal['nomcomu'];
            $nomCientific = $datosAnimal['nomcientific'];
            $descripcio = $datosAnimal['descripcio'];
            $donacio = $datosAnimal['donacio'];
            $imatge = $datosAnimal['imatge'];

            return new Animal($id, $nomComun, $nomCientific, $quantitat, $donacio, $descripcio, $imatge);
        } catch (PDOException $e) {
            throw new Exception("Error: " . $e);
        }
    }
?>