<?php 
    include "funcions.php";
    $id = "";
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
    }

    try {
        $conexio = new PDO('mysql:host=localhost;dbname=projectePHPCatalin', 'root', 'root');
        $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "DELETE FROM usuari WHERE id = :id";
        $stmt = $conexio->prepare($sql);
        $stmt->execute([':id' => $id]);

        redireccionError("../index.php?apartat=admin&accioadmin=eliminat");
    } catch (PDOException $e) {
        redireccionError("../index.php?apartat=admin&accioadmin=errorbasedades");
    }
?>