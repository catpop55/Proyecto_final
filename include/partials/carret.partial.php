<?php 
    if (isset($_SESSION['idAnimal']) && isset($_SESSION['quantitatAnimal'])) {

        $quantitat = $_SESSION['quantitatAnimal'];

        try {
            include_once dirname(__FILE__, 2) . "/entity/CredencialsBD.php";
            $conexio = new PDO('mysql:host=' . CredencialsBD::SERVIDOR . ';dbname=' . CredencialsBD::BASEDADES, CredencialsBD::USUARI, CredencialsBD::CONTRASENYA);
            $conexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT * FROM animal WHERE id = :id";
            $stmt = $conexio->prepare($sql);
            $stmt->execute([':id' => $_SESSION['idAnimal']]);
        
            $datos_animal = $stmt->fetch(PDO::FETCH_ASSOC);
            $total = $quantitat * $datos_animal['donacio'];

            echo "<div id='carret'>";
                echo "<div class='titol-carret'>";
                    echo "<p>Informació carret</p>";
                echo "</div>";

                echo "<div class='dada-carret'>";
                    echo "<p>Id: " . $_SESSION['idAnimal'] . "</p>";
                echo "</div>";

                echo "<div class='dada-carret'>";
                    echo "<p>" . $datos_animal['nomcomu'] . "</p>";
                echo "</div>";

                echo "<div class='dada-carret'>";
                    echo "<p>Donació: " . $datos_animal['donacio'] . "</p>";
                echo "</div>";

                echo "<div class='dada-carret'>";
                    echo "<p>Quantitat: " . $quantitat . "</p>";
                echo "</div>";

                echo "<div class='dada-carret'>";
                    echo "<p>Total: " . $total . "</p>";
                echo "</div>";
            echo "</div>";
        } catch (PDOException $e) {
            echo "Error: " . $e;
        }

        
    }
?>