<?php 
    session_start();
    $correo_logeado = "";
    $ruta_log = dirname(__FILE__, 2) . "/log/accionsUsuari.log";
    if (isset($_SESSION['correu_login'])) {
        $correo_logeado = $_SESSION['correu_login'];
    }
    $correu_eliminat = "";
    include "funcions.php";
    require_once dirname(__FILE__) . "/entity/CredencialsBD.php";

    // solo el administrador puede eliminar usuarios
    if (!esAdmin()) {
        redireccionError("../index.php");
    }

    $id = "";
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
    }

    try {
        $conexio = new PDO('mysql:host=' . CredencialsBD::SERVIDOR . ';dbname=' . CredencialsBD::BASEDADES, CredencialsBD::USUARI, CredencialsBD::CONTRASENYA);
        $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM usuari WHERE id = :id";
        $stmt = $conexio->prepare($sql);
        $stmt->execute([':id' => $id]);

        $usuari = $stmt->fetch(PDO::FETCH_ASSOC);
        $correu_eliminat = $usuari['email'];
        
        $sql = "DELETE FROM usuari WHERE id = :id";
        $stmt = $conexio->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        registreAccionsUsuari("ELIMINA USUARI " . $correu_eliminat, $correo_logeado, $ruta_log);
        redireccionError("../index.php?apartat=admin&accioadmin=eliminat");
    } catch (PDOException $e) {
        redireccionError("../index.php?apartat=admin&accioadmin=errorbasedades");
    }
?>