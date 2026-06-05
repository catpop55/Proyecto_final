<div id="cap">
    <h1>Apadrina un animal en perill d'extinció</h1>

    <?php

        $dies = ["Diumenge", "Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte"];
        $mesos = ["gener", "febrer", "març", "abril", "maig", "juny", "juliol", "agost", "setembre", "octubre", "novembre", "desembre"];

        $dia_setmana = date('w');
        $dia_mes = date('j');
        $mes_any = date('n') - 1;
        $any = date('Y');

        $fecha_actual = $dies[$dia_setmana] . ", " . $dia_mes . " de " . $mesos[$mes_any] . " de " . $any;

        include __DIR__ . "/css.partial.php";

        echo "<div class='caja-fecha'>";
        echo $fecha_actual;
        echo "</div>";

    ?>
</div>
