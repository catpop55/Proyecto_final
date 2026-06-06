<?php 
    session_start();
    include "funcions.php";

    $correu = "Valor Buit";
    $password = "Valor Buit";
    $clase_estil = "estil-verd";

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
        $conexio = new PDO('mysql:host=localhost;dbname=projectePHPCatalin', 'root', 'root');
        $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM usuari WHERE LOWER(email) = LOWER(:correu)";
        $stmt = $conexio->prepare($sql);
        $stmt->execute([':correu' => $correu]);
        $usuari = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $usuari['contrasenya'])) {
            $_SESSION['nom_login'] = $usuari['nom'];
            $_SESSION['correu_login'] = $correu;

            if ($correu === "admin@daw.com") {
                header("Location: " . "../index.php?apartat=admin");
            } else {
                header("Location: " . "../index.php");
            }

            die();
            
        } else {
            redireccionError("../index.php?error=loginContrasenya");
        }
    } else {
        redireccionError("../index.php?error=loginCorreu");
    }
?>


