<?php 
    $correu = "Valor Buit";
    $assumpte = "Valor Buit";
    $missatge = "Valor Buit";

    if (isset($_POST['correu']) && trim($_POST['correu']) !== "") {
        $correu = trim(htmlspecialchars($_POST['correu']));
    }

    if (isset($_POST['assumpte']) && trim($_POST['assumpte']) !== "") {
       $assumpte = trim(htmlspecialchars($_POST['assumpte']));
    }

    if (isset($_POST['missatge']) && trim($_POST['missatge']) !== "") {
        $missatge = trim(htmlspecialchars($_POST['missatge']));
    }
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
    <div id="wrapper">
        <header>
            <?php include './partials/cap.partial.php'; ?>
        </header>
        <nav>
            <?php include './partials/menu.partial.php'; ?>
        </nav>
        <main>
            <h2>Dades de Missatge de Contacte</h2>

            <div>
                <span>Correu electrònic: </span>
                <span class="<?php echo ($correu === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $correu; ?></span>
            </div>

            <div>
                <span>Assumpte: </span>
                <span class="<?php echo ($assumpte === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $assumpte; ?></span>
            </div>
            
            <div>
               <span>Missatge: </span>
                <span class="<?php echo ($missatge === 'Valor Buit') ? 'especial' : ''; ?>"><?php echo $missatge; ?></span> 
            </div>
            
        </main>
        <footer>
            <?php include './partials/peu.partial.php'; ?>
        </footer>
    </div>
</body>
</html>

