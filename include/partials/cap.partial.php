<div id="cap">
    <h1>Apadrina un animal en perill d'extinció</h1>

    <?php
        include "login.partial.php";

        $dies = ["Diumenge", "Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte"];
        $mesos = ["gener", "febrer", "març", "abril", "maig", "juny", "juliol", "agost", "setembre", "octubre", "novembre", "desembre"];

        $dia_setmana = date('w');
        $dia_mes = date('j');
        $mes_any = date('n') - 1;
        $any = date('Y');

        if (isset($_SESSION['nom_login'])) {
            $nom_formato = ucfirst(strtolower($_SESSION['nom_login']));
            $fecha_actual = "<span class='benvinguda'>Hola, " . $nom_formato . "!</span> :: " . $dies[$dia_setmana] . ", " . $dia_mes . " de " . $mesos[$mes_any] . " de " . $any;
        } else {
            $fecha_actual = $dies[$dia_setmana] . ", " . $dia_mes . " de " . $mesos[$mes_any] . " de " . $any;
        }

        include __DIR__ . "/css.partial.php";

        echo "<div class='caja-fecha'>";
        echo $fecha_actual;
        if (isset($_SESSION['nom_login'])) {
            echo "<a href='./include/processaLogout.php'> Logout</a>";
        }
        echo "</div>";

    ?>
</div>
