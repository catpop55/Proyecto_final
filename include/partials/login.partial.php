<?php 
    
    if (!isset($_SESSION['nom_login'])) {

        echo "<fieldset class='bloc-login'>";
            echo "<legend class='titulo-login'>Login</legend>";

            if ($error == "loginContrasenya") {
                echo "<p class='error-contrasenya'>Error, contrasenya incorrecta</p>";
            } elseif ($error == "loginCorreu") {
                echo "<p class='error-contrasenya'>Error, correu no existeix</p>";
            }
            echo "<form action='./include/processaLogin.php' method='post'>";
                echo "<label for='correu'>Correu: </label>";
                echo "<input type='text' id='correu' name='correu' required>";

                echo "<label for='password'> Contrasenya: </label>";
                echo "<input type='password' id='password' name='password' required>";

                echo "<input type='submit' value='Envia' class='boton-form'>";
            echo "</form>";
        echo "</fieldset>";
    }

    
?>
