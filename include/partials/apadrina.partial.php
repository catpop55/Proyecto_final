<section class="seccion-apadrina">
    <h2 class="titulo">Apadrina</h2>
    <?php
        if ((isset($_GET['mostrar']) && $_GET['mostrar'] === 'carret')) {
            include './include/partials/mostrarCarret.partial.php';
        } elseif(isset($_GET['mostrar']) && $_GET['mostrar'] === 'apadrina') {
            include './include/partials/mostrarApadrina.partial.php';
        } else {
            mostraAnimals();
        }
    ?>
    
</section>