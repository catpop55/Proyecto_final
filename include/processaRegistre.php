<?php 
    $nom = "Valor Buit";
    $cognom = "Valor Buit";
    $adreca = "Valor Buit";
    $correu = "Valor Buit";
    $password = "Valor Buit";
    $telefon = "Valor Buit";
    $donacio = "Valor Buit";
    $continent = "Valor Buit";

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
    <div id="wrapper">
        <header>
            <?php include './partials/cap.partial.php'; ?>
        </header>
        <nav>
            <?php include './partials/menu.partial.php'; ?>
        </nav>
        <main>
            <h2>Dades de Registre d'Usuari</h2>

            <div>
                <span>Nom: </span>
                <span class="<?php echo ($nom === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $nom; ?></span>
            </div>

            <div>
                <span>Cognoms: </span>
                <span class="<?php echo ($cognom === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $cognom; ?></span>
            </div>
            
            <div>
               <span>Adreça: </span>
                <span class="<?php echo ($adreca === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $adreca; ?></span> 
            </div>

            <div>
               <span>Correu electrònic: </span>
                <span class="<?php echo ($correu === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $correu; ?></span> 
            </div>
            
            <div>
               <span>Contrasenya: </span>
                <span class="<?php echo ($password === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $password; ?></span> 
            </div>

            <div>
               <span>Telèfon: </span>
                <span class="<?php echo ($telefon === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $telefon; ?></span> 
            </div>

            <div>
               <span>Donació: </span>
                <span class="<?php echo ($donacio === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $donacio; ?></span> 
            </div>

            <div>
               <span>Continent: </span>
                <span class="<?php echo ($continent === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $continent; ?></span> 
            </div>
            
        </main>
        <footer>
            <?php include './partials/peu.partial.php'; ?>
        </footer>
    </div>
</body>
</html>