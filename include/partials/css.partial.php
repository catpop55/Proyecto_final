<?php 
    echo "<form action='" . $_SERVER['PHP_SELF'] . "' method='post'>";
    echo "<input type='hidden' name='apartat' value='" . ($_GET['apartat'] ?? 'inici') . "'>";
        echo "<div class='fila-form fila-radio'>";
            echo "<span class='etiqueta-radio'>Canvi d'estil:</span>";
            echo "<div class='opciones-radio'>";
                echo "<input type='hidden' name='estil' value'verd'";
                echo "<label><input type='radio' name='estil' value='roig'>Roig</label>";
                echo "<label><input type='radio' name='estil' value='marro'>Marró</label>";
                echo "<input type='submit' value='Envia' class='boton-form'>";
            echo "</div>";
        echo "</div>";
    echo "</form>";
?>
