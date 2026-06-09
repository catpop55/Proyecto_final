<?php 
    session_start();
    include "funcions.php";

    $correu = "Valor Buit";
    $password = "Valor Buit";
    $clase_estil = "estil-verd";
    $ruta_log = dirname(__FILE__, 2) . "/log/accionsUsuari.log";

    if (isset($_POST['estil'])) {
        $_SESSION['estil'] = $_POST['estil'];
    }
    if (isset($_SESSION['estil'])) {
        $clase_estil = "estil-" . $_SESSION['estil'];
    }

    if (isset($_POST['correu'])) {
        $correu = trim(htmlspecialchars($_POST['correu']));
    }

    if (isset($_POST['password'])) {
        $password = trim(htmlspecialchars($_POST['password']));
    }

    if (usuariExisteix($correu)) {
        include_once dirname(__FILE__) . "/entity/CredencialsBD.php";
        $conexio = new PDO('mysql:host=' . CredencialsBD::SERVIDOR . ';dbname=' . CredencialsBD::BASEDADES, CredencialsBD::USUARI, CredencialsBD::CONTRASENYA);
        $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM usuari WHERE LOWER(email) = LOWER(:correu)";
        $stmt = $conexio->prepare($sql);
        $stmt->execute([':correu' => $correu]);
        $usuari = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $usuari['contrasenya'])) {
            registreAccionsUsuari("ACCÉS CORRECTE", $correu, $ruta_log);
            $_SESSION['nom_login'] = $usuari['nom'];
            $_SESSION['correu_login'] = $correu;

            if (isset($_SESSION['carret'])) {
                require_once dirname(__FILE__) . "/entity/Animal.php";
                require_once dirname(__FILE__) . "/entity/CarretCompra.php";
                $carret = unserialize($_SESSION['carret']);
                $carret->setIdUsuari($correu);
                $_SESSION['carret'] = serialize($carret);
                unset($carret);
            }

            if ($correu === "admin@daw.com") {
                header("Location: " . "../index.php?apartat=admin");
            } else {
                header("Location: " . "../index.php");
            }

            die();
            
        } else {
            registreAccionsUsuari("ACCÉS INCORRECTE", $correu, $ruta_log);
            redireccionError("../index.php?error=loginContrasenya");
        }
    } else {
        registreAccionsUsuari("ACCÉS INCORRECTE", $correu, $ruta_log);
        redireccionError("../index.php?error=loginCorreu");
    }
?>


