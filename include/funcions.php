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
            $contrasenya_xifrada = password_hash($contrasenya, PASSWORD_BCRYPT);
            $conexio = new PDO('mysql:host=localhost;dbname=projectePHPCatalin', 'root', 'root');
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
            $conexio = new PDO('mysql:host=localhost;dbname=projectePHPCatalin', 'root', 'root');
            $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT * FROM usuari WHERE email= :correu";
            $stmt = $conexio->prepare($sql);
            $stmt->execute([':correu' => $correu]);

            return $stmt->rowCount() > 0;
            
        } catch (PDOException $e) {
            return false;
        }
    }

    function redireccionError(string $ruta): void {
        header("Location: " . $ruta);
        die();
    }
?>