<div class="seccion-apadrina">
    <h2 class="titulo">Administració</h2>

    <?php 
        if (isset($_GET['accioadmin'])) {
            if ($_GET['accioadmin'] === 'eliminat') {
                echo "<p class='missatge-ok'>Usuari eliminat correctament</p>";
            } elseif ($_GET['accioadmin'] === 'errorbasedades') {
                echo "<p class='missatge-error'>Error en la base de dades</p>";
            }
        }
    ?>

    <div style="text-align: center;">
        <img src="./img/admin.png" alt="Admin" class="img-admin">
    </div>
    <?php 

        include "./include/functionsAdmin.php";
        gestionaUsuaris();

        if (isset($_GET['mostrarLog']) && $_GET['mostrarLog'] === 'true') {
            echo "<a href='index.php?apartat=admin&mostrarLog=false'>Oculta Log</a>";
            mostraAccionsUsuari();
        } else {
            echo "<a href='index.php?apartat=admin&mostrarLog=true'>Mostrar Log</a>";
        }

    ?>
</div>