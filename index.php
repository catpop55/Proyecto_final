<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto_Catalin</title>
    <link rel="stylesheet" href="./css/estils.css" >
</head>
<body>
    <div id="wrapper">

        <header id="contenedor-cap"> 
            <?php include './include/partials/cap.partial.php'; ?>
        </header>

        <nav id="contenedor-menu">
            <?php include './include/partials/menu.partial.php'; ?>
        </nav>

        <main id="principal">
            <?php include './include/partials/principal.partial.php'; ?>
        </main>

        <footer id="contenedor-peu">
            <?php include './include/partials/peu.partial.php'; ?>
        </footer>
    </div>
</body>
</html>
