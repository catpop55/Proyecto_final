<section class="seccion-apadrina">
    <h2 class="titulo">Apadrina</h2>
    <?php
    if (isset($_GET['accio']) && $_GET['accio'] === 'ok') {
        echo "<p class='titulo' style='background-color:#b1f76b;'>Has realitzat l'apadrinament correctament</p>";
        mostraAnimals();
    } elseif (isset($_GET['accio']) && $_GET['accio'] === 'error') {
        echo "<p class='titulo' style='background-color:#f8d7da;'>Error en realitzar l'apadrinament</p>";
        mostraAnimals();
    } elseif (isset($_GET['mostrar']) && $_GET['mostrar'] === 'carret') {
        include './include/partials/mostrarCarret.partial.php';
    } elseif (isset($_GET['mostrar']) && $_GET['mostrar'] === 'apadrina') {
        include './include/partials/mostrarApadrina.partial.php';
    } else {
        mostraAnimals();
    }
    ?>
</section>