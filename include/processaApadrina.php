<?php
session_start();
require_once dirname(__FILE__) . '/entity/Animal.php';
require_once dirname(__FILE__) . '/entity/CarretCompra.php';
require_once dirname(__FILE__) . '/entity/CredencialsBD.php';

try {
    $carret = unserialize($_SESSION['carret']);
    $animals = $carret->getAnimals();

    $conexio = new PDO('mysql:host=' . CredencialsBD::SERVIDOR . ';dbname=' . CredencialsBD::BASEDADES, CredencialsBD::USUARI, CredencialsBD::CONTRASENYA);
    $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT MAX(idapadrina) FROM apadrina";
    $stmt = $conexio->prepare($sql);
    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_NUM);

    if ($resultado[0] === null) {
        $idapadrina = 1;
    } else {
        $idapadrina = $resultado[0] + 1;
    }

    foreach ($animals as $animal) {
        $sql = "INSERT INTO apadrina (idapadrina, idusuari, idanimal, quantitat, donacio) 
                VALUES (:idapadrina, :idusuari, :idanimal, :quantitat, :donacio)";
        $stmt = $conexio->prepare($sql);
        $stmt->execute([
            ':idapadrina' => $idapadrina,
            ':idusuari' => $_SESSION['correu_login'],
            ':idanimal' => $animal->getId(),
            ':quantitat' => $animal->getQuantitat(),
            ':donacio' => $animal->getDonacio()
        ]);

        $sql2 = "UPDATE animal SET quantitat = quantitat + :quantitat WHERE id = :id";
        $stmt2 = $conexio->prepare($sql2);
        $stmt2->execute([
            ':quantitat' => $animal->getQuantitat(),
            ':id' => $animal->getId()
        ]);
    }

    $carret->buidarCarret();
    $_SESSION['carret'] = serialize($carret);
    unset($_SESSION['idAnimal']);
    unset($_SESSION['quantitatAnimal']);

    header("Location: ../index.php?apartat=apadrina&accio=ok");
    die;

} catch (PDOException $e) {
    header("Location: ../index.php?apartat=apadrina&accio=error");
    die;
}
?>